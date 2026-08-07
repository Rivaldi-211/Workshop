
public class Test {
    String merk = "avanza";
    int kecepatan = 0;
    
    static void tambahKecepatan(int n){
        Test t = new Test();
        t.kecepatan += n;
    }
    
    public static void main(String[] args) {
        tambahKecepatan(20);
        
    }
}
