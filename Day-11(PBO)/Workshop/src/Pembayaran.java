/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */

/**
 *
 * @author Rivaldi
 */
public abstract class Pembayaran {
    abstract void bayar(double jumlah);
    
    public void cetakStruk(double jumlah){
        System.out.println("total: Rp" +jumlah);
    }
}
