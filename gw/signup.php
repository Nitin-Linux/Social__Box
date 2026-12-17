<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Humara size, meta aur icon design yahan se load hoga -->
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
        /* PAGE SPECIFIC CSS */
        :root {
            --primary-blue: #1664fb;
            --hover-blue: #0d54d9;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --bg-light: #f8fafc;
            --input-border: #cbd5e1;
        }

        .header-ui { background: linear-gradient(135deg, #093b8e 0%, #1664fb 100%); padding: 30px 20px 35px; text-align: center; color: white; position: relative; border-bottom-left-radius: 50% 12%; border-bottom-right-radius: 50% 12%; margin-bottom: 20px; z-index: 1; flex-shrink: 0; }
        .header-ui::before { content: ''; position: absolute; top: -20px; right: -20px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 60%); border-radius: 50%; z-index: -1; }
        .logo-container { display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .custom-logo { width: 55px; height: 55px; object-fit: contain; filter: drop-shadow(0px 3px 5px rgba(0,0,0,0.4)); margin-bottom: 4px; }
        .header-ui h1 { font-size: 22px; font-weight: 700; letter-spacing: 0.5px; text-shadow: 1px 2px 4px rgba(0,0,0,0.2); }
        .header-ui p { font-size: 11px; color: #e2e8f0; letter-spacing: 1.2px; font-weight: 300; text-transform: uppercase; }

        .form-section { padding: 0 25px; display: flex; flex-direction: column; justify-content: center; flex: 1; padding-bottom: 20px; }
        .title-area { text-align: center; margin-bottom: 18px; }
        .title-area h2 { color: var(--text-dark); font-size: 22px; font-weight: 700; margin-bottom: 4px; }
        .title-area p { color: var(--text-light); font-size: 12px; line-height: 1.4; padding: 0 10px; }
        
        form { display: flex; flex-direction: column; gap: 14px; }
        .input-group { position: relative; }
        .input-wrapper { display: flex; align-items: center; border: 1.5px solid var(--input-border); border-radius: 12px; padding: 0 14px; height: 48px; background-color: var(--bg-light); transition: all 0.3s ease; }
        .input-wrapper:hover { border-color: #94a3b8; }
        .input-wrapper:focus-within { border-color: var(--primary-blue); background-color: #ffffff; box-shadow: 0 3px 10px rgba(22, 100, 251, 0.1); }
        .input-wrapper i { color: #64748b; font-size: 16px; min-width: 30px; transition: color 0.3s ease; }
        .input-wrapper:focus-within i { color: var(--primary-blue); }
        .input-wrapper input { flex: 1; border: none; outline: none; background: transparent; font-size: 14px; color: var(--text-dark); padding-left: 6px; width: 100%; }
        .input-wrapper input::placeholder { color: #94a3b8; font-weight: 400; }
        
        /* User ko exact length nahi bata rahe, sirf generic helper text rakha hai */
        .helper-text { font-size: 10px; color: #94a3b8; margin-top: 4px; margin-left: 14px; display: block; }
        
        .toggle-password { cursor: pointer; color: #94a3b8 !important; padding: 5px; transition: color 0.2s; }
        .toggle-password:hover { color: var(--text-dark) !important; }

        /* Terms and Conditions Checkbox */
        .terms-group { display: flex; align-items: center; gap: 8px; margin-top: 5px; padding: 0 5px; }
        .terms-group input[type="checkbox"] { accent-color: var(--primary-blue); width: 16px; height: 16px; cursor: pointer; }
        .terms-group label { font-size: 11.5px; color: var(--text-light); cursor: pointer; }
        .terms-group label a { color: var(--primary-blue); text-decoration: none; font-weight: 600; transition: color 0.3s ease; }
        .terms-group label a:hover { color: var(--hover-blue); text-decoration: underline; }

        .btn-submit { background-color: var(--primary-blue); color: white; border: none; border-radius: 12px; height: 50px; font-size: 15px; font-weight: 600; display: flex; justify-content: center; align-items: center; gap: 8px; cursor: pointer; margin-top: 8px; box-shadow: 0 4px 12px rgba(22, 100, 251, 0.25); transition: all 0.3s ease; }
        .btn-submit:active { transform: scale(0.97); }
        .btn-submit:hover { background-color: var(--hover-blue); box-shadow: 0 6px 16px rgba(22, 100, 251, 0.35); }
        
        .footer-link { text-align: center; margin-top: 20px; font-size: 13.5px; color: var(--text-light); }
        .footer-link a { color: var(--primary-blue); font-weight: 600; text-decoration: none; margin-left: 5px; transition: color 0.3s ease; }
        .footer-link a:hover { color: var(--hover-blue); text-decoration: underline; }

        .error-msg { background-color: #fee2e2; color: #dc2626; padding: 12px; border-radius: 10px; font-size: 13px; text-align: center; margin-bottom: 15px; border: 1px solid #f87171; font-weight: 500;}

        @media (max-height: 650px) {
            .header-ui { padding: 20px 20px 25px; margin-bottom: 10px; }
            .custom-logo { width: 45px; height: 45px; }
            .form-section { padding: 0 20px; }
            form { gap: 10px; }
            .input-wrapper { height: 44px; }
            .btn-submit { height: 46px; }
            .title-area { margin-bottom: 10px; }
            .footer-link { margin-top: 10px; margin-bottom: 10px; }
        }
    </style>
</head>
<body>

    <!-- Main Mobile Container Header file se derive hoga -->
    <div class="mobile-container">
        
        <!-- Top UI (Blue portion) -->
        <div class="header-ui">
            <div class="logo-container">
                <img src="icon1.png" alt="Gw esports Logo" class="custom-logo">
                <h1>Gw esports</h1>
                <p>Play • Connect • Win</p>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            
            <div class="title-area">
                <h2>Create Account</h2>
                <p>Join the community and start your journey with Gw esports!</p>
            </div>

            <!-- Error Message Box -->
            
            <form action="signup.php" method="POST">
                
                <!-- Full Name (Username) -->
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fa-regular fa-user"></i>
                        <input type="text" name="username" placeholder="Full Name" required autocomplete="name" value="">
                    </div>
                </div>

                <!-- Email -->
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="email" name="email" placeholder="Email Address" required autocomplete="email" value="">
                    </div>
                </div>

                <!-- Game UID -->
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fa-solid fa-gamepad"></i>
                        <input type="number" name="game_uid" placeholder="Game UID" required value="">
                    </div>
                    <!-- Helper Text me exact digit nahi bataya, bas example de diya -->
                    <span class="helper-text">Enter your valid in-game UID</span>
                </div>

                <!-- Set Password -->
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Set Password" required>
                        <i class="fa-regular fa-eye-slash toggle-password" id="toggleBtn" onclick="togglePassword()" title="Show/Hide Password"></i>
                    </div>
                </div>

                <!-- Terms and Conditions Checkbox -->
                <div class="terms-group">
                    <input type="checkbox" name="terms" id="terms" required>
                    <label for="terms">
                        I agree to the <a href="terms_and_conditions.php">Terms & Conditions</a>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">
                    Create Account <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>

            <!-- Bottom Link for Login -->
            <div class="footer-link">
                Already have an account? <a href="login.php">Login</a>
            </div>

        </div>

    </div>

    <!-- Script for Password visibility toggle -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleBtn');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>