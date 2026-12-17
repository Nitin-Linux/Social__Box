<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gw Esports - Wallet</title>
    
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
            --success-green: #10b981;
            --danger-red: #ef4444;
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
            padding: 20px 20px 40px 20px;
        }

        /* --- Header Text --- */
        .page-header {
            margin-bottom: 20px;
        }

        .page-header h2 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .page-header p {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* --- Premium Digital Wallet Card --- */
        .digital-card {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
            border-radius: 20px;
            padding: 25px;
            color: var(--white);
            box-shadow: 0 10px 25px rgba(26, 107, 240, 0.3);
            position: relative;
            overflow: hidden;
            margin-bottom: 25px;
        }

        /* Card Background Details */
        .digital-card::before {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .digital-card::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: -20px;
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .card-label {
            font-size: 13px;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card-balance {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }

        .card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            position: relative;
            z-index: 1;
        }

        .card-bottom span {
            font-size: 12px;
            opacity: 0.8;
        }

        .card-chip i {
            font-size: 28px;
            opacity: 0.8;
        }

        /* --- Action Buttons (Deposit / Withdraw) --- */
        .action-row {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .action-btn {
            flex: 1;
            background: var(--white);
            border-radius: 18px;
            padding: 16px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .action-btn:active {
            transform: scale(0.95);
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .icon-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            font-size: 20px;
        }

        .deposit-btn .icon-circle {
            background: rgba(16, 185, 129, 0.15);
            color: var(--success-green);
        }

        .withdraw-btn .icon-circle {
            background: rgba(239, 68, 68, 0.15);
            color: var(--danger-red);
        }

        .action-btn span {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* --- Transaction History --- */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .section-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .section-header a {
            font-size: 12px;
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
        }

        .transactions-list {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            overflow: hidden;
        }

        .tx-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .tx-item:last-child {
            border-bottom: none;
        }

        .tx-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin-right: 12px;
        }

        /* dynamic icons background */
        .tx-credit-bg { background: rgba(16, 185, 129, 0.1); color: var(--success-green); }
        .tx-debit-bg { background: rgba(239, 68, 68, 0.1); color: var(--danger-red); }
        .tx-pending-bg { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }

        .tx-details {
            flex: 1;
        }

        .tx-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 2px;
        }

        .tx-date {
            font-size: 11px;
            color: var(--text-muted);
        }

        .tx-amount {
            font-size: 15px;
            font-weight: 700;
            text-align: right;
        }

        .amount-credit { color: var(--success-green); }
        .amount-debit { color: var(--danger-red); }
        
        .empty-history {
            padding: 30px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
        }
        
        .empty-history i {
            font-size: 30px;
            margin-bottom: 10px;
            opacity: 0.5;
        }
    </style>
</head>
<body>

    <div class="page-header">
        <h2>My Wallet</h2>
        <p>Manage your funds securely</p>
    </div>

    <!-- Premium Digital Wallet Card -->
    <div class="digital-card">
        <div class="card-label">Available Balance</div>
        <div class="card-balance">₹ 0.00</div>
        
        <div class="card-bottom">
            <span>Secured by Gw Esports</span>
            <div class="card-chip">
                <i class="fa-brands fa-nfc-symbol"></i>
            </div>
        </div>
    </div>

    <!-- Action Buttons (Redirecting to main window with target="_top") -->
    <div class="action-row">
        <a href="deposit.php" target="_top" class="action-btn deposit-btn">
            <div class="icon-circle">
                <i class="fa-solid fa-arrow-down"></i>
            </div>
            <span>Add Money</span>
        </a>

        <a href="withdraw.php" target="_top" class="action-btn withdraw-btn">
            <div class="icon-circle">
                <i class="fa-solid fa-arrow-up"></i>
            </div>
            <span>Withdraw</span>
        </a>
    </div>

    <!-- Recent Transactions Section -->
    <div class="section-header">
        <h3>Recent Transactions</h3>
        <!-- Pura hisab dekhne ke liye account section wale page ka link diya hai -->
        <a href="deposit_history.php" target="_top">View All</a>
    </div>

    <div class="transactions-list">
        
            <div class="empty-history">
                <i class="fa-solid fa-receipt"></i><br>
                No recent transactions found.
            </div>    </div>

</body>
</html>
