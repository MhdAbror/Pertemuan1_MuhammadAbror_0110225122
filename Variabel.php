<?php

// memanggil variabel bawaan (superglobal) milik PHP
echo 'Dokumen php saya ada di: '.$_SERVER['DOCUMENT_ROOT']; // menampilkan folder root server
echo '<br/>Nama file ini: '.$_SERVER['SCRIPT_FILENAME']; // menampilkan lokasi lengkap file yang sedang dijalankan
echo '<hr>'; // membuat garis horizontal di browser

// =======================
// belajar variabel
// =======================

$namaSiswa = "Budi Santoso"; // variabel string (teks)
$umur = 20; // variabel integer (angka bulat)
$berat_badan = 30.5; // variabel float (angka desimal)
$_pekerjaan = 'Mahasiswa'; // variabel string (diawali underscore boleh)
$tes = $namaSiswa .$_pekerjaan; // operator titik (.) untuk menggabungkan string

// =======================
// cetak variabel
// =======================

echo 'Nama Siswa: '.$namaSiswa; // menampilkan nama siswa
echo '<br/>Umur: ' .$umur. ' tahun'; // menampilkan umur + teks "tahun"
echo '<br/>Berat Badan 1: ' .$berat_badan. ' kg'; // cetak berat badan dengan concatenation
echo "<br/>Berat Badan 2: $berat_badan kg"; // cetak berat badan dengan interpolasi (pakai tanda kutip dua)
echo "<br/>Berat Badan 3: $berat_badan kg"; // sama seperti atas, variabel terbaca karena kutip dua
echo '<br/>Pekerjaan 1: ' .$_pekerjaan; // cetak pekerjaan
echo '<br/>Pekerjaan 2: ' .$_pekerjaan; // cetak pekerjaan lagi

echo '<hr>'; // garis pemisah

// =======================
// operasi dalam output
// =======================

echo 'Nama Siswa 1: '.$namaSiswa; // cetak nama
echo '<br />Nama Siswa 2: '.$namaSiswa.' ' . $_pekerjaan; // gabungkan nama + pekerjaan
echo '<br />Umur: ' . ($umur + $berat_badan) . ' tahun'; // operasi matematika (20 + 30.5)
echo '<br />Berat Badan: ' . $berat_badan . ' kg'; // cetak berat badan
echo '<br />Pekerjaan: ' . $_pekerjaan; // cetak pekerjaan

// =======================
// variabel konstanta
// =======================

$jari2 = 15; // variabel jari-jari lingkaran
define('PHI', 3.14); // membuat konstanta PHI (nilainya tetap dan tidak bisa diubah)
$luas = PHI * $jari2 * $jari2; // rumus luas lingkaran (π × r × r)
echo "<hr />Luas lingkaran dengan jari-jari $jari2 = $luas"; // tampilkan hasil perhitungan
echo '<hr>'; // garis pemisah

?>