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
        }

        /* --- Premium Top Header --- */
        .app-top-header {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
            padding: 25px 20px 70px 20px; /* Niche zyada jagah taki card float kar sake */
            color: var(--white);
            position: relative;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(26,107,240,0.2);
        }

        .back-btn {
            position: absolute;
            left: 20px;
            color: var(--white);
            font-size: 20px;
            text-decoration: none;
            padding: 5px;
        }

        .app-top-header h2 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        /* --- Content Area --- */
        .content-area {
            padding: 0 20px 30px;
            background: var(--bg-color);
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        /* --- Floating Balance Card --- */
        .floating-balance {
            background: var(--white);
            border-radius: 16px;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            margin-top: -45px; /* Magic! Isse ye header ke upar tairta hua dikhega */
            margin-bottom: 25px;
            position: relative;
            z-index: 10;
        }

        .bal-left span {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
        }

        .bal-left h1 {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-dark);
            margin-top: 2px;
        }

        .bal-right i {
            font-size: 35px;
            color: rgba(26, 107, 240, 0.15);
        }

        /* --- Amount Input Card --- */
        .add-money-card {
            background: var(--white);
            border-radius: 16px;
            padding: 25px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            margin-bottom: 25px;
        }

        .input-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            text-align: center;
            display: block;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .amount-input-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 25px;
        }

        .currency-symbol {
            font-size: 35px;
            font-weight: 700;
            color: var(--text-dark);
            margin-right: 5px;
        }

        .amount-input {
            border: none;
            outline: none;
            font-size: 45px;
            font-weight: 800;
            color: var(--text-dark);
            width: 160px;
            background: transparent;
            text-align: left;
        }
        
        .amount-input::placeholder { color: #cbd5e1; }

        /* Quick Chips */
        .quick-chips {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 25px;
        }

        .chip {
            flex: 1;
            padding: 10px 0;
            text-align: center;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.2s;
        }

        .chip:active { transform: scale(0.95); }
        .chip.active-chip {
            background: rgba(26, 107, 240, 0.1);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        .btn-proceed {
            background: var(--primary-blue);
            color: var(--white);
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(26,107,240,0.25);
            transition: transform 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .btn-proceed:active { transform: scale(0.98); box-shadow: 0 3px 8px rgba(26,107,240,0.2); }

        /* --- Fill the Empty Space Visually --- */
        
        /* 1. Payment Methods Banner */
        .payment-methods {
            background: var(--white);
            border-radius: 14px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
            border: 1px solid #f1f5f9;
        }

        .payment-methods p {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .methods-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .method-badge {
            font-size: 10px;
            font-weight: 700;
            background: #f8fafc;
            color: var(--text-dark);
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* 2. Instructions Box */
        .guidelines-box {
            background: rgba(245, 158, 11, 0.1);
            border: 1px dashed rgba(245, 158, 11, 0.4);
            border-radius: 14px;
            padding: 15px;
        }

        .guidelines-box h4 {
            font-size: 12px;
            color: #d97706;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .guidelines-box ul {
            padding-left: 20px;
            margin: 0;
        }

        .guidelines-box li {
            font-size: 11px;
            color: #92400e;
            margin-bottom: 5px;
            line-height: 1.5;
        }

        /* Messages */
        .msg-box { padding: 12px; border-radius: 10px; font-size: 12px; text-align: center; margin-bottom: 20px; font-weight: 600; }
        .error-msg { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }

    </style>
</head>
<body>
    <div class="mobile-container">
        
        <!-- Premium Gradient Header -->
        <div class="app-top-header">
            <a href="ran.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
            <h2>Add Money</h2>
        </div>

        <div class="content-area">
            
            <!-- Floating Balance Card -->
            <div class="floating-balance">
                <div class="bal-left">
                    <span>Available Balance</span>
                    <h1>₹0.00</h1>
                </div>
                <div class="bal-right">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>

            <!-- Alerts -->
            
            <!-- Add Money Input Card -->
            <div class="add-money-card">
                <span class="input-label">Enter Amount to Add</span>
                
                <form id="depositForm">
                    <div class="amount-input-wrapper">
                        <span class="currency-symbol">₹</span>
                        <input type="number" name="amount" id="amount-input" class="amount-input" placeholder="0" min="50" required>
                    </div>

                    <!-- Quick Amount Chips -->
                    <div class="quick-chips">
                        <div class="chip" onclick="setAmount(50, this)">+₹50</div>
                        <div class="chip" onclick="setAmount(100, this)">+₹100</div>
                        <div class="chip" onclick="setAmount(200, this)">+₹200</div>
                        <div class="chip" onclick="setAmount(500, this)">+₹500</div>
                    </div>
                </form>
            </div>

            <!-- UPI Pay Card -->
            <div class="add-money-card" style="margin-top:16px;">
                <span class="input-label">Step 1 — QR Scan Karo Ya UPI ID Par Bhejo</span>

                <!-- QR Picker -->
                <div style="display:flex; gap:8px; margin-top:10px;">
                    <button type="button" id="qrPick1" class="chip active-chip" style="margin:0; flex:1;">QR 1</button>
                    <button type="button" id="qrPick2" class="chip" style="margin:0; flex:1;">QR 2</button>
                </div>

                <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:14px; display:flex; justify-content:center; margin-top:10px;">
                    <img id="qrImg" src="phonepay1.png" alt="Payment QR" style="width:190px; height:190px; object-fit:contain;" onerror="this.style.display='none'; document.getElementById('qrFallback').style.display='flex';">
                    <div id="qrFallback" style="display:none; width:190px; height:190px; flex-direction:column; align-items:center; justify-content:center; text-align:center; font-size:12px; color:var(--text-muted); gap:6px;">
                        <i class="fa-solid fa-qrcode" style="font-size:30px;"></i>
                        QR image nahi mili — UPI ID par pay karo
                    </div>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:12px 15px; margin-top:10px;">
                    <div style="min-width:0;">
                        <div style="font-size:10px; text-transform:uppercase; letter-spacing:1px; color:var(--text-muted);">Admin UPI ID</div>
                        <strong id="upiIdText" style="font-size:15px; color:var(--text-dark); word-break:break-all;">Loading...</strong>
                    </div>
                    <button type="button" id="copyUpi" class="chip" style="margin:0;">Copy</button>
                </div>
                <span class="helper-text" style="display:block; margin-top:8px; font-size:12px; color:var(--text-muted);">PhonePe / GPay / Paytm se exact amount bhejo.</span>
            </div>

            <!-- UTR Card -->
            <div class="add-money-card" style="margin-top:16px;">
                <span class="input-label">Step 2 — Payment Details Bharo</span>
                <div class="amount-input-wrapper" style="margin-top:10px;">
                    <span class="currency-symbol"><i class="fa-solid fa-receipt"></i></span>
                    <input type="text" id="txn-input" class="amount-input" placeholder="UTR / Transaction ID" required>
                </div>
                <div class="amount-input-wrapper" style="margin-top:10px;">
                    <span class="currency-symbol"><i class="fa-solid fa-image"></i></span>
                    <input type="file" id="shot-input" accept="image/*" style="font-size:13px; padding:10px 0; background:transparent;">
                </div>
                <span class="helper-text" style="display:block; margin-top:8px; font-size:12px; color:var(--text-muted);">Payment screenshot attach karna zaroori hai.</span>
                <button type="button" id="depositBtn" class="btn-proceed" style="margin-top:14px; width:100%;">
                    Submit Deposit Request <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>

            <p id="depositMsg" style="font-size:13px; font-weight:600; margin-top:12px; text-align:center; display:none;"></p>
            </div>

            <!-- Payment Methods Banner -->
            <div class="payment-methods">
                <p>100% Safe & Secure Payments</p>
                <div class="methods-icons">
                    <div class="method-badge"><i class="fa-solid fa-qrcode" style="color:#1a6bf0;"></i> UPI</div>
                    <div class="method-badge"><i class="fa-solid fa-building-columns" style="color:#10b981;"></i> Bank</div>
                    <div class="method-badge"><i class="fa-solid fa-credit-card" style="color:#f59e0b;"></i> Cards</div>
                </div>
            </div>

            <!-- Important Guidelines -->
            <div class="guidelines-box">
                <h4><i class="fa-solid fa-circle-info"></i> Important Guidelines</h4>
                <ul>
                    <li>Minimum deposit amount is <b>₹50</b>.</li>
                    <li>QR scan karo ya UPI ID par exact amount bhejo, phir UTR + screenshot ke saath submit karo.</li>
                    <li>Do not refresh or press the back button while the payment is processing.</li>
                    <li>If the amount is deducted but not added to the wallet, please contact support with the screenshot.</li>
                </ul>
            </div>

        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function setAmount(val, element) {
            // Set value in the input box
            const inputField = document.getElementById('amount-input');
            inputField.value = val;
            
            // Remove active class from all chips
            let chips = document.querySelectorAll('.chip');
            chips.forEach(chip => chip.classList.remove('active-chip'));
            
            // Add active class to clicked chip
            element.classList.add('active-chip');
        }

        // Typing par active chip hata do
        document.getElementById('amount-input').addEventListener('input', function() {
            let chips = document.querySelectorAll('.chip');
            chips.forEach(chip => chip.classList.remove('active-chip'));
        });
    </script>

    <!-- Session + real deposit flow -->
    <script src="gw-auth.js"></script>
    <script>
        (function () {
            const u = GW.requireLogin();
            if (!u) return;
            GW.paintBalance(GW.totalBalance(u));
            GW.refreshBalance();

            let shotData = '';
            let gwSettings = {};
            let qrPick = '1';

            function refreshUpi() {
                const pk = qrPick;
                const upi = (pk === '2' ? (gwSettings.upiId2 || gwSettings.upiId) : (gwSettings.upiId || gwSettings.upiId2)) || '';
                document.getElementById('upiIdText').innerText = upi || 'UPI ID set nahi hai — QR scan karo';
                document.getElementById('copyUpi').style.display = upi ? '' : 'none';
            }

            GW.dbGet('settings').then(function (s) {
                gwSettings = s || {};
                if (Number(gwSettings.qrToggle) === 0) {
                    document.getElementById('qrImg').style.display = 'none';
                }
                refreshUpi();
            });

            document.getElementById('qrPick1').addEventListener('click', function () {
                qrPick = '1';
                this.classList.add('active-chip');
                document.getElementById('qrPick2').classList.remove('active-chip');
                const img = document.getElementById('qrImg');
                img.style.display = ''; document.getElementById('qrFallback').style.display = 'none';
                img.src = 'phonepay1.png';
                refreshUpi();
            });

            document.getElementById('qrPick2').addEventListener('click', function () {
                qrPick = '2';
                this.classList.add('active-chip');
                document.getElementById('qrPick1').classList.remove('active-chip');
                const img = document.getElementById('qrImg');
                img.style.display = ''; document.getElementById('qrFallback').style.display = 'none';
                img.src = 'phonepay2.png';
                refreshUpi();
            });

            document.getElementById('copyUpi').addEventListener('click', function () {
                const upi = document.getElementById('upiIdText').innerText;
                if (navigator.clipboard) navigator.clipboard.writeText(upi);
                this.innerText = 'Copied!';
                const b = this; setTimeout(function(){ b.innerText = 'Copy'; }, 1500);
            });

            document.getElementById('shot-input').addEventListener('change', function () {
                const f = this.files && this.files[0];
                if (!f) { shotData = ''; return; }
                const reader = new FileReader();
                reader.onload = function (e) {
                    shotData = e.target.result;
                    if (shotData.length > 900000) {
                        shotData = '';
                        document.getElementById('shot-input').value = '';
                        alert('Screenshot bahut bada hai — chhota screenshot do.');
                    }
                };
                reader.readAsDataURL(f);
            });

            document.getElementById('depositBtn').addEventListener('click', async function () {
                const msg = document.getElementById('depositMsg');
                const btn = this;
                msg.style.display = 'none';

                const amount = Math.round(Number(document.getElementById('amount-input').value) || 0);
                const txnId = document.getElementById('txn-input').value.trim();

                if (!(amount >= 50)) { msg.style.display='block'; msg.style.color='#dc2626'; msg.innerText='Minimum deposit ₹50 hai.'; return; }
                if (txnId.length < 6) { msg.style.display='block'; msg.style.color='#dc2626'; msg.innerText='Valid UTR / Transaction ID daalo.'; return; }
                if (!/^data:image\//.test(shotData)) { msg.style.display='block'; msg.style.color='#dc2626'; msg.innerText='Payment screenshot attach karo.'; return; }

                btn.disabled = true;
                btn.innerHTML = 'Submitting <i class="fa-solid fa-spinner fa-spin"></i>';

                try {
                    const me = GW.user();
                    const all = (await GW.dbGet('deposits')) || {};
                    let dupUtr = false, pending = 0;
                    Object.values(all).forEach(function (x) {
                        if (x && String(x.txnId || '').trim() === txnId) dupUtr = true;
                        if (x && x.uid === me.uid && String(x.status || 'pending') === 'pending') pending++;
                    });
                    if (dupUtr) throw new Error('Ye UTR pehle use ho chuka hai.');
                    if (pending >= 3) throw new Error('Tumhare 3 requests already pending hain. Wait karo.');

                    const id = 'dep_' + Date.now();
                    const rec = { uid: me.uid, username: me.gameName || 'Player', email: me.email || '', amount: amount, coins: amount, txnId: txnId, screenshot: shotData, status: 'pending', createdAt: new Date().toISOString(), bonus: 0 };
                    await GW.dbSet('deposits/' + id, rec);
                    await GW.dbSet('depositHistory/' + me.uid + '/' + id, rec);

                    msg.style.display = 'block';
                    msg.style.color = '#16a34a';
                    msg.innerText = 'Request bhej di gayi! Admin approve karega, balance uske baad add hoga.';
                    btn.innerHTML = 'Request Sent ✓';
                    document.getElementById('txn-input').value = '';
                    document.getElementById('shot-input').value = '';
                    shotData = '';
                } catch (err) {
                    msg.style.display = 'block';
                    msg.style.color = '#dc2626';
                    msg.innerText = err.message || 'Kuch galat ho gaya.';
                    btn.disabled = false;
                    btn.innerHTML = 'Submit Deposit Request <i class="fa-solid fa-paper-plane"></i>';
                }
            });
        })();
    </script>
</body>
</html>