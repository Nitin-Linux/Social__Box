/* JARVIS UI logic: voice-to-voice chat, auth, memory, code lab */
const $ = (id) => document.getElementById(id);
const chatWindow = $("chatWindow");
const voiceStatus = $("voiceStatus");
const micBtn = $("btnLive");

function bubble(role, text, cls = "") {
  const div = document.createElement("div");
  div.className = `msg ${role === "user" ? "user" : "jarvis"}`;
  const avatar = document.createElement("div");
  avatar.className = "avatar";
  avatar.textContent = role === "user" ? "U" : "J";
  const b = document.createElement("div");
  b.className = "bubble" + (cls ? " " + cls : "");
  b.textContent = text;
  div.append(avatar, b);
  chatWindow.appendChild(div);
  chatWindow.scrollTop = chatWindow.scrollHeight;
  return b;
}

function typingBubble() {
  const div = document.createElement("div");
  div.className = "msg jarvis";
  div.innerHTML = '<div class="avatar">J</div><div class="bubble"><span class="typing"><span></span><span></span><span></span></span></div>';
  chatWindow.appendChild(div);
  chatWindow.scrollTop = chatWindow.scrollHeight;
  return div;
}

/* ---------- auth ---------- */
let authMode = "login";
const authModal = $("authModal");

function openAuth(mode) {
  authMode = mode;
  $("authTitle").textContent = mode === "login" ? "Login" : "Create Account";
  $("authSubmit").textContent = mode === "login" ? "Login" : "Sign Up";
  $("authSwitch").textContent = mode === "login" ? "New user? Sign up" : "Already have account? Login";
  $("authError").textContent = "";
  authModal.hidden = false;
  stopListening();
}

$("btnLoginOpen")?.addEventListener("click", () => openAuth("login"));
$("btnSignupOpen")?.addEventListener("click", () => openAuth("signup"));
$("authClose").addEventListener("click", () => (authModal.hidden = true));
$("authSwitch").addEventListener("click", () => openAuth(authMode === "login" ? "signup" : "login"));

$("authSubmit").addEventListener("click", async () => {
  const username = $("authUser").value.trim();
  const password = $("authPass").value;
  const res = await fetch(`/api/${authMode}`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ username, password }),
  });
  const data = await res.json();
  if (res.ok) location.reload();
  else $("authError").textContent = data.error || "Something went wrong";
});

$("btnLogout")?.addEventListener("click", async () => {
  await fetch("/api/logout", { method: "POST" });
  location.reload();
});

/* ---------- voice engine ---------- */
const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
let liveMode = false;
let speaking = false;
let listening = false;
let rec = null;
const diagModal = $("diagModal");

function setStatus(text, cls = "") {
  voiceStatus.textContent = text;
  voiceStatus.className = "voice-status" + (cls ? " " + cls : "");
}

function speak(text, onDone) {
  if (!("speechSynthesis" in window)) {
    onDone && onDone();
    return;
  }
  speaking = true;
  stopListening();
  setStatus("JARVIS bol raha hai...", "speaking");
  const u = new SpeechSynthesisUtterance(text.replace(/\*\*/g, "").replace(/```[\s\S]*?```/g, "code run ho gaya, result screen pe hai"));
  u.lang = voiceLang;
  u.rate = 1;
  u.onend = () => {
    speaking = false;
    onDone && onDone();
  };
  u.onerror = () => {
    speaking = false;
    onDone && onDone();
  };
  speechSynthesis.cancel();
  speechSynthesis.speak(u);
}

function startListening() {
  if (!SR) {
    setStatus("Is browser mein voice supported nahi (Chrome use karo)");
    return;
  }
  if (listening || speaking || authModal.hidden === false) return;
  rec = new SR();
  rec.lang = voiceLang;
  rec.interimResults = false;
  rec.maxAlternatives = 1;
  rec.onstart = () => {
    listening = true;
    micBtn.classList.add("live");
    setStatus("Sun raha hoon... bolo", "listening");
  };
  rec.onresult = (e) => {
    const text = e.results[0][0].transcript.trim();
    if (text) sendMessage(text);
  };
  rec.onerror = (e) => {
    if (e.error === "not-allowed") {
      setStatus("Mic permission chahiye — browser settings mein allow karo");
      liveMode = false;
      micBtn.classList.remove("live");
    }
  };
  rec.onend = () => {
    listening = false;
    micBtn.classList.remove("live");
    if (liveMode && !speaking) {
      setStatus("Sun raha hoon... bolo", "listening");
      setTimeout(() => startListening(), 300);
    } else if (!speaking) {
      setStatus("Voice ready");
    }
  };
  try {
    rec.start();
  } catch {}
}

function stopListening() {
  if (rec) {
    try { rec.abort(); } catch {}
    rec = null;
  }
  listening = false;
  micBtn.classList.remove("live");
}

micBtn.addEventListener("click", () => {
  if (!IS_LOGGED_IN) return openAuth("login");
  if (!SR) {
    alert("Voice ke liye Chrome browser use karo (Android pe default Chrome chalega)");
    return;
  }
  liveMode = !liveMode;
  if (liveMode) {
    setStatus("Live Mode ON", "listening");
    startListening();
  } else {
    stopListening();
    setStatus("Live Mode OFF");
  }
});

/* ---------- chat ---------- */
async function sendMessage(text) {
  bubble("user", text);
  const t = typingBubble();
  try {
    const res = await fetch("/api/chat", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ message: text }),
    });
    const data = await res.json();
    t.remove();
    if (res.ok) {
      bubble("jarvis", data.reply);
      speak(data.reply, () => {
        if (liveMode) setTimeout(() => startListening(), 400);
        else setStatus("Voice ready");
      });
    } else if (res.status === 401) {
      openAuth("login");
    } else {
      bubble("jarvis", data.error || "Error aaya, sir.", "refusal");
    }
  } catch {
    t.remove();
    bubble("jarvis", "Network error, sir.", "refusal");
  }
}

function greeting() {
  const h = new Date().getHours();
  if (h < 5) return "Late night, sir.";
  if (h < 12) return "Good morning, sir.";
  if (h < 17) return "Good afternoon, sir.";
  if (h < 21) return "Good evening, sir.";
  return "Good night, sir.";
}

function loadHistory() {
  if (!IS_LOGGED_IN) return;
  fetch("/api/history")
    .then((r) => (r.ok ? r.json() : []))
    .then((rows) => {
      chatWindow.innerHTML = "";
      if (!rows.length) {
        bubble("jarvis", `${greeting()} System online — mic dabao aur bolo.`);
        return;
      }
      rows.forEach((r) => bubble(r.role, r.content));
      chatWindow.scrollTop = chatWindow.scrollHeight;
    });
}
loadHistory();

/* ---------- settings (personality + language) ---------- */
let personality = "jarvis";
let voiceLang = "hi-IN";

function applyLang() {
  if (rec) rec.lang = voiceLang;
}

async function loadSettings() {
  if (!IS_LOGGED_IN) return;
  const res = await fetch("/api/settings");
  if (!res.ok) return;
  const s = await res.json();
  personality = s.personality || "jarvis";
  voiceLang = s.voice_lang || "hi-IN";
  $("selPersonality").value = personality;
  $("selLang").value = voiceLang;
}
loadSettings();

$("selPersonality").addEventListener("change", async (e) => {
  personality = e.target.value;
  await fetch("/api/settings", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ personality, voice_lang: voiceLang }),
  });
  bubble("jarvis", personality === "friday" ? "FRIDAY mode active. Seedha kaam, no bakwaas." : "JARVIS mode re-activated, sir. At your service.");
});

$("selLang").addEventListener("change", async (e) => {
  voiceLang = e.target.value;
  applyLang();
  await fetch("/api/settings", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ personality, voice_lang: voiceLang }),
  });
});

/* ---------- diagnostics ---------- */
$("btnDiag").addEventListener("click", () => {
  if (!IS_LOGGED_IN) return openAuth("login");
  diagModal.hidden = false;
  runDiagnostics();
});
$("diagClose").addEventListener("click", () => (diagModal.hidden = true));

function diagItem(label, value) {
  return `<div class="diag-item"><b>${value}</b>${label}</div>`;
}

async function runDiagnostics() {
  const grid = $("diagGrid");
  grid.innerHTML = diagItem("System status", "All systems green") +
    diagItem("Time", new Date().toLocaleString("hi-IN")) +
    diagItem("Network", navigator.onLine ? "Online" : "Offline") +
    diagItem("CPU cores", navigator.hardwareConcurrency || "?") +
    diagItem("Screen", `${screen.width}×${screen.height}`) +
    diagItem("Platform", navigator.platform || "unknown");
  if (navigator.getBattery || navigator.getBattery === undefined) {
    try {
      const batt = await navigator.getBattery();
      grid.innerHTML += diagItem("Battery", `${Math.round(batt.level * 100)}%${batt.charging ? " (charging)" : ""}`);
    } catch {}
  }
  const conn = navigator.connection;
  if (conn) grid.innerHTML += diagItem("Connection", conn.effectiveType || "?");
}

/* ---------- boot sequence ---------- */
(function bootSequence() {
  const lines = [
    "Importing preferences...",
    "Calibrating audio interface...",
    "Safety protocols... LOCKED",
    "User data vault... SECURE",
    "All systems operational",
  ];
  const box = $("bootLines");
  lines.forEach((l, i) => {
    setTimeout(() => {
      const d = document.createElement("div");
      d.className = "ok";
      d.textContent = l;
      box.appendChild(d);
    }, 350 + i * 420);
  });
  setTimeout(() => $("bootOverlay").classList.add("done"), 350 + lines.length * 420 + 500);
})();

$("btnNewChat").addEventListener("click", () => {
  chatWindow.innerHTML = "";
  bubble("jarvis", "Naya chat session shuru, sir. Mic dabao aur boliye.");
});

$("btnClear").addEventListener("click", async () => {
  if (!IS_LOGGED_IN) return openAuth("login");
  if (!confirm("Poori chat history delete kar dun, sir?")) return;
  await fetch("/api/clear", { method: "POST" });
  chatWindow.innerHTML = "";
  bubble("jarvis", "Chat history wipe ho gayi, sir.");
});

/* ---------- memory ---------- */
const memoryModal = $("memoryModal");

$("btnMemory").addEventListener("click", () => {
  if (!IS_LOGGED_IN) return openAuth("login");
  memoryModal.hidden = false;
  loadMemories();
});
$("memClose").addEventListener("click", () => (memoryModal.hidden = true));

async function loadMemories() {
  const res = await fetch("/api/memories");
  if (!res.ok) return;
  const items = await res.json();
  const list = $("memList");
  list.innerHTML = "";
  if (!items.length) list.innerHTML = '<li style="justify-content:center;color:#6f93a8">Abhi koi memory save nahi hai</li>';
  items.forEach((m) => {
    const li = document.createElement("li");
    const span = document.createElement("span");
    span.textContent = m.content;
    const del = document.createElement("button");
    del.className = "mem-del";
    del.textContent = "✕";
    del.title = "Delete";
    del.addEventListener("click", async () => {
      await fetch(`/api/memories/${m.id}`, { method: "DELETE" });
      loadMemories();
    });
    li.append(span, del);
    list.appendChild(li);
  });
}

$("memAdd").addEventListener("click", async () => {
  const content = $("memInput").value.trim();
  if (!content) return;
  const res = await fetch("/api/memories", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ content }),
  });
  if (res.ok) {
    $("memInput").value = "";
    loadMemories();
  }
});

/* ---------- code lab ---------- */
const codeModal = $("codeModal");

$("btnCode").addEventListener("click", () => {
  if (!IS_LOGGED_IN) return openAuth("login");
  codeModal.hidden = false;
  loadKnowledge();
});
$("codeClose").addEventListener("click", () => (codeModal.hidden = true));

$("codeRun").addEventListener("click", async () => {
  const code = $("codeText").value;
  $("codeOut").textContent = "Running...";
  const res = await fetch("/api/code", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ code }),
  });
  const data = await res.json();
  $("codeOut").textContent = data.output || "(no output)";
  $("codeOut").style.color = data.ok ? "#7dffca" : "#ff5470";
  loadKnowledge();
});

async function loadKnowledge() {
  const res = await fetch("/api/knowledge");
  if (!res.ok) return;
  const items = await res.json();
  const list = $("knowList");
  list.innerHTML = "";
  if (!items.length) list.innerHTML = '<li style="justify-content:center;color:#6f93a8">JARVIS ne abhi kuch seekha nahi</li>';
  items.forEach((k) => {
    const li = document.createElement("li");
    const span = document.createElement("span");
    span.textContent = k.fact;
    const del = document.createElement("button");
    del.className = "mem-del";
    del.textContent = "✕";
    del.addEventListener("click", async () => {
      await fetch(`/api/knowledge/${k.id}`, { method: "DELETE" });
      loadKnowledge();
    });
    li.append(span, del);
    list.appendChild(li);
  });
}
