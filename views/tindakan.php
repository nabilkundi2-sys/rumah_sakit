<!DOCTYPE html>
<html>
<head>
    <title>Tindakan Pasien</title>
</head>
<body>

<h2>Jadwal Tindakan</h2>

<?php

require_once "../models/Tindakan.php";

$tindakan = new Tindakan(
    1,
    "P001",
    "Rawat Inap",
    "2026-06-02",
    500000
);

echo $tindakan->tampilkanTindakan();

?>

</body>
</html>