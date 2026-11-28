"""JARVIS personal AI platform.

- Signup/Login (passwords hashed)
- Every user gets an isolated data section (all DB queries are user_id scoped)
- Memory panel: saved notes are injected into every AI reply ("training")
- Safety layer: illegal/harmful requests are refused
"""

import os
import sqlite3
from datetime import datetime
from functools import wraps

from flask import (
    Flask,
    g,
    jsonify,
    render_template,
    request,
    session,
)
from werkzeug.security import check_password_hash, generate_password_hash

from brain import get_engine, respond
from sandbox import run_code

app = Flask(__name__)
app.secret_key = os.environ.get("JARVIS_SECRET", os.urandom(32).hex())


def _default_db_path():
    if os.environ.get("VERCEL") or os.access("/tmp", os.W_OK):
        return "/tmp/jarvis.db"
    return os.path.join(os.path.dirname(__file__), "jarvis.db")


DB_PATH = os.environ.get("JARVIS_DB", _default_db_path())

_engine = get_engine()


def db():
    if "db" not in g:
        g.db = sqlite3.connect(DB_PATH)
        g.db.row_factory = sqlite3.Row
        g.db.execute("PRAGMA foreign_keys = ON")
    return g.db


@app.teardown_appcontext
def close_db(_exc):
    db_obj = g.pop("db", None)
    if db_obj is not None:
        db_obj.close()


def init_db():
    con = sqlite3.connect(DB_PATH)
    con.executescript(
        """
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS chats (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL REFERENCES users(id),
            role TEXT NOT NULL,
            content TEXT NOT NULL,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS memories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL REFERENCES users(id),
            content TEXT NOT NULL,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS knowledge (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL REFERENCES users(id),
            fact TEXT NOT NULL,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS settings (
            user_id INTEGER PRIMARY KEY REFERENCES users(id),
            personality TEXT NOT NULL DEFAULT 'jarvis',
            voice_lang TEXT NOT NULL DEFAULT 'hi-IN'
        );
        CREATE INDEX IF NOT EXISTS idx_chats_user ON chats(user_id);
        CREATE INDEX IF NOT EXISTS idx_memories_user ON memories(user_id);
        CREATE INDEX IF NOT EXISTS idx_knowledge_user ON knowledge(user_id);
        """
    )
    con.commit()
    con.close()


def login_required(f):
    @wraps(f)
    def wrapper(*args, **kwargs):
        if "user_id" not in session:
            return jsonify({"error": "login_required"}), 401
        return f(*args, **kwargs)

    return wrapper


def current_memory():
    rows = db().execute(
        "SELECT content FROM memories WHERE user_id = ? ORDER BY created_at DESC LIMIT 20",
        (session["user_id"],),
    ).fetchall()
    return "\n".join(f"- {r['content']}" for r in rows)


def current_knowledge():
    rows = db().execute(
        "SELECT fact FROM knowledge WHERE user_id = ? ORDER BY created_at DESC LIMIT 30",
        (session["user_id"],),
    ).fetchall()
    return "\n".join(f"- {r['fact']}" for r in rows)


@app.route("/")
def index():
    if "user_id" not in session:
        row = db().execute("SELECT id FROM users WHERE username = ?", ("guest",)).fetchone()
        if row:
            uid = row["id"]
        else:
            cur = db().execute(
                "INSERT INTO users (username, password_hash, created_at) VALUES (?, ?, ?)",
                ("guest", generate_password_hash(os.urandom(16).hex()), datetime.utcnow().isoformat()),
            )
            db().commit()
            uid = cur.lastrowid
        session["user_id"] = uid
    user = db().execute("SELECT username FROM users WHERE id = ?", (session["user_id"],)).fetchone()
    return render_template("index.html", username=user["username"] if user else "Sir")


@app.route("/api/signup", methods=["POST"])
def signup():
    data = request.get_json(silent=True) or {}
    username = (data.get("username") or "").strip().lower()
    password = data.get("password") or ""
    if not (3 <= len(username) <= 20) or len(password) < 6:
        return jsonify({"error": "Username 3-20 chars aur password 6+ chars hona chahiye"}), 400
    try:
        db().execute(
            "INSERT INTO users (username, password_hash, created_at) VALUES (?, ?, ?)",
            (username, generate_password_hash(password), datetime.utcnow().isoformat()),
        )
        db().commit()
    except sqlite3.IntegrityError:
        return jsonify({"error": "Ye username already taken hai"}), 400
    row = db().execute("SELECT id FROM users WHERE username = ?", (username,)).fetchone()
    session["user_id"] = row["id"]
    session.permanent = True
    return jsonify({"ok": True})


@app.route("/api/login", methods=["POST"])
def login():
    data = request.get_json(silent=True) or {}
    username = (data.get("username") or "").strip().lower()
    password = data.get("password") or ""
    row = db().execute("SELECT * FROM users WHERE username = ?", (username,)).fetchone()
    if not row or not check_password_hash(row["password_hash"], password):
        return jsonify({"error": "Galat username ya password"}), 401
    session["user_id"] = row["id"]
    session.permanent = True
    return jsonify({"ok": True})


@app.route("/api/logout", methods=["POST"])
def logout():
    session.clear()
    return jsonify({"ok": True})


@app.route("/api/history", methods=["GET"])
@login_required
def history():
    rows = db().execute(
        "SELECT role, content, created_at FROM chats WHERE user_id = ? ORDER BY id ASC LIMIT 200",
        (session["user_id"],),
    ).fetchall()
    return jsonify([dict(r) for r in rows])


@app.route("/api/chat", methods=["POST"])
@login_required
def chat():
    data = request.get_json(silent=True) or {}
    message = (data.get("message") or "").strip()
    if not message:
        return jsonify({"error": "Empty message"}), 400
    if len(message) > 2000:
        return jsonify({"error": "Message too long"}), 400

    now = datetime.utcnow().isoformat()
    con = db()
    con.execute("INSERT INTO chats (user_id, role, content, created_at) VALUES (?, 'user', ?, ?)", (session["user_id"], message, now))

    rows = con.execute(
        "SELECT role, content FROM chats WHERE user_id = ? ORDER BY id DESC LIMIT 12",
        (session["user_id"],),
    ).fetchall()
    history = [{"role": r["role"], "content": r["content"]} for r in reversed(rows)]

    row = con.execute("SELECT personality FROM settings WHERE user_id = ?", (session["user_id"],)).fetchone()
    personality = row["personality"] if row else "jarvis"
    reply = respond(_engine, history, current_memory(), learn=learn_fact, personality=personality)
    con.execute("INSERT INTO chats (user_id, role, content, created_at) VALUES (?, 'assistant', ?, ?)", (session["user_id"], reply, now))
    con.commit()
    return jsonify({"reply": reply})


def learn_fact(fact):
    fact = fact.strip()[:500]
    if fact:
        db().execute(
            "INSERT INTO knowledge (user_id, fact, created_at) VALUES (?, ?, ?)",
            (session["user_id"], fact, datetime.utcnow().isoformat()),
        )
        db().commit()


@app.route("/api/settings", methods=["GET"])
@login_required
def get_settings():
    row = db().execute("SELECT personality, voice_lang FROM settings WHERE user_id = ?", (session["user_id"],)).fetchone()
    if not row:
        return jsonify({"personality": "jarvis", "voice_lang": "hi-IN"})
    return jsonify({"personality": row["personality"], "voice_lang": row["voice_lang"]})


@app.route("/api/settings", methods=["POST"])
@login_required
def save_settings():
    data = request.get_json(silent=True) or {}
    personality = data.get("personality") if data.get("personality") in ("jarvis", "friday") else "jarvis"
    voice_lang = data.get("voice_lang") if data.get("voice_lang") in ("hi-IN", "en-IN", "en-US", "ur-PK") else "hi-IN"
    con = db()
    con.execute(
        "INSERT INTO settings (user_id, personality, voice_lang) VALUES (?, ?, ?) "
        "ON CONFLICT(user_id) DO UPDATE SET personality = excluded.personality, voice_lang = excluded.voice_lang",
        (session["user_id"], personality, voice_lang),
    )
    con.commit()
    return jsonify({"ok": True, "personality": personality, "voice_lang": voice_lang})


@app.route("/api/code", methods=["POST"])
@login_required
def run_user_code():
    data = request.get_json(silent=True) or {}
    ok, output = run_code(data.get("code") or "")
    if ok and output and output != "(no output — print() ka use karo)":
        learn_fact(f"Code run hua, output: {output[:200]}")
    return jsonify({"ok": ok, "output": output})


@app.route("/api/memories", methods=["GET"])
@login_required
def memories():
    rows = db().execute(
        "SELECT id, content, created_at FROM memories WHERE user_id = ? ORDER BY id DESC LIMIT 100",
        (session["user_id"],),
    ).fetchall()
    return jsonify([dict(r) for r in rows])


@app.route("/api/memories", methods=["POST"])
@login_required
def add_memory():
    data = request.get_json(silent=True) or {}
    content = (data.get("content") or "").strip()
    if not content or len(content) > 500:
        return jsonify({"error": "Note 1-500 chars"}), 400
    con = db()
    con.execute(
        "INSERT INTO memories (user_id, content, created_at) VALUES (?, ?, ?)",
        (session["user_id"], content, datetime.utcnow().isoformat()),
    )
    con.commit()
    return jsonify({"ok": True})


@app.route("/api/memories/<int:memory_id>", methods=["DELETE"])
@login_required
def delete_memory(memory_id):
    con = db()
    con.execute("DELETE FROM memories WHERE id = ? AND user_id = ?", (memory_id, session["user_id"]))
    con.commit()
    return jsonify({"ok": True})


@app.route("/api/knowledge", methods=["GET"])
@login_required
def knowledge():
    rows = db().execute(
        "SELECT id, fact, created_at FROM knowledge WHERE user_id = ? ORDER BY id DESC LIMIT 100",
        (session["user_id"],),
    ).fetchall()
    return jsonify([dict(r) for r in rows])


@app.route("/api/knowledge/<int:fact_id>", methods=["DELETE"])
@login_required
def delete_knowledge(fact_id):
    con = db()
    con.execute("DELETE FROM knowledge WHERE id = ? AND user_id = ?", (fact_id, session["user_id"]))
    con.commit()
    return jsonify({"ok": True})


@app.route("/api/clear", methods=["POST"])
@login_required
def clear():
    con = db()
    con.execute("DELETE FROM chats WHERE user_id = ?", (session["user_id"],))
    con.commit()
    return jsonify({"ok": True})


init_db()

if __name__ == "__main__":
    app.run(host="0.0.0.0", port=int(os.environ.get("PORT", 5000)), debug=False)
