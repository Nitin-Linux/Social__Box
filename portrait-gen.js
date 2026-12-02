// Portrait generator v2: converts any loaded <img> into PORTRAIT_DATA in the exact
// format consumed by wallpaper.js (mishratanya2311/Living-ASCII-Portrait).
// Math now mirrors the ORIGINAL tools/build_portrait_data.py:
//   - 220-column grid (same as the default portrait)
//   - tone mix 0.50*smooth + 0.35*raw + 0.15*p90
//   - full eye sockets kept (blink/pupil animation needs them)
//   - hair weight from face-distance + vertical flow (natural S-wave strands)
//   - automatic HAND region (bright skin cluster at chest) so hands breathe
//     instead of waving like hair
(() => {
  'use strict';

  const RAMP = ' .,:;-~=+*!?#%@08&$';
  const COLS = 220;
  const CELL_ASPECT = 1.345; // (576/92)/(1024/220) — same as default portrait
  const MAX_ROWS = 150;
  const MAX_CELLS = 30000;

  const R_HAIR = 1;
  const R_FACE = 2;
  const R_EYE_L = 3;
  const R_EYE_R = 4;
  const R_BINDI = 5;
  const R_HAND = 6;
  const R_BODY = 7;

  function clamp(v, lo, hi) {
    return v < lo ? lo : v > hi ? hi : v;
  }

  function imageToGray(img, srcW, srcH) {
    const cv = document.createElement('canvas');
    cv.width = srcW;
    cv.height = srcH;
    const cx = cv.getContext('2d', { willReadFrequently: true });
    cx.drawImage(img, 0, 0, srcW, srcH);
    const d = cx.getImageData(0, 0, srcW, srcH).data;
    const g = new Uint8ClampedArray(srcW * srcH);
    for (let i = 0, p = 0; i < g.length; i++, p += 4) {
      g[i] = (d[p] * 0.299 + d[p + 1] * 0.587 + d[p + 2] * 0.114) | 0;
    }
    return g;
  }

  function boxBlur(src, w, h, r) {
    const tmp = new Float32Array(src.length);
    const out = new Uint8ClampedArray(src.length);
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
        sum += tmp[clamp(y + r + 1, 0, h - 1) * w + x] - tmp[clamp(y - r, 0, h - 1) * w + x];
      }
    }
    return out;
  }

  // Auto eye detection: darkness + surrounding brightness + vertical preference.
  function detectEyes(gray, w, h) {
    const fallback = () => ({
      left: { cx: 0.415, cy: 0.34 },
      right: { cx: 0.585, cy: 0.34 },
    });
    try {
      const iw = w + 1;
      const ii = new Float64Array(iw * (h + 1));
      for (let y = 0; y < h; y++) {
        let rowSum = 0;
        for (let x = 0; x < w; x++) {
          rowSum += 255 - gray[y * w + x];
          ii[(y + 1) * iw + (x + 1)] = ii[y * iw + (x + 1)] + rowSum;
        }
      }
      const rectAvg = (x0, y0, x1, y1) => {
        x0 = clamp(Math.round(x0), 0, w);
        x1 = clamp(Math.round(x1), 0, w);
        y0 = clamp(Math.round(y0), 0, h);
        y1 = clamp(Math.round(y1), 0, h);
        const s = ii[y1 * iw + x1] - ii[y0 * iw + x1] - ii[y1 * iw + x0] + ii[y0 * iw + x0];
        const area = Math.max(1, (x1 - x0) * (y1 - y0));
        return s / area;
      };

      const ew = w * 0.052;
      const eh = ew * 0.45;
      const lefts = [];
      const rights = [];
      for (let fy = 0.14; fy <= 0.58; fy += 0.01) {
        for (let fx = 0.12; fx <= 0.88; fx += 0.012) {
          const cx = fx * w;
          const cy = fy * h;
          const inner = rectAvg(cx - ew / 2, cy - eh / 2, cx + ew / 2, cy + eh / 2);
          const nbL = rectAvg(cx - 1.4 * ew - ew * 0.25, cy - eh * 0.4, cx - 1.4 * ew + ew * 0.25, cy + eh * 0.4);
          const nbR = rectAvg(cx + 1.4 * ew - ew * 0.25, cy - eh * 0.4, cx + 1.4 * ew + ew * 0.25, cy + eh * 0.4);
          const sepDark = Math.min(inner - nbL, inner - nbR);
          const yPref = Math.exp(-Math.pow((fy - 0.34) / 0.14, 2));
          const compact = clamp(sepDark / 80, 0, 1);
          const score = Math.sqrt(inner / 255) * compact * yPref;
          const cand = { fx, fy, score };
          if (fx < 0.5) lefts.push(cand);
          else rights.push(cand);
        }
      }
      lefts.sort((a, b) => b.score - a.score);
      rights.sort((a, b) => b.score - a.score);
      lefts.length = Math.min(lefts.length, 30);
      rights.length = Math.min(rights.length, 30);

      let best = null;
      let bestScore = -1;
      for (const l of lefts) {
        for (const r of rights) {
          const sep = r.fx - l.fx;
          if (sep < 0.08 || sep > 0.5) continue;
          const fyDiff = Math.abs(l.fy - r.fy);
          if (fyDiff > 0.06) continue;
          const sc = (l.score + r.score) * (1 - 2 * fyDiff);
          if (sc > bestScore) {
            bestScore = sc;
            best = { l, r };
          }
        }
      }
      if (!best) return fallback();
      return {
        left: { cx: best.l.fx, cy: best.l.fy },
        right: { cx: best.r.fx, cy: best.r.fy },
      };
    } catch (err) {
      return fallback();
    }
  }

  function median(arr) {
    if (!arr.length) return 0;
    const a = Array.from(arr).sort((x, y) => x - y);
    const mid = a.length >> 1;
    return a.length % 2 ? a[mid] : (a[mid - 1] + a[mid]) / 2;
  }

  // eyesFrac (optional): { left: {cx,cy,rx?,ry?}, right: {...} } as fractions.
  function generate(img, eyesFrac) {
    const iw = img.naturalWidth || img.width;
    const ih = img.naturalHeight || img.height;
    if (!iw || !ih) throw new Error('Image not loaded');

    let srcW = 1024;
    let srcH = Math.round(1024 * ih / iw);
    if (srcH > 2400) {
      srcH = 2400;
      srcW = Math.max(64, Math.round(2400 * iw / ih));
    }
    if (srcH < 500) {
      srcH = 500;
      srcW = Math.max(64, Math.round(500 * iw / ih));
    }
    // Cap grid rows so tall portraits don't explode the cell budget
    let rows = Math.max(24, Math.round((srcH / (srcW / COLS)) / CELL_ASPECT));
    if (rows > MAX_ROWS) {
      const k = MAX_ROWS / rows;
      srcH = Math.max(200, Math.round(srcH * k));
      srcW = Math.max(64, Math.round(srcW * k));
      rows = MAX_ROWS;
    }
    const s = srcW / 1024;

    const cellW = srcW / COLS;
    const cellH = srcH / rows;

    const raw = imageToGray(img, srcW, srcH);
    const smooth = boxBlur(raw, srcW, srcH, 2);

    const eyes = eyesFrac
      ? {
          left: { cx: eyesFrac.left.cx, cy: eyesFrac.left.cy },
          right: { cx: eyesFrac.right.cx, cy: eyesFrac.right.cy },
        }
      : detectEyes(raw, srcW, srcH);

    const dist = Math.max(0.02, Math.abs(eyes.right.cx - eyes.left.cx)) * srcW;
    if (!eyes.left.rx) {
      const rxPx = dist * 0.34;
      const ryPx = rxPx * 0.42;
      eyes.left.rx = rxPx / srcW;
      eyes.left.ry = ryPx / srcH;
      eyes.right.rx = eyes.left.rx;
      eyes.right.ry = eyes.left.ry;
    }

    const LX = eyes.left.cx * srcW;
    const LY = eyes.left.cy * srcH;
    const RXe = eyes.right.cx * srcW;
    const RYe = eyes.right.cy * srcH;
    const LRX = Math.max(2, eyes.left.rx * srcW);
    const LRY = Math.max(2, eyes.left.ry * srcH);
    const RRX = Math.max(2, eyes.right.rx * srcW);
    const RRY = Math.max(2, eyes.right.ry * srcH);

    const fcx = (LX + RXe) / 2;
    const fcy = (LY + RYe) / 2 + dist * 1.35;
    const frx = dist * 1.85;
    const fry = dist * 2.2;
    const bodyTop = fcy + fry * 0.72;
    const headTop = fcy - fry;

    const regionMap = new Uint8Array(COLS * rows);
    const pending = [];

    // ---- PASS 1: geometry + tone (original formulas) ----
    for (let row = 0; row < rows; row++) {
      for (let col = 0; col < COLS; col++) {
        const px = (col + 0.5) * cellW;
        const py = (row + 0.5) * cellH;

        const x0 = Math.floor(col * cellW);
        const x1 = Math.min(srcW, Math.ceil((col + 1) * cellW));
        const y0 = Math.floor(row * cellH);
        const y1 = Math.min(srcH, Math.ceil((row + 1) * cellH));

        // Original: 0.50*smooth_mean + 0.35*raw_mean + 0.15*p90
        let sumSm = 0, sumRaw = 0, n = 0;
        const samples = [];
        const stepX = Math.max(1, Math.floor((x1 - x0) / 4));
        const stepY = Math.max(1, Math.floor((y1 - y0) / 3));
        for (let yy = y0; yy < y1; yy += stepY) {
          for (let xx = x0; xx < x1; xx += stepX) {
            sumSm += smooth[yy * srcW + xx];
            sumRaw += raw[yy * srcW + xx];
            samples.push(raw[yy * srcW + xx]);
            n++;
          }
        }
        if (!n) n = 1;
        samples.sort((a, b) => a - b);
        const p90 = samples[Math.min(samples.length - 1, Math.floor(samples.length * 0.9))];
        const val = 0.5 * (sumSm / n) + 0.35 * (sumRaw / n) + 0.15 * p90;

        let reg = 0;
        let u = 0;
        let vv = 0;

        const ul = (px - LX) / LRX;
        const vl = (py - LY) / LRY;
        if (ul * ul <= 1) {
          const maxV = Math.pow(Math.max(0, 1 - ul * ul), 0.70);
          if (Math.abs(vl) <= maxV) {
            reg = R_EYE_L;
            u = ul;
            vv = vl / (maxV + 1e-6);
          }
        }
        if (!reg) {
          const ur = (px - RXe) / RRX;
          const vr = (py - RYe) / RRY;
          if (ur * ur <= 1) {
            const maxV = Math.pow(Math.max(0, 1 - ur * ur), 0.70);
            if (Math.abs(vr) <= maxV) {
              reg = R_EYE_R;
              u = ur;
              vv = vr / (maxV + 1e-6);
            }
          }
        }
        if (!reg) {
          const fu = (px - fcx) / frx;
          const fv = (py - fcy) / fry;
          if (fu * fu + fv * fv <= 1) reg = R_FACE;
        }
        if (!reg) reg = py > bodyTop ? R_BODY : R_HAIR;
        regionMap[row * COLS + col] = reg;

        let vOut;
        if (reg === R_HAIR) {
          vOut = (val - 4) * 1.48;
          if (vOut > 0) vOut = 255 * Math.pow(Math.min(255, vOut) / 255, 0.84);
          vOut = clamp(vOut, 0, 255);
          if (vOut < 10.5) continue;
        } else if (reg === R_EYE_L || reg === R_EYE_R) {
          vOut = clamp((val - 6) * 1.34, 0, 255); // keep ALL eye cells
        } else {
          vOut = (val - 6) * 1.32;
          if (vOut < 12) continue;
          vOut = clamp(vOut, 0, 255);
        }
        const idx = vOut < 10 ? 0 : Math.max(1, Math.floor(Math.pow(vOut / 255, 0.9) * (RAMP.length - 1)));
        const lum = Math.min(255, Math.round(vOut < 10 ? 0 : 50 + vOut * 0.82));
        pending.push({ col, row, reg, idx, lum, u, v: vv, px, py, val });
      }
    }

    // ---- PASS 2: HAND detection (bright skin cluster at chest) ----
    // Original used a hand-traced polygon; here we auto-detect bright regions
    // in the chest area below the chin — typical for folded/praying hands.
    const bodyVals = [];
    for (let k = 0; k < pending.length; k++) {
      if (pending[k].reg === R_BODY) bodyVals.push(pending[k].val);
    }
    const bodyMed = median(bodyVals);
    const handThresh = Math.max(70, bodyMed * 1.35 + 20);
    const handTop = fcy + fry * 0.45;
    const handRx = frx * 1.05;
    const handRy = fry * 1.1;
    const handCyC = fcy + fry * 0.95;
    for (let k = 0; k < pending.length; k++) {
      const p = pending[k];
      if (p.reg !== R_BODY) continue;
      if (p.py < handTop) continue;
      const hu = (p.px - fcx) / handRx;
      const hv = (p.py - handCyC) / handRy;
      if (hu * hu + hv * hv > 1) continue;
      if (p.val > handThresh) {
        p.reg = R_HAND;
        regionMap[p.row * COLS + p.col] = R_HAND;
      }
    }

    // ---- PASS 3: metadata (hair weight/strand/zone per original formulas) ----
    let kept = pending;
    if (pending.length > MAX_CELLS) {
      const lums = pending.map((p) => p.lum).sort((a, b) => b - a);
      const cutoff = lums[MAX_CELLS - 1];
      kept = pending.filter((p) => p.lum >= cutoff);
    }

    const cells = [];
    for (let k = 0; k < kept.length; k++) {
      const p = kept[k];
      let uOrEdge = 0;
      let vOr0 = 0;
      let hw = 0;   // original leaves hw=0 for non-hair regions
      let strand = 0;
      let zone = 0;

      if (p.reg === R_EYE_L || p.reg === R_EYE_R) {
        uOrEdge = Math.round(clamp(p.u, -1, 1) * 100);
        vOr0 = Math.round(clamp(p.v, -1, 1) * 100);
      } else if (p.reg === R_HAIR) {
        // Distance from face ellipse edge (approximation of dist_to_poly_edges)
        const fu = (p.px - fcx) / frx;
        const fv = (p.py - fcy) / fry;
        const rNorm = Math.sqrt(fu * fu + fv * fv);
        const dFace = Math.max(0, rNorm - 1) * Math.min(frx, fry);
        const dTopRoot = Math.hypot((p.px - fcx) * 0.6, Math.max(0, p.py - headTop));
        const wDist = Math.min(1, dFace / (85 * s));
        const wVert = Math.min(1, Math.max(0, p.py - headTop) / (240 * s));
        hw = Math.max(0.08, Math.min(1, 0.25 * wDist + 0.75 * Math.pow(wDist, 0.65) * (0.38 + 0.62 * wVert)));
        if (p.py > srcH * 0.59) hw = Math.min(1, hw * 1.18);
        hw = clamp(Math.round(hw * 100), 0, 100);

        // Zones: 0 crown, 1 left cascade, 2 right cascade, 3 left shoulder, 4 right shoulder
        const crownBottom = fcy - fry * 0.55;
        if (p.py < crownBottom && Math.abs(p.px - fcx) < frx * 1.3) {
          zone = 0;
          strand = Math.floor((p.px - (fcx - 162 * s)) / (32 * s)) % 8;
        } else if (p.px <= fcx - 47 * s) {
          zone = p.py > fcy + fry * 0.55 ? 3 : 1;
          const waveShift = Math.sin(p.py * 0.014 / s) * 28 * s;
          strand = Math.floor(((p.px + waveShift) - (fcx - 342 * s)) / (34 * s)) % 10;
        } else {
          zone = p.py > fcy + fry * 0.55 ? 4 : 2;
          const waveShift = Math.sin(p.py * 0.016 / s + 1.2) * 20 * s;
          strand = (10 + Math.floor(((p.px - (fcx + 28 * s)) + waveShift) / (28 * s))) % 16;
        }

        // Outer edge: 2 cells outward is dark
        const outerCol = clamp(p.px < fcx ? p.col - 2 : p.col + 2, 0, COLS - 1);
        const ox = Math.min(srcW - 1, Math.round((outerCol + 0.5) * cellW));
        const oy = clamp(Math.round(p.py), 0, srcH - 1);
        uOrEdge = smooth[oy * srcW + ox] < 8.0 && p.py > 45 * s ? 1 : 0;
      }
      // R_FACE / R_HAND / R_BODY: hw, strand, zone stay 0 (matching original build)

      cells.push([p.col, p.row, p.idx, p.lum, p.reg, hw, strand, zone, uOrEdge, vOr0]);
    }

    return {
      cols: COLS,
      rows,
      srcW,
      srcH,
      ramp: RAMP,
      faceCenter: [fcx / srcW, fcy / srcH],
      eyes: {
        left: { cx: eyes.left.cx, cy: eyes.left.cy, rx: eyes.left.rx, ry: eyes.left.ry },
        right: { cx: eyes.right.cx, cy: eyes.right.cy, rx: eyes.right.rx, ry: eyes.right.ry },
      },
      cells,
    };
  }

  window.PortraitGen = { generate, detectEyes };
})();
