<?php

class Koneksi
{
    public $conn;

    public function __construct()
    {
        $this->conn = mysqli_connect(
            "localhost",
            "root",
            "",
            "rumah_sakit"
        );

        if (!$this->conn) {
            die("Koneksi Gagal : " . mysqli_connect_error());
        }
    }
}