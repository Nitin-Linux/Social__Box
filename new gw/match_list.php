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
            --danger: #ef4444; 
            --warning: #f59e0b; 
        }

        .mobile-container { background-color: var(--bg-color); min-height: 100vh; overflow-y: auto; overflow-x: hidden; position: relative;}
        .mobile-container::-webkit-scrollbar { display: none; }

        /* Premium Header */
        .app-top-header { 
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-blue) 100%); 
            padding: 25px 20px 30px 20px; color: var(--white); position: sticky; top: 0; z-index: 50; 
            border-bottom-left-radius: 20px; border-bottom-right-radius: 20px; 
            display: flex; align-items: center; justify-content: space-between; 
            box-shadow: 0 4px 15px rgba(26,107,240,0.2); 
        }
        .header-title { font-size: 18px; font-weight: 700; display: flex; align-items: center; gap: 15px;}
        .back-btn { color: var(--white); font-size: 20px; text-decoration: none; padding-right:5px;}
        .wallet-badge { background: rgba(255,255,255,0.2); padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 700; backdrop-filter: blur(5px); }

        .content-area { padding: 20px 20px 40px; }

        /* Match Card */
        .match-card { background: var(--white); border-radius: 16px; padding: 18px; box-shadow: 0 4px 12px rgba(0,0,0,0.04); margin-bottom: 20px; border: 1px solid #f1f5f9; }
        .match-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px dashed #e2e8f0; }
        .match-title h3 { font-size: 16px; font-weight: 700; color: var(--text-dark); margin: 0 0 4px 0; text-transform: capitalize;}
        .match-title p { font-size: 12px; color: var(--text-muted); margin: 0; font-weight: 500;}
        .match-time { background: #eff6ff; color: var(--primary-blue); padding: 5px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; display: flex; align-items: center; gap: 5px;}
        
        /* Stats Row */
        .stats-row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .stat-box { text-align: center; flex: 1; }
        .stat-box:first-child { border-right: 1px solid #e2e8f0; }
        .stat-box span { display: block; font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 2px;}
        .stat-box strong { font-size: 16px; font-weight: 800; color: var(--text-dark); }
        .stat-box .prize { color: var(--warning); }
        .stat-box .fee { color: var(--primary-blue); }
        
        /* Progress Bar */
        .progress-wrapper { margin-bottom: 15px; }
        .progress-text { display: flex; justify-content: space-between; font-size: 11px; font-weight: 600; color: var(--text-muted); margin-bottom: 5px; }
        .progress-bar { width: 100%; height: 6px; background: #e2e8f0; border-radius: 10px; overflow: hidden; }
        .progress-fill { height: 100%; background: var(--success); border-radius: 10px; transition: width 0.5s ease;}
        
        /* Buttons */
        .btn-join { width: 100%; background: var(--primary-blue); color: var(--white); border: none; padding: 12px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; transition: 0.2s; box-shadow: 0 4px 10px rgba(26,107,240,0.2); }
        .btn-join:active { transform: scale(0.96); }
        .btn-join:hover { box-shadow: 0 6px 16px rgba(26,107,240,0.35); transform: translateY(-1px); }
        .btn-joined { background: #e0f2fe; color: var(--primary-blue); box-shadow: none; pointer-events: none; border: 1px solid #bae6fd;}

        /* --- Interactive polish --- */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .match-card:hover { box-shadow: 0 8px 20px rgba(0,0,0,0.08); }

        /* --- POPUP MODAL (Join Confirmation) --- */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; display: flex; justify-content: center; align-items: center; opacity: 0; visibility: hidden; transition: 0.3s; backdrop-filter: blur(3px); }
        .modal-overlay.show { opacity: 1; visibility: visible; }
        .modal-box { background: var(--white); width: 90%; max-width: 340px; border-radius: 20px; padding: 25px 20px; text-align: center; transform: scale(0.8); transition: 0.3s; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .modal-overlay.show .modal-box { transform: scale(1); }
        .modal-box h3 { font-size: 18px; font-weight: 800; color: var(--text-dark); margin-bottom: 20px; }
        
        .modal-details { background: #f8fafc; border-radius: 12px; padding: 15px; margin-bottom: 20px; border: 1px solid #e2e8f0;}
        .modal-row { display: flex; justify-content: space-between; align-items:center; margin-bottom: 10px; font-size: 13px; font-weight: 600;}
        .modal-row:last-child { margin-bottom: 0; padding-top: 10px; border-top: 1px dashed #cbd5e1; }
        .modal-label { color: var(--text-muted); }
        .modal-val { color: var(--text-dark); }
        .modal-fee { color: var(--danger); font-size: 16px; font-weight: 800;}

        .modal-btns { display: flex; gap: 10px; }
        .btn-cancel { flex: 1; padding: 12px; background: #e2e8f0; color: var(--text-dark); border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.2s;}
        .btn-cancel:active { background: #cbd5e1; }
        .btn-confirm { flex: 1; padding: 12px; background: var(--primary-blue); color: var(--white); border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.2s;}
        .btn-confirm:disabled { opacity: 0.7; }
        .btn-confirm:active { transform: scale(0.95); }

        /* Toast Notifications */
        .toast { position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%) translateY(100px); background: var(--text-dark); color: var(--white); padding: 12px 25px; border-radius: 30px; font-size: 13px; font-weight: 600; opacity: 0; transition: 0.3s; z-index: 2000; box-shadow: 0 5px 15px rgba(0,0,0,0.2);}
        .toast.show { transform: translateX(-50%) translateY(0); opacity: 1; }
        .toast.error { background: var(--danger); }
        .toast.success { background: var(--success); }

        /* Empty State */
        .empty-state { text-align: center; color: var(--text-muted); margin-top: 50px; }
        .empty-state i { font-size: 55px; margin-bottom: 15px; opacity: 0.4; color: var(--primary-blue); }
        .empty-state h4 { font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; }
        .empty-state p { font-size: 13px; }

    </style>
</head>
<body>
    <div class="mobile-container">
        
        <!-- Header with Dynamic Title -->
        <header class="app-top-header">
            <div class="header-title">
                <a href="ran.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
                <span id="catTitle">Tournaments</span>            </div>
            <div class="wallet-badge">
                <i class="fa-solid fa-wallet"></i> ₹<span id="headerBalance">0.00</span>
            </div>
        </header>

        <div class="content-area">

                <div id="matchList">
                    <div class="empty-state">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        <h4>Loading Matches...</h4>
                    </div>
                </div>

        </div>
    </div>

    <!-- 🔥 JOIN CONFIRMATION MODAL 🔥 -->
    <div class="modal-overlay" id="joinModal">
        <div class="modal-box">
            <h3>Confirm Joining</h3>
            <div class="modal-details">
                <div class="modal-row"><span class="modal-label">Match</span><span class="modal-val" id="modalTitle"></span></div>
                <div class="modal-row"><span class="modal-label">Level Required</span><span class="modal-val" style="color:var(--primary-blue); font-weight:800;">Lv <span id="modalLevel"></span></span></div>
                <div class="modal-row"><span class="modal-label">Prize Pool</span><span class="modal-val" style="color:var(--warning);">₹<span id="modalPrize"></span></span></div>
                <div class="modal-row"><span class="modal-label">Balance</span><span class="modal-val">₹<span id="modalBalance">0.00</span></span></div>
                <div class="modal-row"><span class="modal-label" style="color: var(--text-dark);">Pay to Join</span><span class="modal-val modal-fee">₹<span id="modalFee"></span></span></div>
            </div>
            <div class="modal-btns">
                <button class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button class="btn-confirm" id="confirmBtn" onclick="confirmJoin()">Confirm & Pay</button>
            </div>
        </div>
    </div>

    <div id="toastMsg" class="toast"></div>

    <script>
        let currentTourId = 0, currentFee = 0;
        let userBalance = 0.00;

        // Level is just for display now. It will not block the user.
        function openJoinModal(id, title, fee, prize, minLvl, maxLvl) {
            currentTourId = id; 
            currentFee = fee;
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalPrize').innerText = prize;
            document.getElementById('modalFee').innerText = fee;
            document.getElementById('modalLevel').innerText = minLvl + ' - ' + maxLvl;
            
            // Check balance immediately 
            userBalance = GW.depositBalance(GW.user());
            document.getElementById('modalBalance').innerText = userBalance.toFixed(2);
            if(userBalance < fee) {
                showToast("Insufficient Balance! Redirecting...", "error");
                setTimeout(() => window.top.location.href="deposit.php", 1500);
                return;
            }
            document.getElementById('joinModal').classList.add('show');
        }

        function closeModal() { document.getElementById('joinModal').classList.remove('show'); }

        function confirmJoin() {
            let btn = document.getElementById('confirmBtn');
            btn.innerText = "Joining..."; btn.disabled = true;

            (async function () {
                try {
                    const u = GW.user();
                    if (!u) { window.top.location.href = 'login.php'; return; }

                    const t = await GW.dbGet('tournaments/' + currentTourId);
                    if (!t) throw new Error('Tournament nahi mila.');

                    const parts = (t.participants && typeof t.participants === 'object') ? t.participants : {};
                    if (parts[u.uid]) throw new Error('Tu already joined hai is tournament me!');

                    const curCount = Object.keys(parts).length;
                    const total = Number(t.totalSlots || 0);
                    if (total && curCount >= total) throw new Error('Tournament full ho gaya hai!');

                    const bal = await GW.fetchProfile(u.uid);
                    const dep = GW.depositBalance(bal || u);
                    const fee = Number(t.entryFee || currentFee || 0);
                    if (fee > dep) throw new Error('Balance kam hai. Pehle deposit kar (₹' + dep.toFixed(2) + ')');

                    const entry = { uid: u.uid, tournamentId: currentTourId, title: t.name || '', entryFee: fee, status: 'joined', joinedAt: Date.now() };
                    await GW.dbSet('tournamentEntries/' + u.uid + '/' + currentTourId, entry);
                    await GW.dbSet('tournaments/' + currentTourId + '/participants/' + u.uid, {
                        gameName: u.gameName || 'Player',
                        gameUID: u.gameUID || '',
                        email: u.email || '',
                        joinedAt: Date.now()
                    });
                    await GW.dbSet('tournaments/' + currentTourId + '/joinedCount', curCount + 1);

                    if (fee > 0) {
                        const nd = dep - fee;
                        await GW.dbSet('users/' + u.uid + '/wallet/deposit', nd);
                        await GW.dbSet('users/' + u.uid + '/depositBalance', nd);
                        await GW.dbSet('users/' + u.uid + '/coins', nd);
                        GW.update({ depositBalance: nd, walletBalance: GW.winningBalance(u) + nd });
                    }

                    closeModal();
                    showToast('Joined! Room details match time par milenge.', 'success');
                    setTimeout(() => window.location.reload(), 1500);
                } catch (err) {
                    showToast(err.message || 'Network error. Please try again.', 'error');
                    btn.innerText = 'Confirm & Pay'; btn.disabled = false;
                }
            })();
        }

        function showToast(msg, type) {
            let toast = document.getElementById("toastMsg");
            toast.innerText = msg; toast.className = "toast show " + type;
            setTimeout(function(){ toast.className = "toast"; }, 3000);
        }
    </script>

    <script>
        const DB_URL = "https://gw-esports-559b3-default-rtdb.asia-southeast1.firebasedatabase.app";
        const categoryId = new URLSearchParams(window.location.search).get("category") || "";

        function esc(s) {
            const d = document.createElement("div");
            d.innerText = String(s == null ? "" : s);
            return d.innerHTML;
        }

        async function loadMatches() {
            const box = document.getElementById("matchList");
            try {
                const [catRes, tourRes] = await Promise.all([
                    fetch(DB_URL + "/categories.json"),
                    fetch(DB_URL + "/tournaments.json")
                ]);
                const cats = await catRes.json();
                const tours = await tourRes.json();

                const cat = cats && cats[categoryId];
                document.getElementById("catTitle").innerText = cat ? cat.name : "Tournaments";

                if (!tours) {
                    box.innerHTML = '<div class="empty-state"><i class="fa-solid fa-gamepad"></i><h4>No Matches Available</h4><p>Abhi koi match add nahi hua. Check back later!</p></div>';
                    return;
                }

                const list = Object.entries(tours)
                    .map(([id, t]) => ({ id, ...t }))
                    .filter(t => t.categoryId === categoryId)
                    .sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0));

                if (!list.length) {
                    box.innerHTML = '<div class="empty-state"><i class="fa-solid fa-gamepad"></i><h4>No Matches Available</h4><p>Matches for <b>' + esc(cat ? cat.name : "this category") + '</b> will be added soon by the admin. Check back later!</p></div>';
                    return;
                }

                box.innerHTML = "";
                const me = GW.user();
                let cardIndex = 0;
                for (const t of list) {
                    const joined = Number(t.joinedCount || 0);
                    const slots = Number(t.totalSlots || 0) || 1;
                    const pct = Math.min(100, Math.round((joined / slots) * 100));
                    const done = t.status === "completed" || t.prizeDistributed === true;
                    const parts = (t.participants && typeof t.participants === "object") ? t.participants : {};
                    const iJoined = !!(me && parts[me.uid]);

                    const card = document.createElement("div");
                    card.className = "match-card";
                    card.style.animation = "fadeUp 0.5s ease " + (cardIndex * 0.1) + "s both";
                    cardIndex++;
                    card.innerHTML =
                        '<div class="match-header">' +
                            '<div class="match-title">' +
                                '<h3>' + esc(t.name) + '</h3>' +
                                '<p><i class="fa-solid fa-map"></i> ' + esc(t.details || "Free Fire Match") + '</p>' +
                            '</div>' +
                            '<div class="match-time"><i class="fa-regular fa-clock"></i> ' + esc(t.time || "") + (t.date ? ' &bull; ' + esc(t.date) : '') + '</div>' +
                        '</div>' +
                        '<div class="stats-row">' +
                            '<div class="stat-box"><span>Prize Pool</span><strong class="prize">&#8377;' + esc(t.prizePool != null ? t.prizePool : "—") + '</strong></div>' +
                            '<div class="stat-box"><span>Per Kill</span><strong>&#8377;' + esc(t.perKill != null ? t.perKill : "—") + '</strong></div>' +
                            '<div class="stat-box"><span>Entry Fee</span><strong class="fee">&#8377;' + esc(t.entryFee != null ? t.entryFee : "—") + '</strong></div>' +
                        '</div>' +
                        '<div class="progress-wrapper">' +
                            '<div class="progress-text"><span>Slots Filled</span><span>' + joined + ' / ' + slots + '</span></div>' +
                            '<div class="progress-bar"><div class="progress-fill" style="width: ' + pct + '%;"></div></div>' +
                        '</div>' +
                        (t.image ? '<img src="' + t.image + '" alt="Tournament" style="width:100%; border-radius:12px; margin-bottom:15px;">' : '') +
                        ((done || iJoined)
                            ? '<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:12px 15px; margin-bottom:15px;">' +
                                '<div style="display:flex; justify-content:space-between; font-size:13px; font-weight:600; margin-bottom:8px;">' +
                                    '<span style="color:var(--text-muted);">Room ID</span><strong style="color:var(--text-dark);">' + esc(t.roomId || "Match time par") + '</strong></div>' +
                                '<div style="display:flex; justify-content:space-between; font-size:13px; font-weight:600;">' +
                                    '<span style="color:var(--text-muted);">Room Password</span><strong style="color:var(--text-dark);">' + esc(t.roomPass || "Match time par") + '</strong></div>' +
                            '</div>' +
                            (done
                                ? '<button class="btn-join btn-joined" disabled><i class="fa-solid fa-circle-check"></i> Completed &bull; Prize Distributed</button>'
                                : '<button class="btn-join btn-joined" disabled><i class="fa-solid fa-circle-check"></i> Joined &bull; Slot Confirm</button>')
                            : '<button class="btn-join"><i class="fa-solid fa-bolt"></i> Join Now &#8377;' + esc(t.entryFee != null ? t.entryFee : "") + '</button>'
                        );
                    if (!done && !iJoined) {
                        const btn = card.querySelector(".btn-join");
                        btn.addEventListener("click", () => openJoinModal(t.id, t.name, Number(t.entryFee) || 0, t.prizePool != null ? t.prizePool : 0, 1, 80));
                    }
                    box.appendChild(card);

                    // Animate progress bar fill
                    const fill = card.querySelector(".progress-fill");
                    if (fill) {
                        const target = pct;
                        fill.style.width = "0%";
                        setTimeout(function () { fill.style.width = target + "%"; }, 350 + (cardIndex - 1) * 100);
                    }
                }
            } catch (e) {
                box.innerHTML = '<div class="empty-state"><i class="fa-solid fa-wifi"></i><h4>Load Nahi Hua</h4><p>Internet check karke page reload karo.</p></div>';
            }
        }

        loadMatches();
    </script>

    <!-- Session + live wallet balance -->
    <script src="gw-auth.js"></script>
    <script>
        (function () {
            const u = GW.requireLogin();
            if (!u) return;
            GW.paintBalance(u.walletBalance);
            GW.refreshBalance().then(function () {
                const u2 = GW.user();
                if (u2) { userBalance = u2.walletBalance || 0; }
            });
        })();
    </script>

</body>
</html>