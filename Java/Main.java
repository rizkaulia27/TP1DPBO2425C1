import java.util.ArrayList;
import java.util.Scanner;

public class Main{
    static ArrayList<Barang> daftarBarang = new ArrayList<>();
    static Scanner scan = new Scanner(System.in);

    public static void main(String[] args){
        int pilihan;

        //Pilihan untuk user (tindakan yang ingin dilakukan)
        do{
            System.out.println("\n=== MENU TOKO ===");
            System.out.println("1. Tambah Data");
            System.out.println("2. Tampilkan Data");
            System.out.println("3. Update Data");
            System.out.println("4. Hapus Data");
            System.out.println("5. Cari Data");
            System.out.println("0. Keluar");
            System.out.print("Pilih : ");
            pilihan = scan.nextInt();
            scan.nextLine();

            //Switch case untuk eksekusi tindakannya
            switch (pilihan){
                case 1 : 
                    tambahData();
                    break;
                case 2 : 
                    tampilkanData();
                    break;
                case 3 : 
                    updateData();
                    break;
                case 4 : 
                    hapusData();
                    break;
                case 5 : 
                    cariData();
                    break;
                case 0 : 
                    System.out.println("Babay! :3");
                    break;
                default : 
                    System.out.println("Pilihan tidak valid :(");
                    break;
            }
        //Akan jalan terus (looping) selama user tidak input / memilih angka 0 yang berarti keluar dari program
        }while (pilihan != 0);
    }

    //Mengecek apakah kode sudah ada
    static int cekKode(String kode) {
        for (Barang item : daftarBarang) {
            if (item.getKode().equalsIgnoreCase(kode)) {
                return 1; 
            }
        }
        return 0; 
    }

    //Fungsi untuk menambahkan barang
    static void tambahData() {
        System.out.print("Masukkan Kode : ");
        String kode = scan.nextLine();
        //Saat memasukkan kode, akan dicek supaya tidak ada duplikasi
        if (cekKode(kode) == 1){
            System.out.println("Kode sudah ada, tidak boleh duplikat!");
            return;
        }

        //Masukkan nama, harga dan stok
        System.out.print("Masukkan Nama : ");
        String nama = scan.nextLine();

        System.out.print("Masukkan Harga : ");
        int harga = scan.nextInt();
        
        System.out.print("Masukkan Stok : ");
        int stok = scan.nextInt();
        scan.nextLine();

        daftarBarang.add(new Barang(kode, nama, harga, stok));
        System.out.println("Data berhasil ditambahkan!");
    }

    //Fungsi untuk menampilkan data
    static void tampilkanData() {
        System.out.println("\n=== DAFTAR BARANG ===");
        //Kondisi jika array kosong
        if (daftarBarang.isEmpty()) {
            System.out.println("Belum ada data");
        //Kondisi jika array ada isinya, akan menampilkan atribut untuk setiap objek
        }else{
            for (Barang item : daftarBarang){
                System.out.println("Kode  : " + item.getKode());
                System.out.println("Nama  : " + item.getNama());
                System.out.println("Harga : " + item.getHarga());
                System.out.println("Stok : " + item.getStok());
                System.out.println("----------------------");
            }
        }
    }

    //Fungsi untuk mengupdate data
    static void updateData() {
        System.out.print("Masukkan kode barang yang ingin diupdate : ");
        String kode = scan.nextLine();

        int ditemukan = 0;
        int i = 0;

        //Looping untuk mencari barang berdasarkan kode
        while (i < daftarBarang.size() && ditemukan == 0) {
            Barang item = daftarBarang.get(i);

            //Kondisi jika barang ada
            if (item.getKode().equalsIgnoreCase(kode)){
                //Input nama baru, harga baru dan stok baru
                System.out.print("Masukkan nama baru : ");
                String namaBaru = scan.nextLine();
                System.out.print("Masukkan harga baru : ");
                int hargaBaru = scan.nextInt();
                System.out.print("Masukkan stok baru : ");
                int stokBaru = scan.nextInt();

                //Set atribut menjadi yang baru
                item.setNama(namaBaru);
                item.setHarga(hargaBaru);
                item.setStok(stokBaru);
                ditemukan = 1; 
            }

            i++;
        }

        if (ditemukan == 0){
            System.out.println("Data tidak ditemukan!");
        }
    }

    //Fungsi untuk menghapus data
    static void hapusData() {
        //Input kode barang yang akan dihapus
        System.out.print("Masukkan kode barang yang ingin dihapus : ");
        String kode = scan.nextLine();

        boolean dihapus = daftarBarang.removeIf(item -> item.getKode().equalsIgnoreCase(kode));
        //Jika barang berhasil dihapus    
        if (dihapus){
            System.out.println("Data berhasil dihapus");
        //Jika barang gagal dihapus (barangnya tidak ditemukan)
        }else{
            System.out.println("Data tidak ditemukan");
        }
    }

    //Fungsi untuk  mencari data
    static void cariData() {
        System.out.print("Masukkan kode barang yang dicari : ");
        String kode = scan.nextLine();
        
        int ditemukan = 0;
        int i = 0;

        //Looping untuk mencari barang berdasarkan kodenya
        while (i < daftarBarang.size() && ditemukan == 0) {
            Barang item = daftarBarang.get(i);
            //Kondisi jika barang ditemukan
            if (item.getKode().equalsIgnoreCase(kode)) {
                System.out.println("Data ditemukan!");
                System.out.println("Kode  : " + item.getKode());
                System.out.println("Nama  : " + item.getNama());
                System.out.println("Harga : " + item.getHarga());
                System.out.println("Stok : " + item.getStok());
                ditemukan = 1;
            }
            i++;
        }

        //Kondisi jika barang tidak ditemukan
        if (ditemukan == 0) {
            System.out.println("Data tidak ditemukan");
        }
    }
}
