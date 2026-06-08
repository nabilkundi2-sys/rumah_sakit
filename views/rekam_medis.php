<!DOCTYPE html>
<html>
<head>
    <title>Rekam Medis</title>
</head>
<body>

<h2>Data Rekam Medis</h2>

<?php

require_once "../models/RekamMedis.php";

$rekam = new RekamMedis(
    1,
    "P001",
    "Demam Berdarah",
    "2026-06-01"
);

echo $rekam->tampilkanRekamMedis();

?>

</body>
</html>