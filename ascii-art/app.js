/* ASCII ART STUDIO — mine
   - Pic → ASCII conversion
   - Top-to-bottom reveal animation
   - Continuous "video" motion (wave + sparkle + scanline)
   - Eyes follow the cursor (2 eye boxes)
*/

const $ = (id) => document.getElementById(id);
const asciiEl = $("ascii");
const work = $("work");
const wctx = work.getContext("2d", { willReadFrequently: true });
const hint = $("hint");

const RAMP = " .:-=+*#%@";
const COLS = 110;
const CELL_ASPECT = 2.05;

let grid = [];
let ROWS = 0;
let eyeBoxes = [];
let motion = true;
let eyeSetMode = false;
let eyeDrag = null;
let mouse = { x: 0, y: 0, inside: false };
let revealStart = performance.now();
let REVEAL_MS = 2600;

/* ---------- demo face (works instantly, no upload needed) ---------- */
function drawDemoFace(ctx, w, h) {
  ctx.fillStyle = "#000";
  ctx.fillRect(0, 0, w, h);

  const g = ctx.createRadialGradient(w / 2, h / 2, 10, w / 2, h / 2, w / 2);
  g.addColorStop(0, "#20344d");
  g.addColorStop(1, "#000");
  ctx.fillStyle = g;
  ctx.fillRect(0, 0, w, h);

  const cx = w / 2, cy = h / 2, r = Math.min(w, h) * 0.42;
  ctx.strokeStyle = "#9fd8ff";
  ctx.lineWidth = Math.max(2, w * 0.012);
  ctx.beginPath();
  ctx.arc(cx, cy, r, 0, Math.PI * 2);
  ctx.stroke();

  ctx.strokeStyle = "rgba(0,212,255,0.35)";
  ctx.lineWidth = Math.max(1, w * 0.004);
  ctx.beginPath();
  ctx.arc(cx, cy, r * 1.12, 0, Math.PI * 2);
  ctx.stroke();

  const eyeY = cy - r * 0.15;
  const eyeDX = r * 0.42;
  const eyeR = r * 0.22;
  for (const sx of [-1, 1]) {
    const ex = cx + sx * eyeDX;
    ctx.fillStyle = "#eaf9ff";
    ctx.beginPath();
    ctx.ellipse(ex, eyeY, eyeR, eyeR * 1.25, 0, 0, Math.PI * 2);
    ctx.fill();
    ctx.fillStyle = "#0a1826";
    ctx.beginPath();
    ctx.arc(ex, eyeY, eyeR * 0.45, 0, Math.PI * 2);
    ctx.fill();
    ctx.fillStyle = "#ffffff";
    ctx.beginPath();
    ctx.arc(ex - eyeR * 0.2, eyeY - eyeR * 0.35, eyeR * 0.14, 0, Math.PI * 2);
    ctx.fill();
  }

  ctx.strokeStyle = "#9fd8ff";
  ctx.lineWidth = Math.max(2, w * 0.01);
  ctx.beginPath();
  ctx.arc(cx, cy + r * 0.2, r * 0.5, Math.PI * 0.25, Math.PI * 0.75);
  ctx.stroke();
}

/* ---------- image → ascii grid ---------- */
function demoEyes(cols, rows) {
  const eyeW = cols * 0.1, eyeH = rows * 0.16;
  return [
    { x0: cols / 2 - cols * 0.19 - eyeW / 2, y0: rows / 2 - rows * 0.09 - eyeH / 2, x1: cols / 2 - cols * 0.19 + eyeW / 2, y1: rows / 2 - rows * 0.09 + eyeH / 2 },
    { x0: cols / 2 + cols * 0.19 - eyeW / 2, y0: rows / 2 - rows * 0.09 - eyeH / 2, x1: cols / 2 + cols * 0.19 + eyeW / 2, y1: rows / 2 - rows * 0.09 + eyeH / 2 },
  ];
}

function photoEyes(cols, rows) {
  const eyeW = cols * 0.07, eyeH = rows * 0.09;
  return [
    { x0: cols * 0.48 - eyeW / 2, y0: rows * 0.30 - eyeH / 2, x1: cols * 0.48 + eyeW / 2, y1: rows * 0.30 + eyeH / 2 },
    { x0: cols * 0.54 - eyeW / 2, y0: rows * 0.30 - eyeH / 2, x1: cols * 0.54 + eyeW / 2, y1: rows * 0.30 + eyeH / 2 },
  ];
}

function imageToGrid(drawFn, w, h, eyesFn) {
  work.width = w;
  work.height = h;
  drawFn(wctx, w, h);

  ROWS = Math.max(10, Math.round(w / COLS / CELL_ASPECT * (h / w) * COLS * (h / w)) || 1);
  ROWS = Math.max(10, Math.round((COLS * (h / w)) / CELL_ASPECT));
  const cols = COLS;

  const data = wctx.getImageData(0, 0, w, h).data;
  grid = [];
  for (let gy = 0; gy < ROWS; gy++) {
    const row = [];
    for (let gx = 0; gx < cols; gx++) {
      let sum = 0, count = 0;
      const x0 = Math.floor((gx * w) / cols);
      const x1 = Math.max(x0 + 1, Math.floor(((gx + 1) * w) / cols));
      const y0 = Math.floor((gy * h) / ROWS);
      const y1 = Math.max(y0 + 1, Math.floor(((gy + 1) * h) / ROWS));
      for (let y = y0; y < y1 && y < h; y += 2) {
        for (let x = x0; x < x1 && x < w; x += 2) {
          const i = (y * w + x) * 4;
          const lum = 0.2126 * data[i] + 0.7152 * data[i + 1] + 0.0722 * data[i + 2];
          sum += lum;
          count++;
        }
      }
      row.push(count ? sum / count : 0);
    }
    grid.push(row);
  }

  eyeBoxes = eyesFn ? eyesFn(cols, ROWS) : [];
  revealStart = performance.now();
}

/* ---------- default: user's own photo ---------- */
function loadDefaultPhoto() {
  const img = new Image();
  img.onload = () => {
    const maxW = 480;
    const scale = Math.min(1, maxW / img.width);
    const w = Math.round(img.width * scale);
    const h = Math.round(img.height * scale);
    imageToGrid((ctx, W, H) => {
      ctx.fillStyle = "#000";
      ctx.fillRect(0, 0, W, H);
      ctx.drawImage(img, 0, 0, W, H);
    }, w, h, photoEyes);
    hint.textContent = "Teri photo ka ASCII art ready! Aankhein cursor follow karti hain — apni aur pic bhi upload kar sakta hai.";
  };
  img.src = DEFAULT_PHOTO;
}

function loadDemo() {
  imageToGrid(drawDemoFace, 220, 110, demoEyes);
  hint.textContent = "Demo face loaded — aankhein already cursor follow karti hain! Apni pic upload karke magic dekho.";
}

function loadImageFile(file) {
  if (!file || !file.type.startsWith("image/")) return;
  const img = new Image();
  img.onload = () => {
    const maxW = 480;
    const scale = Math.min(1, maxW / img.width);
    const w = Math.round(img.width * scale);
    const h = Math.round(img.height * scale);
    imageToGrid((ctx, W, H) => {
      ctx.fillStyle = "#000";
      ctx.fillRect(0, 0, W, H);
      ctx.drawImage(img, 0, 0, W, H);
    }, w, h, null);
    hint.textContent = "Pic ASCII ban gayi! Aankhein follow karne ke liye 'Eyes Set' dabao, phir dono aankhon pe drag karke 2 dabbe banao.";
    URL.revokeObjectURL(img.src);
  };
  img.src = URL.createObjectURL(file);
}

/* ---------- render loop ---------- */
function clamp(v, lo, hi) { return Math.max(lo, Math.min(hi, v)); }

function eyeOffset() {
  if (!mouse.inside || !eyeBoxes.length) return { dx: 0, dy: 0 };
  const r = asciiEl.getBoundingClientRect();
  const cx = r.left + r.width / 2;
  const cy = r.top + r.height / 3;
  const dx = clamp(Math.round(((mouse.x - cx) / (r.width / 2)) * 2.2), -2, 2);
  const dy = clamp(Math.round(((mouse.y - cy) / (r.height / 2)) * 1.2), -1, 1);
  return { dx, dy };
}

function cellChar(bright, t, x, y) {
  let b = bright;
  if (motion) {
    const wave = Math.sin(t * 0.0012 + x * 0.35 + y * 0.22) * 14;
    b = clamp(b + wave, 0, 255);
    if (b > 200 && Math.random() < 0.004) b = 255;
    if (bright > 40 && Math.random() < 0.0015) b = clamp(b + 60, 0, 255);
  }
  const idx = clamp(Math.round((b / 255) * (RAMP.length - 1)), 0, RAMP.length - 1);
  return RAMP[idx];
}

function frame(t) {
  if (!grid.length) {
    requestAnimationFrame(frame);
    return;
  }
  const elapsed = t - revealStart;
  const revealRows = Math.min(ROWS, (elapsed / REVEAL_MS) * ROWS);
  const { dx, dy } = eyeOffset();
  const out = [];

  for (let y = 0; y < ROWS; y++) {
    if (y > revealRows) break;
    let line = "";
    const isEdge = Math.floor(revealRows) === y && revealRows < ROWS;
    for (let x = 0; x < COLS; x++) {
      let bright = grid[y][x];
      let sx = x, sy = y;

      for (const eb of eyeBoxes) {
        if (x >= eb.x0 && x <= eb.x1 && y >= eb.y0 && y <= eb.y1) {
          sx = clamp(x + dx, 0, COLS - 1);
          sy = clamp(y + dy, 0, ROWS - 1);
          bright = grid[sy][sx];
          break;
        }
      }

      let ch = cellChar(bright, t, x, y);
      if (isEdge) {
        const b = Math.max(bright, 90 + Math.random() * 60);
        ch = RAMP[clamp(Math.round((b / 255) * (RAMP.length - 1)), 0, RAMP.length - 1)];
      }
      line += ch;
    }
    out.push(line);
  }

  asciiEl.textContent = out.join("\n");
  requestAnimationFrame(frame);
}

/* ---------- eye box setting (drag 2 boxes) ---------- */
function prePos(e) {
  const r = asciiEl.getBoundingClientRect();
  const charW = r.width / COLS;
  const charH = parseFloat(getComputedStyle(asciiEl).lineHeight);
  const p = e.touches ? e.touches[0] : e;
  return {
    x: clamp(Math.round((p.clientX - r.left) / charW), 0, COLS - 1),
    y: clamp(Math.round((p.clientY - r.top) / charH), 0, ROWS - 1),
  };
}

function onDown(e) {
  if (!eyeSetMode || !ROWS) return;
  const p = prePos(e);
  eyeDrag = { x0: p.x, y0: p.y, x1: p.x, y1: p.y };
  e.preventDefault();
}
function onMove(e) {
  const p = e.touches ? e.touches[0] : e;
  mouse.x = p.clientX;
  mouse.y = p.clientY;
  mouse.inside = true;
  if (eyeSetMode && eyeDrag) {
    const q = prePos(e);
    eyeDrag.x1 = q.x;
    eyeDrag.y1 = q.y;
    e.preventDefault();
  }
}
function onUp() {
  if (eyeSetMode && eyeDrag) {
    const d = eyeDrag;
    const box = {
      x0: Math.min(d.x0, d.x1), x1: Math.max(d.x0, d.x1),
      y0: Math.min(d.y0, d.y1), y1: Math.max(d.y0, d.y1),
    };
    if (box.x1 - box.x0 > 1 && box.y1 - box.y0 > 0) {
      eyeBoxes.push(box);
      const left = eyeBoxes.length === 1 ? "1 dabba done — doosri aankh pe drag karo" : "Dono aankhein set! Ab cursor ghuma ke dekho 👀";
      hint.textContent = left;
      if (eyeBoxes.length >= 2) {
        eyeSetMode = false;
        $("btnEyes").classList.remove("active");
        $("btnEyes").textContent = "👁 Eyes Set: click 2 boxes";
      }
    }
    eyeDrag = null;
  }
}

document.addEventListener("pointerdown", onDown, { passive: false });
document.addEventListener("pointermove", onMove, { passive: false });
document.addEventListener("pointerup", onUp);
document.addEventListener("pointerleave", () => (mouse.inside = false));

/* ---------- toolbar ---------- */
$("fileInput").addEventListener("change", (e) => loadImageFile(e.target.files[0]));
$("btnReplay").addEventListener("click", () => (revealStart = performance.now()));
$("btnDemo").addEventListener("click", loadDemo);

$("btnEyes").addEventListener("click", () => {
  eyeSetMode = !eyeSetMode;
  if (eyeSetMode) {
    eyeBoxes = [];
    $("btnEyes").classList.add("active");
    hint.textContent = "Eye set mode: pehli aankh pe DRAG karke dabba banao, phir doosri pe.";
  } else {
    $("btnEyes").classList.remove("active");
  }
});

$("btnMotion").addEventListener("click", () => {
  motion = !motion;
  $("btnMotion").textContent = motion ? "🎬 Motion: ON" : "🎬 Motion: OFF";
  $("btnMotion").classList.toggle("active", motion);
});
$("btnMotion").classList.add("active");

const COLORS = ["cyan", "green", "gold", "magenta"];
const COLOR_LABEL = { cyan: "🎨 Cyan", green: "🎨 Green", gold: "🎨 Gold", magenta: "🎨 Magenta" };
let colorIdx = 0;
$("btnColor").addEventListener("click", () => {
  colorIdx = (colorIdx + 1) % COLORS.length;
  asciiEl.className = COLORS[colorIdx];
  $("btnColor").textContent = COLOR_LABEL[COLORS[colorIdx]];
});

let sizeLevel = 0;
const SIZES = ["9px", "8px", "10px", "12px", "7px"];
$("btnSize").addEventListener("click", () => {
  sizeLevel = (sizeLevel + 1) % SIZES.length;
  asciiEl.style.fontSize = SIZES[sizeLevel];
});

/* drag & drop */
document.addEventListener("dragover", (e) => e.preventDefault());
document.addEventListener("drop", (e) => {
  e.preventDefault();
  if (e.dataTransfer.files.length) loadImageFile(e.dataTransfer.files[0]);
});

/* ---------- go ---------- */
loadDefaultPhoto();
requestAnimationFrame(frame);
