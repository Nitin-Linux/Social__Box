<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Yahan humne Header (Size, Title, Favicon) ko include kar liya -->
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
        /* PAGE SPECIFIC CSS (Sirf Login Page ke Designs) */
        :root {
            --primary-blue: #1664fb;
            --hover-blue: #0d54d9;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --bg-light: #f8fafc;
            --input-border: #cbd5e1;
        }

        .header-ui { background: linear-gradient(135deg, #093b8e 0%, #1664fb 100%); padding: 35px 20px 40px; text-align: center; color: white; position: relative; border-bottom-left-radius: 50% 12%; border-bottom-right-radius: 50% 12%; margin-bottom: 20px; z-index: 1; flex-shrink: 0; }
        .header-ui::before { content: ''; position: absolute; top: -20px; right: -20px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 60%); border-radius: 50%; z-index: -1; }
        .logo-container { display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .custom-logo { width: 60px; height: 60px; object-fit: contain; filter: drop-shadow(0px 3px 5px rgba(0,0,0,0.4)); margin-bottom: 4px; }
        .header-ui h1 { font-size: 24px; font-weight: 700; letter-spacing: 0.5px; text-shadow: 1px 2px 4px rgba(0,0,0,0.2); }
        .header-ui p { font-size: 11px; color: #e2e8f0; letter-spacing: 1.2px; font-weight: 300; text-transform: uppercase; }

        .form-section { padding: 0 25px 20px; display: flex; flex-direction: column; justify-content: center; flex: 1; }
        .title-area { text-align: center; margin-bottom: 30px; }
        .title-area h2 { color: var(--text-dark); font-size: 24px; font-weight: 700; margin-bottom: 6px; }
        .title-area p { color: var(--text-light); font-size: 13px; line-height: 1.4; padding: 0 10px; }
        
        form { display: flex; flex-direction: column; gap: 16px; }
        .input-group { position: relative; }
        .input-wrapper { display: flex; align-items: center; border: 1.5px solid var(--input-border); border-radius: 12px; padding: 0 14px; height: 52px; background-color: var(--bg-light); transition: all 0.3s ease; }
        .input-wrapper:hover { border-color: #94a3b8; }
        .input-wrapper:focus-within { border-color: var(--primary-blue); background-color: #ffffff; box-shadow: 0 3px 10px rgba(22, 100, 251, 0.1); }
        .input-wrapper i { color: #64748b; font-size: 16px; min-width: 30px; transition: color 0.3s ease; }
        .input-wrapper:focus-within i { color: var(--primary-blue); }
        .input-wrapper input { flex: 1; border: none; outline: none; background: transparent; font-size: 14.5px; color: var(--text-dark); padding-left: 6px; width: 100%; }
        .input-wrapper input::placeholder { color: #94a3b8; font-weight: 400; }
        
        .toggle-password { cursor: pointer; color: #94a3b8 !important; padding: 5px; transition: color 0.2s; }
        .toggle-password:hover { color: var(--text-dark) !important; }

        /* Remember Me & Forgot Password */
        .form-options { display: flex; justify-content: space-between; align-items: center; padding: 0 5px; margin-top: -5px; }
        .remember-me { display: flex; align-items: center; gap: 6px; font-size: 12.5px; color: var(--text-light); cursor: pointer; }
        .remember-me input[type="checkbox"] { accent-color: var(--primary-blue); width: 15px; height: 15px; cursor: pointer; }
        .forgot-password a { color: var(--primary-blue); font-size: 12.5px; font-weight: 500; text-decoration: none; transition: color 0.3s ease; }
        .forgot-password a:hover { color: var(--hover-blue); text-decoration: underline; }

        .btn-submit { background-color: var(--primary-blue); color: white; border: none; border-radius: 12px; height: 52px; font-size: 16px; font-weight: 600; display: flex; justify-content: center; align-items: center; gap: 10px; cursor: pointer; margin-top: 10px; box-shadow: 0 4px 12px rgba(22, 100, 251, 0.25); transition: all 0.3s ease; }
        .btn-submit:active { transform: scale(0.97); }
        .btn-submit:hover { background-color: var(--hover-blue); box-shadow: 0 6px 16px rgba(22, 100, 251, 0.35); }
        
        .footer-link { text-align: center; margin-top: 25px; font-size: 14px; color: var(--text-light); }
        .footer-link a { color: var(--primary-blue); font-weight: 600; text-decoration: none; margin-left: 5px; transition: color 0.3s ease; }
        .footer-link a:hover { color: var(--hover-blue); text-decoration: underline; }

        .error-msg { background-color: #fee2e2; color: #dc2626; padding: 12px; border-radius: 10px; font-size: 13px; text-align: center; margin-bottom: 15px; border: 1px solid #f87171; font-weight: 500;}

        @media (max-height: 600px) {
            .header-ui { padding: 25px 20px 30px; margin-bottom: 10px; }
            .custom-logo { width: 50px; height: 50px; }
            .title-area { margin-bottom: 20px; }
            form { gap: 12px; }
            .input-wrapper { height: 48px; }
            .btn-submit { height: 48px; }
        }
    </style>
</head>
<body>

    <!-- Yahan se Body start hogi, Size 'mobile-container' header.php se CSS le raha hai -->
    <div class="mobile-container">
        
        <!-- App Logo & Top Blue UI -->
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
                <h2>Welcome Back!</h2>
                <p>Login to your account to continue your gaming journey.</p>
            </div>

            <!-- Error Message Show -->
            
            <form action="login.php" method="POST" id="loginForm">
                
                <!-- Email -->
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="text" name="email" id="login-email" placeholder="Email Address (ya admin naam)" required autocomplete="username" value="">
                    </div>
                </div>

                <!-- Password -->
                <div class="input-group">
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" id="login-password" placeholder="Password" required>
                        <i class="fa-regular fa-eye-slash toggle-password" id="toggleLoginBtn" onclick="togglePassword()" title="Show/Hide Password"></i>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password Row -->
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember_me" id="remember_me">
                        <span>Remember Me</span>
                    </label>
                    <div class="forgot-password">
                        <!-- Yahan resetpassword.php laga diya gaya hai -->
                        <a href="resetpassword.php">Forgot Password?</a>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit" id="loginBtn">
                    Login <i class="fa-solid fa-right-to-bracket"></i>
                </button>

            </form>

            <p id="loginError" style="color:#dc2626; font-size:13px; font-weight:600; margin-top:12px; text-align:center; display:none;"></p>

            <!-- Registration Link (Redirects to signup.php) -->
            <div class="footer-link">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </div>

        </div>

    </div>

    <!-- Script for showing/hiding password -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('login-password');
            const toggleIcon = document.getElementById('toggleLoginBtn');
            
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

    <!-- Real Firebase Login -->
    <script src="gw-auth.js"></script>
    <script>
        (function () {
            const remembered = localStorage.getItem(GW.REMEMBER_KEY);
            if (remembered) {
                document.getElementById('login-email').value = remembered;
                document.getElementById('remember_me').checked = true;
            }
            if (GW.user()) { window.location.href = 'ran.php'; return; }

            const form = document.getElementById('loginForm');
            const errBox = document.getElementById('loginError');
            const btn = document.getElementById('loginBtn');
            const original = btn.innerHTML;

            function showError(msg) {
                errBox.innerText = msg;
                errBox.style.display = 'block';
                btn.disabled = false;
                btn.innerHTML = original;
            }

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                errBox.style.display = 'none';
                btn.disabled = true;
                btn.innerHTML = 'Logging in <i class="fa-solid fa-spinner fa-spin"></i>';

                let email = form.email.value.trim();
                if (email.toLowerCase() === 'gwsarkarr') email = 'gwsarkarr@gwesports.in';
                const password = form.password.value;
                const remember = document.getElementById('remember_me').checked;

                try {
                    const res = await fetch('https://identitytoolkit.googleapis.com/v1/accounts:signInWithPassword?key=' + GW_FB.apiKey, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ email: email, password: password, returnSecureToken: true })
                    });
                    const data = await res.json();
                    if (!res.ok) { showError(GW.authError(data)); return; }

                    const profile = await GW.fetchProfile(data.localId);
                    if (!profile || !(profile.gameName || profile.ign)) {
                        showError('Login hua, lekin player profile missing hai. Admin se contact karo.');
                        return;
                    }
                    const gameName = profile.gameName || profile.ign || 'Player';
                    const gameUID = profile.gameUID || (typeof profile.uid === 'string' ? profile.uid : '') || '';
                    const depBal = typeof profile.depositBalance === 'number' ? profile.depositBalance
                        : (typeof profile.balance === 'number' ? profile.balance
                        : (profile.wallet && typeof profile.wallet.deposit === 'number' ? profile.wallet.deposit
                        : (typeof profile.coins === 'number' ? profile.coins : 0)));
                    const winBal = (profile.wallet && typeof profile.wallet.winning === 'number') ? profile.wallet.winning
                        : (typeof profile.winningBalance === 'number' ? profile.winningBalance
                        : (typeof profile.winningAmount === 'number' ? profile.winningAmount : 0));

                    GW.save({
                        uid: data.localId,
                        email: email,
                        gameName: gameName,
                        gameUID: gameUID,
                        role: profile.role || 'user',
                        walletBalance: typeof profile.walletBalance === 'number' ? profile.walletBalance : (depBal + winBal),
                        depositBalance: depBal,
                        winningBalance: winBal,
                        idToken: data.idToken,
                        refreshToken: data.refreshToken,
                        expiresAt: Date.now() + (Number(data.expiresIn) || 3600) * 1000
                    }, remember);

                    if (remember) localStorage.setItem(GW.REMEMBER_KEY, email);
                    else localStorage.removeItem(GW.REMEMBER_KEY);

                    btn.innerHTML = 'Welcome, ' + gameName + '!';
                    setTimeout(function () { window.location.href = 'ran.php'; }, 600);
                } catch (err) {
                    showError(GW.authError({ message: 'NETWORK_REQUEST_FAILED' }));
                }
            });
        })();
    </script>
</body>
</html>