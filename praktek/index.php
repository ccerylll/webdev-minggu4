<?php

require_once "mahasiswa.php";
require_once "mahasiswa2.php";
require_once "kelas.php";

$mhs1 = new MhsBeasiswa(1, "lucy", "72180222", "MAN", "lucy.jpg", "lucy@ciputra.ac.id", 3.9, "diamond");

$mhs2 = new MhsBeasiswa();
$mhs2 -> setID(2);
$mhs2 -> setNama("Tulus");
$mhs2->setJurusan("IMT");
$mhs2 ->setNIM("1234567");
$mhs2->setEmail("Tulus@ciputra.ac.id");
$mhs2->setFoto("tulus.jpg");
$mhs2->setIpk(3.9);
$mhs2->setJenisBeasiswa("Platinum");


$kelas1 = new Kelas("507", $mhs1);
$kelas2 = new Kelas("506", $mhs2);

$kelas1->tampilkanKelas();
echo "<br>";
$kelas2->tampilkanKelas();
?>