#include <iostream>
using namespace std;
 
void swapNilai(int &a, int &b) {
    int temp = a;
    a = b;
    b = temp;
}
 
int partition(int arr[], int low, int high) {
    int pivot = arr[high];
    int i = low - 1;
 
    for (int j = low; j < high; j++) {
        if (arr[j] < pivot) {
            i++;
            swapNilai(arr[i], arr[j]);
        }
    }
    swapNilai(arr[i + 1], arr[high]);
    return i + 1;
}
 
void quickSort(int arr[], int low, int high) {
    if (low < high) {
        int pi = partition(arr, low, high);
        quickSort(arr, low, pi - 1);
        quickSort(arr, pi + 1, high);
    }
}
 
void cetakArray(int arr[], int n) {
    for (int i = 0; i < n; i++) cout << arr[i] << " ";
    cout << endl;
}
 
int main() {
    int B[] = {45, 12, 20, 5, 30, 18};
    int n = sizeof(B) / sizeof(B[0]);
 
    cout << "Implementasi Quick Sort oleh [Nama Anda]" << endl;
    cout << "Data sebelum diurutkan: ";
    cetakArray(B, n);
 
    quickSort(B, 0, n - 1);
 
    cout << "Data setelah diurutkan: ";
    cetakArray(B, n);
 
    return 0;
}