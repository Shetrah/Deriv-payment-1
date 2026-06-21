<?php
session_start();

$client_id = "33xwxhlvUig7vgcqDHKYz";
$redirect_uri = "https://nexxafx.com /verify.php";

// Get parameters from Deriv redirect
$code = $_GET['code'] ?? null;
$state = $_GET['state'] ?? null;
$error = $_GET['error'] ?? null;

if ($error) {
    die("Error: " . htmlspecialchars($error) . " - " . htmlspecialchars($_GET['error_description'] ?? ''));
}

if (!$code || !$state) {
    die("Missing authorization code or state.");
}

// Verify state (CSRF protection)
if ($state !== ($_SESSION['oauth_state'] ?? '')) {
    die("State mismatch - possible CSRF attack.");
}

// Get code_verifier
$code_verifier = $_SESSION['pkce_code_verifier'] ?? null;
if (!$code_verifier) {
    die("Code verifier not found.");
}

// Exchange code for token
$data = http_build_query([
    'grant_type'    => 'authorization_code',
    'client_id'     => $client_id,
    'code'          => $code,
    'code_verifier' => $code_verifier,
    'redirect_uri'  => $redirect_uri
]);

$options = [
    'http' => [
        'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => $data
    ]
];

$context = stream_context_create($options);
$response = file_get_contents('https://auth.deriv.com/oauth2/token', false, $context);
$result = json_decode($response, true);

if (isset($result['access_token'])) {
    $_SESSION['deriv_access_token'] = $result['access_token'];
    // Clear sensitive data
    unset($_SESSION['pkce_code_verifier'], $_SESSION['oauth_state']);
    
    header("Location: dashboard.php");
    exit;
} else {
    die("Failed to get access token: " . htmlspecialchars($result['error'] ?? 'Unknown error'));
}
?>