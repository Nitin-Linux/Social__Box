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
        :root { --primary-blue: #1a6bf0; --hover-blue: #0d54d9; --bg-color: #f4f6f9; --text-dark: #1e293b; --text-light: #64748b; }
        .header-ui { background: linear-gradient(135deg, #093b8e 0%, #1664fb 100%); padding: 35px 20px 40px; text-align: center; color: white; position: relative; border-bottom-left-radius: 50% 12%; border-bottom-right-radius: 50% 12%; margin-bottom: 20px; z-index: 1;}
        .header-ui::before { content: ''; position: absolute; top: -20px; right: -20px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 60%); border-radius: 50%; z-index: -1; }
        .custom-logo { width: 60px; height: 60px; filter: drop-shadow(0px 3px 5px rgba(0,0,0,0.4)); margin-bottom: 4px; }
        .form-section { padding: 0 25px; flex: 1; display:flex; flex-direction:column; justify-content:center;}
        .title-area { text-align: center; margin-bottom: 30px; }
        .title-area h2 { font-size: 24px; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; }
        .title-area p { font-size: 13px; color: var(--text-light); }
        .input-wrapper { display: flex; align-items: center; border: 1.5px solid #cbd5e1; border-radius: 12px; padding: 0 14px; height: 52px; background: #fff; margin-bottom: 20px; }
        .input-wrapper:focus-within { border-color: var(--primary-blue); box-shadow: 0 3px 10px rgba(26,107,240,0.1); }
        .input-wrapper i { color: #64748b; font-size: 16px; min-width: 30px; }
        .input-wrapper input { flex: 1; border: none; outline: none; font-size: 14.5px; }
        .btn-submit { background: var(--primary-blue); color: #fff; border: none; border-radius: 12px; height: 52px; width: 100%; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-submit:active { transform: scale(0.97); }
        .msg-box { padding: 12px; border-radius: 10px; font-size: 13px; text-align: center; margin-bottom: 15px; font-weight: 500; }
        .error-msg { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }
        .success-msg { background: #d1fae5; color: #059669; border: 1px solid #6ee7b7; }
        .footer-link { text-align: center; margin-top: 25px; font-size: 14px; color: var(--text-light); }
        .footer-link a { color: var(--primary-blue); font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="mobile-container">
        <div class="header-ui">
            <img src="icon1.png" alt="Logo" class="custom-logo">
            <h1 style="font-size:24px;">Gw esports</h1>
        </div>

        <div class="form-section">
            <div class="title-area">
                <h2>Reset Password</h2>
                <p>Enter your registered email to receive a password reset link.</p>
            </div>

                        
            
            <form action="" method="POST" id="resetForm">
                <div class="input-wrapper">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" id="reset-email" placeholder="Enter Email Address" required>
                </div>
                <button type="submit" class="btn-submit" id="resetBtn">Send Reset Link</button>
            </form>

            <p id="resetMsg" style="font-size:13px; font-weight:600; margin-top:12px; text-align:center; display:none;"></p>

            <div class="footer-link">
                Remembered your password? <a href="login.php">Login</a>
            </div>
        </div>
    </div>

    <script src="gw-auth.js"></script>
    <script>
        (function () {
            const form = document.getElementById('resetForm');
            const msg = document.getElementById('resetMsg');
            const btn = document.getElementById('resetBtn');
            const original = btn.innerHTML;

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                msg.style.display = 'none';
                btn.disabled = true;
                btn.innerHTML = 'Sending <i class="fa-solid fa-spinner fa-spin"></i>';

                try {
                    const res = await fetch('https://identitytoolkit.googleapis.com/v1/accounts:sendOobCode?key=' + GW_FB.apiKey, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ requestType: 'PASSWORD_RESET', email: form.email.value.trim() })
                    });
                    const data = await res.json();
                    msg.style.display = 'block';
                    if (res.ok) {
                        msg.style.color = '#16a34a';
                        msg.innerText = 'Reset link bhej diya gaya hai! Email inbox (aur spam) check karo.';
                        btn.innerHTML = 'Sent ✓';
                        return;
                    }
                    msg.style.color = '#dc2626';
                    msg.innerText = GW.authError(data);
                    btn.disabled = false;
                    btn.innerHTML = original;
                } catch (err) {
                    msg.style.display = 'block';
                    msg.style.color = '#dc2626';
                    msg.innerText = GW.authError({ message: 'NETWORK_REQUEST_FAILED' });
                    btn.disabled = false;
                    btn.innerHTML = original;
                }
            });
        })();
    </script>
</body>
</html>