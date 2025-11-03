<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pgwebacara8";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil semua data dari form (method POST)
$id = $_POST['id'];
$kecamatan = $_POST['kecamatan'];
$luas = $_POST['luas'];
$jumlah_penduduk = $_POST['jumlah_penduduk'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];

// Query untuk UPDATE data
$sql = "UPDATE data_kecamatan SET 
            kecamatan='$kecamatan', 
            luas='$luas', 
            jumlah_penduduk='$jumlah_penduduk', 
            longitude='$longitude', 
            latitude='$latitude' 
        WHERE id=$id";

// Eksekusi query
if ($conn->query($sql) === TRUE) {
    // Jika update berhasil, kembalikan ke halaman tabel (index.php)
    header("Location: index.php");
    exit;
} else {
    // Jika gagal, tampilkan error
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>