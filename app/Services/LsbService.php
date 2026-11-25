<?php

namespace App\Services;

use RuntimeException;

class LsbService
{
    // 32 bit pertama dipakai untuk menyimpan panjang pesan (dalam byte)
    private const HEADER_BITS = 32;

    // Posisi bit paling kanan tiap kanal warna: R, G, B
    private const SHIFTS = [16, 8, 0];

    /** Kapasitas maksimum pesan (byte) untuk gambar ukuran tertentu */
    public function capacity(int $width, int $height): int
    {
        return intdiv($width * $height * 3 - self::HEADER_BITS, 8);
    }

    /** Sembunyikan pesan ke gambar, simpan hasilnya sebagai PNG */
    public function embed(string $imagePath, string $message, string $outputPath): void
    {
        $len = strlen($message);
        if ($len === 0) {
            throw new RuntimeException('Pesan tidak boleh kosong.');
        }

        $img = $this->loadImage($imagePath);
        $w = imagesx($img);
        $h = imagesy($img);

        if ($len > $this->capacity($w, $h)) {
            throw new RuntimeException('Pesan terlalu panjang untuk gambar ini.');
        }

        // alpha tetap dipertahankan
        imagealphablending($img, false);
        imagesavealpha($img, true);

        $bits = $this->toBits(pack('N', $len) . $message);
        $total = strlen($bits);

        for ($i = 0; $i < $total; $i++) {
            $pixel = intdiv($i, 3);
            $shift = self::SHIFTS[$i % 3];
            $x = $pixel % $w;
            $y = intdiv($pixel, $w);

            $rgb = imagecolorat($img, $x, $y);
            $rgb = ($rgb & ~(1 << $shift)) | ((int) $bits[$i] << $shift);
            imagesetpixel($img, $x, $y, $rgb);
        }

        imagepng($img, $outputPath, 0); // 0 = tanpa kompresi
        imagedestroy($img);
    }

    /** Ambil pesan tersembunyi dari gambar stego */
    public function extract(string $imagePath): string
    {
        $img = $this->loadImage($imagePath);
        $w = imagesx($img);
        $h = imagesy($img);

        $header = $this->readBits($img, $w, 0, self::HEADER_BITS);
        $len = unpack('N', $this->fromBits($header))[1];

        if ($len < 1 || $len > $this->capacity($w, $h)) {
            imagedestroy($img);
            throw new RuntimeException('Tidak ditemukan pesan tersembunyi pada gambar ini.');
        }

        $bits = $this->readBits($img, $w, self::HEADER_BITS, $len * 8);
        imagedestroy($img);

        return $this->fromBits($bits);
    }

    private function readBits($img, int $w, int $offset, int $count): string
    {
        $bits = '';
        for ($i = $offset; $i < $offset + $count; $i++) {
            $pixel = intdiv($i, 3);
            $shift = self::SHIFTS[$i % 3];
            $rgb = imagecolorat($img, $pixel % $w, intdiv($pixel, $w));
            $bits .= ($rgb >> $shift) & 1;
        }
        return $bits;
    }

    private function loadImage(string $path)
    {
        $info = @getimagesize($path);
        if (!$info) {
            throw new RuntimeException('File bukan gambar yang valid.');
        }

        $img = match ($info['mime']) {
            'image/png'  => imagecreatefrompng($path),
            'image/jpeg' => imagecreatefromjpeg($path),
            'image/bmp'  => imagecreatefrombmp($path),
            default      => throw new RuntimeException('Format harus PNG, JPG, atau BMP.'),
        };

        if (!imageistruecolor($img)) {
            imagepalettetotruecolor($img);
        }
        return $img;
    }

    private function toBits(string $data): string
    {
        $bits = '';
        foreach (str_split($data) as $char) {
            $bits .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        }
        return $bits;
    }

    private function fromBits(string $bits): string
    {
        $data = '';
        foreach (str_split($bits, 8) as $byte) {
            $data .= chr(bindec($byte));
        }
        return $data;
    }
}