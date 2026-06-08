<?php

require_once "Pasien.php";

class PasienBPJS extends Pasien
{
    public function hitungTotalBiaya()
    {
        return ($this->lamaRawat * $this->biayaKamarPerHari) * 0.1;
    }

    public function cetakKlaimLayanan()
    {
        return "BPJS";
    }
}