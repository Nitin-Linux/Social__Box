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
            <p>Welcome back, Hunter!</p>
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
                <h1>₹ 0.00</h1>
            </div>
            
            <a href="deposit.php" target="_top" class="add-money-btn">
                <i class="fa-solid fa-plus"></i> Add
            </a>
        </div>

        <!-- Redirection Links -->
        <h3 class="section-title">Battle Arenas</h3>
        
        <!-- Total 8 Grid Items + 1 Full Width = Perfect Balance! -->
        <div class="tour-grid">

            <a href="match_list.php?category=br_full_map" target="_top" class="tour-card bg-big" style="grid-column: 1 / -1; padding: 0; overflow: hidden; height: auto; display: block;">
                <img src="br-full-map-poster.jpg" alt="Br Full Map" style="width:100%; display:block;">
                <span style="display:block; padding:10px; font-size:13px; font-weight:700;">Br Full Map <i class="fa-solid fa-circle" style="font-size:6px; color:#22c55e; vertical-align:middle;"></i></span>
            </a>

            <a href="match_list.php?category=free" target="_top" class="tour-card bg-free">
                <i class="fa-solid fa-gift"></i>
                <span>Free Match</span>
            </a>

            <a href="match_list.php?category=1v1" target="_top" class="tour-card bg-1v1">
                <i class="fa-solid fa-user-ninja"></i>
                <span>1 v 1 Match</span>
            </a>
            
            <!-- NEW: 1v1 Loanwolf -->
            <a href="match_list.php?category=1v1_loanwolf" target="_top" class="tour-card bg-1v1-loan">
                <i class="fa-solid fa-crosshairs"></i>
                <span>1 v 1 Lone wolf</span>
            </a>

            <a href="match_list.php?category=2v2" target="_top" class="tour-card bg-2v2">
                <i class="fa-solid fa-user-group"></i>
                <span>2 v 2 Match</span>
            </a>
            
            <!-- NEW: 2v2 Loanwolf -->
            <a href="match_list.php?category=2v2_loanwolf" target="_top" class="tour-card bg-2v2-loan">
                <i class="fa-solid fa-hand-fist"></i>
                <span>2 v 2 Lone wolf</span>
            </a>

            <a href="match_list.php?category=3v3" target="_top" class="tour-card bg-3v3">
                <i class="fa-solid fa-users"></i>
                <span>3 v 3 Match</span>
            </a>

            <a href="match_list.php?category=4v4" target="_top" class="tour-card bg-4v4">
                <i class="fa-solid fa-skull-crossbones"></i>
                <span>4 v 4 Clash</span>
            </a>

            <a href="match_list.php?category=6v6" target="_top" class="tour-card bg-6v6">
                <i class="fa-solid fa-users-between-lines"></i>
                <span>6 v 6 Match</span>
            </a>

            <a href="match_list.php?category=rank" target="_top" class="tour-card bg-big">
                <i class="fa-solid fa-crown"></i>
                <span>Classic Rank Tournament</span>
            </a>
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

</body>
</html>