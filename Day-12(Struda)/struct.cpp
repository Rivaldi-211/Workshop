#include <iostream>
#include <string>
using namespace std;

struct Produk{
    string kode;
    string nama;
    int harga;
    int stok;   

};

int main () {
    Produk produk1[3];

    for (int i = 0; i < 3; i++) {
        cout << "Masukkan kode produk ke-" << i+1 << ": ";
        getline(cin, produk1[i].kode);
        cout << "Masukkan nama produk ke-" << i+1 << ": ";
        getline(cin, produk1[i].nama);
        cout << "Masukkan harga produk ke-" << i+1 << ": ";
        cin >> produk1[i].harga;
        cout << "Masukkan stok produk ke-" << i+1 << ": ";
        cin >> produk1[i].stok;
        cin.ignore();
        cout << endl;
    }
    for (int i = 0; i < 3; i++) {
        cout << "Produk ke-" << i+1 << endl;
        cout << "Kode: " << produk1[i].kode << endl;
        cout << "Nama: " << produk1[i].nama << endl;
        cout << "Harga: " << produk1[i].harga << endl;
        cout << "Stok: " << produk1[i].stok << endl;
    }

    

    

    return 0;
}