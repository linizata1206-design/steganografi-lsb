@verbatim
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Steganografi LSB</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#0d0915;--bg2:#17102a;--glass:rgba(255,255,255,.04);--line:rgba(255,255,255,.10);--tx:#f4f0ff;--mu:#b9b0d0;--pu:#8b5cf6;--pu2:#c08bff;--pe:#fdc08f;--pe2:#fbd9b8;--grad:linear-gradient(90deg,#8b5cf6,#c08bff 50%,#fdba8c)}
:root[data-theme=light]{--bg:#f6f2ff;--bg2:#e9dfff;--glass:rgba(255,255,255,.7);--line:rgba(80,50,140,.18);--tx:#1d1433;--mu:#5d5280}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'Montserrat',system-ui,sans-serif;color:var(--tx);background:radial-gradient(900px 500px at 8% 0,rgba(253,186,140,.18),transparent 60%),radial-gradient(900px 600px at 95% 15%,rgba(139,92,246,.28),transparent 60%),radial-gradient(700px 400px at 50% 100%,rgba(139,92,246,.18),transparent 70%),var(--bg);min-height:100vh;overflow-x:hidden}
.wrap{max-width:1280px;margin:0 auto;padding:0 40px}
svg{display:block}
/* header */
header{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;padding:16px 0;position:sticky;top:0;z-index:20}
.brand{display:flex;gap:12px;align-items:center}
.brand b{display:block;font-size:15px;font-weight:700}.brand small{color:var(--mu);font-size:12px}
nav{display:flex;gap:6px;padding:7px;border:1px solid var(--line);border-radius:999px;background:var(--glass);backdrop-filter:blur(14px)}
nav a{display:flex;gap:8px;align-items:center;padding:11px 22px;border-radius:999px;color:var(--mu);text-decoration:none;font-size:13px;font-weight:600;transition:.2s}
nav a.on{background:linear-gradient(135deg,#7c4dff,#a678ff);color:#fff;box-shadow:0 6px 24px rgba(124,77,255,.45)}
.tg{justify-self:end;display:flex;gap:10px;align-items:center;padding:6px 8px;border:1px solid var(--line);border-radius:999px;background:var(--glass)}
.sw{width:46px;height:26px;border-radius:999px;background:var(--pu);border:0;position:relative;cursor:pointer}
.sw::after{content:"";position:absolute;top:3px;right:3px;width:20px;height:20px;border-radius:50%;background:#fff;transition:.2s}
:root[data-theme=light] .sw::after{right:23px}
/* hero */
.hero{display:grid;grid-template-columns:1.05fr .95fr;align-items:center;gap:20px;padding:34px 0 22px}
.chip{display:inline-flex;gap:8px;align-items:center;padding:8px 14px;border:1px solid var(--line);border-radius:12px;background:var(--glass);font-size:11.5px;color:var(--mu);margin-bottom:26px}
h1{font-size:clamp(40px,5.2vw,68px);line-height:1.08;font-weight:800;letter-spacing:-.02em}
h1 span{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.hero p{margin:22px 0 28px;color:var(--mu);font-size:17px;line-height:1.7;max-width:470px}
.btns{display:flex;gap:14px;flex-wrap:wrap}
.btn{display:inline-flex;gap:10px;align-items:center;justify-content:center;padding:15px 26px;border-radius:14px;border:1px solid var(--line);font:600 13.5px 'Montserrat',sans-serif;color:var(--tx);background:var(--glass);cursor:pointer;text-decoration:none;transition:.2s}
.btn.p{border:0;color:#fff;background:linear-gradient(90deg,#9a6bff,#c9a0ff 55%,#fdc08f);box-shadow:0 10px 30px rgba(139,92,246,.4)}
.btn:hover{transform:translateY(-2px)}
.art{justify-self:center;width:100%;max-width:560px}
/* panel */
.panel{margin-top:14px;padding:26px 22px 24px;border:1px solid var(--line);border-radius:30px;background:linear-gradient(180deg,rgba(255,255,255,.06),rgba(255,255,255,.02));backdrop-filter:blur(18px);box-shadow:0 30px 80px rgba(0,0,0,.35)}
.tabs{display:flex;justify-content:center;width:max-content;margin:0 auto 20px;padding:0;border-radius:18px 18px 0 0}
.tab{display:flex;gap:10px;align-items:center;padding:16px 56px;border:0;border-radius:18px;background:transparent;color:var(--mu);font:600 14px 'Montserrat',sans-serif;cursor:pointer;transition:.2s}
.tab.on{background:linear-gradient(135deg,#6d3fe0,#9b6bff);color:#fff;box-shadow:0 8px 28px rgba(124,77,255,.5)}
.cols{display:grid;grid-template-columns:1fr 1fr;gap:0;border:1px solid var(--line);border-radius:22px;padding:18px;background:rgba(0,0,0,.18)}
.col{display:grid;grid-template-columns:1fr 1fr;gap:16px;padding:0 10px;transition:opacity .25s}
.col+.col{border-left:1px solid var(--line);padding-left:26px}
.col.dim{opacity:.45}
.drop{display:flex;flex-direction:column;gap:12px;align-items:center;justify-content:center;text-align:center;min-height:210px;border:1.5px dashed rgba(255,255,255,.2);border-radius:18px;padding:16px;cursor:pointer;overflow:hidden;position:relative;font-size:12.5px;font-weight:500}
.drop small{color:var(--mu);font-size:11px;font-weight:400}
.drop img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.9}
.drop.drag{border-color:var(--pu2);background:rgba(139,92,246,.12)}
.stack{display:flex;flex-direction:column;gap:12px}
.box{position:relative;flex:1;border:1px solid var(--line);border-radius:16px;background:rgba(255,255,255,.03);padding:14px 16px;min-height:150px}
.box textarea,.out{width:100%;height:100%;min-height:90px;background:transparent;border:0;outline:0;resize:none;color:var(--tx);font:400 13px 'Montserrat',sans-serif;line-height:1.5}
.box textarea::placeholder{color:var(--mu)}
.cnt{position:absolute;right:14px;bottom:10px;font-size:11px;color:var(--mu)}
.lbl{display:flex;gap:8px;align-items:center;font-size:13px;font-weight:700;margin-bottom:8px}
.out{color:var(--mu);font-size:15px;white-space:pre-wrap;word-break:break-word;overflow:auto;display:block}
.out.has{color:var(--tx);font-size:13.5px}
.go{width:100%;padding:15px;border-radius:14px;border:0;font:600 13px 'Montserrat',sans-serif;cursor:pointer;display:flex;gap:10px;align-items:center;justify-content:center;transition:.2s}
.go:hover{filter:brightness(1.08)}
.go.a{color:#fff;background:linear-gradient(90deg,#9a6bff,#b98cff);box-shadow:0 8px 26px rgba(139,92,246,.4)}
.go.b{color:#2a1a10;background:linear-gradient(90deg,#fdc08f,#fbd9b8)}
#hasil{margin-top:14px;font-size:12.5px;color:var(--mu);text-align:center;min-height:18px}
#hasil a{color:var(--pe);font-weight:600}
/* fitur */
.feat{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin:26px 0}
.f{display:flex;gap:16px;align-items:center;padding:20px 22px;border:1px solid var(--line);border-radius:20px;background:var(--glass)}
.f b{display:block;font-size:14px;margin-bottom:4px}.f span{color:var(--mu);font-size:12px;line-height:1.5}
footer{text-align:center;color:var(--mu);font-size:12px;padding:22px 0 34px;display:flex;gap:14px;justify-content:center;align-items:center}
footer::before,footer::after{content:"";flex:1;max-width:260px;height:1px;background:var(--line)}
.sec{padding:60px 0 10px;scroll-margin-top:80px}
.sec h2{font-size:26px;margin-bottom:10px}.sec p{color:var(--mu);line-height:1.8;max-width:760px;font-size:14.5px}
@media(max-width:1000px){.hero{grid-template-columns:1fr}.art{max-width:420px}.cols{grid-template-columns:1fr;gap:18px}.col+.col{border-left:0;padding-left:10px;border-top:1px solid var(--line);padding-top:18px}.feat{grid-template-columns:1fr 1fr}nav a span{display:none}nav a{padding:11px 14px}.brand small{display:none}}
@media(max-width:620px){.wrap{padding:0 18px}.col{grid-template-columns:1fr}.feat{grid-template-columns:1fr}.tab{padding:14px 26px}.tg{display:none}header{grid-template-columns:1fr auto}}

/* ===== background dekoratif (mirip desain) ===== */
body{background:
 radial-gradient(700px 420px at 0% 0%,rgba(253,186,140,.22),transparent 65%),
 radial-gradient(800px 600px at 100% 20%,rgba(120,70,230,.38),transparent 62%),
 radial-gradient(900px 500px at 50% 105%,rgba(110,60,220,.25),transparent 70%),
 linear-gradient(180deg,#0b0712 0%,#120b1f 55%,#0d0818 100%);background-attachment:fixed}
:root[data-theme=light] body{background:linear-gradient(180deg,#f6f2ff,#e9dfff);background-attachment:fixed}
.deco{position:fixed;inset:0;overflow:hidden;pointer-events:none;z-index:0}
.deco svg{position:absolute}
:root[data-theme=light] .deco{opacity:.35}
.wrap{position:relative;z-index:1}
.deco .tr{right:-90px;top:30px;width:560px}
.deco .bl{left:0;bottom:0;width:min(640px,60vw)}
.deco .br{right:0;bottom:0;width:min(520px,48vw)}
.deco .star{left:46px;top:312px;width:22px;opacity:.8}
@media(max-width:1000px){.deco .tr{opacity:.5}}

/* ===== perbaikan: header menimpa konten & teks dropzone menimpa preview ===== */
header{background:linear-gradient(180deg,rgba(11,7,18,.94),rgba(11,7,18,.78));backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);padding:14px 16px;margin:0 -16px;border-radius:0 0 24px 24px}
:root[data-theme=light] header{background:rgba(246,242,255,.85)}
.drop.has{font-size:0;color:transparent;border-style:solid;border-color:rgba(255,255,255,.18)}
.drop.has svg,.drop.has small{display:none}
.drop img{opacity:1}
.deco .bl{opacity:.7}
.deco .br{opacity:.85}

/* ===== tahap 2: pengaturan LSB & analisis ===== */
.set{display:flex;gap:10px}
.set label{flex:1;font-size:11px;color:var(--mu);display:flex;flex-direction:column;gap:4px;font-weight:600}
.set select{background:rgba(255,255,255,.06);border:1px solid var(--line);border-radius:10px;color:var(--tx);padding:9px 10px;font:500 12.5px 'Montserrat',sans-serif;outline:0;cursor:pointer}
select option{background:#1a1230;color:#f4f0ff}
.kap{font-size:11px;color:var(--mu);line-height:1.5}
.ana{margin-top:26px;padding:26px;border:1px solid var(--line);border-radius:26px;background:var(--glass);scroll-margin-top:100px}
.ana h2{font-size:20px;margin-bottom:8px}
.ana h3{font-size:14px;margin:20px 0 8px}
.ana .mu{color:var(--mu);font-size:13.5px;line-height:1.7}
.cmp{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:14px}
.cmp figure{margin:0}
.cmp canvas{width:100%;border-radius:14px;border:1px solid var(--line);display:block}
.cmp figcaption{font-size:12px;color:var(--mu);margin-top:8px;text-align:center}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin:18px 0 0}
.st{border:1px solid var(--line);border-radius:16px;padding:14px 16px;background:rgba(255,255,255,.03)}
.st b{display:block;font-size:20px;margin-bottom:4px}
.st span{font-size:11.5px;color:var(--mu);line-height:1.4;display:block}
pre.bits{font:12px/1.8 ui-monospace,Consolas,monospace;white-space:pre-wrap;word-break:break-all;background:rgba(0,0,0,.25);border:1px solid var(--line);border-radius:14px;padding:14px;color:var(--pe2);overflow:auto}
pre.bits b{color:#ff8fb1}
@media(max-width:1000px){.stats{grid-template-columns:1fr 1fr}}
@media(max-width:620px){.cmp{grid-template-columns:1fr}.set{flex-direction:column}}

.help{font-size:11.5px;color:var(--mu);line-height:1.6;border:1px solid var(--line);border-radius:12px;padding:8px 12px;background:rgba(255,255,255,.03)}
.help summary{cursor:pointer;font-weight:600;color:var(--pe2)}
.help p{margin-top:6px}
</style>
</head>
<body>
<div class="deco" aria-hidden="true">
  <svg class="tr" viewBox="0 0 560 620">
    <defs><linearGradient id="dtr" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#8b5cf6" stop-opacity=".55"/><stop offset="1" stop-color="#4b2fa8" stop-opacity=".12"/></linearGradient></defs>
    <path d="M560 0C430 30 330 150 350 300c15 120 110 200 210 215z" fill="url(#dtr)"/>
    <path d="M560 40C450 80 380 170 392 290c10 95 90 160 168 178" fill="none" stroke="rgba(190,150,255,.35)" stroke-width="1.5"/>
  </svg>
  <svg class="bl" viewBox="0 0 640 260" preserveAspectRatio="xMinYMax meet">
    <defs>
      <linearGradient id="dbl" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#7c4dff" stop-opacity=".55"/><stop offset="1" stop-color="#3a2090" stop-opacity=".05"/></linearGradient>
      <linearGradient id="dbl2" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fdba8c" stop-opacity=".9"/><stop offset="1" stop-color="#8b5cf6" stop-opacity="0"/></linearGradient>
    </defs>
    <path d="M0 130C110 95 190 190 330 165c90-16 200-10 310 60v35H0z" fill="url(#dbl)"/>
    <path d="M0 150C110 118 190 205 330 182c90-15 200-8 310 55" fill="none" stroke="url(#dbl2)" stroke-width="2"/>
    <path d="M0 175C100 150 180 225 300 208c70-10 150 0 220 40" fill="none" stroke="rgba(253,186,140,.35)" stroke-width="1.2"/>
    <g fill="#5b3fb3" opacity=".85" stroke="#9a78ee" stroke-width="1">
      <path d="M28 240C26 200 34 170 52 140" fill="none"/>
      <ellipse cx="38" cy="196" rx="9" ry="22" transform="rotate(-25 38 196)"/>
      <ellipse cx="54" cy="168" rx="8" ry="20" transform="rotate(15 54 168)"/>
      <ellipse cx="22" cy="214" rx="8" ry="20" transform="rotate(-45 22 214)"/>
      <ellipse cx="66" cy="196" rx="8" ry="19" transform="rotate(40 66 196)"/>
    </g>
  </svg>
  <svg class="br" viewBox="0 0 520 240" preserveAspectRatio="xMaxYMax meet">
    <defs>
      <linearGradient id="dbr" x1="1" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fdba8c" stop-opacity=".85"/><stop offset="1" stop-color="#8b5cf6" stop-opacity=".2"/></linearGradient>
    </defs>
    <path d="M520 30C430 40 360 110 270 160c-50 28-110 48-170 80h420z" fill="url(#dbr)"/>
    <path d="M520 70C440 78 380 130 300 175c-40 22-90 42-140 65" fill="none" stroke="rgba(255,255,255,.35)" stroke-width="1.4"/>
    <path d="M520 120C470 130 430 160 380 190c-30 18-60 34-95 50h235z" fill="rgba(139,92,246,.45)"/>
  </svg>
  <svg class="star" viewBox="0 0 24 24"><path d="M12 0l2.4 9.6L24 12l-9.6 2.4L12 24l-2.4-9.6L0 12l9.6-2.4z" fill="#fdc08f"/></svg>
</div>
<div class="wrap">
<header>
  <div class="brand">
    <svg width="44" height="48" viewBox="0 0 44 48"><defs><linearGradient id="lg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fdba8c"/><stop offset="1" stop-color="#8b5cf6"/></linearGradient></defs><path d="M22 3 40 10v14c0 11-8 18-18 21C12 42 4 35 4 24V10z" fill="rgba(139,92,246,.18)" stroke="url(#lg)" stroke-width="2.5" stroke-linejoin="round"/><rect x="14" y="21" width="16" height="12" rx="3" fill="#cdb6ff"/><path d="M17 21v-3a5 5 0 0 1 10 0v3" fill="none" stroke="#cdb6ff" stroke-width="2.5"/></svg>
    <div><b>Steganografi</b><small>Metode LSB</small></div>
  </div>
  <nav>
    <a href="#home" class="on" data-n="home"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3 2 12h3v8h5v-5h4v5h5v-8h3z"/></svg><span>Beranda</span></a>
    <a href="#home" data-n="enc" data-tab="enc"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17 9V7a5 5 0 0 0-10 0v2H5v12h14V9zm-8-2a3 3 0 0 1 6 0v2H9z"/></svg><span>Enkripsi</span></a>
    <a href="#home" data-n="dec" data-tab="dec"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3" fill="currentColor"/></svg><span>Dekripsi</span></a>
    <a href="#analisis" data-n="ana"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg><span>Analisis</span></a>
    <a href="#tentang" data-n="about"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 11v6M12 7.5v.5" stroke-linecap="round"/></svg><span>Tentang</span></a>
  </nav>
  <div class="tg"><svg width="18" height="18" viewBox="0 0 24 24" fill="#fdc08f"><circle cx="12" cy="12" r="4.5"/><path d="M12 1v3M12 20v3M1 12h3M20 12h3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1" stroke="#fdc08f" stroke-width="2" stroke-linecap="round"/></svg><button class="sw" id="tema" aria-label="Ganti tema"></button></div>
</header>

<section class="hero" id="home">
  <div>
    <div class="chip"><svg width="16" height="16" viewBox="0 0 24 24" fill="#fdc08f"><path d="M12 2 4 5v6c0 5 3.4 9 8 11 4.6-2 8-6 8-11V5z"/><path d="m8.5 12 2.5 2.5 4.5-5" stroke="#2a1a10" stroke-width="2" fill="none"/></svg>Keamanan Data + LSB Algorithm</div>
    <h1>Steganografi<br>dengan <span>Metode LSB</span></h1>
    <p>Sembunyikan pesan rahasia ke dalam gambar dengan teknik Least Significant Bit (LSB) secara aman, cepat, dan mudah.</p>
    <div class="btns">
      <a class="btn p" href="#panel"><svg width="14" height="14" viewBox="0 0 24 24" fill="#fff"><path d="M6 3v18l15-9z"/></svg>Mulai Sekarang <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
      <a class="btn" href="#tentang"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 5c3-1.5 7-1.5 10 1 3-2.5 7-2.5 10-1v14c-3-1.5-7-1.5-10 1-3-2.5-7-2.5-10-1zM12 6v14"/></svg>Pelajari Lebih Lanjut</a>
    </div>
  </div>
  <svg class="art" viewBox="0 0 560 440" aria-hidden="true">
    <defs>
      <linearGradient id="g1" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#e5d8ff"/><stop offset="1" stop-color="#8f6df0"/></linearGradient>
      <linearGradient id="g2" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#7a58d8"/><stop offset="1" stop-color="#3b2a7a"/></linearGradient>
      <linearGradient id="g3" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#f4eaff"/><stop offset="1" stop-color="#a98bff"/></linearGradient>
      <radialGradient id="glow"><stop offset="0" stop-color="#a678ff" stop-opacity=".55"/><stop offset="1" stop-color="#a678ff" stop-opacity="0"/></radialGradient>
    </defs>
    <ellipse cx="300" cy="330" rx="250" ry="70" fill="url(#glow)"/>
    <ellipse cx="300" cy="215" rx="255" ry="105" fill="none" stroke="rgba(253,192,143,.55)" stroke-width="1.5" transform="rotate(-8 300 215)"/>
    <ellipse cx="300" cy="340" rx="190" ry="44" fill="#1b1230" stroke="rgba(190,150,255,.6)" stroke-width="2"/>
    <ellipse cx="300" cy="322" rx="170" ry="36" fill="#0e0a18" stroke="rgba(253,192,143,.7)" stroke-width="2"/>
    <g transform="rotate(-6 250 190)">
      <rect x="120" y="70" width="250" height="190" rx="22" fill="rgba(255,255,255,.07)" stroke="rgba(255,255,255,.3)"/>
      <rect x="100" y="95" width="240" height="190" rx="24" fill="url(#g1)"/>
      <rect x="116" y="111" width="208" height="158" rx="14" fill="#cdbcff"/>
      <circle cx="285" cy="150" r="17" fill="#f6c58f"/>
      <path d="M116 269V220l60-70 50 60 22-26 76 60v5z" fill="url(#g2)"/>
      <path d="M176 150l50 60-40 59h-70z" fill="#4a3597" opacity=".55"/>
    </g>
    <g transform="translate(395 55) rotate(8)"><rect width="76" height="76" rx="18" fill="rgba(255,255,255,.14)" stroke="rgba(255,255,255,.3)"/><path d="M14 38s9-14 24-14 24 14 24 14-9 14-24 14S14 38 14 38z" fill="none" stroke="#e8dcff" stroke-width="4"/><circle cx="38" cy="38" r="7" fill="#e8dcff"/><path d="M18 62 58 14" stroke="#e8dcff" stroke-width="5" stroke-linecap="round"/></g>
    <g transform="translate(465 230)"><rect width="78" height="78" rx="18" fill="rgba(160,120,255,.35)" stroke="rgba(255,255,255,.3)"/><g fill="#e8dcff"><rect x="18" y="18" width="12" height="12" rx="2"/><rect x="33" y="18" width="12" height="12" rx="2" opacity=".7"/><rect x="48" y="18" width="12" height="12" rx="2"/><rect x="18" y="33" width="12" height="12" rx="2" opacity=".7"/><rect x="33" y="33" width="12" height="12" rx="2"/><rect x="48" y="33" width="12" height="12" rx="2" opacity=".7"/><rect x="18" y="48" width="12" height="12" rx="2"/><rect x="33" y="48" width="12" height="12" rx="2" opacity=".7"/><rect x="48" y="48" width="12" height="12" rx="2"/></g></g>
    <g transform="translate(60 245) rotate(-8)"><path d="M26 0 52 10v22c0 14-11 24-26 28C11 56 0 46 0 32V10z" fill="rgba(139,92,246,.45)" stroke="rgba(255,255,255,.25)"/><circle cx="26" cy="30" r="9" fill="none" stroke="#e8dcff" stroke-width="4"/><circle cx="26" cy="30" r="3" fill="#e8dcff"/></g>
    <g transform="translate(325 135)">
      <path d="M95 0 200 40v85c0 65-45 105-105 130C35 230-10 190-10 125V40z" fill="url(#g1)" opacity=".95" transform="translate(-6 0) scale(.95)" />
      <path d="M95 0v255c60-25 105-65 105-130V40z" fill="#6b4bc4" opacity=".55" transform="translate(-6 0) scale(.95)"/>
      <rect x="52" y="88" width="82" height="66" rx="12" fill="url(#g3)"/>
      <path d="M66 88v-14a27 27 0 0 1 54 0v14" fill="none" stroke="url(#g3)" stroke-width="12"/>
      <circle cx="93" cy="116" r="8" fill="#5b3fb3"/><rect x="90" y="118" width="6" height="18" rx="3" fill="#5b3fb3"/>
    </g>
    <path d="M425 40l5 12 12 5-12 5-5 12-5-12-12-5 12-5z" fill="#fdc08f" transform="translate(-290 100) scale(1.2)"/>
    <path d="M520 150l3 8 8 3-8 3-3 8-3-8-8-3 8-3z" fill="#e8dcff" opacity=".7"/>
  </svg>
</section>

<section class="panel" id="panel">
  <div class="tabs">
    <button class="tab on" data-tab="enc"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17 9V7a5 5 0 0 0-10 0v2H5v12h14V9zm-8-2a3 3 0 0 1 6 0v2H9z"/></svg>Enkripsi Pesan</button>
    <button class="tab" data-tab="dec"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3" fill="currentColor"/></svg>Dekripsi Pesan</button>
  </div>
  <div class="cols">
    <div class="col" id="c-enc">
      <label class="drop" id="d1"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#a98bff" stroke-width="1.6"><rect x="3" y="4" width="15" height="15" rx="3"/><circle cx="8" cy="9" r="1.5"/><path d="m3 16 5-5 4 4 2-2 4 4"/><circle cx="19" cy="18" r="4.2" fill="#a98bff" stroke="none"/><path d="M19 16v4M17 18h4" stroke="#fff" stroke-width="1.5"/></svg>Pilih Gambar atau Drag &amp; Drop<small>Format: JPG, PNG, BMP</small><input type="file" id="f1" accept="image/png,image/jpeg,image/bmp" hidden></label>
      <div class="stack">
        <div class="box"><textarea id="pesan" maxlength="500" placeholder="Masukkan pesan rahasia..."></textarea><span class="cnt" id="cnt">0/500</span></div>
        <div class="set"><label>Jumlah bit<select id="bitE"><option value="1">1 bit · halus</option><option value="2">2 bit · seimbang</option><option value="3">3 bit · muat banyak</option><option value="4">4 bit · terbanyak</option></select></label><label>Warna yang dipakai<select id="chE"><option value="RGB">Semua (R+G+B)</option><option value="R">Merah saja</option><option value="G">Hijau saja</option><option value="B">Biru saja</option><option value="RG">Merah + Hijau</option><option value="RB">Merah + Biru</option><option value="GB">Hijau + Biru</option></select></label></div><div class="kap" id="kap">Pilih gambar untuk melihat kapasitas.</div>
        <div class="kap" id="hint"></div>
        <details class="help"><summary>Apa maksud pengaturan ini?</summary><p>Setiap piksel gambar punya 3 warna: Merah (R), Hijau (G), dan Biru (B). Pesanmu disisipkan ke angka-angka warna itu, di bagian paling kanan yang perubahannya nyaris tak terlihat mata.</p><p><b>Jumlah bit:</b> seberapa banyak bagian kanan itu dipakai. Sedikit = gambar hampir tidak berubah tapi pesan yang muat lebih pendek. Banyak = pesan lebih panjang tapi gambar lebih berubah.</p><p><b>Warna yang dipakai:</b> pesan dititipkan di warna mana. Semua warna = muat paling banyak.</p><p>Bingung? Biarkan <b>1 bit</b> dan <b>Semua warna</b>. Itu sudah pilihan terbaik untuk kebanyakan pesan.</p></details>
        <button class="go a" id="bSembunyi"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17 9V7a5 5 0 0 0-10 0v2H5v12h14V9zm-8-2a3 3 0 0 1 6 0v2H9z"/></svg>Sembunyikan Pesan <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></button>
      </div>
    </div>
    <div class="col" id="c-dec">
      <label class="drop" id="d2"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#a98bff" stroke-width="1.6"><rect x="3" y="4" width="15" height="15" rx="3"/><circle cx="8" cy="9" r="1.5"/><path d="m3 16 5-5 4 4 2-2 4 4"/><circle cx="19" cy="18" r="4.2" fill="#a98bff" stroke="none"/><path d="M19 16v4M17 18h4" stroke="#fff" stroke-width="1.5"/></svg>Pilih Gambar Stego<small>Format: JPG, PNG, BMP</small><input type="file" id="f2" accept="image/png,image/bmp,image/jpeg" hidden></label>
      <div class="stack">
        <div class="box"><div class="lbl"><svg width="16" height="16" viewBox="0 0 24 24" fill="#b79cff"><path d="M6 2h9l5 5v15H6zm8 1.5V8h4.5zM9 12h8v1.6H9zm0 3.5h8V17H9z"/></svg>Pesan Rahasia:</div><div class="out" id="out">Pesan akan muncul di sini...</div></div>
        <div class="set"><label>Jumlah bit<select id="bitD"><option value="auto">Otomatis (disarankan)</option><option value="1">1 bit · halus</option><option value="2">2 bit · seimbang</option><option value="3">3 bit · muat banyak</option><option value="4">4 bit · terbanyak</option></select></label><label>Warna yang dipakai<select id="chD"><option value="auto">Otomatis (disarankan)</option><option value="RGB">Semua (R+G+B)</option><option value="R">Merah saja</option><option value="G">Hijau saja</option><option value="B">Biru saja</option><option value="RG">Merah + Hijau</option><option value="RB">Merah + Biru</option><option value="GB">Hijau + Biru</option></select></label></div>
        <details class="help"><summary>Kapan ini perlu diubah?</summary><p>Biarkan <b>Otomatis</b>: web akan mencoba semua kombinasi sampai pesannya ketemu. Ubah manual hanya kalau kamu ingin menunjukkan bahwa pengaturan yang salah membuat pesan tidak terbaca.</p></details>
        <button class="go b" id="bEkstrak"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3" fill="currentColor"/></svg>Ekstrak Pesan <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></button>
      </div>
    </div>
  </div>
  <div id="hasil"></div>
</section>

<section class="ana" id="analisis">
  <h2>Analisis Hasil LSB</h2>
  <p class="mu" id="anaKosong">Belum ada data. Sembunyikan pesan di menu Enkripsi, lalu perbandingan gambar, nilai kualitas, dan detail bit akan muncul di sini.</p>
  <div id="anaIsi" hidden>
    <div class="cmp"><figure><canvas id="cvA"></canvas><figcaption>Gambar asli</figcaption></figure><figure><canvas id="cvB"></canvas><figcaption>Gambar stego</figcaption></figure></div>
    <div class="stats">
      <div class="st"><b id="sMse">-</b><span>MSE (selisih rata-rata kuadrat)</span></div>
      <div class="st"><b id="sPsnr">-</b><span id="sQ">PSNR</span></div>
      <div class="st"><b id="sUsed">-</b><span>Kapasitas terpakai</span></div>
      <div class="st"><b id="sCfg">-</b><span>Pengaturan LSB</span></div>
    </div>
    <h3>Pesan dalam bentuk biner</h3>
    <pre class="bits" id="bits"></pre>
    <h3>Contoh perubahan bit pada satu piksel</h3>
    <pre class="bits" id="pix"></pre>
  </div>
</section>

<section class="feat">
  <div class="f"><svg width="40" height="40" viewBox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.4 9 8 11 4.6-2 8-6 8-11V5z" fill="#fdc08f"/><path d="m8.5 12 2.5 2.5 4.5-5" stroke="#3a2412" stroke-width="2" fill="none"/></svg><div><b>Keamanan Tinggi</b><span>Pesan tersembunyi<br>dengan aman</span></div></div>
  <div class="f"><svg width="40" height="40" viewBox="0 0 24 24" fill="#f2a8c8"><path d="M13 2 4 14h6l-1 8 9-12h-6z"/></svg><div><b>Proses Cepat</b><span>Enkripsi dan dekripsi<br>dalam hitungan detik</span></div></div>
  <div class="f"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#a98bff" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="3" fill="rgba(169,139,255,.3)"/><circle cx="9" cy="10" r="1.6" fill="#a98bff"/><path d="m3 17 6-5 4 4 3-3 5 5"/></svg><div><b>Kualitas Gambar Tetap Baik</b><span>Gambar tidak mengalami<br>perubahan berarti</span></div></div>
  <div class="f"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#f0b5d0" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 9 4-9 4-9-4z" fill="rgba(240,181,208,.35)"/><path d="m3 12 9 4 9-4M3 16.5l9 4 9-4"/></svg><div><b>Metode LSB</b><span>Teknologi penyisipan bit<br>yang efisien</span></div></div>
</section>

<section class="sec" id="tentang">
  <h2>Tentang Steganografi LSB</h2>
  <p>Steganografi menyembunyikan keberadaan pesan, bukan hanya isinya (berbeda dengan kriptografi yang mengacak isi pesan). Pada metode Least Significant Bit (LSB), bit-bit pesan menggantikan bit paling kanan dari nilai warna piksel (R, G, B). Karena yang berubah hanya bit paling tidak berarti, gambar tampak sama di mata.</p>
  <p style="margin-top:12px"><b>Contoh:</b> nilai R sebuah piksel adalah 156 = 10011100. Untuk menyisipkan bit pesan 1, bit terakhir diganti sehingga menjadi 10011101 = 157. Perubahannya hanya 1 dari 255 tingkat warna.</p>
  <p style="margin-top:12px"><b>Format pesan di web ini:</b> 32 bit pertama menyimpan panjang pesan (dalam byte), lalu diikuti bit-bit pesan (UTF-8). Menu Enkripsi dan Dekripsi harus memakai jumlah bit dan kanal warna yang sama. Kualitas hasil diukur dengan MSE dan PSNR (di atas sekitar 40 dB perubahan tidak terlihat mata).</p>
  <p style="margin-top:12px"><b>Batasan:</b> simpan gambar stego sebagai PNG atau BMP. JPG memampatkan gambar dan merusak bit yang disisipkan, begitu juga resize atau screenshot.</p>
</section>
<footer>© 2026 Steganografi LSB. &nbsp;Keamanan data, kini lebih mudah. <span style="color:#ff6a3d">♥</span></footer>
</div>

<script>
const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
// tema
const root=document.documentElement;
$('#tema').onclick=()=>{root.dataset.theme=root.dataset.theme==='light'?'dark':'light'};
// tab & navigasi
function setTab(t){
  $$('.tab').forEach(b=>b.classList.toggle('on',b.dataset.tab===t));
  $('#c-enc').classList.toggle('dim',t==='dec');
  $('#c-dec').classList.toggle('dim',t==='enc');
}
$$('.tab').forEach(b=>b.onclick=()=>setTab(b.dataset.tab));
$$('nav a').forEach(a=>a.addEventListener('click',()=>{
  $$('nav a').forEach(x=>x.classList.toggle('on',x===a));
  if(a.dataset.tab){setTab(a.dataset.tab);$('#panel').scrollIntoView({behavior:'smooth'})}
}));
$$('.btn.p').forEach(a=>a.addEventListener('click',()=>setTab('enc')));
$('#pesan').oninput=e=>$('#cnt').textContent=e.target.value.length+'/500';

// upload
const imgs={};
function bindDrop(dropId,inputId,key){
  const d=$(dropId),i=$(inputId);
  const load=f=>{
    if(!f||!f.type.startsWith('image/'))return info('File harus berupa gambar.');
    const url=URL.createObjectURL(f), im=new Image();
    im.onload=()=>{imgs[key]=im;let p=d.querySelector('img');if(!p){p=document.createElement('img');d.appendChild(p)}p.src=url;d.classList.add('has');info('');if(window.updKap)updKap()};
    im.src=url;
  };
  i.onchange=()=>load(i.files[0]);
  ['dragover','dragenter'].forEach(e=>d.addEventListener(e,ev=>{ev.preventDefault();d.classList.add('drag')}));
  ['dragleave','drop'].forEach(e=>d.addEventListener(e,()=>d.classList.remove('drag')));
  d.addEventListener('drop',ev=>{ev.preventDefault();load(ev.dataTransfer.files[0])});
}
bindDrop('#d1','#f1','cover');bindDrop('#d2','#f2','stego');
function info(h){$('#hasil').innerHTML=h}

function pixels(im){
  const c=document.createElement('canvas');c.width=im.naturalWidth;c.height=im.naturalHeight;
  const x=c.getContext('2d',{willReadFrequently:true});x.fillStyle='#fff';x.fillRect(0,0,c.width,c.height);x.drawImage(im,0,0);
  return {c,x,d:x.getImageData(0,0,c.width,c.height)};
}
// ===== LSB (n bit per kanal, kanal dipilih) =====
const CH={RGB:[0,1,2],R:[0],G:[1],B:[2],RG:[0,1],RB:[0,2],GB:[1,2]};
const cfg=t=>({n:+$('#bit'+t).value,ch:CH[$('#ch'+t).value],name:$('#ch'+t).value});
const esc=t=>t.replace(/[&<>]/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;'}[m]));
const byteBin=v=>v.toString(2).padStart(8,'0');
const binHi=(v,n)=>{const t=byteBin(v);return t.slice(0,8-n)+'<b>'+t.slice(8-n)+'</b>'};
function updKap(){
  const el=$('#kap');updHint();if(!imgs.cover){el.textContent='Pilih gambar untuk melihat kapasitas.';return}
  const {n,ch}=cfg('E'),w=imgs.cover.naturalWidth,h=imgs.cover.naturalHeight,bits=w*h*ch.length*n;
  updHint();el.textContent='Kapasitas maksimal ± '+Math.max(0,Math.floor((bits-32)/8)).toLocaleString('id-ID')+' byte ('+w+'×'+h+' px)';
}
function updHint(){
  const {n,ch}=cfg('E');
  const t={1:'Perubahan gambar paling sedikit (hampir tak terlihat), tapi pesan yang muat lebih pendek.',2:'Seimbang antara kapasitas pesan dan kualitas gambar.',3:'Muat pesan lebih panjang, tapi perubahan gambar mulai bisa terlihat.',4:'Muat paling banyak, tapi gambar paling berubah.'}[n];
  $('#hint').textContent=t+' Memakai '+ch.length+' dari 3 warna'+(ch.length===3?' (muat paling banyak).':' (muat lebih sedikit).');
}
['#bitE','#chE'].forEach(q=>$(q).onchange=()=>{updKap();updHint()});
function draw(cv,src){cv.width=480;cv.height=Math.max(1,Math.round(480*src.height/src.width));cv.getContext('2d').drawImage(src,0,0,cv.width,cv.height)}

$('#bSembunyi').onclick=()=>{
  if(!imgs.cover)return info('Pilih gambar terlebih dahulu.');
  const txt=$('#pesan').value;if(!txt)return info('Masukkan pesan rahasia terlebih dahulu.');
  const {n,ch,name}=cfg('E'),b=new TextEncoder().encode(txt),need=32+b.length*8;
  const {c,x,d}=pixels(imgs.cover),cap=c.width*c.height*ch.length*n;
  if(need>cap)return info('Gambar terlalu kecil untuk pesan ini. Pilih gambar lebih besar atau tambah jumlah bit.');
  const bits=[];for(let i=31;i>=0;i--)bits.push((b.length>>>i)&1);
  b.forEach(v=>{for(let i=7;i>=0;i--)bits.push((v>>i)&1)});
  const orig=new Uint8ClampedArray(d.data);draw($('#cvA'),c);
  let k=0;const m=(1<<n)-1;
  outer:for(let p=0;p<d.data.length;p+=4)for(const q of ch){
    if(k>=bits.length)break outer;
    let v=0;for(let j=0;j<n;j++){v=(v<<1)|(k<bits.length?bits[k]:0);k++}
    d.data[p+q]=(d.data[p+q]&(255^m))|v;
  }
  let se=0;for(let p=0;p<d.data.length;p+=4)for(let q=0;q<3;q++){const e=orig[p+q]-d.data[p+q];se+=e*e}
  const mse=se/(c.width*c.height*3),psnr=mse===0?Infinity:10*Math.log10(65025/mse);
  x.putImageData(d,0,0);draw($('#cvB'),c);
  // contoh piksel yang berubah (setelah header 32 bit)
  let pi=Math.floor(32/(n*ch.length));
  for(let t=pi;t<Math.min(pi+300,c.width*c.height);t++){if(ch.some(q=>orig[t*4+q]!==d.data[t*4+q])){pi=t;break}}
  $('#pix').innerHTML='Piksel ke-'+(pi+1)+' (bit yang diganti ditebalkan, '+n+' bit terakhir)\n'+
    ch.map(q=>'RGB'[q]+': '+binHi(orig[pi*4+q],n)+' ('+orig[pi*4+q]+')  →  '+binHi(d.data[pi*4+q],n)+' ('+d.data[pi*4+q]+')').join('\n');
  const head=bits.slice(0,32).join('').match(/.{8}/g).join(' ');
  $('#bits').innerHTML='Teks      : '+esc(txt.slice(0,40))+(txt.length>40?'…':'')+'\nPanjang   : '+b.length+' byte → header 32 bit: '+head+
    '\nBiner     : '+Array.from(b.slice(0,8)).map(byteBin).join(' ')+(b.length>8?' …':'')+'\nTotal bit : '+need+' bit disisipkan';
  $('#sMse').textContent=mse.toFixed(4);
  $('#sPsnr').textContent=isFinite(psnr)?psnr.toFixed(2)+' dB':'∞ dB';
  $('#sQ').textContent='PSNR · '+(psnr>=40?'perubahan tidak terlihat mata':psnr>=30?'kualitas baik':'perubahan mulai terlihat');
  $('#sUsed').textContent=(need/cap*100).toFixed(2)+'%';
  $('#sCfg').textContent=n+' bit · '+name;
  $('#anaKosong').hidden=true;$('#anaIsi').hidden=false;
  c.toBlob(bl=>{const u=URL.createObjectURL(bl);
    info('Pesan berhasil disembunyikan. <a href="'+u+'" download="stego.png">Unduh gambar stego (PNG)</a> · <a href="#analisis">Lihat analisis</a>');
    const a=document.createElement('a');a.href=u;a.download='stego.png';a.click();
  },'image/png');
};

function tryExtract(d,n,ch){
  const cap=d.length/4*ch.length*n;let p=0,ci=0;const buf=[];
  const get=t=>{while(buf.length<t){if(p>=d.length)return null;const v=d[p+ch[ci]];for(let j=n-1;j>=0;j--)buf.push((v>>j)&1);if(++ci>=ch.length){ci=0;p+=4}}return buf.splice(0,t)};
  const h=get(32);if(!h)return null;
  let len=0;h.forEach(v=>len=len*2+v);
  if(len<=0||len*8+32>cap)return null;
  const r=new Uint8Array(len);
  for(let i=0;i<len;i++){const g=get(8);if(!g)return null;r[i]=parseInt(g.join(''),2)}
  try{return new TextDecoder('utf-8',{fatal:true}).decode(r)}catch(e){return null}
}
$('#bEkstrak').onclick=()=>{
  if(!imgs.stego)return info('Pilih gambar stego terlebih dahulu.');
  const {d}=pixels(imgs.stego),o=$('#out'),bv=$('#bitD').value,cv=$('#chD').value;
  const ns=bv==='auto'?[1,2,3,4]:[+bv],cs=cv==='auto'?Object.keys(CH):[cv];
  let res=null,used='';
  outer:for(const n of ns)for(const c of cs){const t=tryExtract(d.data,n,CH[c]);if(t!==null){res=t;used=n+' bit · '+c;break outer}}
  if(res===null){o.className='out';o.textContent='Tidak ditemukan pesan. Pastikan ini gambar stego (PNG/BMP) dan pengaturannya sama dengan saat menyembunyikan.';return info('')}
  o.textContent=res;o.className='out has';info('Pesan berhasil diekstrak (terdeteksi: '+used+').');
};
updKap();

// navbar aktif mengikuti posisi scroll
function spy(){
  let id='home';
  [['home','#home'],['panel','#panel'],['ana','#analisis'],['about','#tentang']].forEach(([k,q])=>{if($(q).getBoundingClientRect().top<=150)id=k});
  if(innerHeight+scrollY>=document.documentElement.scrollHeight-4)id='about';
  const key=id==='panel'?document.querySelector('.tab.on').dataset.tab:id;
  $$('nav a').forEach(a=>a.classList.toggle('on',a.dataset.n===key));
}
addEventListener('scroll',spy,{passive:true});spy();
setTab('enc');$('#c-dec').classList.remove('dim');$('#c-enc').classList.remove('dim');
</script>
</body>
</html>
@endverbatim