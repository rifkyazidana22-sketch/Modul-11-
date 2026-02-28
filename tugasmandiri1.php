<?php
// Data siswa disimpan dalam variabel statis
$nis         = "2026001";
$nama_siswa  = "GALANG";
$nilai_tugas = 85;
$nilai_uts   = 80;
$nilai_uas   = 90;

// Perhitungan
$total_nilai = $nilai_tugas + $nilai_uts + $nilai_uas;
$rata_rata   = $total_nilai / 3;

// Output HTML menggunakan echo
echo "<!DOCTYPE html>";
echo "<html lang='id'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Program Pengolahan Nilai Siswa</title>";
echo "</head>";
echo "<body>";
echo "<h2>Program Pengolahan Nilai Siswa</h2>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th colspan='2' align='left'>Laporan Hasil Belajar</th></tr>";
echo "<tr><td>NIS</td><td>: " . $nis . "</td></tr>";
echo "<tr><td>Nama Siswa</td><td>: " . $nama_siswa . "</td></tr>";
echo "<tr><td>Nilai Tugas</td><td>: " . $nilai_tugas . "</td></tr>";
echo "<tr><td>Nilai UTS</td><td>: " . $nilai_uts . "</td></tr>";
echo "<tr><td>Nilai UAS</td><td>: " . $nilai_uas . "</td></tr>";
echo "<tr><td><strong>Total Nilai</strong></td><td><strong>: " . $total_nilai . "</strong></td></tr>";
echo "<tr><td><strong>Rata-rata Nilai</strong></td><td><strong>: " . number_format($rata_rata, 2) . "</strong></td></tr>";
echo "</table>";
echo "</body>";
echo "</html>";
?>