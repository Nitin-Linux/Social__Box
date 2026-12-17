<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gw Esports - Account</title>
    
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Professional Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- Base & Variables --- */
        :root {
            --primary-blue: #1a6bf0; 
            --dark-blue: #0b45b3;
            --bg-color: #f4f6f9;
            --white: #ffffff;
            --text-dark: #111827;
            --text-muted: #6b7280;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --border-radius: 16px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-dark);
            padding-bottom: 40px; /* Extra padding for bottom nav */
        }

        /* --- Top Header (Profile Focus) --- */
        .profile-header {
            background: linear-gradient(180deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
            color: var(--white);
            padding: 35px 20px 50px 20px;
            border-bottom-left-radius: 35px;
            border-bottom-right-radius: 35px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: 0 4px 20px rgba(26, 107, 240, 0.15);
        }

        .avatar-container {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.9);
            background-color: var(--white);
            overflow: hidden;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .avatar-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-header h2 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .profile-header p {
            font-size: 13px;
            opacity: 0.9;
            margin-top: 2px;
        }

        .uid-badge {
            background: rgba(255,255,255,0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.3);
        }

        /* --- Main Content Area --- */
        .main-content {
            padding: 0 20px;
            margin-top: -30px; /* Pulls content up over the header curve */
        }

        /* Wallet Card */
        .wallet-card {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            border: 1px solid #f1f5f9;
        }

        .wallet-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .wallet-info h3 {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .wallet-info h1 {
            font-size: 28px;
            color: var(--primary-blue);
            font-weight: 800;
        }

        .wallet-actions {
            display: flex;
            gap: 10px;
        }

        .btn-wallet {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            text-decoration: none;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            transition: transform 0.2s;
        }

        .btn-wallet:active { transform: scale(0.95); }

        .btn-deposit {
            background: var(--primary-blue);
            color: var(--white);
            box-shadow: 0 4px 10px rgba(26,107,240,0.2);
        }

        .btn-withdraw {
            background: #f8fafc;
            color: var(--text-dark);
            border: 1.5px solid #cbd5e1;
        }

        /* --- Menu List (Ek-ek karke vertically) --- */
        .menu-list {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            margin-bottom: 25px;
            overflow: hidden; 
            border: 1px solid #f1f5f9;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            text-decoration: none;
            color: var(--text-dark);
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.2s, transform 0.15s ease;
        }
        .menu-item:active { transform: scale(0.98); background: #f8fafc; }
        .menu-item:hover { background: #f8fafc; }
        .menu-item .menu-arrow { transition: transform 0.2s ease; }
        .menu-item:hover .menu-arrow { transform: translateX(4px); }

        .menu-item:last-child {
            border-bottom: none;
        }

        .menu-item:active { background: #f8fafc; }

        .menu-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            margin-right: 15px;
        }

        /* Colorful Menu Icons for Premium Look */
        .icon-deposit { color: var(--success); background: rgba(16, 185, 129, 0.1); }
        .icon-withdraw { color: var(--warning); background: rgba(245, 158, 11, 0.1); }

        .menu-text {
            flex: 1;
            font-size: 14.5px;
            font-weight: 600;
        }

        .menu-arrow {
            color: #cbd5e1;
            font-size: 14px;
        }

        /* --- Bottom 3 Buttons (Gol, Lambe aur Side-by-Side) --- */
        .bottom-actions-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .action-pill {
            flex: 1;
            background: var(--white);
            border-radius: 25px; /* Extremely rounded (gol) */
            padding: 18px 5px; /* Lamba (tall) design */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            border: 1px solid #f1f5f9;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .action-pill:active {
            transform: scale(0.94);
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        }

        .action-pill i {
            font-size: 22px;
            color: var(--text-muted);
            margin-bottom: 8px;
            transition: color 0.3s;
        }

        .action-pill span {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-dark);
            text-align: center;
        }

        /* Hover/Active Colors for pills */
        .pill-pass:active i { color: #f59e0b; }
        .pill-set:active i { color: var(--primary-blue); }
        .pill-sup:active i { color: #10b981; }

        /* Logout Button */
        .logout-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 15px;
            background-color: #fee2e2;
            color: #dc2626;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 15px;
            border: 1px dashed #fca5a5;
            transition: transform 0.2s;
        }

        .logout-btn:active { transform: scale(0.97); background-color: #fca5a5; color: #991b1b; }

    </style>
</head>
<body>

    <!-- Top Profile Header -->
    <header class="profile-header">
        <div class="avatar-container">
            <img src="icon.png" alt="Profile" onerror="this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png'">
        </div>
        <!-- Database se real username aur email ayega -->
        <h2 data-gw-name>Player</h2>
        <p data-gw-email></p>
        <div class="uid-badge" data-gw-uid>Game UID: —</div>
    </header>

    <main class="main-content">
        
        <!-- Wallet Card (Balance, Deposit, Withdraw) -->
        <div class="wallet-card">
            <div class="wallet-info">
                <div>
                    <h3>Available Balance</h3>
                    <h1>₹ 0.00</h1>
                </div>
                <i class="fa-solid fa-wallet" style="font-size: 35px; color: rgba(26, 107, 240, 0.15);"></i>
            </div>
            
            <!-- Action Buttons for Wallet -->
            <div class="wallet-actions">
                <a href="deposit.php" target="_top" class="btn-wallet btn-deposit">
                    <i class="fa-solid fa-arrow-down"></i> Deposit
                </a>
                <a href="withdraw.php" target="_top" class="btn-wallet btn-withdraw">
                    <i class="fa-solid fa-arrow-up"></i> Withdraw
                </a>
            </div>
        </div>

        <!-- History Menu (Sirf Deposit aur Withdrawal bache hain, Match History removed) -->
        <div class="menu-list">
            <a href="deposit_history.php" target="_top" class="menu-item">
                <div class="menu-icon icon-deposit"><i class="fa-solid fa-money-bill-transfer"></i></div>
                <div class="menu-text">Deposit History</div>
                <i class="fa-solid fa-chevron-right menu-arrow"></i>
            </a>

            <a href="withdrawal_history.php" target="_top" class="menu-item">
                <div class="menu-icon icon-withdraw"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <div class="menu-text">Withdrawal History</div>
                <i class="fa-solid fa-chevron-right menu-arrow"></i>
            </a>
        </div>

        <!-- Special 3 Bottom Buttons (Gol-Gol aur Lambe) -->
        <div class="bottom-actions-row">
            <!-- 1. Change Password -->
            <a href="change_password.php" target="_top" class="action-pill pill-pass">
                <i class="fa-solid fa-unlock-keyhole"></i>
                <span>Password</span>
            </a>
            
            <!-- 2. Settings -->
            <a href="settings.php" target="_top" class="action-pill pill-set">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>

            <!-- 3. Support -->
            <a href="support.php" target="_top" class="action-pill pill-sup">
                <i class="fa-solid fa-headset"></i>
                <span>Support</span>
            </a>
        </div>

        <!-- Secure Logout Button -->
        <a href="logout.php" target="_top" class="logout-btn">
            <i class="fa-solid fa-power-off"></i> Logout
        </a>

    </main>

    <!-- Session + live profile -->
    <script src="gw-auth.js"></script>
    <script>
        (function () {
            const u = GW.requireLogin();
            if (!u) return;
            GW.refreshBalance().then(function () {
                const me = GW.user();
                if (!me) return;
                document.querySelectorAll('[data-gw-name]').forEach(el => el.innerText = me.gameName || 'Player');
                document.querySelectorAll('[data-gw-email]').forEach(el => el.innerText = me.email || '');
                document.querySelectorAll('[data-gw-uid]').forEach(el => el.innerText = 'Game UID: ' + (me.gameUID || '—'));
                GW.paintBalance(GW.totalBalance(me));
            });
        })();
    </script>

</body>
</html>