document.addEventListener('DOMContentLoaded', function () {
  var form = document.querySelector('[data-training-form]');

  if (form) {
    form.addEventListener('submit', function (event) {
      var kuota = Number(form.elements.kuota.value);
      var terdaftar = Number(form.elements.terdaftar.value);
      var tanggal = form.elements.tanggal_mulai.value;
      var sekarang = new Date();
      var hariIni = sekarang.getFullYear() + '-'
        + String(sekarang.getMonth() + 1).padStart(2, '0') + '-'
        + String(sekarang.getDate()).padStart(2, '0');
      form.elements.terdaftar.setCustomValidity('');
      form.elements.tanggal_mulai.setCustomValidity('');

      if (terdaftar > kuota) {
        event.preventDefault();
        form.elements.terdaftar.setCustomValidity('Terdaftar tidak boleh lebih dari kuota.');
        form.elements.terdaftar.reportValidity();
      } else if (form.hasAttribute('data-new-training') && tanggal < hariIni) {
        event.preventDefault();
        form.elements.tanggal_mulai.setCustomValidity('Pelatihan baru tidak boleh bertanggal mulai yang sudah lewat.');
        form.elements.tanggal_mulai.reportValidity();
      }
    });
  }

  document.querySelectorAll('[data-delete-form]').forEach(function (deleteForm) {
    deleteForm.addEventListener('submit', function (event) {
      if (!window.confirm('Hapus pelatihan ini?')) {
        event.preventDefault();
      }
    });
  });
});
