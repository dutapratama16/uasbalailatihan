<?php require __DIR__ . '/partials/header.php'; ?>
<section class="admin-heading">
  <p class="eyebrow">Area admin</p>
  <div class="admin-heading-row">
    <div>
      <h1>Kelola pelatihan</h1>
      <p>Tambah, ubah, atau hapus data pelatihan.</p>
    </div>
    <a class="button" href="index.php?page=admin&amp;action=create">Tambah pelatihan</a>
  </div>
</section>
<?php if ($flash): ?>
  <div class="message <?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>" role="status">
    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="message error" role="alert">
    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>
<?php if (!$pelatihan): ?>
  <div class="message" role="status">Belum ada pelatihan.</div>
<?php else: ?>
  <div class="table-scroll admin-table-scroll">
    <table class="admin-table">
      <thead>
        <tr><th>Nama</th><th>Bidang</th><th>Mulai</th><th>Tempat</th><th>Kuota</th><th>Terdaftar</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php foreach ($pelatihan as $item): ?>
        <tr>
          <td><?= htmlspecialchars($item->nama, ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($item->bidang, ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars(date('d-m-Y', strtotime($item->tanggalMulai)), ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($item->tempat, ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= $item->kuota ?></td><td><?= $item->terdaftar ?></td>
          <td class="admin-actions">
            <a href="index.php?page=admin&amp;action=edit&amp;id=<?= $item->id ?>">Ubah</a>
            <form method="post" action="index.php?page=admin&amp;action=delete" data-delete-form>
              <input type="hidden" name="id" value="<?= $item->id ?>">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
              <button class="link-button delete-button" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
