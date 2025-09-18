from Barang import Barang  

daftar_barang = []

#Fungsi untuk cek kode supaya tidak ada duplikasi
def cek_kode(kode):
    for item in daftar_barang:
        #Jika kode sudah ada, maka return 1
        if item.getKode().lower() == kode.lower():
            return 1 
    #Jika belum maka return 0
    return 0  

#Fungsi untuk menambahkan data
def tambah_data():
    kode = input("Masukkan Kode : ")
    if cek_kode(kode) == 1:
        print("Kode sudah ada, tidak boleh duplikat!")
        return
    
    nama = input("Masukkan Nama : ")
    harga = int(input("Masukkan Harga : "))
    stok = int(input("Masukkan Stok : "))
    b = Barang(kode, nama, harga, stok)
    daftar_barang.append(b)
    print("Data berhasil ditambahkan!")


def tampilkan_data():
    print("\n=== DAFTAR BARANG ===")
    if not daftar_barang:
        print("Belum ada data")
    else:
        i = 0
        while i < len(daftar_barang):
            item = daftar_barang[i]
            print("Kode  :", item.getKode())
            print("Nama  :", item.getNama())
            print("Harga :", item.getHarga())
            print("Stok  :", item.getStok())
            print("----------------------")
            i += 1


def update_data():
    kode = input("Masukkan kode barang yang ingin diupdate : ")
    ditemukan = False
    i = 0

    while i < len(daftar_barang) and not ditemukan:
        item = daftar_barang[i]
        if item.getKode().lower() == kode.lower():
            nama_baru = input("Masukkan nama baru : ")
            harga_baru = int(input("Masukkan harga baru : "))
            stok_baru = int(input("Masukkan stok baru : "))

            item.setNama(nama_baru)
            item.setHarga(harga_baru)
            item.setStok(stok_baru)
            ditemukan = True
            print("Data berhasil diupdate!")
        i += 1

    if not ditemukan:
        print("Data tidak ditemukan!")


def hapus_data():
    kode = input("Masukkan kode barang yang ingin dihapus : ")
    i = 0
    dihapus = False

    while i < len(daftar_barang) and not dihapus:
        item = daftar_barang[i]
        if item.getKode().lower() == kode.lower():
            daftar_barang.pop(i)
            dihapus = True
        else:
            i += 1

    if dihapus:
        print("Data berhasil dihapus")
    else:
        print("Data tidak ditemukan")


def cari_data():
    kode = input("Masukkan kode barang yang dicari : ")
    ditemukan = False
    i = 0

    while i < len(daftar_barang) and not ditemukan:
        item = daftar_barang[i]
        if item.getKode().lower() == kode.lower():
            print("Data ditemukan!")
            print("Kode  :", item.getKode())
            print("Nama  :", item.getNama())
            print("Harga :", item.getHarga())
            print("Stok  :", item.getStok())
            ditemukan = True
        i += 1

    if not ditemukan:
        print("Data tidak ditemukan")


def main():
    pilihan = ""
    while pilihan != "0":
        print("\n=== MENU TOKO ===")
        print("1. Tambah Data")
        print("2. Tampilkan Data")
        print("3. Update Data")
        print("4. Hapus Data")
        print("5. Cari Data")
        print("0. Keluar")
        pilihan = input("Pilih : ")

        if pilihan == "1":
            tambah_data()
        elif pilihan == "2":
            tampilkan_data()
        elif pilihan == "3":
            update_data()
        elif pilihan == "4":
            hapus_data()
        elif pilihan == "5":
            cari_data()
        elif pilihan == "0":
            print("Babay! :3")
        else:
            print("Pilihan tidak valid :(")


if __name__ == "__main__":
    main()
