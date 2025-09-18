<?php
  include "Function.php";
  $barang = readBarang();

  $search = isset($_GET['search']) ? $_GET['search'] : "";

  if (!empty($search)){
      $barang = searchBarang($search);
  }else{
      $barang = readBarang();
  }
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Elektronik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
  </head>
  <body>
    <div class="container mt-4">
    <!-- Judul -->
    <div class="text-center mb-3">
      <h2>Manajemen Barang</h2>
    </div>

    <!-- Tombol tambah dan search -->
    <div class="d-flex justify-content-between align-items-center mb-3 w-100 lexend">
      <!-- Form search -->
      <form method="GET" class="d-flex" role="search">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari kode barang..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Cari</button>
      </form>
      <!-- Tombol tambah -->
      <a href="TambahBarang.php" class="btn btn-tosca">+ Tambah Barang</a>
    </div>


    <!-- Tabel -->
    <div class="table-responsive lexend">
      <table class="table table-bordered align-middle text-center">
        <thead>
          <!-- Baris judul / header -->
          <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Foto</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <!-- Kondisi jika ada barang -->
          <?php if (!empty($barang)): ?>
            <!-- For loop untuk data setiap row -->
            <?php foreach ($barang as $b): ?>
            <tr>
              <!-- Kolom kode, nama, harga, stok beserta foto -->
              <td><?= $b['kode'] ?></td>
              <td><?= $b['nama'] ?></td>
              <td><?= number_format($b['harga'], 0, ',', '.') ?></td>
              <td><?= $b['stok'] ?></td>
              <td>
                <img src="image/<?= $b['foto'] ?>" width="80" height="80" style="object-fit:cover;">
              </td>
              <!-- Kolom form aksi yaitu ada update dan delete yang akan diarahkan ke formnya masing-masing -->
              <td>
                <a href="UpdateBarang.php?kode=<?= $b['kode'] ?>" class="btn btn-purple btn-sm">Update</a>
                <a href="DeleteBarang.php?kode=<?= $b['kode'] ?>" class="btn btn-pinkeu btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
              </td>
            </tr>
            <?php endforeach; ?>
          <!-- Kondisi jika tidak ada barang -->
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center">Tidak ada barang ditemukan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </body>
</html>
