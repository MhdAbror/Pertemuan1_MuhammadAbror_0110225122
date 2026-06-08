<?php
/* =========================================
   PROSES FORM GET
========================================= */

$nama = ""; // inisialisasi variabel nama (kosong dulu supaya tidak error)
$alamat = ""; // inisialisasi variabel alamat

// cek apakah tombol "Simpan" sudah ditekan
if (isset($_GET['proses'])) {
    $nama = $_GET['nama'] ?? ""; // ambil data input nama dari method GET
    $alamat = $_GET['alamat'] ?? ""; // ambil data alamat dari method GET
}
?>

<h3>Form GET</h3>

<form method="GET"> <!-- form menggunakan method GET -->
    <label>Nama</label><br>
    <input type="text" name="nama"><br> <!-- input nama -->

    <label>Alamat</label><br>
    <textarea name="alamat"></textarea><br> <!-- input alamat -->

    <input type="submit" name="proses" value="Simpan"> <!-- tombol submit -->
</form>

// opsional
<?php if (isset($_GET['proses'])): ?> <!-- jika form GET sudah dikirim -->
    <p>
        <strong>Hasil GET:</strong><br>
        Nama : <?= htmlspecialchars($nama) ?><br> <!-- tampilkan nama dengan keamanan XSS -->
        Alamat : <?= htmlspecialchars($alamat) ?> <!-- tampilkan alamat -->
    </p>
<?php endif; ?> <!-- akhir kondisi -->
// opsional

<hr> <!-- garis pemisah -->

<?php
/* =========================================
   PROSES FORM POST
========================================= */

$username = ""; // inisialisasi username
$password = ""; // inisialisasi password

// cek apakah tombol "Login" sudah ditekan
if (isset($_POST['login'])) {
    $username = $_POST['uname'] ?? ""; // ambil username dari method POST
    $password = $_POST['pass'] ?? ""; // ambil password dari method POST
}
?>

<h3>Form POST</h3>

<form method="POST"> <!-- form menggunakan method POST -->
    <label>Username</label><br>
    <input type="text" name="uname"><br> <!-- input username -->

    <label>Password</label><br>
    <input type="password" name="pass"><br> <!-- input password -->

    <input type="submit" name="login" value="Login"> <!-- tombol login -->
</form>

<?php if (isset($_POST['login'])): ?> <!-- jika form POST sudah dikirim -->
    <p>
        <strong>Hasil POST:</strong><br>
        Hello <?= htmlspecialchars($username) ?>, <!-- tampilkan username -->
        password Anda <?= htmlspecialchars($password) ?> <!-- tampilkan password -->
    </p>
<?php endif; ?> <!-- akhir kondisi -->