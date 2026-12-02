// Import-photo UI for Living ASCII Portrait (engine by mishratanya2311).
// Flow: pick/drop photo -> PortraitGen.generate -> sessionStorage -> reload.
(() => {
  'use strict';

  const KEY = 'LAP_IMPORT';
  const $ = (id) => document.getElementById(id);

  function setStatus(msg) {
    const el = $('lapStatus');
    if (el) el.textContent = msg || '';
  }

  function readImport() {
    try {
      const raw = sessionStorage.getItem(KEY);
      if (!raw) return null;
      const imp = JSON.parse(raw);
      return imp && imp.data && imp.data.cells ? imp : null;
    } catch (err) {
      return null;
    }
  }

  function persist(entry) {
    try {
      sessionStorage.setItem(KEY, JSON.stringify(entry));
      return true;
    } catch (err) {
      try {
        const slim = Object.assign({}, entry, { img: undefined });
        sessionStorage.setItem(KEY, JSON.stringify(slim));
        return true;
      } catch (err2) {
        return false;
      }
    }
  }

  function loadImage(src) {
    return new Promise((resolve, reject) => {
      const img = new Image();
      img.onload = () => resolve(img);
      img.onerror = () => reject(new Error('Image load failed'));
      img.src = src;
    });
  }

  function fileToDataURL(file) {
    return new Promise((resolve, reject) => {
      const r = new FileReader();
      r.onload = () => resolve(r.result);
      r.onerror = () => reject(new Error('Read failed'));
      r.readAsDataURL(file);
    });
  }

  function shrink(img) {
    const w0 = img.naturalWidth || img.width;
    const h0 = img.naturalHeight || img.height;
    const s = Math.min(1, 1024 / Math.max(w0, h0));
    const cv = document.createElement('canvas');
    cv.width = Math.max(1, Math.round(w0 * s));
    cv.height = Math.max(1, Math.round(h0 * s));
    cv.getContext('2d').drawImage(img, 0, 0, cv.width, cv.height);
    return cv.toDataURL('image/jpeg', 0.85);
  }

  let busy = false;

  async function importFile(file) {
    if (busy) return;
    if (!file || !file.type || file.type.indexOf('image/') !== 0) {
      setStatus('Sirf image file daalo.');
      return;
    }
    busy = true;
    try {
      setStatus('Photo load ho rahi hai...');
      const url = await fileToDataURL(file);
      const img = await loadImage(url);
      const small = shrink(img);
      const fresh = await loadImage(small);
      setStatus('ASCII generate ho raha hai...');
      await new Promise((r2) => setTimeout(r2, 40));
      const data = window.PortraitGen.generate(fresh);
      if (!persist({ img: small, eyes: data.eyes, data })) {
        setStatus('Storage full — chhoti photo try karo.');
        busy = false;
        return;
      }
      setStatus('Ho gaya! Reload...');
      location.reload();
    } catch (err) {
      setStatus('Import fail: ' + (err && err.message ? err.message : 'unknown'));
      busy = false;
    }
  }

  // ---- Eyes Fix: tap left eye, then right eye ----
  let tapMode = false;
  const taps = [];

  function enterTapMode() {
    const imp = readImport();
    if (!imp || !imp.img) {
      setStatus('Pehle photo import karo.');
      return;
    }
    taps.length = 0;
    tapMode = true;
    const layer = $('lapTapLayer');
    if (layer) layer.style.display = 'block';
    setStatus('Left eye pe tap karo, phir right eye.');
  }

  function exitTapMode() {
    tapMode = false;
    taps.length = 0;
    const layer = $('lapTapLayer');
    if (layer) layer.style.display = 'none';
    setStatus('');
  }

  async function finishEyes() {
    const imp = readImport();
    if (!imp || !imp.img) {
      exitTapMode();
      setStatus('Pehle photo import karo.');
      return;
    }
    const a = taps[0];
    const b = taps[1];
    const l = a.cx <= b.cx ? a : b;
    const r = a.cx <= b.cx ? b : a;
    tapMode = false;
    const layer = $('lapTapLayer');
    if (layer) layer.style.display = 'none';
    try {
      setStatus('Naye eyes se generate ho raha hai...');
      const img = await loadImage(imp.img);
      const data = window.PortraitGen.generate(img, { left: l, right: r });
      if (!persist({ img: imp.img, eyes: data.eyes, data })) {
        setStatus('Storage full — dubara import karo.');
        return;
      }
      setStatus('Ho gaya! Reload...');
      location.reload();
    } catch (err) {
      setStatus('Eyes fix fail: ' + (err && err.message ? err.message : 'unknown'));
    }
  }

  function wire() {
    const fileInput = $('lapFile');
    const importBtn = $('lapImportBtn');
    const eyeBtn = $('lapEyeBtn');
    const resetBtn = $('lapResetBtn');
    const layer = $('lapTapLayer');
    if (!fileInput || !importBtn) return;

    importBtn.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', () => {
      if (fileInput.files && fileInput.files[0]) importFile(fileInput.files[0]);
      fileInput.value = '';
    });

    if (eyeBtn) eyeBtn.addEventListener('click', enterTapMode);
    if (layer) {
      layer.addEventListener('pointerdown', (e) => {
        if (!tapMode) return;
        e.preventDefault();
        let fx;
        let fy;
        const d = window.PORTRAIT_DATA;
        if (window.__LAP && window.__LAP.toSrc && d) {
          const p = window.__LAP.toSrc(e.clientX, e.clientY);
          fx = p.x / d.srcW;
          fy = p.y / d.srcH;
        } else {
          fx = e.clientX / window.innerWidth;
          fy = e.clientY / window.innerHeight;
        }
        taps.push({ cx: fx, cy: fy });
        if (taps.length < 2) {
          setStatus('Ab doosri eye pe tap karo.');
          return;
        }
        finishEyes();
      });
      layer.addEventListener('dblclick', exitTapMode);
    }

    if (resetBtn) {
      if (window.PORTRAIT_IMPORTED) resetBtn.style.display = 'inline-block';
      else resetBtn.style.display = 'none';
      resetBtn.addEventListener('click', () => {
        sessionStorage.removeItem(KEY);
        location.reload();
      });
    }

    window.addEventListener('dragover', (e) => e.preventDefault());
    window.addEventListener('drop', (e) => {
      e.preventDefault();
      const f = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
      if (f) importFile(f);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', wire);
  } else {
    wire();
  }
})();
