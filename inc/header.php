<?php
// Kerangka halaman: sidebar sesuai peran + topbar. Variabel yang dipakai: $judul, $aktif.
$u = pengguna();
$menu = [
    'admin' => [
        'dashboard' => ['Dashboard', '⌂', 'Beranda'],
        'klien'     => ['Data Klien', '♙', 'Klien'],
        'jasa'      => ['Jenis Jasa', '✦', 'Jasa'],
        'transaksi' => ['Transaksi', '▣', 'Transaksi'],
        'penawaran' => ['Penawaran Harga', '▤', 'Tawaran'],
        'invoice'   => ['Invoice', '▧', 'Invoice'],
    ],
    'pemilik' => [
        'dashboard' => ['Dashboard', '⌂', 'Beranda'],
        'transaksi' => ['Transaksi', '▣', 'Transaksi'],
        'penawaran' => ['Penawaran Harga', '▤', 'Tawaran'],
        'invoice'   => ['Invoice', '▧', 'Invoice'],
        'laporan'   => ['Laporan', '▥', 'Laporan'],
        'pengguna'  => ['Kelola Pengguna', '♟', 'Pengguna'],
    ],
][$u['peran']];
// Elemen ketiga = label pendek untuk bottom navigation di HP (atribut data-short).

// Isi bubble ikon ⓘ di samping judul halaman: fungsi menu + yang bisa dilakukan peran yang login.
$info_menu = [
    'dashboard' => [
        'fungsi' => 'Ringkasan jumlah klien, jenis jasa, transaksi, invoice, total tagihan belum dibayar, dan 5 transaksi terbaru.',
        'admin'   => ['Melihat ringkasan operasional', 'Akses cepat ke Data Klien, Jenis Jasa, Transaksi, Penawaran Harga, dan Invoice'],
        'pemilik' => ['Melihat ringkasan operasional', 'Akses cepat ke Transaksi, Penawaran Harga, Invoice, Laporan, dan Kelola Pengguna'],
    ],
    'klien' => [
        'fungsi' => 'Data master klien (galeri, kolektor, perusahaan) yang dipakai di transaksi, penawaran, dan invoice.',
        'admin'  => ['Tambah dan edit klien', 'Hapus klien (ditolak bila sudah punya transaksi, penawaran, atau invoice)', 'Cari nama (Linear Search) dan urutkan A–Z (Bubble Sort)'],
    ],
    'jasa' => [
        'fungsi' => 'Data master layanan dan tarif. Tarif menjadi harga otomatis saat mencatat transaksi.',
        'admin'  => ['Tambah dan edit layanan beserta tarif', 'Hapus layanan (ditolak bila sudah dipakai transaksi)', 'Urutkan tarif (Bubble Sort)'],
    ],
    'transaksi' => [
        'fungsi' => 'Catatan pekerjaan per klien per tanggal. Total = tarif × jumlah, atau nominal custom bila harga deal berbeda. Penawaran yang disetujui otomatis masuk ke sini berstatus Proses.',
        'admin'   => ['Tambah, edit, dan hapus transaksi yang belum ditagih', 'Tandai Selesai agar transaksi bisa ditagih di invoice', 'Cari, saring klien dan status, urutkan tanggal atau total', 'Transaksi yang sudah masuk invoice terkunci'],
        'pemilik' => ['Melihat daftar transaksi', 'Cari, saring klien dan status, urutkan tanggal atau total', 'Tidak dapat menambah, mengubah, atau menghapus'],
    ],
    'penawaran' => [
        'fungsi' => 'Penawaran harga berisi rincian jasa dan material untuk klien. Nomor PNW dibuat otomatis.',
        'admin'   => ['Buat dan edit penawaran berstatus menunggu', 'Setujui: rincian dicatat sebagai transaksi berstatus Proses, penawaran terkunci', 'Tolak, lalu Revisi dan ajukan ulang', 'Cetak atau simpan PDF'],
        'pemilik' => ['Melihat daftar dan detail penawaran', 'Cetak atau simpan PDF', 'Tidak dapat membuat, menyetujui, menolak, atau mengubah'],
    ],
    'invoice' => [
        'fungsi' => 'Tagihan gabungan dari transaksi Selesai milik satu klien dalam satu periode. Nomor INV dibuat otomatis.',
        'admin'   => ['Buat invoice gabungan per klien dan periode', 'Catat pembayaran (boleh bertahap); status menjadi Sebagian atau Lunas', 'Batalkan invoice yang belum ada pembayaran', 'Cari, saring status, dan cetak'],
        'pemilik' => ['Melihat daftar, detail, dan riwayat pembayaran', 'Cari, saring status, dan cetak', 'Tidak dapat membuat, membayar, atau membatalkan'],
    ],
    'laporan' => [
        'fungsi' => 'Rekap per periode: transaksi, invoice terbit, pendapatan dari pembayaran, piutang, rekap per jenis jasa, dan invoice belum lunas.',
        'pemilik' => ['Pilih periode lalu Tampilkan', 'Buka invoice belum lunas dari tabel', 'Cetak laporan'],
    ],
    'pengguna' => [
        'fungsi' => 'Pengelolaan akun Admin dan Pemilik yang dapat masuk ke sistem.',
        'pemilik' => ['Tambah akun, edit nama dan peran', 'Aktif atau nonaktifkan akun, reset password', 'Hapus akun (ditolak bila sudah tercatat di penawaran, invoice, atau pembayaran)', 'Akun sendiri tidak dapat diubah perannya, dinonaktifkan, atau dihapus'],
    ],
];
$info = $info_menu[$aktif] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($judul) ?> · ArtHandler</title>
<link rel="icon" type="image/svg+xml" href="assets/logo-mark.svg">
<link rel="preload" href="assets/fonts/PlayfairDisplay-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/Poppins-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/Poppins-600.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>">
</head>
<body>
<div class="app">
<aside class="sidebar">
  <div class="brand">Art<span>Handler</span></div>
  <nav class="nav">
    <?php foreach ($menu as $hal => [$label, $ikon, $pendek]): ?>
      <a href="<?= $hal ?>.php" data-icon="<?= $ikon ?>" data-short="<?= e($pendek) ?>" class="<?= $aktif === $hal ? 'active' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
    <form method="post" action="logout.php"><?= input_csrf() ?><button type="submit" data-icon="⎋" data-short="Logout" class="logout">Logout</button></form>
  </nav>
  <div class="sidebar-bottom">Operational &amp; Billing System</div>
</aside>
<main class="main">
  <div class="topbar">
    <div class="topbrand" aria-hidden="true">Art<span>Handler</span></div>
    <div class="crumb">ArtHandler / <span><?= e($judul) ?></span></div>
    <div class="user"><?= e($u['nama']) ?> · <?= $u['peran'] === 'admin' ? 'Admin' : 'Pemilik' ?></div>
  </div>
  <?= tampil_pesan() ?>
  <?php if ($info): ?>
  <div class="info-bubble" id="info-bubble" role="dialog" aria-label="Informasi menu <?= e($menu[$aktif][0] ?? $judul) ?>" hidden>
    <b><?= e($menu[$aktif][0] ?? $judul) ?></b>
    <p><?= e($info['fungsi']) ?></p>
    <?php if (!empty($info[$u['peran']])): ?>
      <small>Yang dapat dilakukan <?= $u['peran'] === 'admin' ? 'Admin' : 'Pemilik' ?>:</small>
      <ul><?php foreach ($info[$u['peran']] as $butir): ?><li><?= e($butir) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </div>
  <?php endif; ?>
