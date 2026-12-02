<?php
// ============================================
// FUNGSI UMUM DAN FUNGSI SESSION
// ============================================

// Mengamankan teks sebelum ditampilkan di HTML
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

// Contoh: 155250 -> "Rp 155.250"
function formatRupiah(int|float $angka): string
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// Harga satuan setelah diskon produk (diskon dalam persen)
function hargaSetelahDiskon(int|float $harga, int|float $diskon): int
{
    return (int) round($harga - ($harga * $diskon / 100));
}

// Diskon belanja: 10% jika total belanja minimal Rp 150.000
function diskonBelanja(int|float $total): int
{
    return $total >= 150000 ? (int) round($total * 0.10) : 0;
}

// Pindah ke halaman lain, lalu hentikan skrip
function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

// Menyimpan pesan sekali tampil (flash message)
function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = ["pesan" => $pesan, "jenis" => $jenis];
}

// Mengambil pesan sekali tampil, lalu menghapusnya
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// Halaman yang boleh menjadi tujuan setelah login (daftar putih)
function halamanTujuanBoleh(): array
{
    return ["index.php", "keranjang.php", "nota.php"];
}

// Halaman yang memanggil fungsi ini hanya bisa dibuka setelah login.
// Tantangan 4: halaman yang tadi ingin dibuka diingat di session.
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        $halaman = basename(parse_url($_SERVER["REQUEST_URI"] ?? "", PHP_URL_PATH));

        // Hanya permintaan GET ke halaman yang diizinkan yang diingat
        if ($_SERVER["REQUEST_METHOD"] === "GET" && in_array($halaman, halamanTujuanBoleh(), true)) {
            $_SESSION["tujuan"] = $halaman;
        }

        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}

// Menghitung jumlah seluruh barang di keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}

// Tantangan 1: menghitung banyaknya jenis produk yang berbeda
function jenisDiKeranjang(): int
{
    return count($_SESSION["keranjang"] ?? []);
}