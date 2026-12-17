// GW Esports — real auth + database via Firebase (same project as admin panel)
const GW_FB = {
    apiKey: "AIzaSyBH6tivGzGju9aeubEk-xgrXZgzQs6JCCo",
    dbUrl: "https://gw-esports-559b3-default-rtdb.asia-southeast1.firebasedatabase.app"
};

const GW = {
    SESSION_KEY: "gwUser",
    REMEMBER_KEY: "gwRememberEmail",

    user() {
        try {
            return JSON.parse(localStorage.getItem(GW.SESSION_KEY) || sessionStorage.getItem(GW.SESSION_KEY) || "null");
        } catch (e) { return null; }
    },

    save(u, persist) {
        GW.clear();
        (persist ? localStorage : sessionStorage).setItem(GW.SESSION_KEY, JSON.stringify(u));
    },

    clear() {
        localStorage.removeItem(GW.SESSION_KEY);
        sessionStorage.removeItem(GW.SESSION_KEY);
    },

    requireLogin() {
        if (!GW.user()) window.top.location.href = "login.php";
        return GW.user();
    },

    logout() {
        GW.clear();
        window.top.location.href = "login.php";
    },

    update(patch) {
        const u = GW.user();
        if (!u) return null;
        const fresh = Object.assign({}, u, patch);
        GW.save(fresh, !!localStorage.getItem(GW.SESSION_KEY));
        return fresh;
    },

    // Balance fields old versions use karte hain: depositBalance / wallet.deposit / coins / balance
    depositBalance(u) {
        if (!u) return 0;
        if (typeof u.depositBalance === "number") return u.depositBalance;
        if (u.wallet && typeof u.wallet.deposit === "number") return u.wallet.deposit;
        if (typeof u.balance === "number") return u.balance;
        if (typeof u.coins === "number") return u.coins;
        return 0;
    },

    winningBalance(u) {
        if (!u) return 0;
        if (u.wallet && typeof u.wallet.winning === "number") return u.wallet.winning;
        if (typeof u.winningBalance === "number") return u.winningBalance;
        if (typeof u.winningAmount === "number") return u.winningAmount;
        if (typeof u.winnings === "number") return u.winnings;
        return 0;
    },

    totalBalance(u) {
        return GW.depositBalance(u) + GW.winningBalance(u);
    },

    // Fresh idToken (refresh karo agar expire ho gaya)
    async getIdToken(force) {
        const u = GW.user();
        if (!u) return null;
        if (!force && u.idToken && u.expiresAt && Date.now() < u.expiresAt - 60000) return u.idToken;
        if (!u.refreshToken) return u.idToken || null;
        try {
            const res = await fetch("https://securetoken.googleapis.com/v1/token?key=" + GW_FB.apiKey, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ grant_type: "refresh_token", refresh_token: u.refreshToken })
            });
            const d = await res.json();
            if (!res.ok || !d.id_token) return u.idToken || null;
            GW.update({
                idToken: d.id_token,
                refreshToken: d.refresh_token,
                expiresAt: Date.now() + (Number(d.expires_in) || 3600) * 1000
            });
            return d.id_token;
        } catch (e) { return u.idToken || null; }
    },

    async dbGet(path) {
        const res = await fetch(GW_FB.dbUrl + "/" + path + ".json");
        return res.ok ? res.json() : null;
    },

    async dbSet(path, value) {
        const token = await GW.getIdToken();
        if (!token) throw new Error("Login required");
        const res = await fetch(GW_FB.dbUrl + "/" + path + ".json?auth=" + encodeURIComponent(token), {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(value)
        });
        if (!res.ok) throw new Error("Database write failed (" + res.status + ")");
        return true;
    },

    async fetchProfile(uid) {
        try {
            const res = await fetch(GW_FB.dbUrl + "/users/" + encodeURIComponent(uid) + ".json");
            if (!res.ok) return null;
            return await res.json();
        } catch (e) { return null; }
    },

    async refreshBalance() {
        const u = GW.user();
        if (!u || !u.uid) return;
        const p = await GW.fetchProfile(u.uid);
        if (!p) return;
        GW.update({
            gameName: p.gameName || p.ign || u.gameName,
            gameUID: p.gameUID || (typeof p.uid === "string" ? p.uid : "") || u.gameUID,
            depositBalance: typeof p.depositBalance === "number" ? p.depositBalance
                : (typeof p.balance === "number" ? p.balance : GW.depositBalance(p)),
            winningBalance: GW.winningBalance(p) || (typeof p.winningAmount === "number" ? p.winningAmount : 0),
            walletBalance: typeof p.walletBalance === "number" ? p.walletBalance : GW.totalBalance(p)
        });
        GW.paintBalance(GW.totalBalance(GW.user()));
        GW.paintGreeting(GW.user().gameName);
    },

    paintBalance(val) {
        const bal = Number(val || 0).toFixed(2);
        document.querySelectorAll("#headerBalance, #walletBalance").forEach(el => { el.innerText = bal; });
        document.querySelectorAll("[data-gw-balance]").forEach(el => { el.innerText = "\u20B9 " + bal; });
        document.querySelectorAll("[data-gw-balance-raw]").forEach(el => { el.innerText = bal; });
    },

    paintGreeting(name) {
        document.querySelectorAll("[data-gw-greeting]").forEach(el => {
            el.innerText = "Welcome back, " + (name || "Player") + "!";
        });
    },

    authError(err) {
        const code = (err && (err.error && err.error.message || err.message || "")) + "";
        if (code.indexOf("EMAIL_NOT_FOUND") > -1) return "Ye email registered nahi hai.";
        if (code.indexOf("INVALID_PASSWORD") > -1 || code.indexOf("INVALID_LOGIN_CREDENTIALS") > -1 || code.indexOf("WRONG_PASSWORD") > -1) return "Galat password. Dobara try karo.";
        if (code.indexOf("INVALID_EMAIL") > -1) return "Email address galat hai.";
        if (code.indexOf("USER_DISABLED") > -1) return "Ye account disable kar diya gaya hai.";
        if (code.indexOf("TOO_MANY_ATTEMPTS") > -1) return "Bahut zyada attempts. Thodi der baad try karo.";
        if (code.indexOf("EMAIL_EXISTS") > -1) return "Ye email pehle se registered hai. Login karo.";
        if (code.indexOf("WEAK_PASSWORD") > -1) return "Password kam se kam 6 characters ka hona chahiye.";
        if (code.indexOf("NETWORK") > -1) return "Network problem. Internet check karo.";
        return "Kuch galat ho gaya. Dobara try karo.";
    }
};
