@extends('layouts.app')
@section('title','Analisis · Steganografi LSB')
@section('content')
<main class="page" id="pageAna">
  <div class="pg-title"><h1>Analisis <span>Hasil LSB</span></h1><p>Bandingkan gambar asli dengan gambar stego untuk melihat seberapa besar perubahannya. Tekan <b>Isi contoh otomatis</b> kalau ingin langsung mencoba.</p></div>
  <div class="tools"><button class="btn sm" id="bSample" type="button">Isi contoh otomatis</button><button class="btn sm" id="bClear" type="button">Bersihkan</button></div>
  <section class="step"><h3><span class="num">1</span>Pilih gambar asli</h3>
<label class="drop" id="d1"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#a98bff" stroke-width="1.6"><rect x="3" y="4" width="15" height="15" rx="3"/><circle cx="8" cy="9" r="1.5"/><path d="m3 16 5-5 4 4 2-2 4 4"/><circle cx="19" cy="18" r="4.2" fill="#a98bff" stroke="none"/><path d="M19 16v4M17 18h4" stroke="#fff" stroke-width="1.5"/></svg>Gambar sebelum pesan disembunyikan<small>Format: PNG, JPG, BMP</small><input type="file" id="f1" accept="image/png,image/jpeg,image/bmp" hidden></label>
</section>
  <section class="step"><h3><span class="num">2</span>Pilih gambar stego</h3>
<label class="drop" id="d2"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#a98bff" stroke-width="1.6"><rect x="3" y="4" width="15" height="15" rx="3"/><circle cx="8" cy="9" r="1.5"/><path d="m3 16 5-5 4 4 2-2 4 4"/><circle cx="19" cy="18" r="4.2" fill="#a98bff" stroke="none"/><path d="M19 16v4M17 18h4" stroke="#fff" stroke-width="1.5"/></svg>Gambar setelah pesan disembunyikan (PNG)<small>Format: PNG, JPG, BMP</small><input type="file" id="f2" accept="image/png,image/jpeg,image/bmp" hidden></label>
    <p class="note">Kedua gambar harus berukuran sama. Gunakan gambar asli dan hasil unduhan dari menu Enkripsi.</p>
</section>
  <section class="step"><h3><span class="num">3</span>Bandingkan</h3>
<button class="go a" id="bGo" type="button">Bandingkan Gambar →</button>
    <div class="msg" id="msg"></div>
</section>
  <section class="step" id="res" hidden>
    <h3><span class="num">✓</span>Hasil perbandingan</h3>
    <div class="cmp3"><figure><canvas id="cvA"></canvas><figcaption>Gambar asli</figcaption></figure><figure><canvas id="cvB"></canvas><figcaption>Gambar stego</figcaption></figure><figure><canvas id="cvD"></canvas><figcaption>Selisih (oranye = piksel berubah, titiknya diperbesar agar terlihat)</figcaption></figure></div>
    <div class="stats">
      <div class="st"><b id="sMse">-</b><span>MSE (rata-rata selisih kuadrat, makin kecil makin baik)</span></div>
      <div class="st"><b id="sPsnr">-</b><span id="sQ">PSNR</span></div>
      <div class="st"><b id="sChg">-</b><span id="sChg2">Piksel berubah</span></div>
      <div class="st"><b id="sSize">-</b><span>Ukuran gambar</span></div>
    </div>
    <h3 style="margin-top:22px;font-size:15px">Contoh perubahan bit pada satu piksel</h3>
    <pre class="bits" id="pix"></pre>
    <p class="note">Cara membaca: PSNR di atas sekitar 40 dB berarti perubahan tidak terlihat mata. Bit yang berubah ditebalkan. Pesan pendek hanya mengubah sedikit piksel di bagian kiri atas, karena bit ditulis berurutan mulai dari piksel pertama.</p>
  </section>
  <section class="step">
    <h3><span class="num">+</span>Bonus: lihat pesan dalam bentuk biner</h3>
    <label class="f" for="binIn">Ketik pesan</label>
    <input class="txt" id="binIn" placeholder="Contoh: Halo">
    <pre class="bits" id="binOut" style="margin-top:14px">Hasil biner muncul di sini...</pre>
  </section>
</main>
@endsection