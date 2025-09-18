<?php
  include "Function.php";

  //Cek kode barang, apakah ada atau tidak
  if (!isset($_GET['kode'])) {
      header("Location: Main.php");
      exit;
  }

  $kode = $_GET['kode'];
  $data = getBarangByKode($kode);

  //Jika barang (yang dicari berdasarkan kode) tidak ada, maka munculkan pemberitahuan
  if (!$data){
      echo "<script>alert('Barang tidak ditemukan!'); window.location.href='Main.php';</script>";
      exit;
  }

  //Proses hapus
  if (isset($_POST['btn-delete'])){
      $isDeleted = deleteBarang($_POST['kode']);

      //Kondisi jika berhasil melakukan penghapusan
      if ($isDeleted){
        echo "<script>alert('Barang berhasil dihapus!'); window.location.href='Main.php';</script>";
      //Kondisi jika tidak berhasil melakukan penghapusan
      }else{
        echo "<script>alert('Gagal menghapus barang!'); window.location.href='Main.php';</script>";
      }
      exit;
  }
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8">
    <title>Hapus Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
          <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-danger text-white text-center rounded-top-4">
              <h4 class="mb-0">Hapus Barang</h4>
            </div>
            <!-- Konfirmasi penghapusan barang -->
            <div class="card-body p-4 text-center">
              <h5>Apakah kamu yakin ingin menghapus barang ini?</h5>
              <!-- Menampilkan info barang yang akan dihapus -->
              <div class="my-3">
                <img src="image/<?= $data['foto'] ?>" alt="Foto Barang" class="img-thumbnail" width="150">
              </div>
              <p><strong><?= $data['nama'] ?></strong><br>
              Harga: Rp <?= number_format($data['harga'], 0, ',', '.') ?><br>
              Stok: <?= $data['stok'] ?></p>

              <form method="POST">
                <input type="hidden" name="kode" value="<?= $data['kode'] ?>">
                <div class="d-flex justify-content-between">
                  <!-- Button batal dan button hapus -->
                  <a href="Main.php" class="btn btn-outline-secondary px-4">Batal</a>
                  <button type="submit" name="btn-delete" class="btn btn-danger px-4">Hapus</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
