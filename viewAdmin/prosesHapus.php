<?php
include "header.php";

if (isset($_GET['id']) && isset($_GET['tabel'])) {
    $id = $_GET['id'];
    $tabel = $_GET['tabel'];

    // Validasi tabel yang diperbolehkan
    $allowed_tables = ['mhs', 'matakuliah', 'dosen', 'jadwal_kuliah','menu', 'role', 'jam_kuliah'];

    if (in_array($tabel, $allowed_tables)) {

        // Hapus gambar jika tabel mhs
        if ($tabel == 'mhs') {
            $getPhoto = $conn->query("SELECT photoProfile FROM mhs WHERE id = '$id'");
            if ($getPhoto && $getPhoto->num_rows > 0) {
                $photo = $getPhoto->fetch_assoc()['photoProfile'];
                $photoPath = "uploads/mhs/" . $photo;
                if (!empty($photo) && file_exists($photoPath)) {
                    unlink($photoPath);
                }
            }
        }

        // Hapus gambar jika tabel dosen
        if ($tabel == 'dosen') {
            $getPhoto = $conn->query("SELECT photoProfile FROM dosen WHERE id = '$id'");
            if ($getPhoto && $getPhoto->num_rows > 0) {
                $photo = $getPhoto->fetch_assoc()['photoProfile'];
                $photoPath = "uploads/dosen/" . $photo;
                if (!empty($photo) && file_exists($photoPath)) {
                    unlink($photoPath);
                }
            }
        }

        // Hapus data dari tabel
        $sql = "DELETE FROM $tabel WHERE id = '$id'";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                    Data berhasil dihapus!
                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                  </div>";
        } else {
            $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                    Error: ".$sql." - " . $conn->error . "
                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                  </div>";
        }

    } else {
        $_SESSION['alert'] = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                                Tabel tidak valid!
                                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                              </div>";
    }
} else {
    $_SESSION['alert'] = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                            Data tidak ditemukan!
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                          </div>";
}

$conn->close();

// Redirect ke tampilan data sesuai tabel
if (isset($tabel)) {
    if ($tabel == 'mhs') {
        header("Location: tampilDatamhs.php");
    } elseif ($tabel == 'matakuliah') {
        header("Location: tampilDatamatkul.php");
    } elseif ($tabel == 'dosen') {
        header("Location: tampilDataDosen.php");
    } elseif ($tabel == 'jadwal_kuliah') {
        header("Location: tampilJadwal.php");
    } elseif ($tabel == 'menu') {
        header("Location: tampilMenu.php");
    }elseif ($tabel == 'role') {
        header("Location: tampilRole.php");
    }elseif ($tabel == 'jam_kuliah') {
        header("Location: tampilJamKuliah.php");
    }else {
        header("Location: tampilDatamhs.php"); // default
    }
}
exit();
?>
