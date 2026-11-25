/* Steganografi LSB: fungsi bersama + logika tiap halaman */
const $ = s => document.querySelector(s);
const CH = { RGB: [0, 1, 2], R: [0], G: [1], B: [2], RG: [0, 1], RB: [0, 2], GB: [1, 2] };
const byteBin = v => v.toString(2).padStart(8, '0');
const dim = im => ({ w: im.naturalWidth || im.width, h: im.naturalHeight || im.height });

/* ---------- inti LSB ---------- */
function pixels(im) {
  const { w, h } = dim(im), c = document.createElement('canvas');
  c.width = w; c.height = h;
  const x = c.getContext('2d', { willReadFrequently: true });
  x.fillStyle = '#fff'; x.fillRect(0, 0, w, h); x.drawImage(im, 0, 0);
  return { c, x, d: x.getImageData(0, 0, w, h), w, h };
}

// Format: 32 bit panjang pesan (byte) + bit pesan (UTF-8), n bit per kanal terpilih
function embed(data, txt, n, ch) {
  const b = new TextEncoder().encode(txt), need = 32 + b.length * 8, cap = data.length / 4 * ch.length * n;
  if (need > cap) return null;
  const bits = [];
  for (let i = 31; i >= 0; i--) bits.push((b.length >>> i) & 1);
  b.forEach(v => { for (let i = 7; i >= 0; i--) bits.push((v >> i) & 1); });
  const m = (1 << n) - 1; let k = 0;
  outer: for (let p = 0; p < data.length; p += 4) for (const q of ch) {
    if (k >= bits.length) break outer;
    let v = 0;
    for (let j = 0; j < n; j++) { v = (v << 1) | (k < bits.length ? bits[k] : 0); k++; }
    data[p + q] = (data[p + q] & (255 ^ m)) | v;
  }
  return { b, need, cap };
}

function tryExtract(data, n, ch) {
  const cap = data.length / 4 * ch.length * n; let p = 0, ci = 0; const buf = [];
  const get = t => {
    while (buf.length < t) {
      if (p >= data.length) return null;
      const v = data[p + ch[ci]];
      for (let j = n - 1; j >= 0; j--) buf.push((v >> j) & 1);
      if (++ci >= ch.length) { ci = 0; p += 4; }
    }
    return buf.splice(0, t);
  };
  const h = get(32); if (!h) return null;
  let len = 0; h.forEach(v => len = len * 2 + v);
  if (len <= 0 || len * 8 + 32 > cap) return null;
  const r = new Uint8Array(len);
  for (let i = 0; i < len; i++) { const g = get(8); if (!g) return null; r[i] = parseInt(g.join(''), 2); }
  try { return new TextDecoder('utf-8', { fatal: true }).decode(r); } catch (e) { return null; }
}

function quality(a, b) {
  let se = 0, chg = 0, first = -1;
  for (let p = 0; p < a.length; p += 4) {
    let ck = false;
    for (let q = 0; q < 3; q++) { const e = a[p + q] - b[p + q]; if (e) { se += e * e; ck = true; } }
    if (ck) { chg++; if (first < 0) first = p / 4; }
  }
  const px = a.length / 4, mse = se / (px * 3);
  return { mse, psnr: mse === 0 ? Infinity : 10 * Math.log10(65025 / mse), changed: chg, px, first };
}
const qLabel = p => p >= 40 ? 'perubahan tidak terlihat mata' : p >= 30 ? 'kualitas baik' : 'perubahan mulai terlihat';
const fmtPsnr = p => isFinite(p) ? p.toFixed(2) + ' dB' : '∞ dB';
const diffBin = (a, b) => {
  const x = byteBin(a), y = byteBin(b); let s1 = '', s2 = '';
  for (let i = 0; i < 8; i++) {
    if (x[i] !== y[i]) { s1 += '<b>' + x[i] + '</b>'; s2 += '<b>' + y[i] + '</b>'; } else { s1 += x[i]; s2 += y[i]; }
  }
  return [s1, s2];
};

/* ---------- bantuan tampilan ---------- */
function say(t, err) { const m = $('#msg'); if (m) { m.innerHTML = t; m.className = 'msg' + (err ? ' err' : ''); } }
function draw(cv, src, W = 480) {
  const { w, h } = dim(src);
  cv.width = W; cv.height = Math.max(1, Math.round(W * h / w));
  cv.getContext('2d').drawImage(src, 0, 0, cv.width, cv.height);
}
function toImage(canvas) {
  return new Promise(res => { const im = new Image(); im.onload = () => res(im); im.src = canvas.toDataURL('image/png'); });
}
function sampleImg() {
  const c = document.createElement('canvas'); c.width = 480; c.height = 320;
  const x = c.getContext('2d'), g = x.createLinearGradient(0, 0, 0, 320);
  g.addColorStop(0, '#3b2a8f'); g.addColorStop(.55, '#c08bff'); g.addColorStop(1, '#fdba8c');
  x.fillStyle = g; x.fillRect(0, 0, 480, 320);
  x.fillStyle = '#fdd9a8'; x.beginPath(); x.arc(340, 110, 36, 0, 7); x.fill();
  x.fillStyle = '#2a1a5e'; x.beginPath(); x.moveTo(0, 320); x.lineTo(0, 230); x.lineTo(110, 150);
  x.lineTo(210, 240); x.lineTo(310, 170); x.lineTo(480, 260); x.lineTo(480, 320); x.fill();
  for (let i = 0; i < 6000; i++) {
    x.fillStyle = 'rgba(255,255,255,' + Math.random() * .06 + ')';
    x.fillRect(Math.random() * 480, Math.random() * 320, 2, 2);
  }
  return toImage(c);
}
async function sampleStego(txt) {
  const im = await sampleImg(), { c, x, d } = pixels(im);
  embed(d.data, txt, 1, CH.RGB); x.putImageData(d, 0, 0);
  return { cover: im, stego: await toImage(c) };
}
function bindDrop(ds, is, cb) {
  const d = $(ds), i = $(is);
  const set = (im, src) => {
    let p = d.querySelector('img');
    if (!p) { p = document.createElement('img'); d.appendChild(p); }
    p.src = src || im.src; d.classList.add('has'); cb(im);
  };
  const load = f => {
    if (!f || !f.type.startsWith('image/')) return say('File harus berupa gambar.', 1);
    const u = URL.createObjectURL(f), im = new Image();
    im.onload = () => set(im, u); im.src = u;
  };
  i.onchange = () => load(i.files[0]);
  ['dragover', 'dragenter'].forEach(e => d.addEventListener(e, ev => { ev.preventDefault(); d.classList.add('drag'); }));
  ['dragleave', 'drop'].forEach(e => d.addEventListener(e, () => d.classList.remove('drag')));
  d.addEventListener('drop', ev => { ev.preventDefault(); load(ev.dataTransfer.files[0]); });
  return { set, reset() { const p = d.querySelector('img'); if (p) p.remove(); d.classList.remove('has'); i.value = ''; } };
}

/* ---------- tema ---------- */
(() => {
  const t = $('#tema'); if (!t) return;
  t.onclick = () => {
    const r = document.documentElement;
    r.dataset.theme = r.dataset.theme === 'light' ? 'dark' : 'light';
    try { localStorage.setItem('tema', r.dataset.theme); } catch (e) { /* abaikan */ }
  };
})();

/* ---------- halaman Enkripsi ---------- */
if ($('#pageEnc')) {
  let cover = null;
  const dz = bindDrop('#d1', '#f1', im => { cover = im; say(''); updKap(); });
  const cfg = () => ({ n: +$('#bit').value, ch: CH[$('#ch').value], name: $('#ch').value });
  const cnt = () => $('#cnt').textContent = $('#pesan').value.length + '/500';
  function updKap() {
    const { n, ch } = cfg();
    const t = {
      1: 'Perubahan gambar paling sedikit (hampir tak terlihat), tapi pesan yang muat lebih pendek.',
      2: 'Seimbang antara kapasitas pesan dan kualitas gambar.',
      3: 'Muat pesan lebih panjang, tapi perubahan gambar mulai bisa terlihat.',
      4: 'Muat paling banyak, tapi gambar paling berubah.'
    }[n];
    $('#hint').textContent = t + ' Memakai ' + ch.length + ' dari 3 warna' + (ch.length === 3 ? ' (muat paling banyak).' : ' (muat lebih sedikit).');
    const k = $('#kap');
    if (!cover) { k.textContent = 'Pilih gambar untuk melihat berapa panjang pesan yang bisa disembunyikan.'; return; }
    const { w, h } = dim(cover), bits = w * h * ch.length * n;
    k.textContent = 'Gambar ' + w + '×' + h + ' px bisa menyembunyikan pesan hingga sekitar ' +
      Math.max(0, Math.floor((bits - 32) / 8)).toLocaleString('id-ID') + ' byte (batas input 500 karakter).';
  }
  $('#pesan').oninput = cnt;
  $('#bit').onchange = $('#ch').onchange = updKap;
  $('#bSample').onclick = async () => {
    const im = await sampleImg(); cover = im; dz.set(im);
    $('#pesan').value = 'Halo, ini pesan rahasia'; cnt(); updKap();
    say('Contoh sudah terisi. Tekan "Sembunyikan Pesan" di langkah 4.');
  };
  $('#bClear').onclick = () => {
    dz.reset(); cover = null; $('#pesan').value = ''; cnt(); $('#res').hidden = true; say(''); updKap();
  };
  $('#bGo').onclick = () => {
    if (!cover) return say('Pilih gambar dulu di langkah 1.', 1);
    const txt = $('#pesan').value;
    if (!txt) return say('Tulis pesan rahasia dulu di langkah 2.', 1);
    const { n, ch, name } = cfg(), { c, x, d } = pixels(cover), orig = new Uint8ClampedArray(d.data);
    const r = embed(d.data, txt, n, ch);
    if (!r) return say('Gambar terlalu kecil untuk pesan ini. Pilih gambar lebih besar, atau naikkan jumlah bit di langkah 3.', 1);
    const q = quality(orig, d.data); x.putImageData(d, 0, 0);
    c.toBlob(bl => {
      const u = URL.createObjectURL(bl);
      $('#resImg').src = u; $('#dl').href = u;
      $('#rPsnr').textContent = fmtPsnr(q.psnr);
      $('#rQ').textContent = 'PSNR · ' + qLabel(q.psnr);
      $('#rUsed').textContent = (r.need / r.cap * 100).toFixed(2) + '%';
      $('#rCfg').textContent = n + ' bit · ' + name;
      $('#res').hidden = false; say('');
      $('#res').scrollIntoView({ behavior: 'smooth' });
    }, 'image/png');
  };
  cnt(); updKap();
}

/* ---------- halaman Dekripsi ---------- */
if ($('#pageDec')) {
  let st = null;
  const dz = bindDrop('#d1', '#f1', im => { st = im; say(''); });
  const out = $('#out'), idle = 'Pesan akan muncul di sini...';
  const reset = () => { out.className = 'out'; out.textContent = idle; $('#bCopy').hidden = true; };
  $('#bSample').onclick = async () => {
    const s = await sampleStego('Halo, ini pesan rahasia'); st = s.stego; dz.set(st); reset();
    say('Gambar contoh berisi pesan tersembunyi sudah dimuat. Tekan "Ekstrak Pesan".');
  };
  $('#bClear').onclick = () => { dz.reset(); st = null; reset(); say(''); };
  $('#bGo').onclick = () => {
    if (!st) return say('Pilih gambar stego dulu di langkah 1.', 1);
    const { d } = pixels(st), bv = $('#bit').value, cv = $('#ch').value;
    const ns = bv === 'auto' ? [1, 2, 3, 4] : [+bv], cs = cv === 'auto' ? Object.keys(CH) : [cv];
    let res = null, used = '';
    outer: for (const n of ns) for (const c of cs) {
      const t = tryExtract(d.data, n, CH[c]);
      if (t !== null) { res = t; used = n + ' bit · ' + c; break outer; }
    }
    if (res === null) {
      reset(); out.textContent = 'Tidak ditemukan pesan.';
      return say('Pastikan ini gambar stego berformat PNG/BMP (bukan JPG atau screenshot), dan pengaturannya sama dengan saat menyembunyikan.', 1);
    }
    out.textContent = res; out.className = 'out has'; $('#bCopy').hidden = false;
    say('Pesan berhasil diekstrak (terdeteksi: ' + used + ').');
  };
  $('#bCopy').onclick = () => {
    if (navigator.clipboard) navigator.clipboard.writeText(out.textContent).then(() => say('Pesan disalin.'));
  };
}

/* ---------- halaman Analisis ---------- */
if ($('#pageAna')) {
  let A = null, B = null;
  const da = bindDrop('#d1', '#f1', im => { A = im; say(''); });
  const db = bindDrop('#d2', '#f2', im => { B = im; say(''); });
  $('#bSample').onclick = async () => {
    const s = await sampleStego('Halo, ini pesan rahasia');
    A = s.cover; B = s.stego; da.set(A); db.set(B);
    say('Contoh sudah terisi. Tekan "Bandingkan Gambar".');
  };
  $('#bClear').onclick = () => { da.reset(); db.reset(); A = B = null; $('#res').hidden = true; say(''); };
  $('#bGo').onclick = () => {
    if (!A) return say('Pilih gambar asli dulu di langkah 1.', 1);
    if (!B) return say('Pilih gambar stego dulu di langkah 2.', 1);
    const a = dim(A), b = dim(B);
    if (a.w !== b.w || a.h !== b.h) return say('Ukuran kedua gambar berbeda (' + a.w + '×' + a.h + ' dan ' + b.w + '×' + b.h + '). Gunakan gambar asli dan stego pasangannya.', 1);
    const pa = pixels(A), pb = pixels(B), q = quality(pa.d.data, pb.d.data);
    draw($('#cvA'), pa.c); draw($('#cvB'), pb.c);
    const t = document.createElement('canvas'); t.width = a.w; t.height = a.h;
    const o = t.getContext('2d').createImageData(a.w, a.h);
        // latar gelap, lalu tiap piksel yang berubah digambar sebagai kotak kecil agar terlihat
    for (let p = 0; p < o.data.length; p += 4) { o.data[p] = 20; o.data[p + 1] = 12; o.data[p + 2] = 40; o.data[p + 3] = 255; }
    const R = Math.min(3, Math.max(1, Math.round(a.w / 250)));
    for (let i = 0; i < a.w * a.h; i++) {
      const p = i * 4, A4 = pa.d.data, B4 = pb.d.data;
      if (A4[p] === B4[p] && A4[p + 1] === B4[p + 1] && A4[p + 2] === B4[p + 2]) continue;
      const cx = i % a.w, cy = (i / a.w) | 0;
      for (let yy = Math.max(0, cy - R); yy <= Math.min(a.h - 1, cy + R); yy++)
        for (let xx = Math.max(0, cx - R); xx <= Math.min(a.w - 1, cx + R); xx++) {
          const q = (yy * a.w + xx) * 4; o.data[q] = 253; o.data[q + 1] = 192; o.data[q + 2] = 143;
        }
    }
    t.getContext('2d').putImageData(o, 0, 0); draw($('#cvD'), t);
    $('#sMse').textContent = q.mse.toFixed(4);
    $('#sPsnr').textContent = fmtPsnr(q.psnr);
    $('#sQ').textContent = 'PSNR · ' + qLabel(q.psnr);
    $('#sChg').textContent = (q.changed / q.px * 100).toFixed(2) + '%';
    $('#sChg2').textContent = 'Piksel berubah (' + q.changed.toLocaleString('id-ID') + ' dari ' + q.px.toLocaleString('id-ID') + ')';
    $('#sSize').textContent = a.w + '×' + a.h;
    if (q.first < 0) $('#pix').textContent = 'Tidak ada perbedaan piksel: kedua gambar identik.';
    else {
      const p = q.first * 4, x = q.first % a.w, y = Math.floor(q.first / a.w);
      $('#pix').innerHTML = 'Piksel pertama yang berubah: kolom ' + (x + 1) + ', baris ' + (y + 1) + '\n' +
        [0, 1, 2].map(k => {
          const [s1, s2] = diffBin(pa.d.data[p + k], pb.d.data[p + k]);
          return 'RGB'[k] + ': ' + s1 + ' (' + pa.d.data[p + k] + ')  →  ' + s2 + ' (' + pb.d.data[p + k] + ')';
        }).join('\n');
    }
    $('#res').hidden = false; say('');
    $('#res').scrollIntoView({ behavior: 'smooth' });
  };
  // bonus: teks ke biner
  const esc = t => t.replace(/[&<>]/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' }[m]));
  $('#binIn').oninput = e => {
    const b = new TextEncoder().encode(e.target.value);
    if (!b.length) { $('#binOut').textContent = 'Hasil biner muncul di sini...'; return; }
    const head = byteBin((b.length >>> 24) & 255) + ' ' + byteBin((b.length >>> 16) & 255) + ' ' + byteBin((b.length >>> 8) & 255) + ' ' + byteBin(b.length & 255);
    $('#binOut').innerHTML = 'Header panjang (32 bit): ' + head + '  (= ' + b.length + ' byte)\n' +
      'Isi pesan: ' + Array.from(b.slice(0, 24)).map(byteBin).join(' ') + (b.length > 24 ? ' …' : '') +
      '\nTotal: ' + (32 + b.length * 8) + ' bit yang disisipkan';
  };
}
