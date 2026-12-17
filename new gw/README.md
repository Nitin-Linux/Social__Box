# New GW — Full Copy + Working Version

## Part 1: gw-esports.vercel.app ki saari files (original)
- `index.html` — login/signup (dark Tailwind design)
- `user-panel.html` — pura user panel
- `admin-panel.html` — admin panel (tournaments, deposits, payouts manage)
- `firebase-config.js` — Firebase project config
- `logo.jpg`, `phonepay1.png`, `phonepay2.png` — assets (deposit QR images)

## Part 2: Gwesports.com design wala working version (PHP)
Live functionality + **gwesports.com ka clean light design** (Poppins, mobile-app style):

| File | Kaam |
|---|---|
| `login.php` / `signup.php` / `resetpassword.php` | Real Firebase Auth (same accounts dono versions me chalein) |
| `ran.php` | App shell (bottom nav + iframe) |
| `tournament.php` | Home — categories live from Firebase |
| `match_list.php` | Matches — live tournaments + **real join** (wallet deduct, participants save) |
| `live.php` | My Matches (tournamentEntries se) |
| `wallet.php` | Live balance + recent transactions |
| `deposit.php` | PhonePe QR step (QR 1/QR 2 picker) + UTR + screenshot → admin approval |
| `withdraw.php` | Withdrawal request (min ₹100, max ₹500) → payouts |
| `deposit_history.php` / `withdrawal_history.php` | Live status (pending/approved/rejected) |
| `account.php` | Profile + logout |
| `gw-auth.js` | Shared auth/session/balance helpers |
| `router.php` + (Vercel ke liye `vercel.json`) | Single-function PHP router (Hobby plan 12-function limit) |

## Deploy (Vercel) karne ke liye:
1. `vercel.json` banao:
```json
{
  "functions": { "api/router.php": { "runtime": "vercel-php@0.9.0" } },
  "rewrites": [{ "source": "/(.*)", "destination": "/api/router.php" }]
}
```
2. PHP files `api/` folder me daalo, baaki images root pe rakho
3. `vercel deploy --prod`

## Notes
- Dono versions same Firebase project use karte hain — user ek version me bane account se dono me login kar sakta hai
- Admin panel se jo bhi change hoga (categories, tournaments, UPI, approvals) — PHP version me turant dikhega
