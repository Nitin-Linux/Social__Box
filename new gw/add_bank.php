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
        }

        /* Prevent background scroll when modal is open */
        body.modal-open { overflow: hidden; }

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
            display: flex; align-items: center; padding: 0 14px; height: 52px; transition: all 0.2s; 
        }
        .input-wrapper:focus-within { border-color: var(--primary-blue); box-shadow: 0 3px 10px rgba(26, 107, 240, 0.1); background-color: var(--white); }
        
        .input-icon { color: #94a3b8; font-size: 16px; margin-right: 12px; width: 20px; text-align: center; transition: 0.2s;}
        .input-wrapper:focus-within .input-icon { color: var(--primary-blue); }

        .input-wrapper input { 
            flex: 1; background: transparent; border: none; color: var(--text-dark); 
            font-size: 14.5px; outline: none; font-weight: 600; width: 100%;
        }
        .input-wrapper input::placeholder { color: #94a3b8; font-weight: 400; }
        
        .arrow-icon { color: #94a3b8; font-size: 14px; margin-left: 10px; }

        /* Submit Button */
        .btn-submit { 
            width: 100%; background-color: var(--primary-blue); color: white; border: none; 
            border-radius: 12px; padding: 16px; font-size: 16px; font-weight: 700; 
            display: flex; justify-content: center; align-items: center; cursor: pointer; 
            margin-top: 30px; transition: background 0.2s, transform 0.2s; box-shadow: 0 4px 15px rgba(26, 107, 240, 0.25); 
        }
        .btn-submit:active { transform: scale(0.98); }
        .btn-submit:hover { background-color: var(--dark-blue); }

        /* --- BANK SELECTION MODAL (Light Theme) --- */
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 1000; opacity: 0; visibility: hidden; transition: 0.3s; backdrop-filter: blur(2px); display:flex; flex-direction:column; justify-content:flex-end;}
        .modal-overlay.show { opacity: 1; visibility: visible; }
        
        .bottom-sheet { width: 100%; max-width: 414px; margin: 0 auto; background: var(--white); border-radius: 24px 24px 0 0; padding: 25px 20px; transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); transform: translateY(100%); display: flex; flex-direction: column; max-height: 85vh; }
        .modal-overlay.show .bottom-sheet { transform: translateY(0); }
        
        .sheet-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .sheet-header h3 { margin: 0; font-size: 18px; font-weight: 700; color: var(--text-dark); }
        .sheet-header i { font-size: 20px; color: var(--text-muted); cursor: pointer; padding: 5px; }
        
        .search-box { display: flex; align-items: center; background: var(--bg-color); border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; margin-bottom: 15px; transition: 0.2s;}
        .search-box:focus-within { border-color: var(--primary-blue); background: var(--white); }
        .search-box i { color: #94a3b8; font-size: 15px; margin-right: 10px; }
        .search-box input { flex: 1; background: transparent; border: none; color: var(--text-dark); outline: none; font-size: 14.5px; font-weight: 500;}
        .search-box input::placeholder { color: #94a3b8; }
        
        /* Bank List Scroll Area */
        .bank-list { list-style: none; padding: 0; margin: 0; overflow-y: auto; flex: 1; }
        .bank-list::-webkit-scrollbar { width: 4px; }
        .bank-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        
        .bank-item { display: flex; align-items: center; padding: 14px 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: 0.2s; }
        .bank-item:hover { background: #f8fafc; }
        .bank-item:last-child { border-bottom: none; }
        
        .bank-avatar { width: 35px; height: 35px; border-radius: 10px; color: var(--white); display: flex; justify-content: center; align-items: center; font-weight: 700; font-size: 14px; margin-right: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .bank-name-text { font-size: 14.5px; font-weight: 600; color: var(--text-dark); }
    </style>
</head>
<body>

<div class="mobile-container">
    
    <!-- Premium Header -->
    <header class="app-top-header">
        <a href="withdraw.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
        <h2>Add Bank Account</h2>
    </header>

    <div class="content-area">
        <!-- Error Display -->
        <div class="error-box" id="errorBox" style="display: none;">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span id="errorMsg"></span>
        </div>
        
        <form action="" method="POST" id="bankForm" onsubmit="return validateForm(event)">
            <input type="hidden" name="action" value="save_bank">
            
            <!-- Smart Bank Selection Input -->
            <div class="form-group">
                <label class="input-label">Select Bank</label>
                <div class="input-wrapper" onclick="openBankModal()" style="cursor: pointer;">
                    <i class="fa-solid fa-building-columns input-icon"></i>
                    <input type="text" id="bank_name_input" name="bank_name" placeholder="Choose your bank" readonly required style="cursor: pointer; background:transparent;">
                    <i class="fa-solid fa-chevron-down arrow-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="input-label">Account Holder Name</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user input-icon"></i>
                    <input type="text" name="account_holder_name" placeholder="Name as per bank passbook" required autocomplete="off">
                </div>
            </div>

            <div class="form-group">
                <label class="input-label">Account Number</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-hashtag input-icon"></i>
                    <input type="number" id="acc_no" name="account_number" placeholder="Enter account number" required autocomplete="off">
                </div>
            </div>

            <div class="form-group">
                <label class="input-label">IFSC Code</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-code-branch input-icon"></i>
                    <input type="text" id="ifsc" name="ifsc" placeholder="e.g. SBIN0001234" required autocomplete="off" style="text-transform: uppercase;">
                </div>
            </div>

            <button type="submit" class="btn-submit">Save Account Details <i class="fa-solid fa-arrow-right" style="margin-left:8px;"></i></button>
        </form>
    </div>
</div>

<!-- 🔥 BANK SELECTION MODAL (BOTTOM SHEET) 🔥 -->
<div class="modal-overlay" id="bankModal" onclick="closeBankModal(event)">
    <div class="bottom-sheet" onclick="event.stopPropagation()">
        <div class="sheet-header">
            <h3>Select Your Bank</h3>
            <i class="fa-solid fa-xmark" onclick="closeBankModal(event)"></i>
        </div>
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="bankSearch" onkeyup="filterBanks()" placeholder="Search bank name..." autocomplete="off">
        </div>
        <ul class="bank-list" id="bankList">
            <!-- Top Indian Banks -->
            <li class="bank-item" onclick="selectBank('State Bank of India')"><div class="bank-avatar" style="background:#2b6cb0;">1</div><div class="bank-name-text">1. State Bank of India</div></li>
            <li class="bank-item" onclick="selectBank('HDFC Bank')"><div class="bank-avatar" style="background:#1e3a8a;">2</div><div class="bank-name-text">2. HDFC Bank</div></li>
            <li class="bank-item" onclick="selectBank('ICICI Bank')"><div class="bank-avatar" style="background:#c05621;">3</div><div class="bank-name-text">3. ICICI Bank</div></li>
            <li class="bank-item" onclick="selectBank('Axis Bank')"><div class="bank-avatar" style="background:#90278e;">4</div><div class="bank-name-text">4. Axis Bank</div></li>
            <li class="bank-item" onclick="selectBank('Punjab National Bank')"><div class="bank-avatar" style="background:#b7791f;">5</div><div class="bank-name-text">5. Punjab National Bank</div></li>
            <li class="bank-item" onclick="selectBank('Bank of Baroda')"><div class="bank-avatar" style="background:#ea580c;">6</div><div class="bank-name-text">6. Bank of Baroda</div></li>
            <li class="bank-item" onclick="selectBank('Kotak Mahindra Bank')"><div class="bank-avatar" style="background:#b91c1c;">7</div><div class="bank-name-text">7. Kotak Mahindra Bank</div></li>
            <li class="bank-item" onclick="selectBank('Canara Bank')"><div class="bank-avatar" style="background:#1d4ed8;">8</div><div class="bank-name-text">8. Canara Bank</div></li>
            <li class="bank-item" onclick="selectBank('Union Bank of India')"><div class="bank-avatar" style="background:#15803d;">9</div><div class="bank-name-text">9. Union Bank of India</div></li>
            <li class="bank-item" onclick="selectBank('Bank of India')"><div class="bank-avatar" style="background:#4338ca;">10</div><div class="bank-name-text">10. Bank of India</div></li>
            <li class="bank-item" onclick="selectBank('Central Bank of India')"><div class="bank-avatar" style="background:#0369a1;">11</div><div class="bank-name-text">11. Central Bank of India</div></li>
            <li class="bank-item" onclick="selectBank('Indian Bank')"><div class="bank-avatar" style="background:#047857;">12</div><div class="bank-name-text">12. Indian Bank</div></li>
            <li class="bank-item" onclick="selectBank('IndusInd Bank')"><div class="bank-avatar" style="background:#9a3412;">13</div><div class="bank-name-text">13. IndusInd Bank</div></li>
            <li class="bank-item" onclick="selectBank('Yes Bank')"><div class="bank-avatar" style="background:#0284c7;">14</div><div class="bank-name-text">14. Yes Bank</div></li>
            <li class="bank-item" onclick="selectBank('IDBI Bank')"><div class="bank-avatar" style="background:#4d7c0f;">15</div><div class="bank-name-text">15. IDBI Bank</div></li>
            <li class="bank-item" onclick="selectBank('UCO Bank')"><div class="bank-avatar" style="background:#be123c;">16</div><div class="bank-name-text">16. UCO Bank</div></li>
            <li class="bank-item" onclick="selectBank('Federal Bank')"><div class="bank-avatar" style="background:#3730a3;">17</div><div class="bank-name-text">17. Federal Bank</div></li>
            <li class="bank-item" onclick="selectBank('Indian Overseas Bank')"><div class="bank-avatar" style="background:#be185d;">18</div><div class="bank-name-text">18. Indian Overseas Bank</div></li>
            <li class="bank-item" onclick="selectBank('Bandhan Bank')"><div class="bank-avatar" style="background:#0f766e;">19</div><div class="bank-name-text">19. Bandhan Bank</div></li>
            <li class="bank-item" onclick="selectBank('Paytm Payments Bank')"><div class="bank-avatar" style="background:#00baf2;">20</div><div class="bank-name-text">20. Paytm Payments Bank</div></li>
            <li class="bank-item" onclick="selectBank('Airtel Payments Bank')"><div class="bank-avatar" style="background:#e53935;">21</div><div class="bank-name-text">21. Airtel Payments Bank</div></li>
            <li class="bank-item" onclick="selectBank('Jio Payments Bank')"><div class="bank-avatar" style="background:#0f4a8a;">22</div><div class="bank-name-text">22. Jio Payments Bank</div></li>
        </ul>
    </div>
</div>

<script>
    // --- Frontend Validation Logic ---
    function validateForm(e) {
        let accNo = document.getElementById('acc_no').value.trim();
        let ifsc = document.getElementById('ifsc').value.trim();
        let errorBox = document.getElementById('errorBox');
        let errorMsg = document.getElementById('errorMsg');

        // Validation for Account Number (Min 9 Digits)
        if (accNo.length < 9) {
            errorMsg.innerText = "Please enter a valid 9+ digit Account Number.";
            errorBox.style.display = 'flex';
            e.preventDefault(); 
            return false;
        }

        // Validation for IFSC Code (Min 5 Chars)
        if (ifsc.length < 5) {
            errorMsg.innerText = "Please enter a valid IFSC Code.";
            errorBox.style.display = 'flex';
            e.preventDefault(); 
            return false;
        }

        return true; 
    }

    // --- Modal Logic ---
    const modal = document.getElementById('bankModal');
    const searchInput = document.getElementById('bankSearch');

    function openBankModal() {
        document.body.classList.add('modal-open');
        modal.classList.add('show');
        searchInput.value = ''; 
        filterBanks(); 
        setTimeout(() => searchInput.focus(), 100);
    }

    function closeBankModal(e) {
        if(e) e.preventDefault();
        document.body.classList.remove('modal-open');
        modal.classList.remove('show');
    }

    function selectBank(bankName) {
        document.getElementById('bank_name_input').value = bankName;
        closeBankModal();
    }

    // --- Search Logic ---
    function filterBanks() {
        let input = searchInput.value.toLowerCase();
        let items = document.querySelectorAll('.bank-item');
        
        items.forEach(item => {
            let text = item.querySelector('.bank-name-text').innerText.toLowerCase();
            if (text.indexOf(input) > -1) {
                item.style.display = "flex";
            } else {
                item.style.display = "none";
            }
        });
    }
</script>
</body>
</html>