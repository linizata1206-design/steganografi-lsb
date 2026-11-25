@extends('layouts.app')
@section('title','Steganografi LSB')
@section('content')
<section class="hero">
  <div>
    <div class="chip"><svg width="16" height="16" viewBox="0 0 24 24" fill="#fdc08f"><path d="M12 2 4 5v6c0 5 3.4 9 8 11 4.6-2 8-6 8-11V5z"/><path d="m8.5 12 2.5 2.5 4.5-5" stroke="#2a1a10" stroke-width="2" fill="none"/></svg>Keamanan Data + LSB Algorithm</div>
    <h1>Steganografi<br>dengan <span>Metode LSB</span></h1>
    <p>Sembunyikan pesan rahasia ke dalam gambar dengan teknik Least Significant Bit (LSB) secara aman, cepat, dan mudah.</p>
    <div class="btns">
      <a class="btn p" href="{{ route('enkripsi') }}"><svg width="14" height="14" viewBox="0 0 24 24" fill="#fff"><path d="M6 3v18l15-9z"/></svg>Mulai Sekarang <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
      <a class="btn" href="{{ route('tentang') }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 5c3-1.5 7-1.5 10 1 3-2.5 7-2.5 10-1v14c-3-1.5-7-1.5-10 1-3-2.5-7-2.5-10-1zM12 6v14"/></svg>Pelajari Lebih Lanjut</a>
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

<h2 class="sec-h">Cara menggunakan</h2>
<section class="how">
  <a class="how-card" href="{{ route('enkripsi') }}"><span class="num">1</span><div><b>Sembunyikan pesan</b><span>Pilih gambar, tulis pesan, lalu unduh gambar hasilnya.</span></div></a>
  <a class="how-card" href="{{ route('dekripsi') }}"><span class="num">2</span><div><b>Ekstrak pesan</b><span>Pilih gambar hasil tadi, pesan rahasia muncul kembali.</span></div></a>
  <a class="how-card" href="{{ route('analisis') }}"><span class="num">3</span><div><b>Analisis hasil</b><span>Bandingkan gambar asli dan stego, lengkap dengan nilai PSNR.</span></div></a>
</section>

<section class="feat">
  <div class="f"><svg width="40" height="40" viewBox="0 0 24 24"><path d="M12 2 4 5v6c0 5 3.4 9 8 11 4.6-2 8-6 8-11V5z" fill="#fdc08f"/><path d="m8.5 12 2.5 2.5 4.5-5" stroke="#3a2412" stroke-width="2" fill="none"/></svg><div><b>Keamanan Tinggi</b><span>Pesan tersembunyi<br>dengan aman</span></div></div>
  <div class="f"><svg width="40" height="40" viewBox="0 0 24 24" fill="#f2a8c8"><path d="M13 2 4 14h6l-1 8 9-12h-6z"/></svg><div><b>Proses Cepat</b><span>Enkripsi dan dekripsi<br>dalam hitungan detik</span></div></div>
  <div class="f"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#a98bff" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="3" fill="rgba(169,139,255,.3)"/><circle cx="9" cy="10" r="1.6" fill="#a98bff"/><path d="m3 17 6-5 4 4 3-3 5 5"/></svg><div><b>Kualitas Gambar Tetap Baik</b><span>Gambar tidak mengalami<br>perubahan berarti</span></div></div>
  <div class="f"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#f0b5d0" stroke-width="1.8" stroke-linejoin="round"><path d="m12 3 9 4-9 4-9-4z" fill="rgba(240,181,208,.35)"/><path d="m3 12 9 4 9-4M3 16.5l9 4 9-4"/></svg><div><b>Metode LSB</b><span>Teknologi penyisipan bit<br>yang efisien</span></div></div>
</section>
@endsection
