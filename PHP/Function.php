<?php
    include_once "Barang.php";
    session_start();

    //Inisialisasi daftar barang (hanya sekali per session)
    if (!isset($_SESSION['barang_list'])){
        $_SESSION['barang_list'] = [
            [
                "kode" => "TSH32",
                "nama" => "Televisi Sharp 32 Inch",
                "harga" => 1700000,
                "stok" => 5,
                "foto" => "TSH32.jpeg"
            ],
            [
                "kode" => "TSH42",
                "nama" => "Televisi Sharp 42 Inch",
                "harga" => 2800000,
                "stok" => 10,
                "foto" => "TSH42.jpeg"
            ],
            [
                "kode" => "LLNTP",
                "nama" => "Laptop Lenovo Thinkpad",
                "harga" => 3200000,
                "stok" => 7,
                "foto" => "LLNTP.jpeg"
            ],
            [
                "kode" => "LLNLOQ",
                "nama" => "Laptop Lenovo LOQ",
                "harga" => 10900000,
                "stok" => 2,
                "foto" => "LLNLOQ.jpeg"
            ],
            [
                "kode" => "LAPNG",
                "nama" => "Laptop Axio Pongo",
                "harga" => 9000000,
                "stok" => 8,
                "foto" => "LAPNG.jpeg"
            ]
        ];
    }

    //Fungsi untuk mengambil / baca semua barang
    function readBarang(){
        return $_SESSION['barang_list'];
    }

    //Fungsi untuk mencari barang berdasarkan kode
    function getBarangByKode($kode){
        //For loop untuk membaca barang 
        foreach ($_SESSION['barang_list'] as $b){
            if ($b['kode'] == $kode) {
                return $b;
            }
        }
        return null;
    }

    //Fungsi untuk menambahkan barang baru
    function addBarang($data, $files){
        //Cek duplikat kode
        foreach ($_SESSION['barang_list'] as $b){
            //Kondisi apabila kode sudah ada dalam array
            if ($b['kode'] == $data['kode']){
                return false; 
            }
        }

        //Proses upload foto
        $fotoBaru = null;
        if (isset($files['foto']) && $files['foto']['error'] == 0) {
            $fotoBaru = time() . "_" . basename($files['foto']['name']);
            $lokasiTmp = $files['foto']['tmp_name'];
            $tujuan = "image/" . $fotoBaru;

            if (!move_uploaded_file($lokasiTmp, $tujuan)) {
                $fotoBaru = "default.png"; //Kalau gagal upload
            }
        } else {
            $fotoBaru = "default.png"; //Kalau ga ada foto
        }

        //Bikin array barang baru
        $barangBaru = [
            "kode" => htmlspecialchars($data['kode']),
            "nama" => htmlspecialchars($data['nama']),
            "harga" => $data['harga'],
            "stok" => $data['stok'],
            "foto" => $fotoBaru
        ];

        //Simpan ke session
        $_SESSION['barang_list'][] = $barangBaru;

        return true;
    }

    //Fungsi untuk mengupdate barang
    function updateBarang($data, $files){
        foreach ($_SESSION['barang_list'] as &$b){
            if ($b['kode'] == $data['kode']) {
                $b['nama'] = $data['nama'];
                $b['harga'] = $data['harga'];
                $b['stok'] = $data['stok'];

                if (isset($files['foto']) && $files['foto']['error'] == 0){
                    $fotoBaru = time() . "_" . $files['foto']['name'];
                    move_uploaded_file($files['foto']['tmp_name'], "image/" . $fotoBaru);
                    $b['foto'] = $fotoBaru;
                }
                return true;
            }
        }
        return false;
    }

    //Fungsi untuk menghapus barang
    function deleteBarang($kode) {
        foreach ($_SESSION['barang_list'] as $i => $b){
            if ($b['kode'] == $kode) {
                unset($_SESSION['barang_list'][$i]);
                $_SESSION['barang_list'] = array_values($_SESSION['barang_list']); //Reindex
                return true;
            }
        }
        return false;
    }

    //Fungsi untuk search barang berdasarkan kode
    function searchBarang($keyword){
        $hasil = [];
        foreach ($_SESSION['barang_list'] as $b){
            //Cek apakah kode barang mengandung keyword (case-insensitive)
            if (stripos($b['kode'], $keyword) !== false){
                $hasil[] = $b;
            }
        }
        return $hasil;
    }
?>