<?php

date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/classes/Session.php';
require_once __DIR__ . '/classes/Csrf.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/UserRepository.php';
require_once __DIR__ . '/controllers/BuatAdminController.php';

Session::start();
(new BuatAdminController(__DIR__ . '/config.php'))->create();
