<?php
// File ini dipanggil PERTAMA KALI oleh setiap halaman.
session_start();

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/fungsi.php';

// Tantangan 5: logout otomatis setelah 15 menit tidak aktif
const BATAS_TIDAK_AKTIF = 15 * 60; // dalam detik

if (isset($_SESSION["pengguna"])) {
    $terakhir = $_SESSION["aktivitas_terakhir"] ?? time();

    if (time() - $terakhir > BATAS_TIDAK_AKTIF) {
        // Hapus seluruh session lama, lalu mulai session baru yang bersih
        $_SESSION = [];
        session_destroy();
        session_start();
        session_regenerate_id(true);

        aturFlash("Sesi berakhir karena 15 menit tidak aktif. Silakan login lagi.", "gagal");
        pindahKe("login.php");
    }

    // Setiap permintaan halaman memperbarui waktu aktivitas terakhir
    $_SESSION["aktivitas_terakhir"] = time();
}