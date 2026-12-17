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

## LIVE: Admin Panel Sync (Firebase)

`tournament.php` aur `match_list.php` ab **live Firebase Realtime DB se data fetch** karte hain:

- `tournament.php` — categories admin panel se aati hain (poster + naam), link `match_list.php?category=<id>`
- `match_list.php` — us category ke tournaments live render hote hain: naam, map/rules, time, prize pool, per kill, entry fee, slots progress, poster, room ID/pass (completed par), Completed/Join button + confirm-join modal
- Admin panel me naya tournament/category add karo → website par turant dikhega (public read rules hain, koi password file me nahi)
- Join button ka backend connect nahi hai (static copy) — modal tak kaam karta hai

## Tournament Data (Admin Panel se synced)

Firebase admin panel ke real data ke according update kiya gaya hai:

- **Category:** Br Full Map (poster: `br-full-map-poster.jpg`)
- **Tournament:** Free fire Br full map tournament #1 — Bermuda map, no emulator
  - Entry ₹50 • Prize Pool ₹600 • Per Kill ₹80 • 48 slots (1 filled) • 3 winners
  - 18 Nov 2026, 18:00 • Room ID 5576845776 / Pass 00 • Status: Completed, prize distributed
  - Poster: `br-tournament.jpg`
- `tournament.php` me featured Br Full Map card, `match_list.php` me real tournament card + join modal
- Payment setting: UPI `gwsarkarr@ybl`, QR toggle ON
