<?php
$host = "db-server";
$user = "portouser";      // ganti sesuai user mariaDB
$pass = getenv("DB_PASS") ?: ""; // set DB_PASS in environment
$db   = "portofolio";

// Koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form
$nama  = $_POST['nama'];
$email = $_POST['email'];
$pesan = $_POST['pesan'];

// Simpan ke database
$sql = "INSERT INTO kontak (nama, email, pesan)
        VALUES ('$nama', '$email', '$pesan')";
if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Transmisi berhasil dikirim!'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
