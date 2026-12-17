<!DOCTYPE html>
<html lang="en">
<head>
    <!-- header.php -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

<!-- Global Title, Description & Favicon (Sare pages par yahi rahega) -->
<title>Gw esports | Play •And• Win</title>
<meta name="description" content="Gw esports - Play, Connect and Win Free Fire Tournaments">
<link rel="icon" href="icon.png" type="image/png">

<!-- Google Fonts & FontAwesome -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* GLOBAL CSS: Website ka size yahan se manage hoga */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
        -webkit-tap-highlight-color: transparent;
    }

    body {
        background-color: #e2e8f0; 
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        min-height: 100dvh; 
    }

    /* Yahan se puri website ki chaudai (width) set ho rahi hai */
    .mobile-container {
        width: 100%;
        max-width: 414px; /* Mobile size width */
        background-color: #ffffff;
        height: 100vh;
        height: 100dvh;
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        overflow-x: hidden;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }
</style>    <style>
        :root {
            --primary-blue: #1a6bf0; 
            --dark-blue: #0b45b3;
            --bg-color: #f4f6f9;
            --white: #ffffff;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        /* --- Premium Top Header --- */
        .app-top-header {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
            padding: 25px 20px 70px 20px;
            color: var(--white);
            position: relative;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(26,107,240,0.2);
        }

        .back-btn { position: absolute; left: 20px; color: var(--white); font-size: 20px; text-decoration: none; padding: 5px; }
        .history-btn { position: absolute; right: 20px; color: var(--white); font-size: 20px; text-decoration: none; padding: 5px; }
        .app-top-header h2 { font-size: 18px; font-weight: 700; letter-spacing: 0.5px; }

        /* --- Content Area --- */
        .content-area { padding: 0 20px 30px; background: var(--bg-color); display: flex; flex-direction: column; flex: 1; }

        /* --- Floating Balance Card --- */
        .floating-balance {
            background: var(--white); border-radius: 16px; padding: 20px 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 8px 25px rgba(0,0,0,0.08); margin-top: -45px; margin-bottom: 25px; position: relative; z-index: 10;
        }
        .bal-left span { font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; }
        .bal-left h1 { font-size: 26px; font-weight: 800; color: var(--text-dark); margin-top: 2px; }
        .bal-right i { font-size: 35px; color: rgba(26, 107, 240, 0.15); }

        /* Method Tabs */
        .w-payment-methods { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
        .w-method-card { background-color: var(--white); border-radius: 12px; padding: 12px 10px; display: flex; align-items: center; cursor: pointer; border: 1.5px solid #e2e8f0; transition: 0.2s; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
        .w-method-card.active { border-color: var(--primary-blue); background-color: rgba(26, 107, 240, 0.05); }
        .w-icon-box { width: 35px; height: 35px; border-radius: 10px; display: flex; justify-content: center; align-items: center; margin-right: 10px; font-size: 16px; }
        .w-icon-bank { background: rgba(16, 185, 129, 0.15); color: var(--success); }
        .w-icon-upi { background: rgba(138, 43, 226, 0.15); color: #8a2be2; font-weight: bold; }
        .w-method-details h4 { font-size: 13px; font-weight: 700; margin: 0; color: var(--text-dark); }
        .w-method-details p { font-size: 11px; color: var(--text-muted); margin: 2px 0 0 0; }

        /* Account Select Box */
        .w-bank-select-box { display: flex; justify-content: space-between; align-items: center; background: var(--white); border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .w-bank-info h4 { font-size: 14px; font-weight: 700; margin: 0; color: var(--text-dark); }
        .w-bank-info p { font-size: 12px; color: var(--text-muted); margin: 4px 0 0 0; font-weight: 500;}
        .w-add-account-btn { display: block; text-align: center; background-color: rgba(26, 107, 240, 0.1); color: var(--primary-blue); border: 1.5px dashed var(--primary-blue); padding: 14px; border-radius: 12px; text-decoration: none; font-weight: 600; margin-bottom: 20px; font-size: 14px; transition: 0.2s; }
        .w-add-account-btn:active { transform: scale(0.98); }

        /* Input Area */
        .add-money-card { background: var(--white); border-radius: 16px; padding: 25px 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 20px; }
        .input-label { font-size: 13px; font-weight: 600; color: var(--text-muted); text-align: center; display: block; margin-bottom: 10px; text-transform: uppercase; }
        .amount-input-wrapper { display: flex; justify-content: center; align-items: center; margin-bottom: 25px; }
        .currency-symbol { font-size: 35px; font-weight: 700; color: var(--text-dark); margin-right: 5px; }
        .amount-input { border: none; outline: none; font-size: 45px; font-weight: 800; color: var(--text-dark); width: 160px; background: transparent; text-align: left; }
        .amount-input::placeholder { color: #cbd5e1; }

        /* Quick Chips */
        .quick-chips { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px; }
        .chip { padding: 12px 0; text-align: center; background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 14px; font-weight: 600; color: var(--text-dark); cursor: pointer; transition: all 0.2s; }
        .chip:active { transform: scale(0.95); }
        .chip.active-chip { background: rgba(26, 107, 240, 0.1); border-color: var(--primary-blue); color: var(--primary-blue); }

        .btn-proceed { background: var(--primary-blue); color: var(--white); border: none; width: 100%; padding: 16px; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; box-shadow: 0 6px 15px rgba(26,107,240,0.25); transition: transform 0.2s; }
        .btn-proceed:active { transform: scale(0.98); }
        .btn-proceed:disabled { opacity: 0.7; cursor: not-allowed; }

        /* Alerts & Modals */
        .w-error-alert { background: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 12px; border-radius: 10px; font-size: 13px; font-weight: 600; text-align: center; margin-bottom: 16px; display: none; justify-content: center; align-items: center; gap: 8px;}
        
        .success-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 2000; display: flex; justify-content: center; align-items: center; backdrop-filter: blur(5px); opacity: 0; visibility: hidden; transition: 0.3s; }
        .success-overlay.show { opacity: 1; visibility: visible; }
        .success-box { background: var(--white); border-radius: 20px; padding: 30px 20px; text-align: center; width: 85%; max-width: 320px; transform: scale(0.8); transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .success-overlay.show .success-box { transform: scale(1); }
        .success-icon { width: 60px; height: 60px; background: rgba(16, 185, 129, 0.15); color: var(--success); border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 30px; margin: 0 auto 15px auto; animation: popIn 0.5s ease; }
        .success-box h3 { color: var(--text-dark); font-size: 18px; margin: 0 0 10px 0; font-weight: 700; }
        .success-box p { color: var(--text-muted); font-size: 13px; margin: 0; }
        @keyframes popIn { 0% { transform: scale(0); } 80% { transform: scale(1.1); } 100% { transform: scale(1); } }

        /* Notes */
        .w-support-note { background-color: rgba(245, 158, 11, 0.1); border: 1px dashed rgba(245, 158, 11, 0.4); border-radius: 12px; padding: 15px; display: flex; align-items: flex-start; gap: 10px; margin-bottom: 20px;}
        .w-support-note i { color: var(--warning); margin-top: 2px; font-size: 16px; }
        .w-support-note p { font-size: 11px; color: #92400e; line-height: 1.5; margin: 0; }
    </style>
</head>
<body>
<div class="mobile-container">
    
    <!-- Header -->
    <div class="app-top-header">
        <a href="ran.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
        <h2>Withdraw Money</h2>
        <a href="withdrawal_history.php" class="history-btn"><i class="fa-solid fa-clock-rotate-left"></i></a>
    </div>

    <div class="content-area">

        <!-- Error Box -->
        <div class="w-error-alert" id="errorBox">
            <i class="fa-solid fa-circle-exclamation"></i> <span id="errorMsg"></span>
        </div>

        <!-- Floating Balance Card -->
        <div class="floating-balance">
            <div class="bal-left">
                <span>Withdrawal Balance</span>
                <h1 id="liveBalance">₹0.00</h1>
            </div>
            <div class="bal-right">
                <i class="fa-solid fa-building-columns"></i>
            </div>
        </div>

        <!-- Payment Method Tabs -->
        <div class="w-payment-methods">
            <div class="w-method-card active" onclick="wSelectMethod('bank')">
                <div class="w-icon-box w-icon-bank"><i class="fa-solid fa-building-columns"></i></div>
                <div class="w-method-details"><h4>Bank Account</h4><p>Direct Transfer</p></div>
            </div>
            <div class="w-method-card" onclick="wSelectMethod('upi')">
                <div class="w-icon-box w-icon-upi">UPI</div>
                <div class="w-method-details"><h4>UPI ID</h4><p>Instant Transfer</p></div>
            </div>
        </div>

        <!-- Withdraw Form -->
        <form id="withdrawForm" action="javascript:void(0);" onsubmit="return submitWithdraw(event)">
            
            <input type="hidden" name="ajax_withdraw" value="1">
            <input type="hidden" name="destination_id" id="wDestinationId" value="">

            <!-- BANK SECTION -->
            <div id="bankSection">
                                    <a href="add_bank.php" class="w-add-account-btn"><i class="fa-solid fa-plus"></i> Add Bank Account</a>
                            </div>

            <!-- UPI SECTION -->
            <div id="upiSection" style="display: none;">
                                    <a href="add_upi.php" class="w-add-account-btn"><i class="fa-solid fa-plus"></i> Add UPI ID</a>
                            </div>

            <!-- UPI INPUT (live withdrawal) -->
            <div style="margin-top: 14px;">
                <span class="input-label">UPI ID (Paisa isi par aayega)</span>
                <div class="amount-input-wrapper" style="margin-top: 8px;">
                    <span class="currency-symbol"><i class="fa-solid fa-at"></i></span>
                    <input type="text" id="wUpiInput" class="amount-input" placeholder="name@okaxis" style="text-align:left;">
                </div>
            </div>

            <!-- Amount Card -->
            <div class="add-money-card">
                <span class="input-label">Enter Amount</span>
                
                <div class="amount-input-wrapper">
                    <span class="currency-symbol">₹</span>
                    <input type="number" name="amount" id="wCustomAmountInput" class="amount-input" placeholder="0" required min="50" oninput="wClearAmountSelection()" value="50">
                </div>

                <div class="quick-chips">
                    <div class="chip active-chip" onclick="wSelectAmount(this, 50)">₹50</div>
                    <div class="chip" onclick="wSelectAmount(this, 500)">₹500</div>
                    <div class="chip" onclick="wSelectAmount(this, 1000)">₹1000</div>
                    <div class="chip" onclick="wSelectAmount(this, 2000)">₹2000</div>
                    <div class="chip" onclick="wSelectAmount(this, 5000)">₹5000</div>
                    <div class="chip" onclick="wSelectAmount(this, 10000)">₹10K</div>
                </div>

                <button type="submit" class="btn-proceed" id="submitBtn">Withdraw Now</button>
            </div>
        </form>

        <!-- Warning Box -->
        <div class="w-support-note">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <p><strong>Note:</strong> Withdrawals usually take 2-4 hours to process. If you face any issues, please contact our Customer Support.</p>
        </div>

    </div>
</div>

<!-- SUCCESS MODAL -->
<div class="success-overlay" id="successModal">
    <div class="success-box">
        <div class="success-icon"><i class="fa-solid fa-check"></i></div>
        <h3>Withdrawal Successful!</h3>
        <p>Your request has been submitted to admin.</p>
    </div>
</div>

<script>
    // Data check for JS
    const upisAvailable = false;
    const upiDefaultId = "";
    const banksAvailable = false;
    const bankDefaultId = "";

    function wSelectMethod(method) {
        let cards = document.querySelectorAll('.w-method-card');
        cards[0].classList.remove('active');
        cards[1].classList.remove('active');

        if(method === 'bank') {
            cards[0].classList.add('active');
            document.getElementById('bankSection').style.display = 'block';
            document.getElementById('upiSection').style.display = 'none';
            if(banksAvailable) document.getElementById('wDestinationId').value = bankDefaultId;
            else document.getElementById('wDestinationId').value = ""; 
        } else {
            cards[1].classList.add('active');
            document.getElementById('bankSection').style.display = 'none';
            document.getElementById('upiSection').style.display = 'block';
            if(upisAvailable) document.getElementById('wDestinationId').value = upiDefaultId;
            else document.getElementById('wDestinationId').value = "";
        }
    }

    function wSelectAmount(element, value) {
        let buttons = document.querySelectorAll('.chip');
        buttons.forEach(btn => btn.classList.remove('active-chip'));
        element.classList.add('active-chip');
        document.getElementById('wCustomAmountInput').value = value;
    }

    function wClearAmountSelection() {
        let buttons = document.querySelectorAll('.chip');
        buttons.forEach(btn => btn.classList.remove('active-chip'));
    }

    // AJAX Form Submit — REAL Firebase withdrawal request
    function submitWithdraw(e) {
        e.preventDefault(); 
        
        let form = e.target;
        let errorBox = document.getElementById('errorBox');
        let errorMsg = document.getElementById('errorMsg');
        let submitBtn = document.getElementById('submitBtn');
        
        errorBox.style.display = 'none'; 

        const originalText = submitBtn.innerText;
        submitBtn.innerText = "Processing...";
        submitBtn.disabled = true;

        (async function () {
            try {
                const u = GW.user();
                if (!u) { window.top.location.href = 'login.php'; return; }

                const amount = Math.round(Number(document.getElementById('wCustomAmountInput').value) || 0);
                let upi = (document.getElementById('wUpiInput') ? document.getElementById('wUpiInput').value : '').trim();
                if (!upi) upi = u.upiId || '';

                if (!(amount >= 100)) throw new Error('Minimum withdrawal ₹100 hai.');
                if (amount > 500) throw new Error('Maximum withdrawal ₹500 hai.');
                if (!/^[\w.\-]{2,}@[a-zA-Z]{2,}$/.test(upi)) throw new Error('Valid UPI ID daalo (jaise name@okaxis).');

                const profile = await GW.fetchProfile(u.uid);
                const total = GW.totalBalance(profile || u);
                if (amount > total) throw new Error('Wallet balance sirf ₹' + total + ' hai.');

                const id = 'pay_' + Date.now();
                const rec = { reqId: id, uid: u.uid, username: u.gameName || 'Player', email: u.email || '', amount: amount, upi: upi, upiId: upi, status: 'pending', createdAt: new Date().toISOString() };
                await GW.dbSet('payouts/' + id, rec);
                await GW.dbSet('withdrawalRequests/' + u.uid + '/' + id, rec);
                await GW.dbSet('users/' + u.uid + '/upiId', upi);
                GW.update({ upiId: upi });

                document.getElementById('successModal').classList.add('show');
                setTimeout(() => {
                    document.getElementById('successModal').classList.remove('show');
                    window.top.location.href = 'withdrawal_history.php';
                }, 2000);
            } catch (err) {
                submitBtn.innerText = originalText;
                submitBtn.disabled = false;
                errorMsg.innerText = err.message || 'Network error. Please try again.';
                errorBox.style.display = 'flex';
            }
        })();

        return false;
    }
</script>

<!-- Session + UPI prefill -->
<script src="gw-auth.js"></script>
<script>
    (function () {
        const u = GW.requireLogin();
        if (!u) return;
        GW.refreshBalance().then(function () {
            const me = GW.user();
            if (me && me.upiId) {
                const inp = document.getElementById('wUpiInput');
                if (inp) inp.value = me.upiId;
            }
        });
    })();
</script>
</body>
</html>