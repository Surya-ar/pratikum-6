<?php
// ============================================
// DATA TOKO: nama toko, produk, dan pengguna
// ============================================
$namaToko = "Warung Digital Bali";

// Produk: kode => data. Ganti dengan produk tokomu sendiri.
// "diskon" dalam persen, "stok" dalam buah.
$produk = [
    "KOP01" => ["nama" => "Kopi Kintamani 250 g",         "harga" => 75000,  "diskon" => 0,  "stok" => 20, "ikon" => "☕"],
    "PIE01" => ["nama" => "Pie Susu Bali (isi 10)",       "harga" => 25000,  "diskon" => 10, "stok" => 15, "ikon" => "🥧"],
    "END01" => ["nama" => "Kain Endek Motif Cepuk",       "harga" => 250000, "diskon" => 0,  "stok" => 3,  "ikon" => "🧵"],
    "SAM01" => ["nama" => "Sambal Matah Botol",           "harga" => 30000,  "diskon" => 0,  "stok" => 10, "ikon" => "🌶️"],
    "ARK01" => ["nama" => "Gantungan Kunci Barong",       "harga" => 15000,  "diskon" => 0,  "stok" => 0,  "ikon" => "🎭"],
];

// Data pengguna: password disimpan dalam bentuk HASH, bukan teks asli.
// Akun latihan: admin / rahasia123 dan ayu / pembeli123
$pengguna = [
    "admin" => [
        "nama"     => "Admin Toko",
        "password" => '$2y$10$NSaleEYmR3puQ9Sc2XF9Segq6t/hjncQ1qdp/PYq9D4A2a5EiA3N.',
    ],
    "ayu" => [
        "nama"     => "Putu Ayu",
        "password" => '$2y$10$G6otfawFc9tpBi0YNiLNDOo4JWWinHk48HdtxkiOBpm6WHEm2dWZ6',
    ],
];