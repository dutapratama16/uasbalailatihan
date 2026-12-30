<?php

class DashboardRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function ringkasan(string $hariIni): array
    {
        $statement = $this->db->prepare(
            'SELECT COUNT(*) AS jumlah_kelas, '
            . 'COALESCE(SUM(GREATEST(kuota - terdaftar, 0)), 0) AS sisa_kursi, '
            . 'COALESCE(SUM(CASE WHEN terdaftar >= kuota THEN 1 ELSE 0 END), 0) AS jumlah_penuh '
            . 'FROM pelatihan WHERE tanggal_mulai >= :hari_ini'
        );
        $statement->execute(['hari_ini' => $hariIni]);
        $row = $statement->fetch() ?: [];
        return [
            'jumlah_kelas' => (int) ($row['jumlah_kelas'] ?? 0),
            'sisa_kursi' => (int) ($row['sisa_kursi'] ?? 0),
            'jumlah_penuh' => (int) ($row['jumlah_penuh'] ?? 0),
        ];
    }

    public function terdekat(string $hariIni): array
    {
        $statement = $this->db->prepare(
            'SELECT nama, bidang, tanggal_mulai, tempat, kuota, terdaftar '
            . 'FROM pelatihan WHERE tanggal_mulai >= :hari_ini '
            . 'ORDER BY tanggal_mulai, nama LIMIT 5'
        );
        $statement->execute(['hari_ini' => $hariIni]);
        return $statement->fetchAll();
    }
}
