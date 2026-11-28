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

_refusals = [
    "Sorry sir, ye kaam mere security protocols ke against hai. Illegal ya harmful cheezein main nahi kar sakta — lekin koi legal alternative chahiye toh batao.",
    "Negative, sir. Is tarah ki request main process nahi kar sakta. Safe aur legal tareeka ho toh main puri madad karunga.",
    "Access denied, sir. Ye illegal/harmful category mein aata hai. Kuch aur try karein — main wahan poori tarah available hoon.",
]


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

    def chat(self, history, memory_text=""):
        msgs = [{"role": "system", "content": SYSTEM_PROMPT + (f"\nUser memory/notes:\n{memory_text}" if memory_text else "")}]
        msgs += history[-12:]
        out = self.llm.create_chat_completion(messages=msgs, max_tokens=400, temperature=0.7)
        return out["choices"][0]["message"]["content"]


_builtin_openers = [
    "At your service, sir.",
    "Online and listening, sir.",
    "Systems green, sir.",
]


class BuiltInEngine:
    """Zero-dependency fallback brain for the prototype."""

    def chat(self, history, memory_text=""):
        last = (history[-1]["content"] if history else "").lower().strip()
        p = last

        if any(w in p for w in ["hello", "hi ", "hey", "namaste", "salaam", "salam"]):
            return f"{random.choice(_builtin_openers)} Kaise madad karun?"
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
        if "joke" in p or "chutkula" in p:
            return "Sir, main AI hoon — humor module abhi beta version mein hai. Tony Stark ke jokes sunke thoda seekha hai par. 😄"
        if "thank" in p or "shukriya" in p or "dhanyavad" in p:
            return "Always a pleasure, sir."
        if len(p) < 3:
            return "Boliye sir, main sun raha hoon."

        if memory_text:
            return (
                "Main aapki baat samajh gaya, sir. Prototype mode mein mere answers simple hain — "
                "pura LLM brain activate karne ke liye model file lagao (README dekho). "
                f"Waise, ye aapki saved memory hai:\n{memory_text}"
            )
        return (
            "Samajh gaya, sir. Main abhi built-in prototype mode mein hoon — "
            "smart LLM replies ke liye model file add karo (README mein steps hain). "
            "Tab tak yaaddasht, notes aur chat — sab kaam kar raha hai."
        )


def get_engine():
    path = os.environ.get("JARVIS_MODEL", "")
    if path and os.path.exists(path):
        try:
            return LocalModel(path)
        except Exception:
            pass
    return BuiltInEngine()


def respond(engine, history, memory_text=""):
    last = history[-1]["content"] if history else ""
    if is_illegal(last):
        return random.choice(_refusals)
    return engine.chat(history, memory_text)
