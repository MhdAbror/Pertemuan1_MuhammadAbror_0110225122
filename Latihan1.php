<?php
/* =========================================
   DATA AWAL
========================================= */

$nama = "Budi Santoso";        // variabel string untuk menyimpan nama
$totalBelanja = 150000;       // variabel integer untuk total belanja
$nilai = 75;                  // variabel integer untuk nilai siswa

/* =========================================
   1. IF ELSE (Total Belanja)
========================================= */

if ($totalBelanja > 100000) {  // jika total belanja lebih dari 100.000
    $keteranganBelanja = "Selamat $nama, Anda dapat hadiah"; // dapat hadiah
} else {                       // jika tidak
    $keteranganBelanja = "Terima Kasih $nama sudah berbelanja"; // tidak dapat hadiah
}

/* =========================================
   2. TERNARY (Kelulusan)
========================================= */

$keteranganLulus = ($nilai >= 60) ? "Lulus" : "Gagal"; 
// jika nilai >= 60 maka "Lulus", jika tidak maka "Gagal"

/* =========================================
   3. IF MULTI KONDISI (Grade)
========================================= */

if ($nilai >= 85 && $nilai <= 100) {   // jika nilai 85–100
    $grade = "A";                     // grade A
} elseif ($nilai >= 75 && $nilai < 85) { // jika nilai 75–84
    $grade = "B";                        // grade B
} elseif ($nilai >= 60 && $nilai < 75) { // jika nilai 60–74
    $grade = "C";                        // grade C
} elseif ($nilai >= 30 && $nilai < 60) { // jika nilai 30–59
    $grade = "D";                        // grade D
} elseif ($nilai >= 0 && $nilai < 30) {  // jika nilai 0–29
    $grade = "E";                        // grade E
} else {                                 // jika di luar rentang 0–100
    $grade = "-";                        // tanda tidak valid
}

/* =========================================
   4. SWITCH CASE (Predikat)
========================================= */

switch ($grade) {          // cek nilai grade
    case 'A':              // jika grade A
        $predikat = 'Memuaskan';
        break;             // hentikan pengecekan
    case 'B':              // jika grade B
        $predikat = 'Bagus';
        break;
    case 'C':              // jika grade C
        $predikat = 'Cukup';
        break;
    case 'D':              // jika grade D
        $predikat = 'Kurang';
        break;
    case 'E':              // jika grade E
        $predikat = 'Buruk';
        break;
    default:               // jika tidak ada yang cocok
        $predikat = '-';
}
?>

<h3>Data Belanja</h3>

Nama Pelanggan: <?= $nama ?><br> 
<!-- menampilkan nama -->

Total Belanja: Rp <?= number_format($totalBelanja, 0, ',', '.') ?><br> 
<!-- menampilkan angka dengan format rupiah -->

Keterangan: <?= $keteranganBelanja ?>
<!-- menampilkan hasil if-else belanja -->

<hr>

<h3>Data Nilai</h3>

Nama Siswa: <?= $nama ?><br>
<!-- menampilkan nama siswa -->

Nilai: <?= $nilai ?><br>
<!-- menampilkan nilai -->

Status: <?= $keteranganLulus ?><br>
<!-- menampilkan hasil ternary (Lulus/Gagal) -->

Grade: <?= $grade ?><br>
<!-- menampilkan grade huruf -->

Predikat: <?= $predikat ?>
<!-- menampilkan predikat berdasarkan switch case -->