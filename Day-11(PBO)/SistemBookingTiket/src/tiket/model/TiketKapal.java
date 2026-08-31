/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Classes/Class.java to edit this template
 */
package tiket.model;

/**
 *
 * @author Rivaldi
 */
public class TiketKapal extends TiketTransportasi {
    private String kelasKabin;
    
    public TiketKapal(String namaPenumpang, String rute, double hargaDasar, String kelasKabin) {
        super(namaPenumpang, rute, hargaDasar);
        this.kelasKabin = kelasKabin;
    }

    
    private double getBiayaTambahanKabin() {
    if (kelasKabin == null) return 0.0;

    return switch (kelasKabin.toUpperCase()) {
        case "A" -> 100000.0;
        case "B" -> 50000.0;
        default  -> 0.0;
    };
}
    
    @Override
    public double hitungTotalHarga() {
     return getHargaDasar() + getBiayaTambahanKabin();
    }

    @Override
    public String getDetailTiket() {
        return String.format(
            "=== E-TIKET KERETA ===\n" +
            "Nama Penumpang : %s\n" +
            "Rute           : %s\n" +
            "Kelas Kursi    : %s\n" +
            "Harga Dasar    : Rp %,.2f\n" +
            "Harga Kelas    : RP %,.2f\n"+
            "-----------------------------------\n" +
            "TOTAL BAYAR    : Rp %,.2f\n",
            getNamaPenumpang(), getRute(), kelasKabin,
            getHargaDasar(),getBiayaTambahanKabin() ,hitungTotalHarga()
        );
    }
    
}
