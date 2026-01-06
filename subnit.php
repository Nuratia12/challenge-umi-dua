<?php
session_start();

$ip = $_SERVER['REMOTE_ADDR'];
$time = time();

if (isset($_SESSION['last_request'][$ip])) {
    if ($time - $_SESSION['last_request'][$ip] < 60) {
        die("Terlalu banyak request. Coba lagi setelah 1 menit.");
    }
}

$_SESSION['last_request'][$ip] = $time;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Metode request tidak valid");
}

$nama   = trim($_POST['nama'] ?? '');
$pesan  = trim($_POST['pesan'] ?? '');

if ($nama === '') {
    die("Nama tidak boleh kosong");
}

if ($pesan === '') {
    die("Pesan tidak boleh kosong");
}

$nama  = htmlspecialchars($nama);
$pesan = htmlspecialchars($pesan);

echo "<h2>Terima kasih, $nama</h2>";
echo "<p>Pesan kamu:</p>";
echo "<p>$pesan</p>";