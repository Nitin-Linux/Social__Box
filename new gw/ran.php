<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Yahan se humara Size, Meta aur Global Design aayega -->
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
        /* PAGE SPECIFIC CSS (Sirf App Container Ke Liye) */
        
        /* Mobile container ko yahan thoda modify karenge taaki scrolling lock ho jaye 
           aur sirf iframe ke andar scroll ho (Ekdam real app jaisa) */
        .mobile-container {
            overflow: hidden !important; 
            background-color: #f4f6f9;
        }

        /* --- Iframe (Perfectly Adjusted inside mobile-container) --- */
        #app-iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            /* 75px niche wale bar ki height hai, iframe ko 75px upar tak hi rakha hai */
            height: calc(100% - 75px - env(safe-area-inset-bottom, 0px)); 
            border: none;
            background-color: #f4f6f9;
            display: block;
            /* --- YAHAN ANIMATION ADD KIYA HAI --- */
            transition: opacity 0.25s ease-in-out;
            opacity: 1;
        }

        /* --- Bottom Navigation (Ekdam Fixed & Safe inside container) --- */
        .bottom-nav {
            position: absolute; /* 'Fixed' ki jagah 'Absolute' use kiya taki 414px ke bahar na nikle */
            bottom: 0;
            left: 0;
            width: 100%;
            height: 75px; 
            background: #ffffff;
            display: flex;
            justify-content: space-around;
            align-items: center; 
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            z-index: 1000;
            padding-bottom: env(safe-area-inset-bottom); 
        }

        .nav-item {
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            width: 25%;
            height: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-item i {
            font-size: 22px;
            margin-bottom: 5px;
            transition: transform 0.3s ease;
        }

        .nav-item span {
            font-size: 11px;
            font-weight: 500;
        }

        /* Active State */
        .nav-item {
            cursor: pointer;
            transition: transform 0.15s ease, color 0.3s ease;
        }
        .nav-item:active { transform: scale(0.88); }

        .nav-item.active {
            color: var(--primary-blue, #1664fb);
            animation: navPop 0.3s ease;
        }

        @keyframes navPop {
            0% { transform: scale(1); }
            50% { transform: scale(1.15); }
            100% { transform: scale(1); }
        }

        .nav-item.active i {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

    <!-- Yahan se Body start hogi, Size 'mobile-container' header.php ki CSS se control hoga -->
    <div class="mobile-container">

        <!-- Yahan Par Default Home Page (tournament.php) Load Hoga -->
        <iframe id="app-iframe" src="tournament.php"></iframe>

        <!-- Niche Ka Navigation Bar -->
        <nav class="bottom-nav">
            <!-- 1. Home => Loads tournament.php -->
            <div class="nav-item active" onclick="loadInternal('tournament.php', this)">
                <i class="fa-solid fa-house"></i>
                <span>Home</span>
            </div>
            
            <!-- 2. Matches => Loads live.php -->
            <div class="nav-item" onclick="loadInternal('live.php', this)">
                <i class="fa-solid fa-trophy"></i>
                <span>Matches</span>
            </div>
            
            <!-- 3. Wallet => Loads wallet.php -->
            <div class="nav-item" onclick="loadInternal('wallet.php', this)">
                <i class="fa-solid fa-wallet"></i>
                <span>Wallet</span>
            </div>
            
            <!-- 4. Account => Loads account.php -->
            <div class="nav-item" onclick="loadInternal('account.php', this)">
                <i class="fa-solid fa-user"></i>
                <span>Account</span>
            </div>
        </nav>

    </div> <!-- Close .mobile-container -->

    <!-- Iframe Change Karne Ka Script (Updated for Smooth Transition) -->
    <script>
        function loadInternal(targetUrl, element) {
            let iframe = document.getElementById('app-iframe');
            
            // Agar user same page par click kar de toh wapas load mat karo (Prevent blink)
            let currentUrl = iframe.src.split('/').pop();
            if (currentUrl === targetUrl) return; 

            // 1. Sabhi buttons se blue color (active) hatao
            document.querySelectorAll('.nav-item').forEach(function(item) {
                item.classList.remove('active');
            });
            
            // 2. Jispe click kiya usko blue (active) karo
            element.classList.add('active');

            // 3. Iframe ko smooth fade out karo
            iframe.style.opacity = '0';
            
            // 4. Fade out hone ke liye 250ms (0.25 sec) wait karo aur fir src change karo
            setTimeout(function() {
                iframe.src = targetUrl;
            }, 250);

            // 5. Jaise hi naya page iframe me load ho jaye, usko wapas fade in kardo
            iframe.onload = function() {
                iframe.style.opacity = '1';
            };
        }
    </script>
</body>
</html>