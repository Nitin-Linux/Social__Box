"""Safe code execution sandbox for JARVIS self-programming.

Restrictions:
- Blocklist check (imports, file/network access, dunder tricks)
- Runs in an isolated `python -I` subprocess with a hard timeout
- No state shared with the main app process
"""

import subprocess
import sys

BLOCKED_PATTERNS = [
    "import ", "__import__", "import(", "eval(", "exec(",
    "os.", "sys.", "subprocess", "socket", "shutil", "pathlib",
    "open(", "file(", "input(", "compile(", "globals(", "locals(",
    "getattr", "setattr", "__", "breakpoint", "help(",
]

MAX_CODE_LEN = 3000
TIMEOUT = 5


def run_code(code: str):
    """Returns (ok: bool, output: str)."""
    code = (code or "").strip()
    if not code:
        return False, "Code khali hai."
    if len(code) > MAX_CODE_LEN:
        return False, f"Code {MAX_CODE_LEN} chars se chhota hona chahiye."
    low = code.lower()
    for pat in BLOCKED_PATTERNS:
        if pat.lower() in low:
            return False, f"Sandbox rule violation: '{pat}' allowed nahi hai (safety layer)."

    try:
        proc = subprocess.run(
            [sys.executable, "-I", "-c", code],
            capture_output=True,
            text=True,
            timeout=TIMEOUT,
        )
    except subprocess.TimeoutExpired:
        return False, f"Timeout: code {TIMEOUT}s se zyada chala (infinite loop?)."
    except Exception as e:
        return False, f"Sandbox error: {e}"

    out = (proc.stdout or "").strip()
    err = (proc.stderr or "").strip()
    if proc.returncode != 0:
        return False, err or "Runtime error."
    return True, out or "(no output — print() ka use karo)"
