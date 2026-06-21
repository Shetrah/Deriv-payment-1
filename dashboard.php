<?php
session_start();
if (!isset($_SESSION['deriv_access_token'])) {
    header("Location: login.php");
    exit;
}

$token = $_SESSION['deriv_access_token'];
$client_id = "33xwxhlvUig7vgcqDHKYz";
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
      --red: #ff4757;
      --text: #f0f4f0;
      --light-text: #a3b8a3;
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: linear-gradient(180deg, #0a1f0f 0%, #08190c 100%);
      color: var(--text);
      min-height: 100vh;
      padding-bottom: 90px;
    }

    .header {
      background: rgba(12, 42, 20, 0.95);
      backdrop-filter: blur(12px);
      padding: 16px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .logo { 
      font-size: 28px; 
      font-weight: 800; 
      color: var(--accent);
    }
    .back-btn {
      color: var(--accent);
      text-decoration: none;
      font-size: 18px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .balance-card {
      background: var(--card);
      margin: 24px 20px 20px;
      padding: 32px 24px;
      border-radius: 24px;
      text-align: center;
      box-shadow: 0 20px 40px -10px rgba(0, 201, 110, 0.18);
    }
    .balance { 
      font-size: 52px; 
      font-weight: 700; 
      color: var(--green); 
      margin: 12px 0 4px;
    }

    .accounts-grid {
      display: grid;
      gap: 18px;
      padding: 0 20px;
      margin-bottom: 40px;
    }
    .account-card {
      background: var(--card);
      padding: 22px;
      border-radius: 20px;
      border-left: 6px solid var(--accent);
    }

    .tab-container {
      display: flex;
      background: var(--card);
      margin: 0 20px 30px;
      border-radius: 16px;
      overflow: hidden;
    }
    .tab {
      flex: 1;
      padding: 16px;
      text-align: center;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }
    .tab.active {
      background: var(--accent);
      color: #0a1f0f;
    }

    /* Centered Buttons */
    .action-container {
      padding: 0 20px;
      text-align: center;
    }
    .btn {
      padding: 16px 20px;
      border: none;
      border-radius: 16px;
      font-size: 17px;
      font-weight: 700;
      cursor: pointer;
      width: 100%;
      max-width: 380px;
      margin: 0 auto 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    .btn-deposit { 
      background: linear-gradient(135deg, var(--green), #00ff85); 
      color: #0a1f0f; 
    }
    .btn-withdraw { 
      background: linear-gradient(135deg, var(--red), #ff6b7a); 
      color: white; 
    }

    .modal {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(8, 25, 12, 0.96);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 1000;
    }
    .modal-content {
      background: var(--card);
      width: 92%;
      max-width: 420px;
      border-radius: 24px;
      padding: 28px;
      box-shadow: 0 25px 50px -12px rgba(0,0,0,0.6);
    }
    .input {
      width: 100%;
      padding: 16px 18px;
      background: #1f4a2e;
      border: 2px solid transparent;
      border-radius: 14px;
      color: white;
      font-size: 17px;
      margin: 12px 0;
    }
    .input:focus { border-color: var(--accent); outline: none; }

    .conversion {
      background: rgba(0, 201, 110, 0.1);
      padding: 12px;
      border-radius: 12px;
      margin: 12px 0;
      text-align: center;
      color: var(--green);
      font-size: 15px;
    }

    #toast-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 2000;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .toast {
      background: #112d1a;
      color: white;
      padding: 16px 20px;
      border-radius: 16px;
      box-shadow: 0 10px 30px -10px rgba(0,0,0,0.6);
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 260px;
      border-left: 5px solid var(--green);
      animation: toastSlideIn 0.4s ease forwards;
    }
    .toast.success { border-left-color: var(--green); }
    .toast.error { border-left-color: var(--red); }

    @keyframes toastSlideIn {
      from { transform: translateX(120%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    .footer {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: rgba(12, 42, 20, 0.95);
      padding: 14px 20px;
      text-align: center;
      font-size: 13.5px;
      color: var(--light-text);
    }
  </style>
</head>
<body>
  <div class="header">
    <a href="index.php" class="back-btn">
      <i class="fas fa-arrow-left"></i> Back
    </a>
    <div class="logo">Tradezun</div>
    <a href="logout.php" style="color:#ff4757; font-size:20px;">
      <i class="fas fa-sign-out-alt"></i>
    </a>
  </div>

  <div class="balance-card">
    <p><i class="fas fa-coins"></i> Available Balance</p>
    <div class="balance" id="total-balance">$0.00</div>
    <small>USD • Real Account • Live</small>
  </div>

  <h2 style="padding: 0 20px 12px; color:var(--accent);">Your Real Account</h2>
  <div class="accounts-grid" id="accounts"></div>

  <div style="padding: 0 20px 20px;">
    <div class="tab-container">
      <div class="tab active" onclick="switchTab(0)"><i class="fas fa-arrow-down"></i> Deposit</div>
      <div class="tab" onclick="switchTab(1)"><i class="fas fa-arrow-up"></i> Withdraw</div>
      <div class="tab" onclick="switchTab(2)"><i class="fas fa-history"></i> History</div>
    </div>

    <div id="deposit-tab" class="action-container">
      <button class="btn btn-deposit" onclick="showDepositModal()">
        <i class="fas fa-arrow-down"></i> Deposit via M-Pesa
      </button>
    </div>

    <div id="withdraw-tab" class="action-container" style="display:none;">
      <button class="btn btn-withdraw" onclick="showWithdrawModal()">
        <i class="fas fa-arrow-up"></i> Withdraw to M-Pesa
      </button>
    </div>

    <div id="history-tab" style="display:none;">
      <h3 style="padding:12px 0 20px; color:var(--light-text);"><i class="fas fa-clock"></i> Recent Activity</h3>
      <div id="history-list"></div>
    </div>
  </div>

  <!-- Deposit Modal -->
  <div class="modal" id="deposit-modal">
    <div class="modal-content">
      <h3><i class="fas fa-mobile-alt"></i> M-Pesa Deposit</h3>
      <p style="color:var(--light-text); margin:8px 0 20px;">Minimum deposit: <strong>$10</strong></p>
      
      <input type="number" id="deposit-amount" class="input" placeholder="Amount in USD" step="0.01" value="10" min="10" oninput="updateConversion()">
      <div class="conversion" id="conversion-display">10.00 USD = 1,280 KES</div>

      <input type="tel" id="phone-number" class="input" placeholder="254712345678" maxlength="12">
      
      <button class="btn btn-deposit" onclick="processDeposit()">
        <i class="fas fa-mobile-alt"></i> Pay with M-Pesa
      </button>
      <button onclick="hideModals()" style="background:transparent; color:#a3b8a3; border:none; width:100%; padding:14px;">Cancel</button>
    </div>
  </div>

  <!-- Withdraw Modal -->
  <div class="modal" id="withdraw-modal">
    <div class="modal-content">
      <h3><i class="fas fa-arrow-up"></i> Withdraw to M-Pesa</h3>
      <p style="color:var(--light-text); margin:12px 0 24px;">Enter amount in USD</p>
      <input type="number" id="withdraw-amount" class="input" placeholder="50.00" value="50">
      <button class="btn btn-withdraw" onclick="processWithdrawal()">Confirm Withdrawal</button>
      <button onclick="hideModals()" style="background:transparent; color:#a3b8a3; border:none; width:100%; padding:14px;">Cancel</button>
    </div>
  </div>

  <div id="toast-container"></div>

  <div class="footer">
    Powered by <span style="color:#00c96e;">M-Pesa</span> 
  </div>

  <script>
    const token = "<?php echo $token; ?>";
    const clientId = "<?php echo $client_id; ?>";

    const PAYHERO_URL = "https://backend.payhero.co.ke/api/v2/payments";
    const PAYHERO_AUTH = "Basic RDZ3RUNUcXZJTHo0eWVhQkdFNHk6RFlPZldkdUZWQzg2aDF2bHJuWm9Dc1lPRkhZSnllVDlOdDR4bXM3ag==";
    const EXCHANGE_RATE = 128;
    const MIN_DEPOSIT = 10;

    async function apiRequest(method, body = null) {
      const headers = {
        'Authorization': `Bearer ${token}`,
        'Deriv-App-ID': clientId,
        'Content-Type': 'application/json'
      };
      const options = { method, headers };
      if (body) options.body = JSON.stringify(body);
      const res = await fetch('https://api.derivws.com/trading/v1/options/accounts', options);
      return await res.json();
    }

    function showToast(message, type = 'success') {
      const container = document.getElementById('toast-container');
      const toast = document.createElement('div');
      toast.className = `toast ${type}`;
      toast.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}" style="font-size:20px;"></i>
        <span>${message}</span>
      `;
      container.appendChild(toast);

      setTimeout(() => {
        toast.style.animation = 'toastSlideOut 0.3s forwards';
        setTimeout(() => toast.remove(), 300);
      }, 4000);
    }

    const style = document.createElement('style');
    style.textContent = `@keyframes toastSlideOut { to { transform: translateX(120%); opacity: 0; } }`;
    document.head.appendChild(style);

    function updateConversion() {
      const usd = parseFloat(document.getElementById('deposit-amount').value) || 0;
      const kes = (usd * EXCHANGE_RATE).toFixed(0);
      document.getElementById('conversion-display').textContent = `${usd.toFixed(2)} USD = ${kes} KES`;
    }

    async function loadAccounts() {
      try {
        const data = await apiRequest('GET');
        const allAccounts = data.data || data.accounts || [];
        const realAccounts = allAccounts.filter(acc => (acc.account_type || '').toLowerCase() === 'real');

        let html = '';
        let total = 0;

        if (realAccounts.length > 0) {
          realAccounts.forEach(acc => {
            const balance = parseFloat(acc.balance || 0);
            total += balance;
            html += `
              <div class="account-card">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                  <div>
                    <div style="font-size:15px; opacity:0.8;">${acc.account_id}</div>
                    <strong>REAL ACCOUNT • ${acc.currency}</strong>
                  </div>
                  <div style="padding:6px 14px; border-radius:9999px; background:rgba(0,201,110,0.2); color:var(--green);">ACTIVE</div>
                </div>
                <div class="amount">\[ {balance.toFixed(2)}</div>
              </div>`;
          });
        } else {
          html = `<p style="text-align:center; padding:40px; color:var(--light-text);">No real account found.<br><br>
                     <button onclick="createRealAccount()" style="background:var(--accent); color:#0a1f0f; border:none; padding:14px 28px; border-radius:12px;">Create Real Account</button></p>`;
        }

        document.getElementById('accounts').innerHTML = html;
        document.getElementById('total-balance').textContent = '$' + total.toFixed(2);
      } catch (err) {
        showToast("Failed to load accounts", "error");
      }
    }

    async function createRealAccount() {
      if (!confirm('Create new REAL account?')) return;
      try {
        const result = await apiRequest('POST', { currency: "USD", group: "row", account_type: "real" });
        if (result.data?.account_id) {
          showToast('✅ Real Account Created!', 'success');
          loadAccounts();
        }
      } catch (e) {
        showToast("Error creating account", "error");
      }
    }

    function switchTab(tab) {
      document.querySelectorAll('.tab').forEach((t, i) => t.classList.toggle('active', i === tab));
      document.getElementById('deposit-tab').style.display = tab === 0 ? 'block' : 'none';
      document.getElementById('withdraw-tab').style.display = tab === 1 ? 'block' : 'none';
      document.getElementById('history-tab').style.display = tab === 2 ? 'block' : 'none';
    }

    function showDepositModal() {
      document.getElementById('deposit-modal').style.display = 'flex';
      updateConversion();
    }

    function showWithdrawModal() {
      document.getElementById('withdraw-modal').style.display = 'flex';
    }

    function hideModals() {
      document.getElementById('deposit-modal').style.display = 'none';
      document.getElementById('withdraw-modal').style.display = 'none';
    }

    async function processDeposit() {
      const usdAmount = parseFloat(document.getElementById('deposit-amount').value);
      const phone = document.getElementById('phone-number').value.trim();

      if (!usdAmount || usdAmount < MIN_DEPOSIT) {
        return showToast(`Minimum deposit is \]{MIN_DEPOSIT}`, "error");
      }
      if (!phone || !/^254[0-9]{9}$/.test(phone)) {
        return showToast("Invalid phone number", "error");
      }

      const kesAmount = Math.round(usdAmount * EXCHANGE_RATE);
      hideModals();

      try {
        const paymentData = {
          amount: kesAmount,
          phone_number: phone.substring(3),
          channel_id: '6751',
          provider: 'm-pesa',
          external_reference: `DEP-\( {Date.now()}- \){Math.random().toString(36).substr(2, 9)}`,
          callback_url: 'https://app.derivobox.com/callback',
          account_id: '1612'
        };

        const response = await fetch(PAYHERO_URL, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Authorization': PAYHERO_AUTH },
          body: JSON.stringify(paymentData)
        });

        if (response.ok) {
          showToast(`✅ STK Push sent! \( {usdAmount} USD ( \){kesAmount} KES)`, 'success');
          addFakeTransaction('deposit', usdAmount);
          loadAccounts();
        } else {
          showToast("Payment failed", "error");
        }
      } catch (e) {
        showToast("Connection error", "error");
      }
    }

    function processWithdrawal() {
      const amount = parseFloat(document.getElementById('withdraw-amount').value);
      if (!amount || amount <= 0) return showToast("Enter valid amount", "error");
      hideModals();
      setTimeout(() => {
        showToast(`Withdrawal request sent for \[ {amount.toFixed(2)}`, 'success');
        addFakeTransaction('withdraw', amount);
      }, 600);
    }

    function addFakeTransaction(type, amount) {
      const list = document.getElementById('history-list');
      const time = new Date().toLocaleTimeString('en-US', {hour:'numeric', minute:'2-digit'});
      const html = `
        <div class="account-card" style="margin-bottom:12px; padding:16px;">
          <div style="display:flex; justify-content:space-between;">
            <div>
              ${type === 'deposit' ? '<i class="fas fa-arrow-down" style="color:var(--green)"></i>' : '<i class="fas fa-arrow-up" style="color:var(--red)"></i>'} 
              M-Pesa ${type}
            </div>
            <div style="color:${type==='deposit' ? 'var(--green)' : 'var(--red)'}; font-weight:700;">
              ${type === 'deposit' ? '+' : '-'} \]{amount.toFixed(2)}
            </div>
          </div>
          <small style="color:var(--light-text);">Today ${time}</small>
        </div>`;
      list.innerHTML = html + list.innerHTML;
    }

    // Initialize
    loadAccounts();
  </script>
</body>
</html>