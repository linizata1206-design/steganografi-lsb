<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Steganografi LSB')</title>
<script>try{var t=localStorage.getItem('tema');if(t)document.documentElement.dataset.theme=t}catch(e){}</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/stegano.css') }}">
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
  <a class="brandlink" href="{{ route('beranda') }}"><div class="brand">
    <svg width="44" height="48" viewBox="0 0 44 48"><defs><linearGradient id="lg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fdba8c"/><stop offset="1" stop-color="#8b5cf6"/></linearGradient></defs><path d="M22 3 40 10v14c0 11-8 18-18 21C12 42 4 35 4 24V10z" fill="rgba(139,92,246,.18)" stroke="url(#lg)" stroke-width="2.5" stroke-linejoin="round"/><rect x="14" y="21" width="16" height="12" rx="3" fill="#cdb6ff"/><path d="M17 21v-3a5 5 0 0 1 10 0v3" fill="none" stroke="#cdb6ff" stroke-width="2.5"/></svg>
    <div><b>Steganografi</b><small>Metode LSB</small></div>
  </div></a>
  <nav>
    <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'on' : '' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3 2 12h3v8h5v-5h4v5h5v-8h3z"/></svg><span>Beranda</span></a>
    <a href="{{ route('enkripsi') }}" class="{{ request()->routeIs('enkripsi') ? 'on' : '' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17 9V7a5 5 0 0 0-10 0v2H5v12h14V9zm-8-2a3 3 0 0 1 6 0v2H9z"/></svg><span>Enkripsi</span></a>
    <a href="{{ route('dekripsi') }}" class="{{ request()->routeIs('dekripsi') ? 'on' : '' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/><circle cx="12" cy="12" r="3" fill="currentColor"/></svg><span>Dekripsi</span></a>
    <a href="{{ route('analisis') }}" class="{{ request()->routeIs('analisis') ? 'on' : '' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg><span>Analisis</span></a>
    <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'on' : '' }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 11v6M12 7.5v.5" stroke-linecap="round"/></svg><span>Tentang</span></a>
  </nav>
  <div class="tg"><svg width="18" height="18" viewBox="0 0 24 24" fill="#fdc08f"><circle cx="12" cy="12" r="4.5"/><path d="M12 1v3M12 20v3M1 12h3M20 12h3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1" stroke="#fdc08f" stroke-width="2" stroke-linecap="round"/></svg><button class="sw" id="tema" aria-label="Ganti tema"></button></div>
</header>

@yield('content')

<footer>© 2026 Steganografi LSB. &nbsp;Keamanan data, kini lebih mudah. <span style="color:#ff6a3d">♥</span></footer>
</div>
<script src="{{ asset('js/stegano.js') }}"></script>
</body>
</html>
