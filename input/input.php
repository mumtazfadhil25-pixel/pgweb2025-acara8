<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pgwebacara8";

// Koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form
$nama_kecamatan = $_POST['nama_kecamatan'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];
$luas = $_POST['luas'];

// Query input data
$sql = "INSERT INTO data_kecamatan (kecamatan, longitude, latitude, luas)
        VALUES ('$nama_kecamatan', '$longitude', '$latitude', '$luas')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Data berhasil ditambahkan! <a href='../index.php'>Kembali ke tabel</a>";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>