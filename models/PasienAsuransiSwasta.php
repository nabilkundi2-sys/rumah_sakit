<?php

require_once "Pasien.php";

class PasienAsuransiSwasta extends Pasien
{
    // Atribut tambahan khusus Asuransi Swasta (Enkapsulasi: private)
    private $namaProvider;
    private $nomorPolis;
    private $limitCover;

    public function __construct(
        $id_pasien,
        $nama,
        $usia,
        $lamaRawat,
        $biayaKamarPerHari,
        $namaProvider = '-',
        $nomorPolis   = '-',
        $limitCover   = 0
    ) {
        parent::__construct(
            $id_pasien,
            $nama,
            $usia,
            $lamaRawat,
            $biayaKamarPerHari
        );

        $this->namaProvider = $namaProvider;
        $this->nomorPolis   = $nomorPolis;
        $this->limitCover   = $limitCover;
    }

    // Getter
    public function getNamaProvider() { return $this->namaProvider; }
    public function getNomorPolis()   { return $this->nomorPolis;   }
    public function getLimitCover()   { return $this->limitCover;   }

    /**
     * Polimorfisme: Override hitungTotalBiaya()
     * Rumus sesuai soal:
     * - Jika (lamaRawat * biayaKamar) > limitCover → pasien bayar sisa (total - limitCover)
     * - Jika tidak → pasien bayar 0 (ditanggung penuh asuransi)
     */
    public function hitungTotalBiaya()
    {
        // Pakai $this->lamaRawat dan $this->biayaKamarPerHari langsung
        // karena Pasien.php menggunakan protected (bukan private)
        $totalDasar = $this->lamaRawat * $this->biayaKamarPerHari;

        if ($totalDasar > $this->limitCover) {
            return $totalDasar - $this->limitCover;
        } else {
            return 0;
        }
    }

    public function cetakKlaimLayanan()
    {
        return "ASURANSI";
    }
}
