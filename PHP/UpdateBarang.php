<?php
  include "Function.php";

  //Cek kode barang apakah ada
  if (!isset($_GET['kode'])){
      header("Location: Main.php");
      exit;
  }

  $kode = $_GET['kode'];
  $data = getBarangByKode($kode);

  //Jika data tidak ada 
  if (!$data){
      echo "<script>alert('Barang tidak ditemukan!'); window.location.href='Main.php';</script>";
      exit;
  }

  //Proses update
  if (isset($_POST['btn-update'])){
      $isUpdated = updateBarang($_POST, $_FILES);

      if ($isUpdated){
          echo "<script>alert('Barang berhasil diperbarui!'); window.location.href='Main.php';</script>";
      }else{
          echo "<script>alert('Gagal memperbarui barang!'); window.location.href='UpdateBarang.php?kode=$kode';</script>";
      }
      exit;
  }
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8">
    <title>Update Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
          <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white text-center rounded-top-4">
              <h4 class="mb-0">Update Barang</h4>
            </div>
            <div class="card-body p-4">
              <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="kode" value="<?= $data['kode'] ?>">
                <!-- Proses input untuk mengupdate barang -->
                <div class="mb-3">
                  <label class="form-label fw-semibold">Nama Barang</label>
                  <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold">Harga</label>
                  <input type="number" name="harga" class="form-control" value="<?= $data['harga'] ?>" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold">Stok</label>
                  <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?>" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold">Foto</label>
                  <div class="mb-2">
                    <img src="/<?= $data['foto'] ?>" alt="Foto Barang" class="img-thumbnail" width="120">
                  </div>
                  <input type="file" name="foto" class="form-control">
                </div>

                <div class="d-flex justify-content-between">
                  <a href="index.php" class="btn btn-outline-secondary px-4">Batal</a>
                  <button type="submit" name="btn-update" class="btn btn-primary px-4">Update</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
