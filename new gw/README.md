# Gw esports — Website Copy (Full Front-end)

gwesports.com ka full front-end copy — public + login ke baad wale pages, live site se exact fetch karke.

## Pages

| File | Note |
|---|---|
| `index.php` | Redirect page → `login.php` |
| `login.php` / `signup.php` / `resetpassword.php` | Auth pages |
| `terms_and_conditions.php` | Business info + EN/HI toggle |
| `ran.php` | Home / dashboard (login ke baad) |
| `tournament.php` | Tournaments (iframe view) |
| `match_list.php` | Matches — category query param se: `?category=1v1`, `1v1_loanwolf`, `2v2`, `2v2_loanwolf`, `3v3`, `4v4`, `6v6`, `free`, `rank` |
| `wallet.php` | Wallet |
| `deposit.php` / `withdraw.php` | Deposit (form → `create_order.php`) / Withdraw |
| `deposit_history.php` / `withdrawal_history.php` | History pages |
| `add_bank.php` / `add_upi.php` | Payment methods |
| `change_password.php` | Password change |
| `support.php` | Support (Telegram/WhatsApp links) |
| `settings.php` | Settings |
| `logout.php` | Redirect stub |
| `icon.png`, `icon1.png`, `telegram.png`, `whatsapp.png` | Original assets |

## Limitations

- Ye **static front-end copy** hai. Server-side PHP logic (login check, DB, sessions, wallet balance, payment gateway, match data) live site ke andar hai — wo copy nahi ho sakta.
- Logged-in pages me jo data dikhta hai (naam, balance, history) wo **snapshot** hai — static copy me wo hi dikhega, live data nahi.
- Forms kisi backend ko POST nahi karte; working site ke liye backend alag se banana hoga.
