<?php
session_start();
if (!isset($_SESSION['deriv_access_token'])) {
    header("Location: login.php");
    exit;
}

$token = $_SESSION['deriv_access_token'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BinaryMatix • Trade</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --bg: #0f172a;
      --card: #1e2937;
      --accent: #00d4ff;
      --green: #22c55e;
      --red: #ef4444;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: var(--bg);
      color: #e2e8f0;
      min-height: 100vh;
      padding-bottom: 80px;
    }
    .header { background: #1e2937; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
    .logo { font-size: 22px; font-weight: bold; color: var(--accent); }
    .mode-switch, .account-switch {
      display: flex;
      background: #334155;
      border-radius: 50px;
      padding: 4px;
      width: fit-content;
      margin: 15px auto;
    }
    .mode-btn, .account-btn {
      padding: 10px 24px;
      border-radius: 50px;
      cursor: pointer;
      font-weight: 600;
    }
    .mode-btn.active, .account-btn.active {
      background: var(--accent);
      color: black;
    }
    .trade-container { padding: 20px; }
    .card {
      background: var(--card);
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 20px;
    }
    select, input {
      width: 100%;
      padding: 14px;
      background: #334155;
      border: none;
      border-radius: 12px;
      color: white;
      margin: 10px 0;
    }
    .btn-trade {
      width: 100%;
      padding: 16px;
      font-size: 18px;
      font-weight: bold;
      border: none;
      border-radius: 12px;
      margin-top: 15px;
    }
    .btn-up { background: var(--green); color: black; }
    .btn-down { background: var(--red); color: white; }
    .status { margin-top: 15px; padding: 12px; border-radius: 8px; text-align: center; font-weight: 500; }
    .nav { position: fixed; bottom: 0; left: 0; right: 0; background: #1e2937; display: flex; justify-content: space-around; padding: 10px 0; border-top: 1px solid #334155; }
    .nav-item { color: #94a3b8; text-align: center; font-size: 12px; cursor: pointer; }
    .nav-item.active { color: var(--accent); }
  </style>
</head>
<body>
  <div class="header">
    <div class="logo">BinaryMatix</div>
    <a href="dashboard.php" style="color:#94a3b8;"><i class="fas fa-arrow-left"></i> Back</a>
  </div>

  <div class="trade-container">
    <h2 style="text-align:center; margin:20px 0;">Trade</h2>

    <!-- Account Type Switch -->
    <div class="account-switch">
      <div class="account-btn active" id="demo-acc" onclick="switchAccount('demo')">Demo</div>
      <div class="account-btn" id="real-acc" onclick="switchAccount('real')">Real</div>
    </div>

    <!-- Mode Switch -->
    <div class="mode-switch">
      <div class="mode-btn active" id="manual-btn" onclick="switchMode('manual')">Manual</div>
      <div class="mode-btn" id="bot-btn" onclick="switchMode('bot')">Bot</div>
    </div>

    <div id="manual-panel">
      <div class="card">
        <label>Asset</label>
        <select id="asset">
          <option value="R_100">Volatility 100 Index</option>
          <option value="R_50">Volatility 50 Index</option>
          <option value="R_75">Volatility 75 Index</option>
        </select>

        <label>Stake Amount (USD)</label>
        <input type="number" id="amount" value="10" min="1" step="1">

        <label>Duration (Ticks)</label>
        <input type="number" id="duration" value="5" min="1" step="1">

        <button class="btn-trade btn-up" onclick="placeTrade('CALL')">↑ RISE (CALL)</button>
        <button class="btn-trade btn-down" onclick="placeTrade('PUT')">↓ FALL (PUT)</button>

        <div id="trade-status" class="status" style="display:none;"></div>
      </div>
    </div>

    <div id="bot-panel" style="display:none;">
      <div class="card">
        <h3>Trading Bot</h3>
        <p>Advanced bot features coming soon (Martingale, strategy selection, etc.)</p>
      </div>
    </div>
  </div>

  <div class="nav">
    <div class="nav-item" onclick="location.href='dashboard.php'"><i class="fas fa-home"></i><br>Home</div>
    <div class="nav-item active"><i class="fas fa-chart-line"></i><br>Trade</div>
    <div class="nav-item"><i class="fas fa-wallet"></i><br>Wallet</div>
    <div class="nav-item"><i class="fas fa-user"></i><br>Profile</div>
  </div>

  <script>
    const token = "<?php echo $token; ?>";
    let currentAccountType = 'demo';   // demo or real

    function switchAccount(type) {
      currentAccountType = type;
      document.getElementById('demo-acc').classList.toggle('active', type === 'demo');
      document.getElementById('real-acc').classList.toggle('active', type === 'real');
    }

    function switchMode(mode) {
      document.getElementById('manual-btn').classList.toggle('active', mode === 'manual');
      document.getElementById('bot-btn').classList.toggle('active', mode === 'bot');
      document.getElementById('manual-panel').style.display = mode === 'manual' ? 'block' : 'none';
      document.getElementById('bot-panel').style.display = mode === 'bot' ? 'block' : 'none';
    }

    async function placeTrade(contractType) {
      const asset = document.getElementById('asset').value;
      const amount = parseFloat(document.getElementById('amount').value);
      const duration = parseInt(document.getElementById('duration').value);

      if (!amount || amount < 1) {
        alert("Please enter a valid stake amount");
        return;
      }

      const statusEl = document.getElementById('trade-status');
      statusEl.style.display = 'block';
      statusEl.innerHTML = '🔄 Requesting price proposal...';
      statusEl.style.background = '#334155';

      try {
        // Step 1: Get Proposal
        const proposalRes = await fetch('https://api.derivws.com/trading/v1/options/proposal', {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${token}`,
            'Deriv-App-ID': '33dGN1WfarJ28mkhV3zlh',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            proposal: 1,
            amount: amount,
            basis: 'stake',
            contract_type: contractType,
            currency: 'USD',
            duration: duration,
            duration_unit: 'ticks',
            symbol: asset
          })
        });

        const proposal = await proposalRes.json();

        if (!proposal.proposal || !proposal.proposal.id) {
          throw new Error(proposal.error?.message || "Failed to get proposal");
        }

        statusEl.innerHTML = '✅ Proposal received. Buying contract...';

        // Step 2: Buy Contract
        const buyRes = await fetch('https://api.derivws.com/trading/v1/options/buy', {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${token}`,
            'Deriv-App-ID': '33dGN1WfarJ28mkhV3zlh',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            buy: proposal.proposal.id,
            price: proposal.proposal.ask_price
          })
        });

        const buyResult = await buyRes.json();

        if (buyResult.buy && buyResult.buy.contract_id) {
          statusEl.innerHTML = `🎉 Trade Executed!<br>Contract ID: ${buyResult.buy.contract_id}<br>Amount: $${amount}`;
          statusEl.style.background = '#22c55e';
        } else {
          throw new Error(buyResult.error?.message || "Buy failed");
        }

      } catch (err) {
        statusEl.innerHTML = `❌ Error: ${err.message}`;
        statusEl.style.background = '#ef4444';
        console.error(err);
      }
    }
  </script>
</body>
</html>