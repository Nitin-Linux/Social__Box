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
            --bg-color: #f4f6f9;
            --white: #ffffff;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        /* App Container Scrollable */
        .mobile-container {
            background-color: var(--bg-color);
            overflow-y: auto !important;
            overflow-x: hidden;
        }
        .mobile-container::-webkit-scrollbar { display: none; }

        /* --- STICKY TOP SECTION --- */
        .wh-sticky-top {
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 100;
            background-color: var(--white);
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            padding-bottom: 10px;
        }

        /* Header */
        .wh-header {
            display: flex;
            align-items: center;
            padding: 20px 20px 15px;
        }

        .wh-back-btn {
            font-size: 20px;
            color: var(--text-dark);
            text-decoration: none;
            cursor: pointer;
            margin-right: 15px;
        }

        .wh-header-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            flex: 1;
        }

        /* Filters */
        .wh-filters-wrapper {
            padding: 0 20px;
        }

        .wh-filters {
            display: flex;
            gap: 10px;
            overflow-x: auto;
        }
        .wh-filters::-webkit-scrollbar { display: none; }

        .wh-filter-btn {
            background: #f1f5f9;
            color: var(--text-muted);
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid #e2e8f0;
        }

        /* Withdrawal page me active filter thoda alag shade ka rakha hai premium feel ke liye */
        .wh-filter-btn.active {
            background: rgba(26, 107, 240, 0.1);
            color: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        /* --- TRANSACTION LIST --- */
        .wh-list {
            padding: 20px;
            padding-bottom: 40px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .wh-card {
            background: var(--white);
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
        }

        .wh-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #e2e8f0;
        }

        .wh-badge-withdraw {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
        }

        .wh-status-text {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* Status Colors */
        .status-success { color: var(--success); }
        .status-pending { color: var(--warning); }
        .status-failed { color: var(--danger); }

        .wh-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .wh-row:last-of-type { margin-bottom: 0; }

        .wh-label { color: var(--text-muted); font-weight: 500; }
        .wh-value { color: var(--text-dark); font-weight: 600; text-align: right; }

        /* Amount Red dikhega kyunki paise bank account me gaye/nikle hain */
        .wh-amount {
            color: var(--text-dark);
            font-weight: 800;
            font-size: 16px;
        }

        .wh-order-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .wh-copy-icon {
            color: var(--primary-blue);
            cursor: pointer;
            font-size: 14px;
            padding: 4px;
            background: #f1f5f9;
            border-radius: 4px;
            transition: all 0.2s;
        }
        .wh-copy-icon:active { transform: scale(0.9); background: var(--success); color: var(--white); }

        /* Support Button for Failed Withdrawals */
        .wh-btn-submit {
            width: 100%;
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fca5a5;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-top: 15px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .wh-btn-submit:active { transform: scale(0.97); }

        /* Empty State */
        .wh-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            text-align: center;
            gap: 15px;
            margin-top: 20px;
        }

        .wh-empty-icon { font-size: 50px; color: #cbd5e1; }
        .wh-empty-title { font-size: 15px; font-weight: 600; color: var(--text-muted); }

        /* Toast Notification */
        .wh-toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--text-dark);
            color: var(--white);
            padding: 12px 25px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .wh-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="mobile-container">
        
        <!-- STICKY TOP SECTION -->
        <div class="wh-sticky-top">
            <header class="wh-header">
                <!-- Back Button Wallet ya Account page par le jayega -->
                <a href="ran.php" class="wh-back-btn"><i class="fa-solid fa-arrow-left"></i></a>
                <div class="wh-header-title">Withdrawal History</div>
            </header>

            <div class="wh-filters-wrapper">
                <div class="wh-filters">
                    <div class="wh-filter-btn active" onclick="filterHistory('ALL', this)">All</div>
                    <div class="wh-filter-btn" onclick="filterHistory('success', this)">Success</div>
                    <div class="wh-filter-btn" onclick="filterHistory('pending', this)">Pending</div>
                    <div class="wh-filter-btn" onclick="filterHistory('failed', this)">Failed</div>
                </div>
            </div>
        </div>

        <!-- TRANSACTION LIST -->
        <div class="wh-list" id="wh-transaction-list">
            
                            <!-- Main Empty State -->
                <div class="wh-empty-state" id="wh-empty-msg">
                    <i class="fa-solid fa-money-bill-transfer wh-empty-icon"></i>
                    <div class="wh-empty-title">No withdrawals yet</div>
                </div>
            
            <!-- Hidden Empty State for JS Filtering -->
            <div class="wh-empty-state" id="wh-js-empty-msg" style="display: none;">
                <i class="fa-solid fa-money-bill-transfer wh-empty-icon"></i>
                <div class="wh-empty-title">No data in this filter</div>
            </div>

        </div>

        <!-- Live withdrawal history from Firebase -->
        <script src="gw-auth.js"></script>
        <script>
            (function () {
                const u = GW.requireLogin();
                if (!u) return;
                GW.paintBalance(GW.totalBalance(u));
                GW.refreshBalance();

                function esc(s) {
                    const d = document.createElement('div');
                    d.innerText = String(s == null ? '' : s);
                    return d.innerHTML;
                }

                (async function () {
                    const list = document.getElementById('wh-transaction-list');
                    const emptyMsg = document.getElementById('wh-empty-msg');
                    try {
                        const all = (await GW.dbGet('payouts')) || {};
                        const mine = Object.entries(all)
                            .map(function (kv) { return Object.assign({ id: kv[0] }, kv[1]); })
                            .filter(function (r) { return r.uid === u.uid; })
                            .sort(function (a, b) { return String(b.createdAt || '').localeCompare(String(a.createdAt || '')); });

                        if (!mine.length) return;
                        emptyMsg.style.display = 'none';

                        mine.forEach(function (r) {
                            const status = String(r.status || 'pending').toLowerCase();
                            const badge = status === 'approved' || status === 'completed' || status === 'success' ? 'Success'
                                : status === 'rejected' || status === 'failed' ? 'Failed' : 'Pending';
                            const norm = badge === 'Success' ? 'success' : badge === 'Failed' ? 'failed' : 'pending';
                            const date = r.createdAt ? String(r.createdAt).replace('T', ' ').slice(0, 16) : '';
                            const card = document.createElement('div');
                            card.className = 'wh-card';
                            card.setAttribute('data-status', norm);
                            card.style.animation = 'fadeUp 0.4s ease both';
                            card.innerHTML =
                                '<div class="wh-card-header">' +
                                    '<span class="wh-badge-withdraw"><i class="fa-solid fa-arrow-up"></i> Withdraw</span>' +
                                    '<span class="wh-status-text wh-status-' + norm + '">' + badge + '</span>' +
                                '</div>' +
                                '<div class="wh-row"><span class="wh-label">Amount</span><span class="wh-amount">&#8377;' + esc(r.amount != null ? r.amount : '0') + '</span></div>' +
                                '<div class="wh-row"><span class="wh-label">UPI</span><span class="wh-value">' + esc(r.upi || r.upiId || '—') + '</span></div>' +
                                (date ? '<div class="wh-row"><span class="wh-label">Date</span><span class="wh-value">' + esc(date) + '</span></div>' : '');
                            list.appendChild(card);
                        });

                        const style = document.createElement('style');
                        style.textContent = '@keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } } .wh-status-success { color: var(--success); } .wh-status-pending { color: var(--warning); } .wh-status-failed { color: var(--danger); }';
                        document.head.appendChild(style);
                    } catch (e) { /* keep empty state */ }
                })();
            })();
        </script>

        </div>

        <!-- Copy Toast Notification -->
        <div id="whToast" class="wh-toast">Copied successfully!</div>

    </div>

    <!-- JavaScript Logic -->
    <script>
        function filterHistory(status, btnElement) {
            let buttons = document.querySelectorAll('.wh-filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');

            let cards = document.querySelectorAll('.wh-card');
            let visibleCount = 0;

            cards.forEach(card => {
                if (status === 'ALL' || card.getAttribute('data-status') === status) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            let jsEmptyMsg = document.getElementById('wh-js-empty-msg');
            let phpEmptyMsg = document.getElementById('wh-empty-msg');

            if (!phpEmptyMsg) {
                if (visibleCount === 0) {
                    jsEmptyMsg.style.display = 'flex';
                } else {
                    jsEmptyMsg.style.display = 'none';
                }
            }
        }

        function copyOrder(text) {
            navigator.clipboard.writeText(text).then(() => {
                showToast();
            }).catch(err => {
                let tempInput = document.createElement("input");
                tempInput.value = text;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand("copy");
                document.body.removeChild(tempInput);
                showToast();
            });
        }

        function showToast() {
            let toast = document.getElementById("whToast");
            toast.classList.add("show");
            setTimeout(function(){ toast.classList.remove("show"); }, 2000);
        }
    </script>
</body>
</html>