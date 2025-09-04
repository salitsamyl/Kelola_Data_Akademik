<?php 
    include "header.php"; 

    ?>

    <!-- Header dengan Logout -->
    <div class="header">
        <h4 class="m-0 text-center" style="flex:1;">Data Matakuliah</h4>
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
        <form action="cetakDataMatkul.php" method="POST">
            <button type="submit" class="btn-primary float-end"><i class="fa fa-print"></i> Export Data</button>
        </form>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Matakuliah</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    include "../koneksi.php";
                    $sql = "SELECT id, matakuliah, deskripsi FROM matakuliah";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $i = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<th scope='row'>".$i++."</th>"; 
                            echo "<td>".$row['matakuliah']."</td>";
                            echo "<td >".$row['deskripsi']."</td>";
                            echo "<td>
                                    <a href='ubahDatamatkul.php?id=".$row['id']."'>
                                        <button class='btn btn-primary btn-sm'>Ubah</button></a> | 
                                    <a href='prosesHapus.php?id=".$row['id']."&tabel=matakuliah' onclick=\"return confirm('Yakin hapus Matakuliah ini?')\">
                                        <button class='btn btn-danger btn-sm' >Hapus</button></a>
                                </td>";
                            echo "</tr>";
                        }
                    }    
                ?>
            </tbody>
        </table>
        <a href="tambahDatamatkul.php"><button type="button" class="form-control btn btn-success mb-3" name="submit">+ Tambah Data</button></a>
    </div>

<?php include "footer.php"; ?>