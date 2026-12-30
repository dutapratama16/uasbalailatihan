<?php require __DIR__ . '/partials/header.php'; ?>
<section class="dashboard-heading">
  <p class="eyebrow">Area admin</p>
  <h1>Dashboard</h1>
  <p>Ringkasan pelatihan yang belum dimulai.</p>
</section>
<?php if ($databaseError): ?>
  <div class="message error" role="alert">
    <?= htmlspecialchars($databaseError, ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php endif; ?>
<section aria-labelledby="ringkasan-title">
  <h2 id="ringkasan-title">Ringkasan</h2>
  <div class="summary-grid">
    <article class="summary-card">
      <span>Pelatihan belum mulai</span>
      <strong><?= $ringkasan['jumlah_kelas'] ?></strong>
    </article>
    <article class="summary-card">
      <span>Total sisa kursi</span>
      <strong><?= $ringkasan['sisa_kursi'] ?></strong>
    </article>
    <article class="summary-card">
      <span>Pelatihan penuh</span>
      <strong><?= $ringkasan['jumlah_penuh'] ?></strong>
    </article>
  </div>
</section>
<section aria-labelledby="terdekat-title">
  <h2 id="terdekat-title">Pelatihan terdekat</h2>
  <?php if (!$terdekat): ?>
    <div class="message" role="status">
      Belum ada pelatihan yang akan dimulai.
    </div>
  <?php else: ?>
    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>Nama</th>
            <th>Bidang</th>
            <th>Mulai</th>
            <th>Tempat</th>
            <th>Kuota</th>
            <th>Terdaftar</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($terdekat as $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($item['bidang'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <?= htmlspecialchars(date('d-m-Y', strtotime($item['tanggal_mulai'])), ENT_QUOTES, 'UTF-8') ?>
            </td>
            <td><?= htmlspecialchars($item['tempat'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) $item['kuota'] ?></td>
            <td><?= (int) $item['terdaftar'] ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
