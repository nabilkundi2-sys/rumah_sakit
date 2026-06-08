<?php

require_once "Pasien.php";

class PasienUmum extends Pasien
{
    // Atribut tambahan khusus Pasien Umum (Enkapsulasi: private)
    private $nik;
    private $metodePembayaran;

    public function __construct(
        $id_pasien,
        $nama,
        $usia,
        $lamaRawat,
        $biayaKamarPerHari,
        $nik              = '-',
        $metodePembayaran = 'Tunai'
    ) {
        parent::__construct(
            $id_pasien,
            $nama,
            $usia,
            $lamaRawat,
            $biayaKamarPerHari
        );

        $this->nik              = $nik;
        $this->metodePembayaran = $metodePembayaran;
    }

    // Getter
    public function getNik()              { return $this->nik;              }
    public function getMetodePembayaran() { return $this->metodePembayaran; }

    /**
     * Polimorfisme: Override hitungTotalBiaya()
     * Rumus sesuai soal:
     * (lamaRawat * biayaKamarPerHari) + Biaya Administrasi Rp 150.000
     */
    public function hitungTotalBiaya()
    {
        return ($this->lamaRawat * $this->biayaKamarPerHari) + 150000;
    }

    public function cetakKlaimLayanan()
    {
        return "UMUM";
    }
}
