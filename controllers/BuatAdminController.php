<?php

class BuatAdminController
{
    public function __construct(private string $configPath)
    {
    }

    public function create(): void
    {
        $error = null;
        $success = null;
        $username = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmation = $_POST['password_confirmation'] ?? '';

            if (!Csrf::valid($_POST['csrf_token'] ?? null)) {
                $error = 'Token keamanan tidak valid. Muat ulang halaman dan coba lagi.';
            } elseif (!is_file($this->configPath)) {
                $error = 'config.php belum dibuat dari config.contoh.php.';
            } elseif ($username === '' || strlen($username) < 4) {
                $error = 'Username minimal 4 karakter.';
            } elseif (strlen($password) < 8) {
                $error = 'Password minimal 8 karakter.';
            } elseif ($password !== $confirmation) {
                $error = 'Konfirmasi password tidak sama.';
            } else {
                try {
                    $config = require $this->configPath;
                    $database = new Database($config);
                    $users = new UserRepository($database->getConnection());
                    if ($users->adaAdmin()) {
                        $error = 'Admin sudah ada. Pembuatan admin baru ditolak.';
                    } else {
                        $users->buatAdmin($username, $password);
                        $success = 'Admin berhasil dibuat. Hapus file buat_admin.php setelah selesai.';
                        $username = '';
                    }
                } catch (Throwable $exception) {
                    $error = 'Admin belum dapat dibuat. Pastikan database dan tabel users sudah tersedia.';
                }
            }
        }

        $pageTitle = 'Buat admin';
        require __DIR__ . '/../views/buat_admin.php';
    }
}
