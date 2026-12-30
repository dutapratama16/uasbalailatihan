<?php require __DIR__ . '/partials/header.php'; ?>
<section class="form-panel admin-form-panel">
  <p class="eyebrow">Area admin</p>
  <h1><?= $ubah ? 'Ubah pelatihan' : 'Tambah pelatihan' ?></h1>
  <?php if ($error): ?><div class="message error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
  <form method="post" action="index.php?page=admin&amp;action=save" data-training-form <?= $ubah ? '' : 'data-new-training' ?>>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($ubah): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
    <div class="form-field"><label for="nama">Nama pelatihan</label><input id="nama" name="nama" type="text" value="<?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>" required maxlength="120"></div>
    <div class="form-field"><label for="bidang">Bidang</label><select id="bidang" name="bidang" required><option value="">Pilih bidang</option><?php foreach (['Menjahit', 'Las', 'Komputer'] as $pilihan): ?><option value="<?= htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8') ?>" <?= $data['bidang'] === $pilihan ? 'selected' : '' ?>><?= htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></div>
    <div class="form-field"><label for="tanggal_mulai">Tanggal mulai</label><input id="tanggal_mulai" name="tanggal_mulai" type="date" value="<?= htmlspecialchars($data['tanggal_mulai'], ENT_QUOTES, 'UTF-8') ?>" required></div>
    <div class="form-field"><label for="tempat">Tempat</label><input id="tempat" name="tempat" type="text" value="<?= htmlspecialchars($data['tempat'], ENT_QUOTES, 'UTF-8') ?>" required maxlength="120"></div>
    <div class="form-field"><label for="kuota">Kuota</label><input id="kuota" name="kuota" type="number" value="<?= htmlspecialchars($data['kuota'], ENT_QUOTES, 'UTF-8') ?>" required min="1" step="1"></div>
    <div class="form-field"><label for="terdaftar">Terdaftar</label><input id="terdaftar" name="terdaftar" type="number" value="<?= htmlspecialchars($data['terdaftar'], ENT_QUOTES, 'UTF-8') ?>" required min="0" step="1"></div>
    <div class="form-actions"><button class="button" type="submit">Simpan</button><a href="index.php?page=admin">Batal</a></div>
  </form>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
