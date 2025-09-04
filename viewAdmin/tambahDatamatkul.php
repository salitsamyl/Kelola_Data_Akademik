<!doctype html>
<?php 
    include "header.php";

    if (isset($_POST['submit'])) {
      $matkul         = $_POST['matkul'];
      $deskripsi      = $_POST['deskripsi'];

      $sql = "INSERT INTO matakuliah (matakuliah,deskripsi) VALUES('$matkul','$deskripsi')";

      if ($conn->query($sql) === TRUE) {
          $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                  Data berhasil di Tambah!
                                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
          $conn->close();
          header("Location: tampilDatamatkul.php");
          exit();
      } else {
          $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                  Error: ".$sql." - " . $conn->error . "
                                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
          $conn->close();
          header("Location: tampilDatamatkul.php");
          exit();
      }
    }
?>
    <?php include "header.php"; ?>

      <!-- Header dengan Logout -->
      <div class="header">
        <h4  class="m-0 text-center" style="flex:1;">Tambah Data Matakuliah</h4>
      </div>

        <div class="content" style="margin-top: 70px;">
            <form action="" method="POST" class="border p-4 rounded shadow">
              <div class="mb-3">
                <label for="" class="form-label">Matakuliah</label>
                <input type="text" for="" name="matkul" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="" col="3" class="form-control" required></textarea>
              </div>

              <div class="row">
                <div class="col-8"></div> <!-- Div kosong di sebelah kiri -->
                <div class="col-4 text-end"> <!-- Div berisi tombol di sebelah kanan -->
                    <button type="submit" class="btn btn-primary mb-3" name="submit">Tambah Data</button>
                    <button type="button" class="btn btn-secondary mb-3" onclick="window.history.back()">Kembali</button>
                </div>
              </div>
            </form>
        </div>

    <?php include "footer.php"; ?>
