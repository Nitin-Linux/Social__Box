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

        .mobile-container { background-color: var(--bg-color); min-height: 100vh; overflow-y: auto; overflow-x: hidden; }
        .mobile-container::-webkit-scrollbar { display: none; }

        /* --- Premium Top Header --- */
        .app-top-header {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
            padding: 25px 20px 30px 20px;
            color: var(--white);
            position: relative;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(26,107,240,0.2);
            margin-bottom: 25px;
        }

        .back-btn { position: absolute; left: 20px; color: var(--white); font-size: 20px; text-decoration: none; padding: 5px; }
        .app-top-header h2 { font-size: 18px; font-weight: 700; letter-spacing: 0.5px; margin: 0; }

        .content-area { padding: 0 20px 30px; }

        /* Messages */
        .msg-box { padding: 12px; border-radius: 12px; font-size: 13px; text-align: center; margin-bottom: 20px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px;}
        .error-msg { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }
        .success-msg { background: #d1fae5; color: #059669; border: 1px solid #6ee7b7; }

        /* --- Main Card --- */
        .settings-card {
            background: var(--white);
            border-radius: 16px;
            padding: 25px 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            margin-bottom: 20px;
            border: 1px solid #f1f5f9;
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i { color: var(--primary-blue); font-size: 18px;}

        /* Input Fields */
        .form-group { margin-bottom: 18px; }
        .input-label { font-size: 12px; font-weight: 600; margin-bottom: 8px; color: var(--text-muted); display: block; text-transform: uppercase; }
        
        .input-wrapper { 
            background-color: var(--bg-color); border: 1.5px solid #cbd5e1; border-radius: 12px; 
            display: flex; align-items: center; padding: 0 14px; height: 50px; transition: all 0.2s; 
        }
        .input-wrapper:focus-within { border-color: var(--primary-blue); box-shadow: 0 3px 10px rgba(26, 107, 240, 0.1); background-color: var(--white); }
        
        .input-icon { color: #94a3b8; font-size: 16px; margin-right: 12px; width: 20px; text-align: center; }
        .input-wrapper:focus-within .input-icon { color: var(--primary-blue); }

        .input-wrapper input { 
            flex: 1; background: transparent; border: none; color: var(--text-dark); 
            font-size: 14.5px; outline: none; font-weight: 600; width: 100%;
        }
        .input-wrapper input::placeholder { color: #94a3b8; font-weight: 400; }
        
        .toggle-password { color: #94a3b8; cursor: pointer; padding: 5px; font-size: 15px; transition: 0.2s;}
        .toggle-password:active { color: var(--primary-blue); }

        .btn-save { 
            width: 100%; background: var(--primary-blue); color: white; border: none; 
            border-radius: 12px; padding: 15px; font-size: 16px; font-weight: 700; 
            cursor: pointer; margin-top: 10px; transition: 0.2s; box-shadow: 0 4px 15px rgba(26, 107, 240, 0.25); 
        }
        .btn-save:active { transform: scale(0.98); }

        /* --- Forgot Password Section (Bottom) --- */
        .forgot-box {
            background: rgba(245, 158, 11, 0.05);
            border: 1px dashed rgba(245, 158, 11, 0.4);
            border-radius: 16px;
            padding: 20px;
            text-align: center;
        }

        .forgot-box h4 {
            font-size: 14px;
            color: #d97706;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .forgot-box p {
            font-size: 12px;
            color: #92400e;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .btn-reset-link {
            background: var(--white);
            color: #d97706;
            border: 1.5px solid #d97706;
            border-radius: 10px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-reset-link:active { background: #d97706; color: var(--white); }

    </style>
</head>
<body>
    <div class="mobile-container">
        
        <!-- Premium Header -->
        <header class="app-top-header">
            <!-- Tumhari Request: Back aane par ran.php par bhejna -->
            <a href="ran.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
            <h2>Change Password</h2>
        </header>

        <div class="content-area">

                        
            <!-- 1. Change Password Form -->
            <div class="settings-card">
                <div class="card-title"><i class="fa-solid fa-unlock-keyhole"></i> Update Security</div>
                
                <form action="" method="POST">
                    <input type="hidden" name="action" value="update_password">
                    
                    <div class="form-group">
                        <label class="input-label">Current Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input type="password" name="current_password" id="curr_pass" placeholder="Enter current password" required>
                            <i class="fa-regular fa-eye-slash toggle-password" onclick="togglePass('curr_pass', this)"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="input-label">New Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-key input-icon"></i>
                            <input type="password" name="new_password" id="new_pass" placeholder="Enter new password" required>
                            <i class="fa-regular fa-eye-slash toggle-password" onclick="togglePass('new_pass', this)"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="input-label">Confirm New Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-check-double input-icon"></i>
                            <input type="password" name="confirm_password" id="conf_pass" placeholder="Confirm new password" required>
                            <i class="fa-regular fa-eye-slash toggle-password" onclick="togglePass('conf_pass', this)"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn-save">Save New Password</button>
                </form>
            </div>

            <!-- 2. Forgot Password Alert Box -->
            <div class="forgot-box">
                <h4><i class="fa-solid fa-circle-question"></i> Forgot Current Password?</h4>
                <p>If you don't remember your current password, we can send a secure reset link directly to your email (<b>rishin707@gmail.com</b>).</p>
                
                <form action="" method="POST">
                    <input type="hidden" name="action" value="send_reset_link">
                    <button type="submit" class="btn-reset-link">
                        <i class="fa-solid fa-envelope-circle-check"></i> Send Reset Link
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- Toggle Password Script -->
    <script>
        function togglePass(id, icon) {
            var input = document.getElementById(id);
            if(input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>