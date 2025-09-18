<?php
    include "Function.php";

    //Proses tambah
    if (isset($_POST['btn-tambah'])) {
        $barangBaru = addBarang($_POST, $_FILES);

        if ($barangBaru) {
            echo "<script>alert('Barang berhasil ditambahkan!'); window.location.href='Main.php';</script>";
        } else {
            echo "<script>alert('Kode barang sudah ada, gunakan kode lain!'); window.location.href='TambahBarang.php';</script>";
        }
        exit;
    }
?>

<!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-header bg-success text-white text-center rounded-top-4">
                        <h4 class="mb-0">Tambah Barang</h4>
                        </div>
                        <div class="card-body p-4">
                            <form action="" method="POST" enctype="multipart/form-data">
                                <!-- Proses input data barang -->
                                <div class="mb-3">
                                <label class="form-label fw-semibold">Kode Barang</label>
                                <input type="text" name="kode" class="form-control" placeholder="Contoh: KLKSSH" required>
                                </div>

                                <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Barang</label>
                                <input type="text" name="nama" class="form-control" placeholder="Nama barang" required>
                                </div>

                                <div class="mb-3">
                                <label class="form-label fw-semibold">Harga</label>
                                <input type="number" name="harga" class="form-control" placeholder="Harga barang" required>
                                </div>

                                <div class="mb-3">
                                <label class="form-label fw-semibold">Stok</label>
                                <input type="number" name="stok" class="form-control" placeholder="Jumlah stok" required>
                                </div>

                                <div class="mb-3">
                                <label class="form-label fw-semibold">Foto</label>
                                <input type="file" name="foto" class="form-control">
                                </div>

                                <div class="d-flex justify-content-between">
                                <a href="Main.php" class="btn btn-outline-secondary px-4">Batal</a>
                                <button type="submit" name="btn-tambah" class="btn btn-success px-4">Tambah</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
