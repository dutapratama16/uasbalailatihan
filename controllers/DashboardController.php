<?php

class DashboardController
{
    public function __construct(private string $configPath)
    {
    }

    public function index(): void
    {
        Session::requireLogin();
        $ringkasan = ['jumlah_kelas' => 0, 'sisa_kursi' => 0, 'jumlah_penuh' => 0];
        $terdekat = [];
        $databaseError = null;

        try {
            $config = require $this->configPath;
            $database = new Database($config);
            $repository = new DashboardRepository($database->getConnection());
            $hariIni = (new DateTimeImmutable('today'))->format('Y-m-d');
            $ringkasan = $repository->ringkasan($hariIni);
            $terdekat = $repository->terdekat($hariIni);
        } catch (Throwable $exception) {
            $databaseError = 'Dashboard belum dapat memuat data database.';
        }

        $pageTitle = 'Dashboard';
        require __DIR__ . '/../views/dashboard.php';
    }
}
