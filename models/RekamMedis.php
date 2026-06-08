<?php

class RekamMedis
{
    private $idRekam;
    private $idPasien;
    private $diagnosa;
    private $tanggalPeriksa;

    public function __construct(
        $idRekam,
        $idPasien,
        $diagnosa,
        $tanggalPeriksa
    ) {
        $this->idRekam = $idRekam;
        $this->idPasien = $idPasien;
        $this->diagnosa = $diagnosa;
        $this->tanggalPeriksa = $tanggalPeriksa;
    }

    public function tampilkanRekamMedis()
    {
        return "
        ID Rekam : {$this->idRekam}<br>
        ID Pasien : {$this->idPasien}<br>
        Diagnosa : {$this->diagnosa}<br>
        Tanggal : {$this->tanggalPeriksa}<br>
        ";
    }
}