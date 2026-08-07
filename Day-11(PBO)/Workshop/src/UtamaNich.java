/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */

/**
 *
 * @author Rivaldi
 */
public class UtamaNich {
    public static void main(String[] args) {
        Mobil m = new Mobil();
        m.merk = "toyota";
        m.nyalakanMesin();
        m.bukaBagasi();
        m.jumlahRoda();
        
        Motor mt = new Motor();
        mt.merk = "honda";
        mt.nyalakanMesin();
        mt.jumlahRoda(2);
        
        
        
        Pembayaran p = new Qris();
        p.bayar(50000);
        p.cetakStruk(50000);
    }
}
