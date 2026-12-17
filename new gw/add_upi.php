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
            --upi-purple: #8b5cf6;
        }

        .mobile-container {
            background-color: var(--white);
            min-height: 100vh;
        }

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
        .app-top-header h2 { font-size: 18px; font-weight: 700; letter-spacing: 0.5px; }

        /* Content Area */
        .content-area {
            padding: 0 25px 30px;
        }

        /* Error Alert */
        .error-box { 
            background: #fee2e2; border: 1px solid #fca5a5; color: var(--danger); 
            padding: 14px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 20px; 
            display: flex; align-items: center; gap: 10px; 
        }

        /* Input Fields */
        .form-group { margin-bottom: 22px; }
        .input-label { font-size: 13px; font-weight: 600; margin-bottom: 8px; color: var(--text-muted); display: block; text-transform: uppercase; }
        
        .input-wrapper { 
            background-color: var(--bg-color); border: 1.5px solid #cbd5e1; border-radius: 12px; 
            display: flex; align-items: center; padding: 6px 14px; transition: all 0.2s; 
        }
        
        /* Change focus color specifically for UPI theme */
        .input-wrapper:focus-within { border-color: var(--upi-purple); box-shadow: 0 3px 10px rgba(139, 92, 246, 0.1); background-color: var(--white); }
        
        /* Colorful Icons */
        .icon-box { width: 36px; height: 36px; border-radius: 10px; display: flex; justify-content: center; align-items: center; font-size: 16px; margin-right: 12px; flex-shrink: 0; color: var(--white); box-shadow: 0 2px 8px rgba(0,0,0,0.1);}
        .icon-user { background: linear-gradient(135deg, #10b981, #059669); }
        .icon-upi { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
        .icon-confirm { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }

        .input-content { flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .input-content input { 
            width: 100%; background: transparent; border: none; color: var(--text-dark); 
            font-size: 14.5px; outline: none; font-weight: 600; padding: 6px 0;
        }
        .input-content input::placeholder { color: #94a3b8; font-weight: 400; font-size: 14px; }

        /* Submit Button (Purple Gradient for UPI) */
        .btn-submit { 
            width: 100%; background: linear-gradient(135deg, #8b5cf6, #6d28d9); color: white; border: none; 
            border-radius: 12px; padding: 16px; font-size: 16px; font-weight: 700; 
            display: flex; justify-content: center; align-items: center; cursor: pointer; 
            margin-top: 30px; transition: 0.2s; box-shadow: 0 4px 15px rgba(139, 92, 246, 0.25); gap: 8px;
        }
        .btn-submit:active { transform: scale(0.98); }
        .btn-submit:hover { filter: brightness(1.1); }

    </style>
</head>
<body>

<div class="mobile-container">
    
    <!-- Premium Header -->
    <header class="app-top-header">
        <a href="withdraw.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
        <h2>Add UPI ID</h2>
    </header>

    <div class="content-area">
        <!-- Error Display -->
        <div class="error-box" id="errorBox" style="display: none;">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span id="errorMsg"></span>
        </div>
        
        <form action="" method="POST" onsubmit="return validateForm(event)">
            <input type="hidden" name="action" value="save_upi">

            <div class="form-group">
                <label class="input-label">Account Holder Name</label>
                <div class="input-wrapper">
                    <div class="icon-box icon-user"><i class="fa-solid fa-user-tag"></i></div>
                    <div class="input-content">
                        <input type="text" name="account_name" placeholder="Enter your full name" required autocomplete="off">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="input-label">UPI ID</label>
                <div class="input-wrapper">
                    <div class="icon-box icon-upi"><i class="fa-solid fa-at"></i></div>
                    <div class="input-content">
                        <input type="text" id="upi_1" name="upi_id" placeholder="e.g. mobile@paytm" required autocomplete="off">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="input-label">Confirm UPI ID</label>
                <div class="input-wrapper">
                    <div class="icon-box icon-confirm"><i class="fa-solid fa-check-double"></i></div>
                    <div class="input-content">
                        <input type="text" id="upi_2" name="confirm_upi" placeholder="Enter UPI ID again" required autocomplete="off">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-shield-halved"></i> Save UPI ID
            </button>
        </form>
    </div>
</div>

<script>
    // --- Frontend Validation Logic ---
    function validateForm(e) {
        let upi1 = document.getElementById('upi_1').value.trim();
        let upi2 = document.getElementById('upi_2').value.trim();
        let errorBox = document.getElementById('errorBox');
        let errorMsg = document.getElementById('errorMsg');

        // Check if UPI matches
        if (upi1 !== upi2) {
            errorMsg.innerText = "UPI IDs do not match!";
            errorBox.style.display = 'flex';
            e.preventDefault(); // Stop submission
            return false;
        }

        // Must contain '@'
        if (!upi1.includes('@')) {
            errorMsg.innerText = "Please enter a valid UPI ID (e.g. name@bank).";
            errorBox.style.display = 'flex';
            e.preventDefault(); 
            return false;
        }

        return true; 
    }
</script>
</body>
</html>