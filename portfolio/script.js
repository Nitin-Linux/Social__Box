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
  const progress = document.getElementById('progress');
  const buildStatus = document.getElementById('buildStatus');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const RAMP = ' .,:;-~=+*!?#%@08&$';
  const CELL_ASPECT = 1.345;
  const CODE_CHARS = '{}<>/*;=+#%&$@!?018-_.:'.split('');
  const WARM = [0, 255, 65];
  const PEACH = [0, 190, 90];

  let W = 0, H = 0, dpr = 1;
  let cells = [];
  let photoRect = null;
  let img = null;
  let start = 0;
  let finished = false;

  const rand = (a, b) => a + Math.random() * (b - a);
  const easeOutCubic = t => 1 - Math.pow(1 - t, 3);
  const easeInOut = t => t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

  const T_SCATTER = 1500;
  const T_ASCII = 2800;
  const T_HOLD = 700;
  const T_COLOR = 2000;
  const T_FADE = 900;
  const T_TOTAL = T_SCATTER + T_ASCII + T_HOLD + T_COLOR + T_FADE;

  function photoRectFor(image) {
    let scale = Math.min(W / image.width, H / image.height) * (W < 900 ? 0.55 : 0.76);
    if (W >= 900) scale = Math.min(scale, 430 / image.width);
    const pw = image.width * scale;
    const ph = image.height * scale;
    const x = (W - pw) / 2;
    const y = W < 900 ? H * 0.07 : (H - ph) / 2 + H * 0.03;
    return { x, y, w: pw, h: ph };
  }

  function boxBlur(src, w, h, r) {
    const tmp = new Float32Array(src.length);
    const out = new Float32Array(src.length);
    const win = r * 2 + 1;
    for (let y = 0; y < h; y++) {
      const row = y * w;
      let sum = 0;
      for (let x = -r; x <= r; x++) sum += src[row + clamp(x, 0, w - 1)];
      for (let x = 0; x < w; x++) {
        tmp[row + x] = sum / win;
        sum += src[row + clamp(x + r + 1, 0, w - 1)] - src[row + clamp(x - r, 0, w - 1)];
      }
    }
    for (let x = 0; x < w; x++) {
      let sum = 0;
      for (let y = -r; y <= r; y++) sum += tmp[clamp(y, 0, h - 1) * w + x];
      for (let y = 0; y < h; y++) {
        out[y * w + x] = sum / win;
        sum += tmp[clamp(y + r + 1, 0, h - 1) * w + x] - tmp[clamp(y - r, 0, w - 1)];
      }
    }
    return out;
  }

  function sampleImage(image, rect, cols) {
    const rows = clamp(Math.round((image.height / image.width) * cols / CELL_ASPECT), 24, 140);
    const off = document.createElement('canvas');
    off.width = cols;
    off.height = rows;
    const octx = off.getContext('2d', { willReadFrequently: true });
    octx.drawImage(image, 0, 0, cols, rows);
    const data = octx.getImageData(0, 0, cols, rows).data;

    const raw = new Float32Array(cols * rows);
    for (let i = 0, p = 0; i < raw.length; i++, p += 4) {
      raw[i] = data[p] * 0.299 + data[p + 1] * 0.587 + data[p + 2] * 0.114;
    }
    const smooth = boxBlur(raw, cols, rows, 2);
    const sorted = Float32Array.from(raw).sort();
    const p90 = sorted[Math.floor(sorted.length * 0.9)];

    const cellW = rect.w / cols;
    const cellH = rect.h / rows;

    const list = [];
    for (let r = 0; r < rows; r++) {
      for (let c = 0; c < cols; c++) {
        const i = r * cols + c;
        const mix = 0.5 * smooth[i] + 0.35 * raw[i] + 0.15 * p90;
        const v = clamp(mix, 0, 255);
        const idx = v < 10 ? 0 : Math.max(1, Math.floor(Math.pow(v / 255, 0.9) * (RAMP.length - 1)));
        const p = i * 4;
        const br = raw[i] / 255;
        const edge = Math.hypot(c - cols / 2, (r - rows * 0.35) / 1.4);
        list.push({
          gx: rect.x + c * cellW + cellW / 2,
          gy: rect.y + r * cellH + cellH / 2,
          sx: rand(-0.15, 1.15) * W,
          sy: Math.random() < 0.5 ? rand(-0.3, -0.02) * H : rand(1.05, 1.35) * H,
          br,
          color: [data[p], data[p + 1], data[p + 2]],
          ch: RAMP[idx],
          code: CODE_CHARS[(Math.random() * CODE_CHARS.length) | 0],
          delay: (edge / (cols * 0.8)) * 1000 + rand(0, 450),
          jit: rand(0, Math.PI * 2),
          size: cellH * 0.95,
          cw: cellW,
          hue: c / cols
        });
      }
    }
    return list;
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
    const r = photoRect;
    ctx.clearRect(0, 0, W, H);
    ctx.save();
    ctx.globalAlpha = alpha;
    ctx.shadowColor = 'rgba(0, 255, 65, 0.3)';
    ctx.shadowBlur = 90;
    ctx.drawImage(img, r.x, r.y, r.w, r.h);
    ctx.restore();
  }

  function drawFrame(now) {
    const t = now - start;
    ctx.clearRect(0, 0, W, H);

    const scatterP = clamp(t / T_SCATTER, 0, 1);
    const asciiT = t - T_SCATTER;
    const colorT = t - T_SCATTER - T_ASCII - T_HOLD;
    const fadeT = t - T_SCATTER - T_ASCII - T_HOLD - T_COLOR;

    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    for (let i = 0; i < cells.length; i++) {
      const c = cells[i];

      if (scatterP < 1) {
        const p = easeOutCubic(scatterP);
        const x = c.sx + (c.gx - c.sx) * p;
        const y = c.sy + (c.gy - c.sy) * p;
        const cr = Math.round(WARM[0] + (PEACH[0] - WARM[0]) * c.hue);
        const cg = Math.round(WARM[1] + (PEACH[1] - WARM[1]) * c.hue);
        const cb = Math.round(WARM[2] + (PEACH[2] - WARM[2]) * c.hue);
        ctx.globalAlpha = 0.35 + 0.45 * p;
        ctx.fillStyle = `rgb(${cr},${cg},${cb})`;
        ctx.font = `500 ${c.size * 0.8}px 'JetBrains Mono', monospace`;
        ctx.fillText(c.code, x, y);
        continue;
      }

      const at = asciiT - c.delay;
      if (at <= 0) continue;
      const ap = clamp(at / 550, 0, 1);
      const pop = 0.6 + 0.4 * ap;
      const jp = clamp(at / 300, 0, 1);
      const jitter = (1 - jp) * 7;

      let cr = Math.round(WARM[0] + (PEACH[0] - WARM[0]) * c.hue);
      let cg = Math.round(WARM[1] + (PEACH[1] - WARM[1]) * c.hue);
      let cb = Math.round(WARM[2] + (PEACH[2] - WARM[2]) * c.hue);
      let rectA = 0;

      if (colorT > 0) {
        const rowDelay = (c.gy / H) * T_COLOR * 0.65;
        const cp = clamp((colorT - rowDelay) / (T_COLOR * 0.4), 0, 1);
        cr += (c.color[0] - cr) * cp;
        cg += (c.color[1] - cg) * cp;
        cb += (c.color[2] - cb) * cp;
        rectA = cp * 0.6;
      }

      if (c.br > 0.09 && c.ch !== ' ') {
        if (rectA > 0) {
          ctx.fillStyle = `rgba(${c.color[0]},${c.color[1]},${c.color[2]},${rectA})`;
          ctx.fillRect(c.gx - c.cw / 2, c.gy - c.size / 2, c.cw, c.size);
        }
        ctx.globalAlpha = ap * (0.4 + c.br * 0.6);
        ctx.fillStyle = `rgb(${cr | 0},${cg | 0},${cb | 0})`;
        ctx.font = `500 ${c.size * pop}px 'JetBrains Mono', monospace`;
        ctx.fillText(c.ch, c.gx + Math.sin(c.jit + now / 85) * jitter, c.gy);
      } else {
        ctx.globalAlpha = ap * 0.22;
        ctx.fillStyle = `rgba(${cr | 0},${cg | 0},${cb | 0},1)`;
        ctx.beginPath();
        ctx.arc(c.gx, c.gy, Math.max(0.7, c.cw * 0.1), 0, Math.PI * 2);
        ctx.fill();
      }
    }

    ctx.globalAlpha = 1;

    if (fadeT > 0) {
      const fp = clamp(fadeT / T_FADE, 0, 1);
      const eased = easeInOut(fp);
      ctx.save();
      ctx.globalAlpha = eased;
      const r = photoRect;
      ctx.shadowColor = 'rgba(0, 255, 65, 0.3)';
      ctx.shadowBlur = 90;
      ctx.drawImage(img, r.x, r.y, r.w, r.h);
      ctx.restore();
      if (fp >= 1) { finished = true; showContent(); drawPhoto(1); return; }
    }

    requestAnimationFrame(drawFrame);
  }

  function startIntro() {
    resize();
    photoRect = photoRectFor(img);
    const cols = W < 700 ? 64 : 96;
    cells = sampleImage(img, photoRect, cols);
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
    image.src = 'nitin.jpg';
  }

  /* ---------- scroll zoom ---------- */
  function onScroll() {
    const vh = window.innerHeight;
    const total = zoomWrap.offsetHeight - vh;
    const p = clamp(window.scrollY / total, 0, 1);

    if (finished || reduced) {
      const zoom = 1 + easeInOut(p) * 4.2;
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
    const doc = document.documentElement;
    const sp = clamp(window.scrollY / (doc.scrollHeight - vh), 0, 1);
    progress.style.width = (sp * 100) + '%';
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
      en.target.querySelectorAll('.scramble').forEach(scrambleText);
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

  /* ---------- multi-cursor build (About) ---------- */
  const CURSORS = [
    { color: '#00ff41', label: 'root' },
    { color: '#ffb000', label: 'sudo' },
    { color: '#00e5ff', label: 'daemon' }
  ];
  const sleep = ms => new Promise(r => setTimeout(r, ms));

  function makeCursor(spec) {
    const el = document.createElement('div');
    el.className = 'build-cursor';
    el.innerHTML =
      '<svg viewBox="0 0 24 24" width="18" height="18"><path fill="' + spec.color +
      '" stroke="#fffdf9" stroke-width="1.2" d="M4 2 L4 20 L9 15.5 L12 22 L15 20.5 L12 14.5 L18.5 14 Z"/></svg>' +
      '<span style="background:' + spec.color + '">' + spec.label + '</span>';
    el.style.opacity = '0';
    return el;
  }

  async function buildAbout() {
    const section = document.querySelector('.about');
    if (!section || buildRunning) return;
    buildRunning = true;

    const targets = [...section.querySelectorAll('[data-build]')];
    if (!targets.length) { buildRunning = false; return; }

    targets.forEach(t => {
      t.classList.remove('built');
      t.querySelectorAll('[data-count]').forEach(c => {
        delete c.dataset.done;
        c.textContent = '0';
      });
    });

    buildStatus.classList.add('show');

    const cursors = CURSORS.map(spec => {
      const c = makeCursor(spec);
      c.style.left = rand(10, 60) + '%';
      c.style.top = rand(5, 40) + '%';
      section.appendChild(c);
      return c;
    });
    await sleep(60);
    cursors.forEach(c => { c.style.opacity = '1'; });
    await sleep(500);

    const place = async (target, cursor, i) => {
      const srect = section.getBoundingClientRect();
      const trect = target.getBoundingClientRect();
      const x = trect.left - srect.left + trect.width * (0.35 + Math.random() * 0.3);
      const y = trect.top - srect.top + trect.height * 0.5;
      cursor.style.transitionDuration = (0.45 + Math.random() * 0.35) + 's, ' + (0.45 + Math.random() * 0.35) + 's, 0.3s';
      cursor.style.left = x + 'px';
      cursor.style.top = y + 'px';
      await sleep(480 + Math.random() * 300);
      cursor.classList.add('click');
      const ripple = document.createElement('span');
      ripple.className = 'build-ripple';
      ripple.style.left = x + 'px';
      ripple.style.top = y + 'px';
      section.appendChild(ripple);
      setTimeout(() => ripple.remove(), 700);
      target.classList.add('built');
      const counters = target.querySelectorAll('[data-count]');
      if (counters.length) counters.forEach(runCounter);
      await sleep(240);
      cursor.classList.remove('click');
    };

    for (let i = 0; i < targets.length; i++) {
      place(targets[i], cursors[i % cursors.length], i);
      await sleep(420);
    }
    await sleep(1100);
    cursors.forEach(c => { c.style.opacity = '0'; });
    setTimeout(() => cursors.forEach(c => c.remove()), 600);
    buildStatus.classList.remove('show');
    buildRunning = false;
  }

  let buildRunning = false;
  let sectionWasOut = true;

  const buildIO = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (en.isIntersecting) {
        if (sectionWasOut) buildAbout();
        sectionWasOut = false;
      } else {
        sectionWasOut = true;
      }
    });
  }, { threshold: [0, 0.12], rootMargin: '0px 0px -8% 0px' });
  const aboutSection = document.querySelector('.about');
  if (aboutSection) buildIO.observe(aboutSection);

  /* ---------- text scramble ---------- */
  document.querySelectorAll('.scramble').forEach(el => { el.dataset.text = el.textContent; });

  function scrambleText(el) {
    if (el.dataset.scrambling) return;
    el.dataset.scrambling = '1';
    const text = el.dataset.text;
    const glyphs = '!<>-_\\/[]{}=+*^?#$%&';
    let frame = 0;
    const total = Math.max(16, text.length + 10);
    const iv = setInterval(() => {
      frame++;
      const settled = Math.floor((frame / total) * text.length);
      el.textContent = text.split('').map((c, i) =>
        c === ' ' ? ' ' : i < settled ? c : glyphs[(Math.random() * glyphs.length) | 0]
      ).join('');
      if (frame >= total) { el.textContent = text; clearInterval(iv); delete el.dataset.scrambling; }
    }, 28);
  }

  /* ---------- hero kicker typing ---------- */
  function typeKicker() {
    const el = document.getElementById('typeKicker');
    if (!el || el.dataset.typed) return;
    el.dataset.typed = '1';
    const text = '> whoami — nitin';
    let i = 0;
    const iv = setInterval(() => {
      el.textContent = text.slice(0, ++i);
      if (i >= text.length) clearInterval(iv);
    }, 45);
  }

  function showContent() {
    heroContent.classList.add('visible');
    scrollHint.style.opacity = '1';
    typeKicker();
  }

  /* ---------- matrix rain ---------- */
  const rain = document.getElementById('matrixRain');
  if (rain && !reduced) {
    const rctx = rain.getContext('2d');
    let rW = 0, rH = 0, drops = [];
    const glyphs = 'アイウエオカキクケコサシスセソ01<>[]{}$#@%&;:/'.split('');
    function rainResize() {
      rW = rain.width = window.innerWidth;
      rH = rain.height = window.innerHeight;
      drops = Array(Math.ceil(rW / 16)).fill(0).map(() => Math.floor(Math.random() * -60));
    }
    let lastRain = 0;
    function rainLoop(t) {
      if (t - lastRain > 66) {
        lastRain = t;
        rctx.fillStyle = 'rgba(1, 6, 2, 0.14)';
        rctx.fillRect(0, 0, rW, rH);
        rctx.font = '13px JetBrains Mono, monospace';
        for (let i = 0; i < drops.length; i++) {
          const ch = glyphs[(Math.random() * glyphs.length) | 0];
          rctx.fillStyle = Math.random() < 0.02 ? '#d6ffd9' : '#00ff41';
          rctx.fillText(ch, i * 16, drops[i] * 16);
          if (drops[i] * 16 > rH && Math.random() > 0.976) drops[i] = 0;
          drops[i]++;
        }
      }
      requestAnimationFrame(rainLoop);
    }
    rainResize();
    window.addEventListener('resize', rainResize);
    requestAnimationFrame(rainLoop);
  }

  window.addEventListener('resize', resize);
  init();
  onScroll();
})();
