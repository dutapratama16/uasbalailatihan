<?php

class Pelatihan
{
    public function __construct(
        public int $id,
        public string $nama,
        public string $bidang,
        public string $tanggalMulai,
        public string $tempat,
        public int $kuota,
        public int $terdaftar
    ) {
    }

    public function sisaKursi(): int
    {
        return max(0, $this->kuota - $this->terdaftar);
    }

    public function isPenuh(): bool
    {
        return $this->terdaftar >= $this->kuota;
    }

    public function jumlahTerdaftarValid(int $jumlah): bool
    {
        return $jumlah >= 0 && $jumlah <= $this->kuota;
    }

    public static function tanggalMulaiValid(string $tanggalMulai): bool
    {
        $hariIni = new DateTimeImmutable('today');
        $tanggal = DateTimeImmutable::createFromFormat('Y-m-d', $tanggalMulai);
        return $tanggal instanceof DateTimeImmutable
            && $tanggal->format('Y-m-d') === $tanggalMulai
            && $tanggal >= $hariIni;
    }

    public function bisaDihapus(): bool
    {
        return $this->terdaftar === 0;
    }
}
