<?php

class AdminController
{
  private const BIDANG = ['Menjahit', 'Las', 'Komputer'];

  public function __construct(private string $configPath)
  {
  }

  public function index(): void
  {
    Session::requireLogin();
    $action = $_GET['action'] ?? 'list';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $this->prosesPost($action);
      return;
    }

    if ($action === 'create') {
      $this->tampilkanForm($this->dataKosong(), false, null);
      return;
    }

    if ($action === 'edit') {
      $this->tampilkanFormEdit();
      return;
    }

    $this->tampilkanDaftar();
  }

  private function prosesPost(string $action): void
  {
    if (!Csrf::valid($_POST['csrf_token'] ?? null)) {
      if ($action === 'save') {
        $id = $this->angka($_POST['id'] ?? '');
        $this->tampilkanForm(
          $this->ambilDataForm(),
          $id !== null,
          'Token keamanan tidak valid. Muat ulang halaman dan coba lagi.',
          $id
        );
      } else {
        $this->tampilkanDaftar('Token keamanan tidak valid. Muat ulang halaman dan coba lagi.');
      }
      return;
    }

    if ($action === 'delete') {
      $this->hapus();
      return;
    }

    $id = $this->angka($_POST['id'] ?? '');
    $data = $this->ambilDataForm();
    $error = $this->validasi($data, $id === null);

    if ($error !== null) {
      $this->tampilkanForm($data, $id !== null, $error, $id);
      return;
    }

    try {
      $repository = $this->repository();
      if ($id === null) {
        $repository->tambah($data);
        Flash::set('success', 'Pelatihan berhasil ditambahkan.');
      } elseif ($repository->cari($id) === null) {
        Flash::set('error', 'Pelatihan tidak ditemukan.');
      } else {
        $repository->ubah($id, $data);
        Flash::set('success', 'Pelatihan berhasil diubah.');
      }
    } catch (Throwable $exception) {
      Flash::set('error', 'Pelatihan belum dapat disimpan. Periksa data dan koneksi database.');
    }

    $this->redirectDaftar();
  }

  private function hapus(): void
  {
    $id = $this->angka($_POST['id'] ?? '');
    if ($id === null) {
      Flash::set('error', 'ID pelatihan tidak valid.');
      $this->redirectDaftar();
    }

    try {
      $repository = $this->repository();
      $pelatihan = $repository->cari($id);

      if ($pelatihan === null) {
        Flash::set('error', 'Pelatihan tidak ditemukan.');
      } elseif ($pelatihan->terdaftar > 0) {
        Flash::set('error', 'Pelatihan tidak boleh dihapus karena sudah memiliki pendaftar.');
      } elseif ($repository->hapus($id)) {
        Flash::set('success', 'Pelatihan berhasil dihapus.');
      } else {
        Flash::set('error', 'Pelatihan belum dapat dihapus.');
      }
    } catch (Throwable $exception) {
      Flash::set('error', 'Pelatihan belum dapat dihapus. Periksa koneksi database.');
    }

    $this->redirectDaftar();
  }

  private function tampilkanDaftar(?string $error = null): void
  {
    $pelatihan = [];
    try {
      $pelatihan = $this->repository()->semua();
    } catch (Throwable $exception) {
      $error = 'Daftar pelatihan belum dapat dimuat. Periksa koneksi database.';
    }

    $flash = Flash::pull();
    $pageTitle = 'Admin pelatihan';
    require __DIR__ . '/../views/admin.php';
  }

  private function tampilkanForm(array $data, bool $ubah, ?string $error, ?int $id = null): void
  {
    $pageTitle = $ubah ? 'Ubah pelatihan' : 'Tambah pelatihan';
    require __DIR__ . '/../views/admin_form.php';
  }

  private function tampilkanFormEdit(): void
  {
    $id = $this->angka($_GET['id'] ?? '');
    $pelatihan = $id === null ? null : $this->repository()->cari($id);

    if ($pelatihan === null) {
      Flash::set('error', 'Pelatihan tidak ditemukan.');
      $this->redirectDaftar();
    }

    $data = [
      'nama' => $pelatihan->nama,
      'bidang' => $pelatihan->bidang,
      'tanggal_mulai' => $pelatihan->tanggalMulai,
      'tempat' => $pelatihan->tempat,
      'kuota' => (string) $pelatihan->kuota,
      'terdaftar' => (string) $pelatihan->terdaftar,
    ];
    $this->tampilkanForm($data, true, null, $id);
  }

  private function repository(): PelatihanRepository
  {
    $config = require $this->configPath;
    $database = new Database($config);
    return new PelatihanRepository($database->getConnection());
  }

  private function ambilDataForm(): array
  {
    return [
      'nama' => trim((string) ($_POST['nama'] ?? '')),
      'bidang' => trim((string) ($_POST['bidang'] ?? '')),
      'tanggal_mulai' => trim((string) ($_POST['tanggal_mulai'] ?? '')),
      'tempat' => trim((string) ($_POST['tempat'] ?? '')),
      'kuota' => trim((string) ($_POST['kuota'] ?? '')),
      'terdaftar' => trim((string) ($_POST['terdaftar'] ?? '')),
    ];
  }

  private function validasi(array $data, bool $baru): ?string
  {
    foreach (['nama', 'bidang', 'tanggal_mulai', 'tempat', 'kuota', 'terdaftar'] as $field) {
      if ($data[$field] === '') {
        return 'Semua isian wajib diisi.';
      }
    }

    if (!in_array($data['bidang'], self::BIDANG, true)) {
      return 'Bidang harus Menjahit, Las, atau Komputer.';
    }

    $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $data['tanggal_mulai']);
    $tanggalValid = $tanggal instanceof DateTimeImmutable
      && $tanggal->format('Y-m-d') === $data['tanggal_mulai'];
    if (!$tanggalValid) {
      return 'Format tanggal mulai harus YYYY-MM-DD.';
    }

    if ($baru && $tanggal < new DateTimeImmutable('today')) {
      return 'Pelatihan baru tidak boleh bertanggal mulai yang sudah lewat.';
    }

    if (!$this->bilanganBulat($data['kuota']) || (int) $data['kuota'] < 1) {
      return 'Kuota harus berupa bilangan bulat minimal 1.';
    }

    if (!$this->bilanganBulat($data['terdaftar']) || (int) $data['terdaftar'] < 0) {
      return 'Terdaftar harus berupa bilangan bulat minimal 0.';
    }

    if ((int) $data['terdaftar'] > (int) $data['kuota']) {
      return 'Terdaftar tidak boleh lebih dari kuota.';
    }

    return null;
  }

  private function dataKosong(): array
  {
    return [
      'nama' => '',
      'bidang' => '',
      'tanggal_mulai' => (new DateTimeImmutable('today'))->format('Y-m-d'),
      'tempat' => '',
      'kuota' => '1',
      'terdaftar' => '0',
    ];
  }

  private function bilanganBulat(string $value): bool
  {
    return preg_match('/^\d+$/', $value) === 1;
  }

  private function angka(mixed $value): ?int
  {
    return is_string($value) && preg_match('/^[1-9]\d*$/', $value) === 1
      ? (int) $value : null;
  }

  private function redirectDaftar(): void
  {
    header('Location: index.php?page=admin');
    exit;
  }
}
