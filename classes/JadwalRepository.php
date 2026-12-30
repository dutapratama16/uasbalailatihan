<?php

class JadwalRepository
{
  public function __construct(private PDO $db)
  {
  }

  public function belumMulai(string $hariIni, string $bidang = ''): array
  {
    $query = 'SELECT id, nama, bidang, tanggal_mulai, tempat, kuota, terdaftar '
      . 'FROM pelatihan WHERE tanggal_mulai >= :hari_ini';
    $parameter = ['hari_ini' => $hariIni];

    if ($bidang !== '') {
      $query .= ' AND bidang = :bidang';
      $parameter['bidang'] = $bidang;
    }

    $query .= ' ORDER BY tanggal_mulai, nama';
    $statement = $this->db->prepare($query);
    $statement->execute($parameter);

    return $statement->fetchAll();
  }
}
