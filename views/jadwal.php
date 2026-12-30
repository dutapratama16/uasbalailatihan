<?php require __DIR__ . '/partials/header.php'; ?>
<section class="hero jadwal-hero">
  <p class="eyebrow">Jadwal kelas</p>
  <h1>Temukan pelatihan yang sesuai</h1>
  <p>Lihat jadwal pelatihan yang akan datang di BLK Mandiri.</p>
</section>

<?php if ($databaseError !== null): ?>
  <div class="message error" role="alert">
    <?= htmlspecialchars($databaseError, ENT_QUOTES, 'UTF-8') ?>
  </div>
<?php else: ?>
  <section aria-labelledby="jadwal-heading">
    <div class="jadwal-toolbar">
      <div>
        <p class="eyebrow">Daftar pelatihan</p>
        <h2 id="jadwal-heading">Jadwal terdekat</h2>
      </div>
      <form class="jadwal-filter" method="get" action="index.php">
        <input type="hidden" name="page" value="jadwal">
        <label for="bidang">Saring bidang</label>
        <select id="bidang" name="bidang" onchange="this.form.submit()">
          <option value="">Semua bidang</option>
          <?php foreach (['Menjahit', 'Las', 'Komputer'] as $pilihan): ?>
            <option value="<?= htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8') ?>" <?= $bidang === $pilihan ? 'selected' : '' ?>>
              <?= htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
    </div>

    <div class="search-field">
      <label for="cari-jadwal">Cari pelatihan</label>
      <input id="cari-jadwal" type="search" placeholder="Cari nama, bidang, atau tempat" autocomplete="off">
    </div>

    <?php if (count($pelatihan) === 0): ?>
      <div class="message" role="status">Belum ada pelatihan yang akan datang.</div>
    <?php else: ?>
      <div class="training-grid" id="jadwal-list">
        <?php foreach ($pelatihan as $kelas): ?>
          <?php
            $kelasObject = new Pelatihan(
              (int) $kelas['id'],
              $kelas['nama'],
              $kelas['bidang'],
              $kelas['tanggal_mulai'],
              $kelas['tempat'],
              (int) $kelas['kuota'],
              (int) $kelas['terdaftar']
            );
            $gambar = [
              'Menjahit' => 'menjahit.jpg',
              'Las' => 'mengelas.jpg',
              'Komputer' => 'komputer.jpg',
            ][$kelasObject->bidang];
          ?>
          <article class="training-card <?= $kelasObject->isPenuh() ? 'full' : '' ?>" data-search="<?= htmlspecialchars(strtolower($kelasObject->nama . ' ' . $kelasObject->bidang . ' ' . $kelasObject->tempat), ENT_QUOTES, 'UTF-8') ?>">
            <img class="training-image" src="assets/gambar/<?= htmlspecialchars($gambar, ENT_QUOTES, 'UTF-8') ?>" alt="Pelatihan <?= htmlspecialchars($kelasObject->bidang, ENT_QUOTES, 'UTF-8') ?>">
            <div class="training-content">
              <p class="training-field"><?= htmlspecialchars($kelasObject->bidang, ENT_QUOTES, 'UTF-8') ?></p>
              <h3><?= htmlspecialchars($kelasObject->nama, ENT_QUOTES, 'UTF-8') ?></h3>
              <dl class="training-details">
                <div><dt>Tanggal</dt><dd><?= htmlspecialchars(date('d-m-Y', strtotime($kelasObject->tanggalMulai)), ENT_QUOTES, 'UTF-8') ?></dd></div>
                <div><dt>Tempat</dt><dd><?= htmlspecialchars($kelasObject->tempat, ENT_QUOTES, 'UTF-8') ?></dd></div>
              </dl>
              <p class="training-status">
                <?php if ($kelasObject->isPenuh()): ?>
                  Penuh
                <?php else: ?>
                  Sisa <?= $kelasObject->sisaKursi() ?> kursi
                <?php endif; ?>
              </p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <p id="jadwal-no-result" class="message" role="status" hidden>Pelatihan tidak ditemukan.</p>
    <?php endif; ?>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
