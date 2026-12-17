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
            --bg-color: #f4f6f9;  /* App's matching light background */
            --white: #ffffff;
            --text-dark: #1e293b;
        }

        .mobile-container {
            background-color: var(--bg-color);
            min-height: 100vh;
            overflow-y: auto;
            position: relative;
        }

        /* --- Top Navigation --- */
        .top-nav {
            display: flex;
            align-items: center;
            padding: 20px 20px 10px 20px;
            margin-bottom: 10px;
        }

        .back-btn {
            color: var(--text-dark);
            font-size: 20px;
            text-decoration: none;
            margin-right: 15px;
            width: 30px;
            display: flex;
            align-items: center;
        }

        .top-nav h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .content-area {
            padding: 10px 20px 40px;
        }

        /* --- Custom CSS Poster Card (From Screenshot) --- */
        .support-poster {
            background: linear-gradient(135deg, #1a6bf0, #38bdf8);
            border-radius: 20px;
            padding: 35px 25px;
            color: var(--white);
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(26,107,240,0.3);
            margin-bottom: 30px;
        }

        /* Decorative Background Circles */
        .support-poster::before {
            content: ''; position: absolute;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            top: -60px; right: -60px;
        }
        .support-poster::after {
            content: ''; position: absolute;
            width: 120px; height: 120px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            bottom: -30px; left: 40px;
        }

        /* Poster Content */
        .poster-content { position: relative; z-index: 10; }
        
        .poster-content h1 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .poster-content p {
            font-size: 13px;
            font-weight: 500;
            opacity: 0.95;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Top Right Icon in Poster */
        .poster-icon {
            position: absolute;
            top: 25px;
            right: 25px;
            font-size: 45px;
            color: rgba(255,255,255,0.9);
            z-index: 10;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.2));
        }

        /* --- Colorful Action Buttons --- */
        .support-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 18px;
            border-radius: 30px; /* Fully rounded pill shape */
            font-size: 16px;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
            margin-bottom: 15px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .support-btn:active { transform: scale(0.97); }

        .support-btn i { font-size: 20px; }

        /* Button Colors */
        .btn-chat { 
            background: linear-gradient(135deg, #f59e0b, #d97706); 
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3); 
        }
        .btn-tg { 
            background: linear-gradient(135deg, #3b82f6, #1d4ed8); 
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3); 
        }
        .btn-wa { 
            background: linear-gradient(135deg, #10b981, #059669); 
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3); 
        }

        /* --- Footer Security Badge --- */
        .security-badge {
            text-align: center;
            margin-top: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
        }
        .security-badge i { color: var(--success); font-size: 14px; }

    </style>
</head>
<body>

    <div class="mobile-container">
        
        <!-- Navigation -->
        <div class="top-nav">
            <a href="ran.php" class="back-btn"><i class="fa-solid fa-chevron-left"></i></a>
            <h3>Support Center</h3>
        </div>

        <div class="content-area">

            <!-- Premium CSS Poster Card -->
            <div class="support-poster">
                <i class="fa-solid fa-headset poster-icon"></i>
                <div class="poster-content">
                    <h1>Gw Esports<br>24/7 Support</h1>
                    <p>Fast, Secure & Premium Assistance <i class="fa-solid fa-fire" style="color: #fef08a;"></i></p>
                </div>
            </div>

            <!-- Support Action Buttons -->
            <a href="https://demo1.xo.je" target="_blank" class="support-btn btn-chat">
                <i class="fa-solid fa-bolt"></i> Live Chat Support
            </a>

            <a href="https://t.me/gwesports" target="_blank" class="support-btn btn-tg">
                <i class="fa-brands fa-telegram"></i> Telegram Support
            </a>

            <a href="https://wa.me/910000000000" target="_blank" class="support-btn btn-wa">
                <i class="fa-brands fa-whatsapp"></i> WhatsApp Support
            </a>

            <!-- Security Badge -->
            <div class="security-badge">
                <i class="fa-solid fa-shield-halved"></i> 100% Safe and Secure Official Support
            </div>

        </div>
    </div>

</body>
</html>