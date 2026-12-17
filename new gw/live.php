<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Matches | Gw Esports</title>
    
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
</style>
    <style>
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

        .mobile-container { background-color: var(--bg-color); min-height: 100vh; overflow-y: auto; overflow-x: hidden; position: relative;}
        .mobile-container::-webkit-scrollbar { display: none; }

        /* --- Header --- */
        .page-header { margin-bottom: 20px; padding: 20px 20px 0;}
        .page-header h2 { font-size: 22px; font-weight: 800; color: var(--text-dark); }
        .page-header p { font-size: 13px; color: var(--text-muted); font-weight: 500; }

        /* --- Tabs UI --- */
        .tabs-wrapper { padding: 0 20px; }
        .tabs-container { display: flex; background: #e2e8f0; border-radius: 14px; padding: 5px; margin-bottom: 25px; }
        .tab-btn { flex: 1; text-align: center; padding: 10px 0; font-size: 13px; font-weight: 700; color: var(--text-muted); border-radius: 10px; cursor: pointer; transition: all 0.3s ease; }
        .tab-btn:active { transform: scale(0.93); }
        .tab-btn.active { background: var(--white); color: var(--primary-blue); box-shadow: 0 4px 10px rgba(0,0,0,0.05); animation: tabPop 0.3s ease; }
        @keyframes tabPop { 0% { transform: scale(0.95); } 100% { transform: scale(1); } }

        /* --- Match List Content --- */
        .tab-content { display: none; animation: fadeIn 0.3s ease; padding: 0 20px 40px;}
        .tab-content.active { display: block; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

        /* --- Match Card --- */
        .match-card { background: var(--white); border-radius: 16px; padding: 18px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 20px; border: 1px solid #f1f5f9; }
        .match-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 12px; border-bottom: 1px dashed #e2e8f0; }
        .match-title h4 { font-size: 15px; font-weight: 800; color: var(--text-dark); margin-bottom: 3px; text-transform: capitalize; }
        .match-title p { font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin: 0;}
        
        .match-prize { text-align: right; }
        .match-prize span { display: block; font-size: 10px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 2px; }
        .match-prize strong { font-size: 16px; color: var(--warning); font-weight: 800; }

        .match-info { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .info-item { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text-dark); font-weight: 600; }
        .info-item i { color: var(--primary-blue); font-size: 14px; }

        /* Detail Button */
        .btn-details { display: flex; justify-content: center; align-items: center; gap: 8px; width: 100%; background: rgba(26, 107, 240, 0.1); color: var(--primary-blue); padding: 12px; border-radius: 12px; font-size: 14px; font-weight: 700; text-decoration: none; transition: all 0.2s ease; border: none; cursor: pointer;}
        .btn-details:active { transform: scale(0.97); background: var(--primary-blue); color: var(--white); }

        /* Status Colors */
        .status-badge { font-size: 10px; padding: 4px 10px; border-radius: 6px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-live { background: #fee2e2; color: var(--danger); animation: pulse 1.5s infinite; }
        .status-upcoming { background: #e0f2fe; color: var(--primary-blue); }

        @keyframes pulse { 0% { opacity: 1; box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); } 70% { box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); } 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }

        /* --- RESULT BOX (WIN/LOSS) --- */
        .result-box { display: flex; justify-content: space-between; align-items: center; padding: 15px; border-radius: 12px; margin-bottom: 15px; }
        .win-box { background: rgba(16, 185, 129, 0.1); border: 1.5px solid rgba(16, 185, 129, 0.3); }
        .loss-box { background: rgba(239, 68, 68, 0.1); border: 1.5px solid rgba(239, 68, 68, 0.3); }
        
        .result-box h4 { font-size: 18px; font-weight: 800; margin: 0; display: flex; align-items: center; gap: 8px;}
        .win-box h4 { color: var(--success); }
        .loss-box h4 { color: var(--danger); }
        
        .res-amt { text-align: right; }
        .res-amt span { display: block; font-size: 10px; color: var(--text-muted); text-transform: uppercase; font-weight: 600; margin-bottom: 2px;}
        .res-amt strong { font-size: 18px; font-weight: 800; }
        .win-box .res-amt strong { color: var(--success); }
        .loss-box .res-amt strong { color: var(--danger); }

        /* Empty State */
        .empty-state { text-align: center; padding: 50px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 45px; margin-bottom: 15px; color: #cbd5e1; }
        .empty-state h3 { font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; }
        .empty-state p { font-size: 13px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="mobile-container">
        
        <div class="page-header">
            <h2>My Matches</h2>
            <p>Track your gaming journey</p>
        </div>

        <!-- TABS -->
        <div class="tabs-wrapper">
            <div class="tabs-container">
                <div class="tab-btn active" onclick="showTab('upcoming', this)">Upcoming</div>
                <div class="tab-btn" onclick="showTab('live', this)">Live <i class="fa-solid fa-circle" style="font-size:6px; color:#ef4444; position:relative; top:-5px;"></i></div>
                <div class="tab-btn" onclick="showTab('completed', this)">Results</div>
            </div>
        </div>

        <!-- 1. UPCOMING TAB -->
        <div id="upcoming" class="tab-content active">
                <div id="gw-upcoming">
                    <div class="empty-state">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        <h3>Loading...</h3>
                    </div>
                </div>
                    </div>

        <!-- 2. LIVE TAB -->
        <div id="live" class="tab-content">
                            <div class="empty-state">
                    <i class="fa-solid fa-satellite-dish"></i>
                    <h3>No Live Matches</h3>
                    <p>None of your matches are currently live.</p>
                </div>
                    </div>

        <!-- 3. COMPLETED TAB (WITH WIN/LOSS LOGIC) -->
        <div id="completed" class="tab-content">
                            <div class="empty-state">
                    <i class="fa-solid fa-trophy"></i>
                    <h3>No Results Yet</h3>
                    <p>Play some matches to see your results here.</p>
                </div>
                    </div>

    </div>

    <!-- Script for Tab Switching -->
    <script>
        function showTab(tabId, element) {
            let btns = document.querySelectorAll('.tab-btn');
            btns.forEach(btn => btn.classList.remove('active'));
            
            element.classList.add('active');
            
            let contents = document.querySelectorAll('.tab-content');
            contents.forEach(content => content.classList.remove('active'));
            
            document.getElementById(tabId).classList.add('active');
        }
    </script>

    <!-- Session + My Matches from Firebase -->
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
                const box = document.getElementById('gw-upcoming');
                try {
                    const entries = (await GW.dbGet('tournamentEntries/' + u.uid)) || {};
                    const tours = (await GW.dbGet('tournaments')) || {};
                    const ids = Object.keys(entries).filter(function (id) { return entries[id]; });
                    if (!ids.length) {
                        box.innerHTML = '<div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i><h3>No Upcoming Matches</h3><p>You have not joined any tournaments yet.</p></div>';
                        return;
                    }
                    box.innerHTML = '';
                    ids.sort(function (a, b) { return (entries[b].joinedAt || 0) - (entries[a].joinedAt || 0); }).forEach(function (id) {
                        const t = tours[id] || {};
                        const done = t.status === 'completed' || t.prizeDistributed === true;
                        const card = document.createElement('div');
                        card.className = 'match-card';
                        card.style.cssText = 'background:#fff; border-radius:16px; padding:16px; box-shadow:0 4px 12px rgba(0,0,0,0.05); margin-bottom:14px; border:1px solid #f1f5f9;';
                        card.innerHTML =
                            '<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px;">' +
                                '<h4 style="margin:0; font-size:15px; font-weight:700; color:#0f172a;">' + esc(t.name || entries[id].title || 'Tournament') + '</h4>' +
                                (done ? '<span style="background:#fef3c7; color:#b45309; font-size:11px; font-weight:700; padding:4px 8px; border-radius:8px;">Completed</span>'
                                      : '<span style="background:#dcfce7; color:#16a34a; font-size:11px; font-weight:700; padding:4px 8px; border-radius:8px;">Upcoming</span>') +
                            '</div>' +
                            '<p style="margin:0 0 8px; font-size:12px; color:#64748b;"><i class="fa-regular fa-clock"></i> ' + esc(t.time || '') + (t.date ? ' &bull; ' + esc(t.date) : '') + '</p>' +
                            ((done || t.roomId)
                                ? '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:10px 12px; font-size:13px; font-weight:600;">' +
                                    '<div style="display:flex; justify-content:space-between; margin-bottom:4px;"><span style="color:#64748b;">Room ID</span><strong>' + esc(t.roomId || 'Match time par') + '</strong></div>' +
                                    '<div style="display:flex; justify-content:space-between;"><span style="color:#64748b;">Room Pass</span><strong>' + esc(t.roomPass || 'Match time par') + '</strong></div>' +
                                '</div>'
                                : '<p style="margin:0; font-size:12px; color:#94a3b8;">Room details match time par yahan dikhenge.</p>');
                        box.appendChild(card);
                    });
                } catch (e) {
                    box.innerHTML = '<div class="empty-state"><i class="fa-solid fa-wifi"></i><h3>Load Nahi Hua</h3></div>';
                }
            })();
        })();
    </script>
</body>
</html>