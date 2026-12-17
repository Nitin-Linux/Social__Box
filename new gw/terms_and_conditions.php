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
</style>    
    <style>
        :root {
            --primary-blue: #1a6bf0; 
            --dark-blue: #0b45b3;
            --bg-color: #f4f6f9;
            --white: #ffffff;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border-radius: 16px;
            --gold: #f59e0b;
        }

        .mobile-container {
            background-color: var(--bg-color);
            min-height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            scroll-behavior: smooth; /* Smooth scrolling */
        }
        .mobile-container::-webkit-scrollbar { display: none; }

        /* --- NEW PREMIUM SOLID BLUE HEADER --- */
        .app-top-header {
            background: var(--primary-blue);
            padding: 20px;
            color: var(--white);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(26,107,240,0.2);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
            overflow: hidden; /* Prevents text from pushing elements outside */
        }

        .back-btn {
            color: var(--white);
            font-size: 20px;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
            flex-shrink: 0;
        }
        .back-btn:active { transform: scale(0.9); opacity: 0.8; }

        .header-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--white);
            margin: 0;
            white-space: nowrap; /* Ek hi line me rakhega */
            overflow: hidden;
            text-overflow: ellipsis; /* Bada hone par ... laga dega */
        }

        /* --- Right Nav Actions (Glassmorphism Effect for Blue BG) --- */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        /* Scroll to Info Button */
        .info-btn {
            background: rgba(255, 255, 255, 0.2);
            color: var(--white);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .info-btn:active { transform: scale(0.9); background: rgba(255, 255, 255, 0.4); }

        /* Premium Language Switcher (Adapted for Blue Header) */
        .lang-switch {
            display: flex;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 4px;
            position: relative;
            cursor: pointer;
        }

        .lang-option {
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.7);
            z-index: 2;
            transition: color 0.3s ease;
            text-align: center;
            width: 40px;
        }

        .lang-option.active {
            color: var(--primary-blue);
        }

        .lang-slider {
            position: absolute;
            top: 4px;
            left: 4px;
            width: 40px;
            height: calc(100% - 8px);
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); 
            z-index: 1;
        }

        .lang-switch[data-lang="hi"] .lang-slider {
            transform: translateX(40px); /* Moves slider to HI */
        }

        /* --- Content Area --- */
        .content-area {
            padding: 20px 20px 40px 20px;
        }

        .update-date {
            font-size: 11px;
            color: var(--primary-blue);
            background: #eff6ff;
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
            border: 1px solid #bfdbfe;
        }

        /* Terms Sections */
        .tc-section {
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
            border: 1px solid #f1f5f9;
        }

        .tc-section h4 {
            font-size: 14.5px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tc-section h4 span {
            background: linear-gradient(135deg, var(--primary-blue), #38bdf8);
            color: var(--white);
            font-size: 12px;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(26,107,240,0.3);
            flex-shrink: 0;
        }

        .tc-section p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
            font-weight: 500;
            margin: 0;
        }

        /* --- OFFICIAL BUSINESS CARD --- */
        .biz-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 20px;
            padding: 2px; /* Golden border effect */
            margin-top: 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .biz-card-inner {
            background: #ffffff;
            border-radius: 18px;
            padding: 25px 20px;
            position: relative;
            overflow: hidden;
        }

        .biz-card-inner::before {
            content: '\f19c'; /* Bank Icon */
            font-family: 'FontAwesome';
            position: absolute;
            top: -20px;
            right: -20px;
            font-size: 100px;
            color: #f8fafc;
            z-index: 0;
            transform: rotate(-15deg);
        }

        .biz-header {
            position: relative;
            z-index: 1;
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #cbd5e1;
        }
        
        .biz-header i { font-size: 30px; color: var(--gold); margin-bottom: 10px; filter: drop-shadow(0 2px 4px rgba(245,158,11,0.3));}
        .biz-header h3 { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0; text-transform: uppercase;}
        .biz-header p { font-size: 11px; color: var(--primary-blue); font-weight: 700; margin-top: 5px; text-transform: uppercase; letter-spacing: 1px;}

        .biz-row {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }
        .biz-row:last-child { margin-bottom: 0; }

        .biz-label { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;}
        .biz-value { font-size: 13.5px; font-weight: 700; color: #1e293b; line-height: 1.4;}
        .biz-value.highlight { color: var(--primary-blue); }

        /* --- Support Button (Bottom) --- */
        .support-wrapper { margin-top: 10px; }

        .support-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: var(--white);
            border-radius: 16px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 6px 20px rgba(26,107,240,0.3);
            transition: transform 0.2s;
        }
        .support-btn:active { transform: scale(0.97); }
    </style>
</head>
<body>

    <div class="mobile-container">
        
        <!-- NEW Solid Blue Navigation Header -->
        <header class="app-top-header">
            <div class="header-left">
                <!-- Javascript history back ensure karta hai ki user usi page par jaye jahan se aaya tha -->
                <a href="javascript:history.back()" class="back-btn"><i class="fa-solid fa-arrow-left"></i></a>
                <h3 class="header-title" id="page-title">Terms & Conditions</h3>
            </div>
            
            <div class="nav-actions">
                <!-- Smooth Scroll Button -->
                <div class="info-btn" onclick="scrollToBusinessInfo()" title="View Business Details">
                    <i class="fa-solid fa-building-shield"></i>
                </div>
                
                <!-- Compact Language Toggle -->
                <div class="lang-switch" id="langToggle" data-lang="en" onclick="toggleLanguage()">
                    <div class="lang-slider"></div>
                    <div class="lang-option active" id="btn-en">EN</div>
                    <div class="lang-option" id="btn-hi">HI</div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="content-area">
            <div style="text-align: center;">
                <div class="update-date" id="last-updated"><i class="fa-regular fa-clock"></i> Last Updated: 30 Sep 2026</div>
            </div>
            
            <div id="tc-content-box">
                <!-- Sections dynamically injected by Javascript -->
            </div>

            <!-- OFFICIAL BUSINESS CARD -->
            <div class="biz-card" id="business-card">
                <div class="biz-card-inner">
                    <div class="biz-header">
                        <i class="fa-solid fa-building-flag"></i>
                        <h3>GW ESPORTS</h3>
                        <p>Registered Organization Info</p>
                    </div>

                    <div class="biz-row">
                        <span class="biz-label"><i class="fa-solid fa-id-card"></i> Legal / Business Name</span>
                        <span class="biz-value">GW ESPORTS</span>
                    </div>

                    <div class="biz-row">
                        <span class="biz-label"><i class="fa-solid fa-briefcase"></i> Nature of Business</span>
                        <span class="biz-value">Other Amusement and Recreation Activities n.e.c.</span>
                    </div>

                    <div class="biz-row">
                        <span class="biz-label"><i class="fa-solid fa-barcode"></i> NIC Code</span>
                        <span class="biz-value highlight">93290</span>
                    </div>

                    <div class="biz-row">
                        <span class="biz-label"><i class="fa-solid fa-location-dot"></i> Registered Address</span>
                        <span class="biz-value">
                            8 TKW, GW ESPORTS<br>
                            Village / Town: Takharawali<br>
                            Block: Sadulsahar<br>
                            Road / Street: Ganeshgarh<br>
                            City: Sri Ganganagar<br>
                            District: Ganganagar<br>
                            State: Rajasthan<br>
                            PIN Code: 335025
                        </span>
                    </div>

                    <div class="biz-row">
                        <span class="biz-label"><i class="fa-solid fa-envelope-circle-check"></i> Official Email</span>
                        <span class="biz-value highlight">contact.gwesports@gmail.com</span>
                    </div>
                </div>
            </div>

            <!-- Customer Support Button -->
            <div class="support-wrapper">
                <a href="support.php" class="support-btn">
                    <i class="fa-solid fa-headset"></i> 
                    <span id="support-btn-text">Contact Customer Support</span>
                </a>
            </div>

        </div>
    </div>

    <!-- JSON DATA & JAVASCRIPT LOGIC -->
    <script>
        // Data Object (Keep titles short for one-line fitting)
        const tcData = {
            "title": {
                "en": "Terms & Conditions",
                "hi": "नियम और शर्तें"
            },
            "last_updated": {
                "en": "Last Updated: 30 Sep 2026",
                "hi": "अंतिम अपडेट: 30 सितंबर 2026"
            },
            "support_btn": {
                "en": "Contact Customer Support",
                "hi": "कस्टमर सपोर्ट से संपर्क करें"
            },
            "sections": [
                {
                    "id": 1,
                    "title": { "en": "About GW ESPORTS", "hi": "GW ESPORTS के बारे में" },
                    "content": {
                        "en": "GW Esports is an esports tournament platform where users can participate in skill-based matches and tournaments such as Free Fire. By creating an account, making a deposit, or joining a tournament, you agree to these Terms & Conditions.",
                        "hi": "GW Esports एक esports tournament platform है, जहाँ users Free Fire जैसे games के skill-based matches और tournaments में participate कर सकते हैं। Account बनाने, deposit करने या tournament join करने का मतलब है कि आप इन नियमों और शर्तों को स्वीकार करते हैं।"
                    }
                },
                {
                    "id": 2,
                    "title": { "en": "Age Requirement", "hi": "उम्र की शर्त" },
                    "content": {
                        "en": "Users must be 18 years or older to participate in paid tournaments on GW Esports. Users below 18 years of age cannot participate in paid matches.",
                        "hi": "GW Esports पर paid tournaments में participate करने के लिए user की उम्र 18 साल या उससे ज्यादा होनी चाहिए। 18 साल से कम उम्र के users paid matches में participate नहीं कर सकते।"
                    }
                },
                {
                    "id": 3,
                    "title": { "en": "Skill-Based Matches", "hi": "Skill-Based Matches" },
                    "content": {
                        "en": "GW Esports tournaments are skill-based competitions. Match results depend on the player's gaming skill, aim, reflexes, strategy, movement, and gameplay. The platform is not intended for betting or lottery activities. Paid gaming may not be available in certain locations according to applicable local laws and regulations.",
                        "hi": "GW Esports के tournaments skill-based competitions हैं। Match का result player की gaming skill, aim, reflexes, strategy, movement और gameplay पर depend करता है। यह platform betting या lottery के लिए नहीं है। लागू local laws और regulations के अनुसार कुछ locations में paid gaming available नहीं हो सकती है।"
                    }
                },
                {
                    "id": 4,
                    "title": { "en": "Deposits", "hi": "Deposit" },
                    "content": {
                        "en": "Users can deposit money into their GW Esports wallet using the available payment methods. Deposited funds can be used to participate in eligible tournaments or matches. Users should check the entry fee and match rules before making a deposit.",
                        "hi": "Users available payment methods के जरिए GW Esports wallet में money deposit कर सकते हैं। Deposit का इस्तेमाल eligible tournaments या matches की entry के लिए किया जा सकता है। Deposit करने से पहले entry fee और match के rules check करना user की responsibility है।"
                    }
                },
                {
                    "id": 5,
                    "title": { "en": "Tournament & Match Rules", "hi": "Tournament और Match Rules" },
                    "content": {
                        "en": "Users must join the match within the given time and follow all applicable match rules. Cheating, hacks, unauthorized tools, or unfair methods are not allowed. Match results will be decided according to the game result or applicable GW Esports match records.",
                        "hi": "Users को दिए गए समय के अंदर match join करना होगा और सभी applicable match rules follow करने होंगे। Cheating, hacks, unauthorized tools या unfair methods allowed नहीं हैं। Match का result game result या applicable GW Esports match records के अनुसार तय किया जाएगा।"
                    }
                },
                {
                    "id": 6,
                    "title": { "en": "Winnings & Withdrawals", "hi": "Winnings और Withdrawal" },
                    "content": {
                        "en": "Eligible match winners may receive applicable winnings. Winnings can be withdrawn through the available withdrawal process to a supported bank account or payment method. Users are responsible for entering correct payment details. Withdrawal time may depend on the payment method and verification requirements.",
                        "hi": "Eligible match जीतने वाले users को applicable winnings मिल सकती हैं। Winnings को available withdrawal process के जरिए supported bank account या payment method में निकाला जा सकता है। सही payment details देना user की responsibility है। Withdrawal का समय payment method और verification requirements पर depend कर सकता है।"
                    }
                },
                {
                    "id": 7,
                    "title": { "en": "Refund Policy", "hi": "Refund Policy" },
                    "content": {
                        "en": "If a match cannot be completed because of a technical problem, the applicable entry amount may be refunded to the user's wallet. If an opponent does not join within the required time, the result or refund will be handled according to the match rules. If a user voluntarily leaves an active match, the entry fee will normally not be refundable.",
                        "hi": "Technical problem के कारण अगर match properly complete नहीं हो पाता है, तो applicable entry amount user के wallet में refund किया जा सकता है। अगर opponent required time में join नहीं करता है, तो result या refund match rules के अनुसार दिया जा सकता है। अगर user खुद active match छोड़ देता है, तो सामान्यतः entry fee refundable नहीं होगी।"
                    }
                },
                {
                    "id": 8,
                    "title": { "en": "Account Security", "hi": "Account Security" },
                    "content": {
                        "en": "Keeping your GW Esports account secure is your responsibility. Never share your password or OTP with anyone. Keep your login details private. If you share your account with another person, you are responsible for activity performed through your account.",
                        "hi": "अपने GW Esports account की security user की responsibility है। अपना password या OTP किसी के साथ share न करें। अपने login details को private रखें। अगर आप अपना account किसी दूसरे व्यक्ति के साथ share करते हैं, तो उस account से होने वाली activity की responsibility आपकी होगी।"
                    }
                },
                {
                    "id": 9,
                    "title": { "en": "Fair Play", "hi": "Fair Play" },
                    "content": {
                        "en": "All players must follow fair-play rules. Hacks, cheats, unauthorized modifications, macros, or any other unfair method are not allowed. If such activity is found, the match result may be decided according to the applicable tournament rules.",
                        "hi": "सभी players को fair-play rules follow करने होंगे। Hacks, cheats, unauthorized modifications, macros या किसी भी unfair method का इस्तेमाल allowed नहीं है। ऐसी activity पाए जाने पर match का result applicable tournament rules के अनुसार तय किया जा सकता है।"
                    }
                },
                {
                    "id": 10,
                    "title": { "en": "Game & Brand", "hi": "Game और Brand" },
                    "content": {
                        "en": "GW Esports is an independent esports tournament platform. Free Fire and its related names, logos, characters, and trademarks belong to their respective owners. Any affiliation or endorsement will only apply if officially stated.",
                        "hi": "GW Esports एक independent esports tournament platform है। Free Fire और उससे जुड़े names, logos, characters और trademarks उनके respective owners के हैं। किसी भी affiliation या endorsement को तभी माना जाएगा जब वह officially stated हो।"
                    }
                },
                {
                    "id": 11,
                    "title": { "en": "Changes to Terms", "hi": "नियमों में बदलाव" },
                    "content": {
                        "en": "GW Esports may update its tournament rules, payment process, and Terms & Conditions when required. Updated terms may be published on the website.",
                        "hi": "GW Esports जरूरत के अनुसार अपने tournament rules, payment process और Terms & Conditions को update कर सकता है। Updated terms website पर publish किए जा सकते हैं।"
                    }
                }
            ]
        };

        let currentLang = 'en';

        // Render Page Content
        function renderContent() {
            document.getElementById('page-title').innerText = tcData.title[currentLang];
            document.getElementById('last-updated').innerHTML = `<i class="fa-regular fa-clock"></i> ${tcData.last_updated[currentLang]}`;
            document.getElementById('support-btn-text').innerText = tcData.support_btn[currentLang];

            const container = document.getElementById('tc-content-box');
            container.innerHTML = ''; 
            
            tcData.sections.forEach(section => {
                let html = `
                    <div class="tc-section">
                        <h4><span>${section.id}</span> ${section.title[currentLang]}</h4>
                        <p>${section.content[currentLang]}</p>
                    </div>
                `;
                container.innerHTML += html;
            });
        }

        // Language Switcher Logic
        function toggleLanguage() {
            const toggleWrapper = document.getElementById('langToggle');
            const btnEn = document.getElementById('btn-en');
            const btnHi = document.getElementById('btn-hi');

            if (currentLang === 'en') {
                currentLang = 'hi';
                toggleWrapper.setAttribute('data-lang', 'hi');
                btnEn.classList.remove('active');
                btnHi.classList.add('active');
            } else {
                currentLang = 'en';
                toggleWrapper.setAttribute('data-lang', 'en');
                btnHi.classList.remove('active');
                btnEn.classList.add('active');
            }
            renderContent();
        }

        // Smooth Scroll to Business Details function
        function scrollToBusinessInfo() {
            const bizCard = document.getElementById('business-card');
            bizCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Highlight animation effect
            bizCard.style.transform = 'scale(1.02)';
            setTimeout(() => {
                bizCard.style.transform = 'scale(1)';
            }, 300);
        }

        window.onload = () => { renderContent(); };
    </script>
</body>
</html>