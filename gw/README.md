# Gw esports — Website Copy (Front-end)

gwesports.com ke public pages ka exact front-end copy, jaisa live site serve karta hai.

## Pages

| File | Status | Note |
|---|---|---|
| `index.php` | ✅ Full copy | Redirect page → `login.php` |
| `login.php` | ✅ Full copy | Email + password login form |
| `signup.php` | ✅ Full copy | Full Name, Email, Game UID, Password |
| `resetpassword.php` | ✅ Full copy | Reset link request form |
| `terms_and_conditions.php` | ✅ Full copy | Business info + EN/HI toggle |
| `wallet.php`, `tournament.php`, `support.php`, `deposit.php`, `withdraw.php`, `settings.php` | ⚠️ Stub | Live site login ke bina inhi JS-redirect stubs ko return karta hai |
| `logout.php` | ⚠️ Stub | PHP redirect |
| `icon.png`, `icon1.png` | ✅ Assets | Original logo/icons |

## Limitations

- Ye sirf **front-end copy** hai. Server-side PHP logic (login check, database, sessions, wallet, tournaments) live site ke andar hai aur bahar se access nahi hota — wo copy nahi ho sakta.
- Forms abhi kisi backend ko POST nahi karte. Login/signup kaam karne ke liye backend alag se banana hoga.
