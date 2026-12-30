</main>
<footer class="site-footer">
  <div class="container">
    <p>Proyek UAS Pemrograman Web, data fiktif</p>
  </div>
</footer>
<?php if (in_array(($pageTitle ?? ''), ['Admin pelatihan', 'Tambah pelatihan', 'Ubah pelatihan'], true)): ?>
  <script src="assets/js/form.js"></script>
<?php endif; ?>
<?php if (($pageTitle ?? '') === 'Jadwal pelatihan'): ?>
  <script src="assets/js/jadwal.js"></script>
<?php endif; ?>
</body>
</html>
