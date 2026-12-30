<?php

class AuthController
{
    public function __construct(private string $configPath)
    {
    }

    public function login(): void
    {
        $error = null;
        $username = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!Csrf::valid($_POST['csrf_token'] ?? null)) {
                $error = 'Username atau password salah.';
            } else {
                try {
                    $config = require $this->configPath;
                    $database = new Database($config);
                    $users = new UserRepository($database->getConnection());
                    $user = $users->cariUsername($username);
                    if (!$user || !password_verify($password, $user['password_hash'])) {
                        $error = 'Username atau password salah.';
                    } else {
                        session_regenerate_id(true);
                        Session::set('user_id', (int) $user['id']);
                        Session::set('username', $user['username']);
                        header('Location: index.php?page=dashboard');
                        exit;
                    }
                } catch (Throwable $exception) {
                    $error = 'Username atau password salah.';
                }
            }
        }

        $pageTitle = 'Login';
        require __DIR__ . '/../views/login.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Csrf::valid($_POST['csrf_token'] ?? null)) {
            Session::remove('user_id');
            Session::remove('username');
            session_regenerate_id(true);
        }
        header('Location: index.php');
        exit;
    }
}
