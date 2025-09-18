#include <iostream>
#include <string>
#include <vector>
#include "Barang.cpp"

using namespace std;

vector<Barang> daftarBarang;

//Mengecek apakah kode sudah ada
int cekKode(const string &kode) {
    for (int i = 0; i < daftarBarang.size(); i++) {
        if (daftarBarang[i].getKode() == kode) {
            return 1; 
        }
    }
    return 0; 
}

//Fungsi untuk menambahkan barang
void tambahData(){
    string kode;
    string nama;
    int harga;
    int stok;

    //Saat memasukkan kode, akan dicek supaya tidak ada duplikasi
    cout << "Masukkan Kode : ";
    getline(cin, kode);
    if (cekKode(kode) == 1) {
        cout << "Kode sudah ada, tidak boleh duplikat!\n";
        return;
    }

    //Masukkan nama, harga dan stok
    cout << "Masukkan Nama : ";
    getline(cin, nama);

    cout << "Masukkan Harga : ";
    cin >> harga;

    cout << "Masukkan Stok : ";
    cin >> stok;
    cin.ignore();

    daftarBarang.push_back(Barang(kode, nama, harga, stok));
    cout << "Data berhasil ditambahkan!\n";
}

//Fungsi untuk menampilkan data
void tampilkanData(){
    cout << "\n=== DAFTAR BARANG ===\n";
    //Kondisi jika array kosong
    if (daftarBarang.empty()){
        cout << "Belum ada data\n";
    //Kondisi jika array ada isinya, akan menampilkan atribut untuk setiap objek
    }else{
        int i = 0;
        while (i < daftarBarang.size()) {
            Barang &item = daftarBarang[i];
            cout << "Kode  : " << item.getKode() << endl;
            cout << "Nama  : " << item.getNama() << endl;
            cout << "Harga : " << item.getHarga() << endl;
            cout << "Stok  : " << item.getStok() << endl;
            cout << "----------------------\n";
            i++;
        }
    }
}

//Fungsi untuk mengupdate data
void updateData() {
    string kode;
    cout << "Masukkan kode barang yang ingin diupdate : ";
    getline(cin, kode);

    int ditemukan = 0;
    int i = 0;

    //Looping untuk mencari barang berdasarkan kode
    while (i < daftarBarang.size() && ditemukan == 0) {
        Barang &item = daftarBarang[i];

        //Kondisi jika barang ada
        if (item.getKode() == kode) {
            string namaBaru;
            int hargaBaru, stokBaru;

            //Input nama baru, harga baru dan stok baru
            cout << "Masukkan nama baru : ";
            getline(cin, namaBaru);
            cout << "Masukkan harga baru : ";
            cin >> hargaBaru;
            cout << "Masukkan stok baru : ";
            cin >> stokBaru;
            cin.ignore();

            //Set atribut menjadi yang baru
            item.setNama(namaBaru);
            item.setHarga(hargaBaru);
            item.setStok(stokBaru);

            cout << "Data berhasil diupdate!\n";
            ditemukan = 1;
        }
        i++;
    }

    //Kondisi jika datanya tidak ditemukan
    if (ditemukan == 0){
        cout << "Data tidak ditemukan!\n";
    }
}

//Fungsi untuk menghapus data
void hapusData(){
    string kode;
    //Input kode barang yang akan dihapus
    cout << "Masukkan kode barang yang ingin dihapus : ";
    getline(cin, kode);

    int dihapus = 0;
    int i = 0;

    //Looping untuk mencari barang berdasarkan kode
    while (i < daftarBarang.size() && dihapus == 0){
        //Kondisi jika barang ketemu, akan dihapus
        if (daftarBarang[i].getKode() == kode) {
            daftarBarang.erase(daftarBarang.begin() + i);
            cout << "Data berhasil dihapus\n";
            dihapus = 1;
        }
        i++;
    }

    //Jika data tidak ditemukan 
    if (dihapus == 0){
        cout << "Data tidak ditemukan\n";
    }
}

//Fungsi untuk  mencari data
void cariData() {
    string kode;
    cout << "Masukkan kode barang yang dicari : ";
    getline(cin, kode);

    int ditemukan = 0;
    int i = 0;

    //Looping untuk mencari barang berdasarkan kodenya
    while (i < daftarBarang.size() && ditemukan == 0){
        Barang &item = daftarBarang[i];
        //Kondisi jika barang ditemukan
        if (item.getKode() == kode) {
            cout << "Data ditemukan!\n";
            cout << "Kode  : " << item.getKode() << endl;
            cout << "Nama  : " << item.getNama() << endl;
            cout << "Harga : " << item.getHarga() << endl;
            cout << "Stok  : " << item.getStok() << endl;
            ditemukan = 1;
        }
        i++;
    }

    //Kondisi jika barang tidak ditemukan
    if (ditemukan == 0){
        cout << "Data tidak ditemukan\n";
    }
}

int main() {
    int pilihan;

    //Pilihan untuk user (tindakan yang ingin dilakukan)
    do{
        cout << "\n=== MENU TOKO ===\n";
        cout << "1. Tambah Data\n";
        cout << "2. Tampilkan Data\n";
        cout << "3. Update Data\n";
        cout << "4. Hapus Data\n";
        cout << "5. Cari Data\n";
        cout << "0. Keluar\n";
        cout << "Pilih : ";
        cin >> pilihan;
        cin.ignore();

        //Switch case untuk eksekusi tindakannya
        switch (pilihan) {
            case 1: 
                tambahData(); 
                break;
            case 2: 
                tampilkanData(); 
                break;
            case 3: 
                updateData(); 
                break;
            case 4: 
                hapusData(); 
                break;
            case 5: 
                cariData(); 
                break;
            case 0: 
                cout << "Babay! :3\n"; 
                break;
            default: 
                cout << "Pilihan tidak valid :(\n"; 
                break;
        }
    //Akan jalan terus (looping) selama user tidak input / memilih angka 0 yang berarti keluar dari program
    }while (pilihan != 0);

    return 0;
}