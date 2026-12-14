<?php
// Hapus data portofolio / kontak (via link HAPUS)
$host = "db-server";
$user = "portouser";      // ganti sesuai user mariaDB
$pass = getenv("DB_PASS") ?: ""; // set DB_PASS in environment
$db   = "portofolio";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$tipe = $_GET['t'];
$id   = $_GET['id'];

if ($tipe == "kontak") {
    $sql = "DELETE FROM kontak WHERE id=$id";
} else {
    $sql = "DELETE FROM portofolio_item WHERE id=$id";
}

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Data berhasil dihapus!'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
