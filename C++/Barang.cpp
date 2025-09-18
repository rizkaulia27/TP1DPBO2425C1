//Membuat class Barang dengan 4 atribut 

#include <iostream>
#include <string>

using namespace std;

class Barang{
    private:
        string kode;
        string nama;
        int harga;
        int stok;
    
    public:
        Barang(string kode, string nama, int harga, int stok){
            this->kode = kode;
            this->nama = nama;
            this->harga = harga;
            this->stok = stok;
        }

        //Membuat getter dan setter setiap atribut
        string getKode(){
            return kode;
        }

        void setKode(string kode){
            this->kode = kode;
        }

        string getNama(){
            return nama;
        }

        void setNama(string nama){
            this->nama = nama;
        }

        int getHarga(){
            return harga;
        }

        void setHarga(int harga){
            this->harga = harga;
        }

        int getStok(){
            return stok;
        }

        void setStok(int stok){
            this->stok = stok;
        }

        ~Barang() {}
};