@extends('layouts.app')
@section('title','Enkripsi · Steganografi LSB')
@section('content')
<main class="page" id="pageEnc">
  <div class="pg-title"><h1>Sembunyikan <span>Pesan</span></h1><p>Ikuti 4 langkah di bawah. Kalau baru pertama kali, tekan <b>Isi contoh otomatis</b> untuk mencoba tanpa menyiapkan gambar.</p></div>
  <div class="tools"><button class="btn sm" id="bSample" type="button">Isi contoh otomatis</button><button class="btn sm" id="bClear" type="button">Bersihkan</button></div>
  <section class="step"><h3><span class="num">1</span>Pilih gambar</h3>
<label class="drop" id="d1"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#a98bff" stroke-width="1.6"><rect x="3" y="4" width="15" height="15" rx="3"/><circle cx="8" cy="9" r="1.5"/><path d="m3 16 5-5 4 4 2-2 4 4"/><circle cx="19" cy="18" r="4.2" fill="#a98bff" stroke="none"/><path d="M19 16v4M17 18h4" stroke="#fff" stroke-width="1.5"/></svg>Klik untuk memilih gambar, atau seret ke sini<small>Format: PNG, JPG, BMP</small><input type="file" id="f1" accept="image/png,image/jpeg,image/bmp" hidden></label>
    <p class="note" id="kap">Pilih gambar untuk melihat berapa panjang pesan yang bisa disembunyikan.</p>
</section>
  <section class="step"><h3><span class="num">2</span>Tulis pesan</h3>
<label class="f" for="pesan">Pesan rahasia</label>
    <textarea id="pesan" maxlength="500" placeholder="Contoh: Halo, ini pesan rahasia"></textarea>
    <p class="note"><span id="cnt">0/500</span> karakter. Pesan inilah yang akan disembunyikan di dalam gambar.</p>
</section>
  <section class="step"><h3><span class="num">3</span>Pengaturan (opsional)</h3>
<p class="note" style="margin:0 0 12px">Tidak perlu diubah. Pengaturan bawaan (1 bit, semua warna) sudah yang terbaik untuk kebanyakan pesan.</p>
    <details class="help"><summary>Buka pengaturan lanjutan</summary><div class="set"><label>Jumlah bit<select id="bit"><option value="1">1 bit · halus</option><option value="2">2 bit · seimbang</option><option value="3">3 bit · muat banyak</option><option value="4">4 bit · terbanyak</option></select></label><label>Warna yang dipakai<select id="ch"><option value="RGB">Semua (R+G+B)</option><option value="R">Merah saja</option><option value="G">Hijau saja</option><option value="B">Biru saja</option><option value="RG">Merah + Hijau</option><option value="RB">Merah + Biru</option><option value="GB">Hijau + Biru</option></select></label></div><p class="note" id="hint"></p><div class="help" style="margin-top:10px"><p><b>Jumlah bit:</b> seberapa banyak bagian paling kanan dari angka warna yang dipakai. Sedikit = gambar hampir tidak berubah tapi pesan yang muat lebih pendek. Banyak = pesan lebih panjang tapi gambar lebih berubah.</p><p><b>Warna yang dipakai:</b> pesan dititipkan di warna Merah, Hijau, atau Biru. Memakai semua warna = muat paling banyak.</p></div></details>
</section>
  <section class="step"><h3><span class="num">4</span>Sembunyikan</h3>
<button class="go a" id="bGo" type="button">Sembunyikan Pesan →</button>
    <div class="msg" id="msg"></div>
</section>
  <section class="step" id="res" hidden>
    <h3><span class="num">✓</span>Hasil: gambar stego</h3>
    <img id="resImg" class="resimg" alt="Gambar stego">
    <div class="stats s3">
      <div class="st"><b id="rPsnr">-</b><span id="rQ">PSNR</span></div>
      <div class="st"><b id="rUsed">-</b><span>Kapasitas terpakai</span></div>
      <div class="st"><b id="rCfg">-</b><span>Pengaturan LSB</span></div>
    </div>
    <p class="note">Simpan sebagai PNG dan jangan diubah ke JPG, karena JPG merusak pesan di dalamnya.</p>
    <div class="tools"><a id="dl" class="btn p sm" download="stego.png" href="#">Unduh Gambar Stego</a><a class="btn sm" href="{{ route('dekripsi') }}">Coba ekstrak pesannya</a><a class="btn sm" href="{{ route('analisis') }}">Analisis hasil ini</a></div>
  </section>
</main>
@endsection
