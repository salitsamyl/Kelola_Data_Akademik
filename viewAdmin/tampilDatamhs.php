    <?php 
    include "header.php"; 
    $target_dir = "uploads/mhs";
    ?>

    <!-- Header dengan Logout -->
    <div class="header">
        <h4 class="m-0 text-center" style="flex:1;">Data Mahasiswa ASE24-001</h4>
    </div>

    <!-- Body Content -->
    <div class="content" style="margin-top: 70px;">
        <!-- <h1 class='text-center'>Data Mahasiswa ASE10</h1> -->
        <?php
        if (isset($_SESSION['alert'])) {
            echo $_SESSION['alert']; // Display the alert message
            unset($_SESSION['alert']); // Remove message after displaying
        }
        ?>
        <form action="cetakDataJadwal.php" method="POST">
            <button type="submit" class="btn-primary float-end"><i class="fa fa-print"></i> Export Data</button>
        </form>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>NIPD</th>
                    <th>Kelas</th>
                    <th>Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>Photo Profile</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    include "../koneksi.php";
                    $sql = "SELECT 
                    mhs.id,
                    mhs.namaMhs,
                    mhs.NIPD,
                    mhs.tanggalLahir,
                    mhs.alamat,
                    mhs.photoProfile,
                    kelas.nama_kelas
                    FROM mhs
                    LEFT JOIN kelas ON mhs.kelas_id = kelas.id";
                            $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $i = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<th scope='row'>".$i++."</th>"; 
                            echo "<td>".$row['namaMhs']."</td>";
                            echo "<td>".$row['NIPD']."</td>";
                            echo "<td>".$row['nama_kelas']."</td>";
                            echo "<td>".$row['tanggalLahir']."</td>";
                            echo "<td>".$row['alamat']."</td>";
                            echo "<td><img src='uploads/mhs/".$row['photoProfile']."?v=".time()."' alt='Profile' width='100' height='100'></td>";



                            echo "<td>
                                    <a href='ubahDataMhs.php?id=".$row['id']."'>
                                        <button class='btn-primary'>Ubah</button></a> | 
                                    <a href='prosesHapus.php?id=".$row['id']."&tabel=mhs' onclick=\"return confirm('Yakin hapus Data Mahasiswa ini?')\">
                                        <button class='btn-danger '>Hapus</button></a>
                                </td>";
                            echo "</tr>";
                        }
                    }    
                ?>
            </tbody>
        </table>
        <a href="tambahDatamhs.php"><button type="button" class="form-control btn btn-success mb-3" name="submit">+ Tambah Data</button></a>
    </div>

<?php include "footer.php"; ?>