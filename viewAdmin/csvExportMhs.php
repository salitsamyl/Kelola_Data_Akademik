<?php 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mahasiswa";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if($conn->connect_error){
    die("Koneksi Gagal: " . $conn->connect_error);
}

// Set headers untuk file CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=mhs_data.csv");

// Buka stream output
$output = fopen("php://output", "w");

// Tulis header kolom
fputcsv($output, ["namaMhs", "NIPD", "tanggalLahir", "alamat"]);

// Ambil data dari database
$sql = "SELECT namaMhs, NIPD, tanggalLahir, alamat FROM mhs";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
}

// Tutup koneksi dan output
fclose($output);
$conn->close();
?>
