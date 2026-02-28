<?php
// ========================================
// PROGRAM MENGHITUNG LUAS DAN KELILING
// BANGUN DATAR
// ========================================

// --- SEGITIGA SIKU-SIKU ---
$alas_segitiga   = 6;
$tinggi_segitiga = 8;
$sisi_miring     = sqrt(($alas_segitiga * $alas_segitiga) + ($tinggi_segitiga * $tinggi_segitiga));

$luas_segitiga     = 0.5 * $alas_segitiga * $tinggi_segitiga;
$keliling_segitiga = $alas_segitiga + $tinggi_segitiga + $sisi_miring;

// --- PERSEGI ---
$sisi_persegi = 10;

$luas_persegi     = $sisi_persegi * $sisi_persegi;
$keliling_persegi = 4 * $sisi_persegi;

// --- PERSEGI PANJANG ---
$panjang = 12;
$lebar   = 5;

$luas_persegiPanjang     = $panjang * $lebar;
$keliling_persegiPanjang = 2 * ($panjang + $lebar);

// --- LINGKARAN ---
$jari_jari = 7;
$phi       = 3.14;

$luas_lingkaran     = $phi * $jari_jari * $jari_jari;
$keliling_lingkaran = 2 * $phi * $jari_jari;

// ========================================
// TAMPILAN OUTPUT
// ========================================
echo "<!DOCTYPE html>";
echo "<html lang='id'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Program Menghitung Luas dan Keliling Bangun Datar</title>";
echo "</head>";
echo "<body>";
echo "<h2>Program Menghitung Luas dan Keliling Bangun Datar</h2>";

// SEGITIGA SIKU-SIKU
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th colspan='2' align='left'>Segitiga Siku-Siku</th></tr>";
echo "<tr><td>Alas</td><td>: " . $alas_segitiga . "</td></tr>";
echo "<tr><td>Tinggi</td><td>: " . $tinggi_segitiga . "</td></tr>";
echo "<tr><td>Sisi Miring</td><td>: " . $sisi_miring . "</td></tr>";
echo "<tr><td><strong>Luas</strong></td><td><strong>: " . $luas_segitiga . "</strong></td></tr>";
echo "<tr><td><strong>Keliling</strong></td><td><strong>: " . number_format($keliling_segitiga, 2) . "</strong></td></tr>";
echo "</table>";

echo "<br>";

// PERSEGI
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th colspan='2' align='left'>Persegi</th></tr>";
echo "<tr><td>Sisi</td><td>: " . $sisi_persegi . "</td></tr>";
echo "<tr><td><strong>Luas</strong></td><td><strong>: " . $luas_persegi . "</strong></td></tr>";
echo "<tr><td><strong>Keliling</strong></td><td><strong>: " . $keliling_persegi . "</strong></td></tr>";
echo "</table>";

echo "<br>";

// PERSEGI PANJANG
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th colspan='2' align='left'>Persegi Panjang</th></tr>";
echo "<tr><td>Panjang</td><td>: " . $panjang . "</td></tr>";
echo "<tr><td>Lebar</td><td>: " . $lebar . "</td></tr>";
echo "<tr><td><strong>Luas</strong></td><td><strong>: " . $luas_persegiPanjang . "</strong></td></tr>";
echo "<tr><td><strong>Keliling</strong></td><td><strong>: " . $keliling_persegiPanjang . "</strong></td></tr>";
echo "</table>";

echo "<br>";

// LINGKARAN
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th colspan='2' align='left'>Lingkaran</th></tr>";
echo "<tr><td>Jari-jari</td><td>: " . $jari_jari . "</td></tr>";
echo "<tr><td>Phi (π)</td><td>: " . $phi . "</td></tr>";
echo "<tr><td><strong>Luas</strong></td><td><strong>: " . $luas_lingkaran . "</strong></td></tr>";
echo "<tr><td><strong>Keliling</strong></td><td><strong>: " . $keliling_lingkaran . "</strong></td></tr>";
echo "</table>";

echo "</body>";
echo "</html>";
?>