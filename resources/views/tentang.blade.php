@extends('layouts.app')
@section('title','Tentang · Steganografi LSB')
@section('content')
<main class="page prose">
  <div class="pg-title"><h1>Tentang <span>Steganografi LSB</span></h1></div>
  <p style="margin-top:16px">Steganografi menyembunyikan keberadaan pesan, bukan hanya isinya (berbeda dengan kriptografi yang mengacak isi pesan). Pada metode Least Significant Bit (LSB), bit-bit pesan menggantikan bit paling kanan dari nilai warna piksel (R, G, B). Karena yang berubah hanya bit paling tidak berarti, gambar tampak sama di mata.</p>
  <h2>Contoh satu piksel</h2>
  <p>Nilai R sebuah piksel adalah 156 = <b>10011100</b>. Untuk menyisipkan bit pesan 1, bit terakhir diganti sehingga menjadi <b>10011101</b> = 157. Perubahannya hanya 1 dari 255 tingkat warna, jadi tidak terlihat.</p>
  <h2>Cara kerja di web ini</h2>
  <ul>
    <li>Pesan diubah menjadi bit (UTF-8). 32 bit pertama menyimpan panjang pesan, lalu diikuti bit-bit pesan.</li>
    <li>Bit-bit itu ditulis ke bit paling kanan kanal warna piksel secara berurutan dari kiri atas.</li>
    <li>Pengaturan <b>jumlah bit</b> dan <b>warna yang dipakai</b> menentukan kapasitas: makin banyak bit dan warna, makin panjang pesan yang muat, tetapi gambar makin berubah.</li>
    <li>Saat ekstraksi, bit dibaca kembali dengan aturan yang sama. Mode Otomatis mencoba semua kombinasi pengaturan.</li>
  </ul>
  <h2>Mengukur kualitas</h2>
  <p><b>MSE</b> adalah rata-rata kuadrat selisih nilai warna antara gambar asli dan stego. <b>PSNR</b> dihitung dari MSE: makin tinggi makin mirip. Di atas sekitar 40 dB perubahan umumnya tidak terlihat mata.</p>
  <h2>Batasan</h2>
  <ul>
    <li>Simpan gambar stego sebagai <b>PNG atau BMP</b>. JPG memampatkan gambar dan merusak bit yang disisipkan.</li>
    <li>Resize, crop, atau screenshot juga menghapus pesan.</li>
    <li>Pesan tidak dienkripsi: orang yang tahu metodenya bisa mengekstraknya.</li>
  </ul>
</main>
@endsection
