<?php

class Tindakan
{
    private $idTindakan;
    private $idPasien;
    private $namaTindakan;
    private $jadwalTindakan;
    private $biayaTindakan;

    public function __construct(
        $idTindakan,
        $idPasien,
        $namaTindakan,
        $jadwalTindakan,
        $biayaTindakan
    ) {
        $this->idTindakan = $idTindakan;
        $this->idPasien = $idPasien;
        $this->namaTindakan = $namaTindakan;
        $this->jadwalTindakan = $jadwalTindakan;
        $this->biayaTindakan = $biayaTindakan;
    }

    public function tampilkanTindakan()
    {
        return "
        ID Tindakan : {$this->idTindakan}<br>
        Nama Tindakan : {$this->namaTindakan}<br>
        Jadwal : {$this->jadwalTindakan}<br>
        Biaya : Rp " . number_format($this->biayaTindakan,0,',','.') . "<br>";
    }
}