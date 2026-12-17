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

        /* App Container ko scrollable banana aur hide scrollbar */
        .mobile-container {
            background-color: var(--bg-color);
            overflow-y: auto !important;
            overflow-x: hidden;
        }
        .mobile-container::-webkit-scrollbar { display: none; }

        /* --- STICKY TOP SECTION (Header + Filters) --- */
        .dh-sticky-top {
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
        .dh-header {
            display: flex;
            align-items: center;
            padding: 20px 20px 15px;
        }

        .dh-back-btn {
            font-size: 20px;
            color: var(--text-dark);
            text-decoration: none;
            cursor: pointer;
            margin-right: 15px;
        }

        .dh-header-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            flex: 1;
        }

        /* Filters */
        .dh-filters-wrapper {
            padding: 0 20px;
        }

        .dh-filters {
            display: flex;
            gap: 10px;
            overflow-x: auto;
        }
        .dh-filters::-webkit-scrollbar { display: none; }

        .dh-filter-btn {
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

        .dh-filter-btn.active {
            background: rgba(26, 107, 240, 0.1);
            color: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        /* --- TRANSACTION LIST --- */
        .dh-list {
            padding: 20px;
            padding-bottom: 40px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .dh-card {
            background: var(--white);
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
        }

        .dh-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #e2e8f0;
        }

        .dh-badge-deposit {
            background-color: rgba(26, 107, 240, 0.1);
            color: var(--primary-blue);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            text-transform: uppercase;
        }

        .dh-status-text {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* Status Colors */
        .status-approved { color: var(--success); }
        .status-pending { color: var(--warning); }
        .status-rejected { color: var(--danger); }

        .dh-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .dh-row:last-of-type { margin-bottom: 0; }

        .dh-label { color: var(--text-muted); font-weight: 500; }
        .dh-value { color: var(--text-dark); font-weight: 600; text-align: right; }

        .dh-amount {
            color: var(--primary-blue);
            font-weight: 800;
            font-size: 16px;
        }

        .dh-order-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dh-copy-icon {
            color: var(--primary-blue);
            cursor: pointer;
            font-size: 14px;
            padding: 4px;
            background: #f1f5f9;
            border-radius: 4px;
            transition: all 0.2s;
        }
        .dh-copy-icon:active { transform: scale(0.9); background: var(--success); color: var(--white); }

        /* Support Button for Rejected */
        .dh-btn-submit {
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
        .dh-btn-submit:active { transform: scale(0.97); }

        /* Empty State */
        .dh-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            text-align: center;
            gap: 15px;
            margin-top: 20px;
        }

        .dh-empty-icon { font-size: 50px; color: #cbd5e1; }
        .dh-empty-title { font-size: 15px; font-weight: 600; color: var(--text-muted); }

        /* Toast Notification */
        .dh-toast {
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
        .dh-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="mobile-container">
        
        <!-- 🔥 STICKY TOP SECTION -->
        <div class="dh-sticky-top">
            <header class="dh-header">
                <!-- Back Button Wallet ya Account page par le jayega -->
                <a href="ran.php" class="dh-back-btn"><i class="fa-solid fa-arrow-left"></i></a>
                <div class="dh-header-title">Deposit History</div>
            </header>

            <div class="dh-filters-wrapper">
                <div class="dh-filters">
                    <div class="dh-filter-btn active" onclick="filterHistory('ALL', this)">All</div>
                    <div class="dh-filter-btn" onclick="filterHistory('approved', this)">Success</div>
                    <div class="dh-filter-btn" onclick="filterHistory('pending', this)">Pending</div>
                    <div class="dh-filter-btn" onclick="filterHistory('rejected', this)">Failed</div>
                </div>
            </div>
        </div>

        <!-- TRANSACTION LIST -->
        <div class="dh-list" id="dh-transaction-list">
            
                            <!-- Main Empty State -->
                <div class="dh-empty-state" id="dh-empty-msg">
                    <i class="fa-solid fa-receipt dh-empty-icon"></i>
                    <div class="dh-empty-title">No transactions found</div>
                </div>
            
            <!-- Hidden Empty State for JS Filtering -->
            <div class="dh-empty-state" id="dh-js-empty-msg" style="display: none;">
                <i class="fa-solid fa-receipt dh-empty-icon"></i>
                <div class="dh-empty-title">No data in this filter</div>
            </div>

        </div>

        <!-- Copy Toast Notification -->
        <div id="dhToast" class="dh-toast">Copied successfully!</div>

    </div>

    <!-- Live deposit history from Firebase -->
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
                const list = document.getElementById('dh-transaction-list');
                const emptyMsg = document.getElementById('dh-empty-msg');
                try {
                    const all = (await GW.dbGet('deposits')) || {};
                    const mine = Object.entries(all)
                        .map(function (kv) { return Object.assign({ id: kv[0] }, kv[1]); })
                        .filter(function (r) { return r.uid === u.uid; })
                        .sort(function (a, b) { return String(b.createdAt || '').localeCompare(String(a.createdAt || '')); });

                    if (!mine.length) return;
                    emptyMsg.style.display = 'none';

                    mine.forEach(function (r) {
                        const status = String(r.status || 'pending').toLowerCase();
                        const badge = status === 'approved' || status === 'completed' ? 'Approved'
                            : status === 'rejected' ? 'Rejected' : 'Pending';
                        const date = r.createdAt ? String(r.createdAt).replace('T', ' ').slice(0, 16) : '';
                        const card = document.createElement('div');
                        card.className = 'dh-card';
                        card.setAttribute('data-status', status);
                        card.style.animation = 'fadeUp 0.4s ease both';
                        card.innerHTML =
                            '<div class="dh-card-header">' +
                                '<span class="dh-badge-deposit"><i class="fa-solid fa-arrow-down"></i> Deposit</span>' +
                                '<span class="dh-status-text status-' + esc(status) + '">' + badge + '</span>' +
                            '</div>' +
                            '<div class="dh-row"><span class="dh-label">Amount</span><span class="dh-amount">&#8377;' + esc(r.amount != null ? r.amount : '0') + '</span></div>' +
                            '<div class="dh-row"><span class="dh-label">Txn ID</span><span class="dh-value">' + esc(r.txnId || '—') + '</span></div>' +
                            (date ? '<div class="dh-row"><span class="dh-label">Date</span><span class="dh-value">' + esc(date) + '</span></div>' : '');
                        list.appendChild(card);
                    });

                    const style = document.createElement('style');
                    style.textContent = '@keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }';
                    document.head.appendChild(style);
                } catch (e) { /* keep empty state */ }
            })();
        })();
    </script>

    <!-- JavaScript Logic -->
    <script>
        function filterHistory(status, btnElement) {
            // Button ki styling change karo
            let buttons = document.querySelectorAll('.dh-filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');

            // Cards hide/show karo
            let cards = document.querySelectorAll('.dh-card');
            let visibleCount = 0;

            cards.forEach(card => {
                if (status === 'ALL' || card.getAttribute('data-status') === status) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Empty state handle karo
            let jsEmptyMsg = document.getElementById('dh-js-empty-msg');
            let phpEmptyMsg = document.getElementById('dh-empty-msg');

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
            let toast = document.getElementById("dhToast");
            toast.classList.add("show");
            setTimeout(function(){ toast.classList.remove("show"); }, 2000);
        }
    </script>
</body>
</html>