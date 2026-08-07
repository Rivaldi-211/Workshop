/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */

/**
 *
 * @author Rivaldi
 */
public class RekeningBank {
    private double saldo;
    
    public void setoran (double jumlah){
        if(jumlah <= 0 ) return;
        saldo += jumlah;
    }

    public void setSaldo(double saldo) {
        this.saldo = saldo;
    }
    
    public double getSaldo(){
        return saldo;
    }
    
    public static void main(String[] args) {
        RekeningBank r = new RekeningBank();
        
        r.setoran(900000);
        r.setSaldo(21);
        System.out.println("saldo " + r.getSaldo());
    }
}
