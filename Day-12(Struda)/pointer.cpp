#include <iostream>
using namespace std;
int main()
{
    int a = 10;
    int b = 20;
    int *ptr = &a; // ptr menunjuk ke a
    cout << "=== KONDISI AWAL ===" << endl;
    cout << "a = " << a << endl;
    cout << "b = " << b << endl;
    cout << "*ptr = " << *ptr << " (menunjuk ke a)" << endl;
    // =============================================
    // KASUS 1: Mengubah POINTER-nya (ptr = &b)
    // Nilai a dan b TIDAK berubah
    // =============================================

    ptr = &b; // ptr pindah menunjuk ke b
    cout << "\n=== KASUS 1: ptr = &b ===" << endl;
    cout << "a = " << a << " (tetap 10, tidak terpengaruh)" << endl;
    cout << "b = " << b << " (tetap 20, tidak terpengaruh)" << endl;
    cout << "*ptr = " << *ptr << " (sekarang menunjuk ke b)" << endl;
    // =============================================
    // KASUS 2: Mengubah NILAI lewat pointer (*ptr = 99)
    // Nilai b IKUT berubah
    // =============================================
    *ptr = 99; // mengubah nilai di alamat yang ditunjuk (yaitu b)
    cout << "\n=== KASUS 2: *ptr = 99 ===" << endl;
    cout << "a = " << a << " (tetap 10, tidak terpengaruh)" << endl;
    cout << "b = " << b << " (BERUBAH jadi 99!)" << endl;
    cout << "*ptr = " << *ptr << " (sama dengan b)" << endl;
    // =============================================
    // KASUS 3: Arahkan kembali ke a, ubah lewat pointer
    // Nilai a IKUT berubah
    // =============================================
    ptr = &a;  // ptr kembali menunjuk ke a
    *ptr = 55; // mengubah nilai di alamat yang ditunjuk (yaitu a)
    cout << "\n=== KASUS 3: ptr = &a, lalu *ptr = 55 ===" << endl;
    cout << "a = " << a << " (BERUBAH jadi 55!)" << endl;
    cout << "b = " << b << " (tetap 99, tidak terpengaruh)" << endl;
    cout << "*ptr = " << *ptr << " (sama dengan a)" << endl;
    return 0;
}