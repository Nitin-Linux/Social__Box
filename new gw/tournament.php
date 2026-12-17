<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gw Esports - Home Content</title>
    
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
            --border-radius: 16px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        /* --- App Layout --- */
        body {
            background-color: var(--bg-color);
            color: var(--text-dark);
            padding-bottom: 30px; 
        }

        /* --- Top Header (Home Only) --- */
        .app-header {
            background: linear-gradient(180deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
            color: var(--white);
            padding: 20px 20px 45px 20px;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-info h2 { font-size: 20px; font-weight: 700; }
        .user-info p { font-size: 13px; opacity: 0.9; }

        .profile-icon {
            width: 45px; height: 45px; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.8);
            background-color: var(--white); overflow: hidden; display: flex; align-items: center; justify-content: center;
        }
        .profile-icon img { width: 100%; height: 100%; object-fit: cover; }

        /* --- Main Content Area --- */
        .main-content { padding: 0 20px; margin-top: -25px; }

        /* Wallet Card */
        .card {
            background: var(--white); border-radius: var(--border-radius); padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); margin-bottom: 25px;
        }
        .wallet-card { display: flex; justify-content: space-between; align-items: center; }
        .wallet-balance h3 { font-size: 14px; color: var(--text-muted); font-weight: 500; }
        .wallet-balance h1 { font-size: 26px; color: var(--primary-blue); font-weight: 800; }

        .add-money-btn {
            background: var(--primary-blue); color: var(--white); border: none; padding: 10px 18px;
            border-radius: 12px; font-weight: 600; font-size: 14px; cursor: pointer; display: flex;
            align-items: center; gap: 6px; text-decoration: none; transition: transform 0.2s;
        }
        .add-money-btn:active { transform: scale(0.95); }

        /* --- Gaming Themed Grid Layout --- */
        .section-title {
            font-size: 17px; font-weight: 700; margin-bottom: 15px; color: var(--text-dark); text-transform: uppercase;
        }

        .tour-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .tour-card {
            border-radius: 14px; padding: 22px 10px; text-align: center; text-decoration: none;
            color: var(--white); display: flex; flex-direction: column; align-items: center;
            gap: 10px; position: relative; overflow: hidden; transition: transform 0.2s;
        }
        .tour-card:active { transform: scale(0.97); }
        .tour-card i { font-size: 32px; }
        .tour-card span { font-size: 14px; font-weight: 700; }

        /* Free Fire Theme Colors */
        .bg-free { background: linear-gradient(135deg, #10b981, #059669); } 
        .bg-1v1 { background: linear-gradient(135deg, #3b82f6, #1d4ed8); } 
        
        /* New Loanwolf Colors */
        .bg-1v1-loan { background: linear-gradient(135deg, #4f46e5, #3730a3); } 
        .bg-2v2-loan { background: linear-gradient(135deg, #d946ef, #a21caf); } 
        
        .bg-2v2 { background: linear-gradient(135deg, #8b5cf6, #6d28d9); } 
        .bg-3v3 { background: linear-gradient(135deg, #ec4899, #be185d); } 
        .bg-4v4 { background: linear-gradient(135deg, #ef4444, #b91c1c); } 
        .bg-6v6 { background: linear-gradient(135deg, #0f766e, #042f2e); } 
        
        .bg-big { 
            background: linear-gradient(135deg, #f59e0b, #d97706);
            grid-column: span 2; 
            flex-direction: row; justify-content: center; padding: 20px; gap: 15px;
        }

        /* --- About Section --- */
        .about-section { text-align: center; padding: 30px 20px 25px 20px; opacity: 0.9; }
        .social-icons { display: flex; justify-content: center; gap: 20px; margin-bottom: 20px; }
        .social-icons a { display: inline-block; transition: transform 0.3s; }
        .social-icons a:active { transform: scale(0.9); }
        .social-icons img { width: 45px; height: 45px; object-fit: contain; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1)); }
        
        .about-section h4 { font-size: 13px; color: var(--text-dark); margin-bottom: 4px; font-weight: 600; }
        .about-section p { font-size: 11px; color: var(--text-muted); line-height: 1.4; }
    </style>
</head>
<body>

    <header class="app-header">
        <div class="user-info">
            <h2>Gw esports</h2>
            <p data-gw-greeting>Welcome back, Player!</p>
        </div>
        <div class="profile-icon">
            <img src="icon.png" alt="Profile" onerror="this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png'">
        </div>
    </header>

    <main class="main-content">
        <!-- Wallet Card -->
        <div class="card wallet-card">
            <div class="wallet-balance">
                <h3>Total Balance</h3>
                <h1 data-gw-balance>₹ 0.00</h1>
            </div>
            
            <a href="deposit.php" target="_top" class="add-money-btn">
                <i class="fa-solid fa-plus"></i> Add
            </a>
        </div>

        <!-- Redirection Links -->
        <h3 class="section-title">Battle Arenas</h3>
        
        <!-- Categories: LIVE from Admin Panel (Firebase) -->
        <div class="tour-grid" id="catGrid">
            <div class="empty-state" style="grid-column: 1 / -1;">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <h4>Loading Arenas...</h4>
            </div>
        </div>

        <!-- Clean About Section & Dynamic Social Links -->
        <div class="about-section">
            <div class="social-icons">
                <a href="https://t.me/gwesports" target="_blank">
                    <img src="telegram.png" alt="Telegram">
                </a>
                <a href="https://wa.me/910000000000" target="_blank">
                    <img src="whatsapp.png" alt="WhatsApp">
                </a>
            </div>

            <h4>About Gw Esports</h4>
            <p>Your ultimate gaming destination. Compete in daily tournaments, climb the leaderboards, and win real rewards. Play fair, connect with players, and game on!</p>
        </div>
    </main>

    <script>
        const DB_URL = "https://gw-esports-559b3-default-rtdb.asia-southeast1.firebasedatabase.app";

        async function loadCategories() {
            const grid = document.getElementById("catGrid");
            try {
                const res = await fetch(DB_URL + "/categories.json");
                const cats = await res.json();
                grid.innerHTML = "";
                if (!cats) {
                    grid.innerHTML = '<div class="empty-state" style="grid-column: 1 / -1;"><i class="fa-solid fa-gamepad"></i><h4>No Arenas Yet</h4><p>Admin ne abhi tak koi category add nahi ki.</p></div>';
                    return;
                }
                const items = Object.entries(cats)
                    .map(([id, c]) => ({ id, name: c.name || "Tournament", poster: c.poster || "" }))
                    .sort((a, b) => (a.createdAt || 0) - (b.createdAt || 0));
                for (const c of items) {
                    const a = document.createElement("a");
                    a.href = "match_list.php?category=" + encodeURIComponent(c.id);
                    a.target = "_top";
                    a.className = "tour-card bg-big";
                    a.style.cssText = "grid-column: 1 / -1; padding: 0; overflow: hidden; height: auto; display: block;";
                    a.innerHTML = (c.poster
                        ? '<img src="' + c.poster + '" alt="' + c.name + '" style="width:100%; display:block;">'
                        : '<i class="fa-solid fa-trophy" style="font-size:26px; padding:18px 0 4px;"></i>')
                        + '<span style="display:block; padding:10px; font-size:13px; font-weight:700;">' + c.name
                        + ' <i class="fa-solid fa-circle" style="font-size:6px; color:#22c55e; vertical-align:middle;"></i></span>';
                    grid.appendChild(a);
                }
            } catch (e) {
                grid.innerHTML = '<div class="empty-state" style="grid-column: 1 / -1;"><i class="fa-solid fa-wifi"></i><h4>Load Nahi Hua</h4><p>Internet check karke page reload karo.</p></div>';
            }
        }
        loadCategories();
    </script>

    <!-- Session + live wallet -->
    <script src="gw-auth.js"></script>
    <script>
        (function () {
            const u = GW.requireLogin();
            if (!u) return;
            GW.paintGreeting(u.gameName);
            GW.paintBalance(u.walletBalance);
            GW.refreshBalance();
        })();
    </script>

</body>
</html>