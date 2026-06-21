<?php
session_start();

// Generate PKCE and State (Server-side)
function generatePKCE() {
    $codeVerifier = bin2hex(random_bytes(64));
    $hash = hash('sha256', $codeVerifier, true);
    $codeChallenge = rtrim(strtr(base64_encode($hash), '+/', '-_'), '=');
    
    $state = bin2hex(random_bytes(16));
    
    $_SESSION['pkce_code_verifier'] = $codeVerifier;
    $_SESSION['oauth_state'] = $state;
    
    return ['code_challenge' => $codeChallenge, 'state' => $state];
}

$pkce = generatePKCE();

$client_id = "33xwxhlvUig7vgcqDHKYz";
$redirect_uri = "https://nexxafx.com /verify.php";
$scope = "trade account_manage";

$auth_url = "https://auth.deriv.com/oauth2/auth?" . http_build_query([
    'response_type' => 'code',
    'client_id' => $client_id,
    'redirect_uri' => $redirect_uri,
    'scope' => $scope,
    'state' => $pkce['state'],
    'code_challenge' => $pkce['code_challenge'],
    'code_challenge_method' => 'S256'
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tradezun • Deposits</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --bg: #0a1f0f;
      --card: #112d1a;
      --accent: #00c96e;
      --green: #00ff85;
      --text: #f0f4f0;
      --light-text: #a3b8a3;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: linear-gradient(180deg, #0a1f0f 0%, #08190c 100%);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 20px;
    }

    .header {
      width: 100%;
      text-align: center;
      margin-bottom: 60px;
    }
    .logo {
      font-size: 42px;
      font-weight: 800;
      color: var(--accent);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
    }

    .hero {
      text-align: center;
      max-width: 420px;
      margin-bottom: 60px;
    }
    .hero h1 {
      font-size: 32px;
      margin-bottom: 16px;
      line-height: 1.2;
    }
    .hero p {
      color: var(--light-text);
      font-size: 18px;
      margin-bottom: 40px;
    }

    .btn {
      width: 100%;
      max-width: 380px;
      padding: 18px 24px;
      font-size: 18px;
      font-weight: 700;
      border: none;
      border-radius: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      margin: 12px 0;
      transition: all 0.3s ease;
    }
    .btn-login {
      background: linear-gradient(135deg, var(--green), #00ff85);
      color: #0a1f0f;
    }
    .btn-signup {
      background: transparent;
      color: white;
      border: 2px solid var(--accent);
    }
    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 30px -10px rgba(0, 201, 110, 0.4);
    }

    .features {
      display: flex;
      gap: 20px;
      margin-top: 60px;
      max-width: 420px;
      width: 100%;
    }
    .feature {
      flex: 1;
      text-align: center;
      color: var(--light-text);
      font-size: 14px;
    }
    .feature i {
      font-size: 28px;
      color: var(--accent);
      margin-bottom: 12px;
      display: block;
    }

    .footer {
      margin-top: auto;
      padding-top: 40px;
      color: var(--light-text);
      font-size: 13px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="header">
    <div class="logo">
      <i class="fas fa-wallet"></i> Tradezun
    </div>
  </div>

  <div class="hero">
    <h1>Fast & Secure Deriv Deposits</h1>
    <p>Deposit instantly via M-Pesa. Connect your Deriv account to start trading with real funds.</p>
  </div>

  <a href="<?php echo htmlspecialchars($auth_url); ?>">
    <button class="btn btn-login">
      <i class="fas fa-sign-in-alt"></i> Login with Deriv
    </button>
  </a>

  <a href="<?php echo htmlspecialchars($auth_url . '&prompt=registration'); ?>">
    <button class="btn btn-signup">
      <i class="fas fa-user-plus"></i> Create New Account
    </button>
  </a>

  <div class="features">
    <div class="feature">
      <i class="fas fa-bolt"></i>
      <div>Instant Deposits</div>
    </div>
    <div class="feature">
      <i class="fas fa-shield-alt"></i>
      <div>Secure & Trusted</div>
    </div>
    <div class="feature">
      <i class="fas fa-mobile-alt"></i>
      <div>M-Pesa Ready</div>
    </div>
  </div>

  <div class="footer">
    Powered by <span style="color:#00c96e;">M-Pesa</span> <br>
    <small>Tradezun • Deriv Deposit Platform</small>
  </div>

  <script>
    // Optional: Add subtle animation to buttons
    document.querySelectorAll('.btn').forEach(btn => {
      btn.addEventListener('click', () => {
        btn.style.transform = 'scale(0.95)';
        setTimeout(() => btn.style.transform = 'scale(1)', 150);
      });
    });
  </script>
</body>
</html>