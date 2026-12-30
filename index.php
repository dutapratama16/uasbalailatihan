<?php

date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/classes/Session.php';
require_once __DIR__ . '/classes/Csrf.php';
require_once __DIR__ . '/classes/Flash.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/UserRepository.php';
require_once __DIR__ . '/classes/Pelatihan.php';
require_once __DIR__ . '/classes/PelatihanRepository.php';
require_once __DIR__ . '/classes/DashboardRepository.php';
require_once __DIR__ . '/classes/JadwalRepository.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/JadwalController.php';
require_once __DIR__ . '/controllers/AdminController.php';

Session::start();
$page = $_GET['page'] ?? 'jadwal';
$configPath = __DIR__ . '/config.php';

if ($page === 'login') {
  (new AuthController($configPath))->login();
} elseif ($page === 'logout') {
  (new AuthController($configPath))->logout();
} elseif ($page === 'dashboard') {
  (new DashboardController($configPath))->index();
} elseif ($page === 'admin') {
  (new AdminController($configPath))->index();
} else {
  (new JadwalController($configPath))->index();
}
