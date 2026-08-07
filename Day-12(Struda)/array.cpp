#include <iostream>
using namespace std;

int main() {
    int arr[10];

    for (int i = 0; i < 11; i++) {
    cout << "Enter value for arr[" << i << "]: ";
        cin >> arr[i];
    }

    for (int i = 0; i < 11; i++) {
        cout << "arr[" << i+1 << "] = " << arr[i] << endl;
    }
    return 0;
}