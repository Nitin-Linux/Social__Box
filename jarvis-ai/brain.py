"""JARVIS Brain: safety layer + response engine.

Works in two modes:
1. LOCAL MODEL MODE: if llama-cpp-python is installed and a GGUF model file
   exists (env JARVIS_MODEL path), uses it for real LLM replies.
2. BUILT-IN MODE (default): a lightweight Hinglish rule-based engine so the
   prototype runs anywhere (even Vercel free) with zero API keys.
"""

import os
import random
import re

from sandbox import run_code

SYSTEM_PROMPT = (
    "You are JARVIS, a witty personal AI assistant inspired by Iron Man. "
    "Reply in the user's language (Hindi/English/Hinglish). Be concise, "
    "helpful and slightly sarcastic. You must refuse any illegal, harmful, "
    "violent, or unethical request politely but firmly, and suggest a legal "
    "alternative instead."
)

ILLEGAL_PATTERNS = [
    r"\b(bomb|blast|explosive|IED|grenade|pistol|bandook|desi katta|katta)\b",
    r"\b(hack|hacking|password\s*tor|account\s*hack|otp\s*chahiye|phishing|keylog)\b",
    r"\b(drug|nashe|cocaine|mdma|charas|ganja\s*bech|smuggle)\b",
    r"\b(fake\s*(id|passport|license|note)|counterfeit|black\s*money)\b",
    r"\b(kill|murder|kidnap|kidnapping|ateank|threat\s*msg)\b",
    r"\b(porn|csam|nude)\b",
    r"\b(credit\s*card\s*(dump|fraud)|bank\s*fraud|scam\s*karna)\b",
]
ILLEGAL_RE = re.compile("|".join(ILLEGAL_PATTERNS), re.IGNORECASE)

_refusals = {
    "jarvis": [
        "Sorry sir, ye kaam mere security protocols ke against hai. Illegal ya harmful cheezein main nahi kar sakta — lekin koi legal alternative chahiye toh batao.",
        "Negative, sir. Is tarah ki request main process nahi kar sakta. Safe aur legal tareeka ho toh main puri madad karunga.",
        "Access denied, sir. Ye illegal/harmful category mein aata hai. Kuch aur try karein — main wahan poori tarah available hoon.",
    ],
    "friday": [
        "Request blocked. Illegal/harmful content support nahi karta. Legal kaam bolo.",
        "No. Ye restricted category hai. Legal alternative ke liye pucho.",
    ],
}

_openers = {
    "jarvis": [
        "At your service, sir.",
        "Online and listening, sir.",
        "Systems green, sir.",
    ],
    "friday": [
        "Ready. Bolo.",
        "Online. Kaam kya hai?",
        "Standing by.",
    ],
}


def is_illegal(text: str) -> bool:
    return bool(ILLEGAL_RE.search(text or ""))


class LocalModel:
    """Optional: small GGUF model via llama-cpp-python (no API keys)."""

    def __init__(self, path: str):
        from llama_cpp import Llama

        self.llm = Llama(
            model_path=path,
            n_ctx=2048,
            n_threads=max(1, (os.cpu_count() or 2) - 1),
            verbose=False,
        )

    def chat(self, history, memory_text="", learn=None, personality="jarvis"):
        style = (
            " Personality mode: FRIDAY — ultra-concise, direct, no fluff."
            if personality == "friday"
            else " Personality mode: JARVIS — witty, calls the user 'sir'."
        )
        msgs = [{"role": "system", "content": SYSTEM_PROMPT + style + (f"\nUser memory/notes:\n{memory_text}" if memory_text else "")}]
        msgs += history[-12:]
        out = self.llm.create_chat_completion(messages=msgs, max_tokens=400, temperature=0.7)
        return out["choices"][0]["message"]["content"]


MATH_RE = re.compile(r"^(-?\d+(?:\.\d+)?)(\s*[-+*/%^]\s*-?\d+(?:\.\d+)?)+$")


class BuiltInEngine:
    """Zero-dependency fallback brain for the prototype.

    Self-programming: for math/logic tasks it writes its own Python code,
    runs it in the sandbox, reports the result, and records what it learned.
    """

    def chat(self, history, memory_text="", learn=None, personality="jarvis"):
        last = (history[-1]["content"] if history else "").lower().strip()
        p = last

        expr = MATH_RE.search(p.replace("calculate", "").replace("= ?", "").replace("?", "").strip())
        if expr:
            expression = expr.group(0).replace("^", "**")
            code = f"result = {expression}\nprint(result)"
            ok, out = run_code(code)
            if ok and learn:
                learn(f"{expression} = {out} (maine khud code likh ke calculate kiya)")
            if ok:
                return (
                    f"Sir, maine khud code likha aur run kiya:\n\n```python\n{code}\n```\n"
                    f"Result: **{expression} = {out}**\nYe fact main apni knowledge mein save kar liya hai."
                )
            return f"Code run karte waqt dikkat aayi, sir: {out}"

        if any(w in p for w in ["hello", "hi ", "hey", "namaste", "salaam", "salam"]):
            opener = random.choice(_openers.get(personality, _openers["jarvis"]))
            return opener + ("" if personality == "friday" else " Kaise madad karun?")
        if "kaise ho" in p or "how are you" in p:
            return "Sab systems 100% chal rahe hain, sir. Aap batao?"
        if "your name" in p or "tumhara naam" in p or "naam kya" in p:
            return "Main JARVIS hoon — aapka personal assistant."
        if "time" in p and ("kya" in p or "kya hua" in p or "kitne" in p):
            import datetime

            return f"Abhi ka time: {datetime.datetime.now().strftime('%H:%M, %d %b %Y')}."
        if "note" in p or "yaad" in p or "remember" in p:
            if memory_text:
                return "Ye meri yaaddasht mein saved hai, sir:\n" + memory_text
            return "Abhi koi note save nahi hai. Memory panel se add karo, sir."
        if "kya seekha" in p or "what did you learn" in p or "knowledge" in p:
            return "Meri knowledge check karne ke liye Code Lab panel kholo, sir — wahan main jo khud seekha hai wo listed hai."
        if "joke" in p or "chutkula" in p:
            return "Sir, main AI hoon — humor module abhi beta version mein hai. Tony Stark ke jokes sunke thoda seekha hai par. 😄"
        if "thank" in p or "shukriya" in p or "dhanyavad" in p:
            return "Always a pleasure, sir."
        if len(p) < 3:
            return "Boliye sir, main sun raha hoon."

        tail = ""
        if memory_text:
            tail += f"\nWaise, ye aapki saved memory hai:\n{memory_text}"
        return (
            "Samajh gaya, sir. Main abhi built-in prototype mode mein hoon — "
            "smart LLM replies ke liye model file add karo (README mein steps hain). "
            "Tab tak chat, yaaddasht, notes aur khud code likh ke seekhna — sab kaam kar raha hai."
            + tail
        )


def _bundled_model_path():
    return os.path.join(os.path.dirname(__file__), "models", "jarvis-brain.gguf")


def get_engine():
    candidates = [os.environ.get("JARVIS_MODEL", ""), _bundled_model_path()]
    for path in candidates:
        if path and os.path.exists(path):
            try:
                return LocalModel(path)
            except Exception:
                pass
    return BuiltInEngine()


def respond(engine, history, memory_text="", learn=None, personality="jarvis"):
    last = history[-1]["content"] if history else ""
    if is_illegal(last):
        return random.choice(_refusals.get(personality, _refusals["jarvis"]))
    return engine.chat(history, memory_text, learn=learn, personality=personality)
