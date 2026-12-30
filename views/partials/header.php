<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>
    <?= htmlspecialchars($pageTitle ?? 'BLK Mandiri', ENT_QUOTES, 'UTF-8') ?> | BLK Mandiri
  </title>
  <link rel="stylesheet" href="assets/css/base.css">
  <?php if (($pageTitle ?? '') === 'Dashboard'): ?>
    <link rel="stylesheet" href="assets/css/dashboard.css">
  <?php endif; ?>
  <?php if (in_array(($pageTitle ?? ''), ['Admin pelatihan', 'Tambah pelatihan', 'Ubah pelatihan'], true)): ?>
    <link rel="stylesheet" href="assets/css/admin.css">
  <?php endif; ?>
  <?php if (($pageTitle ?? '') === 'Jadwal pelatihan'): ?>
    <link rel="stylesheet" href="assets/css/jadwal.css">
  <?php endif; ?>
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="Beranda BLK Mandiri">
      <img src="assets/gambar/logo-blkm-putih.svg" alt="BLK Mandiri">
    </a>
    <?php require __DIR__ . '/nav.php'; ?>
  </div>
</header>
<main class="container">
