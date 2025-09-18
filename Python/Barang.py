# Membuat class Barang dengan 4 atribut 
class Barang:
    def __init__(self, kode: str, nama: str, harga: int, stok: int):
        self._kode = str(kode)
        self._nama = str(nama)
        self._harga = int(harga)
        self._stok = int(stok)

    # Membuat getter dan setter setiap atribut
    def getKode(self) -> str:
        return self._kode
        
    def setKode(self, kode: str) -> None:
        self._kode = str(kode)

    def getNama(self) -> str:
        return self._nama
        
    def setNama(self, nama: str) -> None:
        self._nama = str(nama)

    def getHarga(self) -> int:
        return self._harga

    def setHarga(self, harga: int) -> None:
        self._harga = int(harga)

    def getStok(self) -> int:
        return self._stok
    
    def setStok(self, stok: int) -> None:
        self._stok = int(stok)