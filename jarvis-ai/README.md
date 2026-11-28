# J.A.R.V.I.S. — Personal AI Platform

Tera apna AI assistant — JARVIS-style UI, multi-user, har user ka alag protected data section, illegal requests refuse karne wala safety layer, aur **zero API keys**.

## Features

- 🛡 **Auth** — signup/login, passwords hashed (werkzeug), session-based
- 🔒 **Per-user data isolation** — chats, memories, knowledge, settings sab DB mein `user_id` se separated; koi user doosre ka data access nahi kar sakta
- 🎙 **Voice-to-voice (JARVIS style)** — typing system nahi; Live Mode mein bolo, JARVIS sunta hai, sochta hai aur bolke jawab deta hai
- 🎭 **JARVIS + FRIDAY personalities** — witty/sarcastic JARVIS ya seedha-simpla FRIDAY, per-user saved
- 🌐 **Multi-language voice** — Hindi, English (IN/US), Urdu (FRIDAY style)
- 🧠 **Memory (Training)** — user notes save karo, AI har reply mein unhe yaad rakhta hai
- 💻 **Self-programming + Code Lab** — AI math ke liye khud code likhta hai, sandbox mein run karta hai, aur jo seekhe wo Knowledge mein save hota hai; user bhi apna code sandbox mein run kar sakta hai
- 🚫 **Safety layer** — illegal/harmful requests pe polite refusal + code sandbox (no imports/network/files, timeout)
- 🩺 **Suit Diagnostics** — battery, network, time, device status ka JARVIS-style report
- 🚀 **Boot sequence** — startup animation with system checks
- ⚡ **Zero API keys** — built-in brain by default; chhota open-source model (Qwen/Llama GGUF) optional

## Local Run

```bash
cd jarvis-ai
pip install -r requirements.txt
python app.py
# http://localhost:5000
```

## Optional: Real LLM Brain (still no API keys)

1. `pip install llama-cpp-python`
2. Koi chhota GGUF download karo (e.g. [Qwen2.5-1.5B-Instruct Q4](https://huggingface.co/Qwen/Qwen2.5-1.5B-Instruct-GGUF)) aur `jarvis-ai/models/` mein rakho
3. Run: `JARVIS_MODEL=models/qwen2.5-1.5b-instruct-q4_k_m.gguf python app.py`

## Deploy: Vercel

1. Repo ko GitHub se Vercel dashboard mein **import** karo (token chat mein share karne ki zaroorat NAHI)
2. Settings: Root Directory = `jarvis-ai`, Framework = Other, Python 3.x
3. Env vars: `JARVIS_SECRET` (koi lambi random string)
4. Deploy

**Important (Vercel free):** serverless filesystem temporary hota hai — SQLite data deploy/instance ke beech persist nahi hoga. Prototype ke liye theek hai; permanent data ke liye:
- **Hugging Face Spaces** (free, SQLite container lifetime tak chalti hai + wahan real model bhi chal sakta hai), ya
- Vercel Postgres/Neon free tier jodna (code mein DB layer badalni hogi)

## Deploy: Hugging Face Spaces (recommended for persistence + model)

1. hf.co → New Space → SDK = **Docker**
2. Ye `jarvis-ai` folder push karo, ek simple `Dockerfile` add karo:
   ```dockerfile
   FROM python:3.11-slim
   WORKDIR /app
   COPY requirements.txt .
   RUN pip install --no-cache-dir -r requirements.txt
   COPY . .
   ENV PORT=7860
   EXPOSE 7860
   CMD ["python", "app.py"]
   ```
3. Space settings mein `JARVIS_SECRET` secret add karo

## Security Notes

- Har DB query `user_id = session` se scoped hai (no IDOR access to other users' data)
- Passwords `pbkdf2` hashed
- Illegal request patterns regex-filtered + AI-level refusal
- Production mein `JARVIS_SECRET` env var zaroor set karo, warna har restart pe sessions reset ho jayenge
