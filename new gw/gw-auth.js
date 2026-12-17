// GW Esports — real auth via Firebase (same project as admin panel)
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
        u.walletBalance = typeof p.walletBalance === "number" ? p.walletBalance : 0;
        u.gameName = p.gameName || u.gameName;
        GW.save(u, !!localStorage.getItem(GW.SESSION_KEY));
        GW.paintBalance(u.walletBalance);
        GW.paintGreeting(u.gameName);
    },

    paintBalance(val) {
        const bal = Number(val || 0).toFixed(2);
        document.querySelectorAll("#headerBalance, #walletBalance").forEach(el => { el.innerText = bal; });
        document.querySelectorAll("[data-gw-balance]").forEach(el => { el.innerText = "\u20B9 " + bal; });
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
        return "Kuch galat ho gaya. Dobara try karo. (" + code.split(":")[0].slice(0, 40) + ")";
    }
};
