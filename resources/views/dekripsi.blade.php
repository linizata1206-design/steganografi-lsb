@extends('layouts.app')
@section('title','Dekripsi · Steganografi LSB')
@section('content')
<main class="page" id="pageDec">
  <div class="pg-title"><h1>Ekstrak <span>Pesan</span></h1><p>Ambil kembali pesan rahasia dari gambar stego. Tidak punya gambarnya? Tekan <b>Isi contoh otomatis</b>.</p></div>
  <div class="tools"><button class="btn sm" id="bSample" type="button">Isi contoh otomatis</button><button class="btn sm" id="bClear" type="button">Bersihkan</button></div>
  <section class="step"><h3><span class="num">1</span>Pilih gambar stego</h3>
<label class="drop" id="d1"><svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#a98bff" stroke-width="1.6"><rect x="3" y="4" width="15" height="15" rx="3"/><circle cx="8" cy="9" r="1.5"/><path d="m3 16 5-5 4 4 2-2 4 4"/><circle cx="19" cy="18" r="4.2" fill="#a98bff" stroke="none"/><path d="M19 16v4M17 18h4" stroke="#fff" stroke-width="1.5"/></svg>Klik untuk memilih gambar stego, atau seret ke sini<small>Format: PNG, JPG, BMP</small><input type="file" id="f1" accept="image/png,image/jpeg,image/bmp" hidden></label>
    <p class="note">Gunakan gambar PNG hasil dari menu Enkripsi. Jangan pakai screenshot atau gambar yang sudah dijadikan JPG.</p>
</section>
  <section class="step"><h3><span class="num">2</span>Pengaturan (opsional)</h3>
<p class="note" style="margin:0 0 12px">Biarkan <b>Otomatis</b>: web mencoba semua kombinasi sampai pesannya ketemu.</p>
    <details class="help"><summary>Buka pengaturan lanjutan</summary><div class="set"><label>Jumlah bit<select id="bit"><option value="auto">Otomatis (disarankan)</option><option value="1">1 bit · halus</option><option value="2">2 bit · seimbang</option><option value="3">3 bit · muat banyak</option><option value="4">4 bit · terbanyak</option></select></label><label>Warna yang dipakai<select id="ch"><option value="auto">Otomatis (disarankan)</option><option value="RGB">Semua (R+G+B)</option><option value="R">Merah saja</option><option value="G">Hijau saja</option><option value="B">Biru saja</option><option value="RG">Merah + Hijau</option><option value="RB">Merah + Biru</option><option value="GB">Hijau + Biru</option></select></label></div><p class="note">Ubah manual hanya kalau ingin menunjukkan bahwa pengaturan yang salah membuat pesan tidak terbaca.</p></details>
</section>
  <section class="step"><h3><span class="num">3</span>Ekstrak pesan</h3>
<button class="go b" id="bGo" type="button">Ekstrak Pesan →</button>
    <div class="msg" id="msg"></div>
    <label class="f" style="margin-top:14px">Pesan rahasia</label>
    <div class="out" id="out">Pesan akan muncul di sini...</div>
    <div class="tools"><button class="btn sm" id="bCopy" type="button" hidden>Salin pesan</button></div>
</section>
</main>
@endsection
