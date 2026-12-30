<?php

class PelatihanRepository
{
  public function __construct(private PDO $db)
  {
  }

  public function semua(): array
  {
    $statement = $this->db->query(
      'SELECT id, nama, bidang, tanggal_mulai, tempat, kuota, terdaftar
       FROM pelatihan ORDER BY tanggal_mulai, id'
    );

    return array_map([$this, 'buatObjek'], $statement->fetchAll());
  }

  public function cari(int $id): ?Pelatihan
  {
    $statement = $this->db->prepare(
      'SELECT id, nama, bidang, tanggal_mulai, tempat, kuota, terdaftar
       FROM pelatihan WHERE id = :id LIMIT 1'
    );
    $statement->execute(['id' => $id]);
    $data = $statement->fetch();

    return $data ? $this->buatObjek($data) : null;
  }

  public function tambah(array $data): int
  {
    $statement = $this->db->prepare(
      'INSERT INTO pelatihan
       (nama, bidang, tanggal_mulai, tempat, kuota, terdaftar)
       VALUES (:nama, :bidang, :tanggal_mulai, :tempat, :kuota, :terdaftar)'
    );
    $statement->execute($data);

    return (int) $this->db->lastInsertId();
  }

  public function ubah(int $id, array $data): bool
  {
    $data['id'] = $id;
    $statement = $this->db->prepare(
      'UPDATE pelatihan SET nama = :nama, bidang = :bidang,
       tanggal_mulai = :tanggal_mulai, tempat = :tempat,
       kuota = :kuota, terdaftar = :terdaftar WHERE id = :id'
    );

    return $statement->execute($data);
  }

  public function hapus(int $id): bool
  {
    $statement = $this->db->prepare(
      'DELETE FROM pelatihan WHERE id = :id AND terdaftar = 0'
    );
    $statement->execute(['id' => $id]);

    return $statement->rowCount() === 1;
  }

  private function buatObjek(array $data): Pelatihan
  {
    return new Pelatihan(
      (int) $data['id'],
      $data['nama'],
      $data['bidang'],
      $data['tanggal_mulai'],
      $data['tempat'],
      (int) $data['kuota'],
      (int) $data['terdaftar']
    );
  }
}
