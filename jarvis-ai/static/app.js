/* JARVIS UI logic: auth, chat, memory, voice */
const $ = (id) => document.getElementById(id);
const chatWindow = $("chatWindow");
const chatInput = $("chatInput");

function bubble(role, text, cls = "") {
  const div = document.createElement("div");
  div.className = `msg ${role === "user" ? "user" : "jarvis"}`;
  const avatar = document.createElement("div");
  avatar.className = "avatar";
  avatar.textContent = role === "user" ? (IS_LOGGED_IN ? $("userChip")?.textContent?.[0]?.toUpperCase() || "U" : "U") : "J";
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

/* ---------- chat ---------- */
let speakEnabled = false;

$("chatForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  if (!IS_LOGGED_IN) return openAuth("login");
  const text = chatInput.value.trim();
  if (!text) return;
  chatInput.value = "";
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
      if (speakEnabled) speak(data.reply);
    } else if (res.status === 401) {
      openAuth("login");
    } else {
      bubble("jarvis", data.error || "Error aaya, sir.", "refusal");
    }
  } catch {
    t.remove();
    bubble("jarvis", "Network error, sir.", "refusal");
  }
});

function loadHistory() {
  if (!IS_LOGGED_IN) return;
  fetch("/api/history")
    .then((r) => (r.ok ? r.json() : []))
    .then((rows) => {
      chatWindow.innerHTML = "";
      if (!rows.length) {
        bubble("jarvis", "Good to see you, sir. System online — boliye, kya madad karun?");
        return;
      }
      rows.forEach((r) => bubble(r.role, r.content, r.role === "assistant" ? "" : ""));
      chatWindow.scrollTop = chatWindow.scrollHeight;
    });
}
loadHistory();

$("btnNewChat").addEventListener("click", () => {
  chatWindow.innerHTML = "";
  bubble("jarvis", "Naya chat session shuru, sir. Boliye?");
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

/* ---------- voice ---------- */
$("btnSpeakToggle").addEventListener("click", () => {
  speakEnabled = !speakEnabled;
  $("btnSpeakToggle").textContent = speakEnabled ? "🔊 Voice: ON" : "🔊 Voice: OFF";
});

function speak(text) {
  if (!("speechSynthesis" in window)) return;
  const u = new SpeechSynthesisUtterance(text);
  u.lang = "hi-IN";
  u.rate = 1;
  speechSynthesis.cancel();
  speechSynthesis.speak(u);
}

$("btnMic").addEventListener("click", () => {
  const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (!SR) return alert("Is browser mein voice input supported nahi hai");
  const rec = new SR();
  rec.lang = "hi-IN";
  rec.onresult = (e) => (chatInput.value = e.results[0][0].transcript);
  rec.start();
});
