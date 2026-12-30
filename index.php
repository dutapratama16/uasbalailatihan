<?php

date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/classes/Session.php';
require_once __DIR__ . '/classes/Csrf.php';
require_once __DIR__ . '/classes/Flash.php';
require_once __DIR__ . '/controllers/JadwalController.php';

Session::start();
(new JadwalController())->index();
