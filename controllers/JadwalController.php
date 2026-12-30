<?php

class JadwalController
{
    public function index(): void
    {
        $pageTitle = 'Jadwal pelatihan';
        require __DIR__ . '/../views/jadwal.php';
    }
}
