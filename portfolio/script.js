(() => {
  'use strict';

  const canvas = document.getElementById('heroCanvas');
  const ctx = canvas.getContext('2d');
  const stage = document.getElementById('heroStage');
  const heroContent = document.getElementById('heroContent');
  const scrollHint = document.getElementById('scrollHint');
  const zoomWrap = document.getElementById('zoomWrap');
  const nav = document.getElementById('nav');
  const glow = document.getElementById('cursorGlow');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const PHOTOS = ['nitin.jpg'];
  const RAMP = ' .:-=+*#%@';
  const GREEN = [75, 225, 195];

  let W = 0, H = 0, dpr = 1;
  let cells = [];
  let gridDone = false;
  let img = null;
  let start = 0;
  let finished = false;

  const rand = (a, b) => a + Math.random() * (b - a);
  const easeOutCubic = t => 1 - Math.pow(1 - t, 3);
  const easeInOut = t => t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

  const T_SCATTER = 1400;
  const T_ASCII = 2600;
  const T_COLOR = 2000;
  const T_FADE = 900;
  const T_TOTAL = T_SCATTER + T_ASCII + T_COLOR + T_FADE;

  function sampleImage(image, cols) {
    const rows = Math.max(24, Math.round((image.height / image.width) * cols * 0.6));
    const off = document.createElement('canvas');
    off.width = cols;
    off.height = rows;
    const octx = off.getContext('2d');
    octx.drawImage(image, 0, 0, cols, rows);
    const data = octx.getImageData(0, 0, cols, rows).data;

    const portraitW = Math.min(W, H) * 0.52;
    const cellW = portraitW / cols;
    const cellH = cellW * 1.66;
    const gridW = cols * cellW;
    const gridH = rows * cellH;
    const ox = (W - gridW) / 2;
    const oy = (H - gridH) / 2;

    const list = [];
    for (let r = 0; r < rows; r++) {
      for (let c = 0; c < cols; c++) {
        const i = (r * cols + c) * 4;
        const br = (data[i] * 0.299 + data[i + 1] * 0.587 + data[i + 2] * 0.114) / 255;
        const edge = Math.hypot(c - cols / 2, r - rows / 2);
        list.push({
          gx: ox + c * cellW + cellW / 2,
          gy: oy + r * cellH + cellH / 2,
          sx: rand(-0.15, 1.15) * W,
          sy: Math.random() < 0.5 ? rand(-0.25, -0.02) * H : rand(1.02, 1.3) * H,
          br,
          color: [data[i], data[i + 1], data[i + 2]],
          ch: RAMP[clamp(Math.floor(br * RAMP.length), 0, RAMP.length - 1)],
          delay: (edge / (cols * 0.75)) * 900 + rand(0, 500),
          jit: rand(0, Math.PI * 2),
          size: cellH * 0.92,
          cw: cellW
        });
      }
    }
    return { cells: list, cellH, gridH, oy };
  }

  function resize() {
    dpr = Math.min(2, window.devicePixelRatio || 1);
    W = window.innerWidth;
    H = window.innerHeight;
    canvas.width = W * dpr;
    canvas.height = H * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    if (img && finished) drawPhoto(1);
  }

  function drawPhoto(alpha) {
    ctx.clearRect(0, 0, W, H);
    ctx.save();
    ctx.globalAlpha = alpha;
    const scale = Math.max(W / img.width, H / img.height) * 0.72;
    const w = img.width * scale;
    const h = img.height * scale;
    ctx.shadowColor = 'rgba(124, 107, 255, 0.35)';
    ctx.shadowBlur = 80;
    ctx.drawImage(img, (W - w) / 2, (H - h) / 2, w, h);
    ctx.restore();
  }

  function drawFrame(now) {
    const t = now - start;
    ctx.clearRect(0, 0, W, H);

    const scatterP = clamp(t / T_SCATTER, 0, 1);
    const asciiT = t - T_SCATTER;
    const colorT = t - T_SCATTER - T_ASCII;
    const fadeT = t - T_SCATTER - T_ASCII - T_COLOR;

    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    for (let i = 0; i < cells.length; i++) {
      const c = cells[i];

      if (scatterP < 1) {
        const p = easeOutCubic(scatterP);
        const x = c.sx + (c.gx - c.sx) * p;
        const y = c.sy + (c.gy - c.sy) * p;
        ctx.globalAlpha = 0.5 + 0.4 * p;
        ctx.fillStyle = `rgb(${GREEN[0]},${GREEN[1]},${GREEN[2]})`;
        ctx.beginPath();
        ctx.arc(x, y, Math.max(1, c.cw * 0.18), 0, Math.PI * 2);
        ctx.fill();
        continue;
      }

      const at = asciiT - c.delay;
      if (at <= 0) continue;
      const ap = clamp(at / 600, 0, 1);
      const jp = clamp(at / 250, 0, 1);
      const jitter = (1 - jp) * 6;

      let cr = GREEN[0], cg = GREEN[1], cb = GREEN[2];
      let rectA = 0;

      if (colorT > 0) {
        const rowDelay = ((c.gy - 0) / H) * T_COLOR * 0.7;
        const cp = clamp((colorT - rowDelay) / (T_COLOR * 0.35), 0, 1);
        cr = GREEN[0] + (c.color[0] - GREEN[0]) * cp;
        cg = GREEN[1] + (c.color[1] - GREEN[1]) * cp;
        cb = GREEN[2] + (c.color[2] - GREEN[2]) * cp;
        rectA = cp * 0.55;
      }

      if (c.br > 0.1) {
        if (rectA > 0) {
          ctx.fillStyle = `rgba(${c.color[0]},${c.color[1]},${c.color[2]},${rectA})`;
          ctx.fillRect(c.gx - c.cw / 2, c.gy - c.size / 2, c.cw, c.size);
        }
        ctx.globalAlpha = ap * (0.35 + c.br * 0.65);
        ctx.fillStyle = `rgb(${cr | 0},${cg | 0},${cb | 0})`;
        ctx.font = `500 ${c.size}px 'JetBrains Mono', monospace`;
        ctx.fillText(c.ch, c.gx + Math.sin(c.jit + now / 90) * jitter, c.gy);
      } else {
        ctx.globalAlpha = ap * 0.25;
        ctx.fillStyle = `rgba(${GREEN[0]},${GREEN[1]},${GREEN[2]},1)`;
        ctx.beginPath();
        ctx.arc(c.gx, c.gy, Math.max(0.8, c.cw * 0.12), 0, Math.PI * 2);
        ctx.fill();
      }
    }

    ctx.globalAlpha = 1;

    if (fadeT > 0) {
      const fp = clamp(fadeT / T_FADE, 0, 1);
      const eased = easeInOut(fp);
      drawPhotoOverAscii(eased);
      if (fp >= 1) { finished = true; showContent(); drawPhoto(1); return; }
    }

    requestAnimationFrame(drawFrame);
  }

  function drawPhotoOverAscii(p) {
    ctx.save();
    ctx.globalAlpha = p;
    const scale = Math.max(W / img.width, H / img.height) * 0.72;
    const w = img.width * scale;
    const h = img.height * scale;
    ctx.shadowColor = 'rgba(124, 107, 255, 0.35)';
    ctx.shadowBlur = 80;
    ctx.drawImage(img, (W - w) / 2, (H - h) / 2, w, h);
    ctx.restore();
  }

  function showContent() {
    heroContent.classList.add('visible');
    scrollHint.style.opacity = '1';
  }

  function startIntro() {
    resize();
    const cols = W < 700 ? 52 : 84;
    const s = sampleImage(img, cols);
    cells = s.cells;
    if (reduced) {
      finished = true;
      drawPhoto(1);
      showContent();
      return;
    }
    start = performance.now();
    requestAnimationFrame(drawFrame);
  }

  function init() {
    const image = new Image();
    image.onload = () => { img = image; startIntro(); };
    image.onerror = () => {
      heroContent.classList.add('visible');
    };
    image.src = PHOTOS[0];
  }

  /* ---------- scroll zoom ---------- */
  function onScroll() {
    const vh = window.innerHeight;
    const total = zoomWrap.offsetHeight - vh;
    const p = clamp(window.scrollY / total, 0, 1);

    if (finished || reduced) {
      const zoom = 1 + easeInOut(p) * 4.5;
      const fade = 1 - clamp((p - 0.55) / 0.35, 0, 1);
      stage.style.transform = `scale(${zoom})`;
      stage.style.opacity = String(fade);
      heroContent.style.opacity = String(clamp(1 - p * 4, 0, 1));
    } else {
      stage.style.opacity = String(1 - clamp((p - 0.8) / 0.2, 0, 1));
    }
    if (p > 0.05) scrollHint.style.opacity = '0';
    else if (finished) scrollHint.style.opacity = '1';

    nav.classList.toggle('scrolled', window.scrollY > 40);
  }

  window.addEventListener('scroll', onScroll, { passive: true });

  /* ---------- cursor glow ---------- */
  window.addEventListener('pointermove', e => {
    glow.style.left = e.clientX + 'px';
    glow.style.top = e.clientY + 'px';
  });

  /* ---------- reveals + counters ---------- */
  const io = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (!en.isIntersecting) return;
      en.target.classList.add('visible');
      en.target.querySelectorAll('[data-count]').forEach(runCounter);
      io.unobserve(en.target);
    });
  }, { threshold: 0.18 });

  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  function runCounter(el) {
    if (el.dataset.done) return;
    el.dataset.done = '1';
    const target = parseInt(el.dataset.count, 10);
    const dur = 1400;
    const t0 = performance.now();
    (function tick(now) {
      const p = clamp((now - t0) / dur, 0, 1);
      el.textContent = Math.round(target * easeOutCubic(p));
      if (p < 1) requestAnimationFrame(tick);
    })(t0);
  }

  document.getElementById('year').textContent = new Date().getFullYear();

  window.addEventListener('resize', resize);
  init();
  onScroll();
})();
