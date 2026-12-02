<?php
// ============================================
// PROSES KERANJANG: file ini tidak menampilkan apa pun.
// Setelah memproses data, pengguna dialihkan (Post/Redirect/Get).
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

// Kode produk harus benar-benar ada (kecuali aksi yang tidak memakai kode)
$tanpaKode = ["kosongkan", "checkout"];
if (!in_array($aksi, $tanpaKode, true) && !isset($produk[$kode])) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahKe("keranjang.php");
}

// Keranjang berbentuk: kode produk => jumlah
$keranjang = $_SESSION["keranjang"] ?? [];

switch ($aksi) {
    case "tambah":
        $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;

        if ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi.", "gagal");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash($produk[$kode]["nama"] . " ditambahkan ke keranjang.");
        }
        break;

    case "kurangi":
        if (isset($keranjang[$kode])) {
            $keranjang[$kode]--;
            if ($keranjang[$kode] <= 0) {
                unset($keranjang[$kode]);
            }
        }
        break;

    case "perbarui":
        // Tantangan 3: jumlah diisi langsung, harus berupa bilangan bulat
        $jumlahInput = filter_var($_POST["jumlah"] ?? "", FILTER_VALIDATE_INT);

        if ($jumlahInput === false || $jumlahInput < 0) {
            aturFlash("Jumlah harus berupa bilangan bulat, minimal 0.", "gagal");
        } elseif ($jumlahInput > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " hanya " . $produk[$kode]["stok"] . ".", "gagal");
        } elseif ($jumlahInput === 0) {
            unset($keranjang[$kode]);
            aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        } else {
            $keranjang[$kode] = $jumlahInput;
            aturFlash("Jumlah " . $produk[$kode]["nama"] . " diperbarui.");
        }
        break;

    case "hapus":
        unset($keranjang[$kode]);
        aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        break;

    case "kosongkan":
        $keranjang = [];
        aturFlash("Keranjang dikosongkan.");
        break;

    case "checkout":
        // Tantangan 2: susun nota dari keranjang, kosongkan keranjang, lalu PRG ke nota.php
        if (count($keranjang) === 0) {
            aturFlash("Keranjang masih kosong.", "gagal");
            pindahKe("keranjang.php");
        }

        $baris        = [];
        $totalBelanja = 0;

        foreach ($keranjang as $kodeItem => $jumlah) {
            // Periksa ulang: produk masih ada dan stok masih cukup
            if (!isset($produk[$kodeItem]) || $jumlah > $produk[$kodeItem]["stok"]) {
                aturFlash("Stok berubah, periksa kembali keranjangmu.", "gagal");
                pindahKe("keranjang.php");
            }

            $hargaAkhir    = hargaSetelahDiskon($produk[$kodeItem]["harga"], $produk[$kodeItem]["diskon"]);
            $subtotal      = $hargaAkhir * $jumlah;
            $totalBelanja += $subtotal;

            $baris[] = [
                "ikon"     => $produk[$kodeItem]["ikon"],
                "nama"     => $produk[$kodeItem]["nama"],
                "jumlah"   => $jumlah,
                "harga"    => $hargaAkhir,
                "subtotal" => $subtotal,
            ];
        }

        $potongan = diskonBelanja($totalBelanja);

        $_SESSION["nota"] = [
            "waktu"    => date("d-m-Y H:i"),
            "pembeli"  => $_SESSION["pengguna"]["nama"],
            "baris"    => $baris,
            "belanja"  => $totalBelanja,
            "potongan" => $potongan,
            "bayar"    => $totalBelanja - $potongan,
        ];

        $_SESSION["keranjang"] = [];
        aturFlash("Checkout berhasil. Terima kasih sudah berbelanja!");
        pindahKe("nota.php");
        break;
}

$_SESSION["keranjang"] = $keranjang;

pindahKe("keranjang.php");