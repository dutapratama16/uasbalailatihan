<?php

class JadwalController
{
  private const BIDANG = ['Menjahit', 'Las', 'Komputer'];

  public function __construct(private string $configPath)
  {
  }

  public function index(): void
  {
    $bidang = $_GET['bidang'] ?? '';
    if (!in_array($bidang, self::BIDANG, true)) {
      $bidang = '';
    }

    $pelatihan = [];
    $databaseError = null;

    try {
      $config = require $this->configPath;
      $database = new Database($config);
      $repository = new JadwalRepository($database->getConnection());
      $hariIni = (new DateTimeImmutable('today'))->format('Y-m-d');
      $pelatihan = $repository->belumMulai($hariIni, $bidang);
    } catch (Throwable $exception) {
      $databaseError = 'Jadwal belum dapat memuat data database.';
    }

    $pageTitle = 'Jadwal pelatihan';
    require __DIR__ . '/../views/jadwal.php';
  }
}
