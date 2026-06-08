<?php

require_once "config/koneksi.php";

class ManajemenRumahSakit extends Koneksi
{
    public function getPasien()
    {
        $query = mysqli_query(
            $this->conn,
            "SELECT * FROM pasien"
        );

        return $query;
    }
}