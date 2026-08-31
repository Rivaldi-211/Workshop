package tiket.model;

public class TiketPesawat extends TiketTransportasi {
    private int beratBagasiKg;
    private static final double BIAYA_PER_KG = 25000.0;
    private static final double AIRPORT_TAX = 50000.0;

    public TiketPesawat(String namaPenumpang, String rute, double hargaDasar, int beratBagasiKg) {
        super(namaPenumpang, rute, hargaDasar);
        this.beratBagasiKg = beratBagasiKg;
    }

    @Override
    public double hitungTotalHarga() {
        return getHargaDasar() + AIRPORT_TAX + (beratBagasiKg * BIAYA_PER_KG);
    }

    @Override
    public String getDetailTiket() {
        return String.format(
            "=== E-TIKET PESAWAT ===\n" +
            "Nama Penumpang : %s\n" +
            "Rute           : %s\n" +
            "Harga Dasar    : Rp %,.2f\n" +
            "Airport Tax    : Rp %,.2f\n" +
            "Bagasi         : %d Kg (Rp %,.2f)\n" +
            "-----------------------------------\n" +
            "TOTAL BAYAR    : Rp %,.2f\n",
            getNamaPenumpang(), getRute(), getHargaDasar(),
            AIRPORT_TAX, beratBagasiKg, (beratBagasiKg * BIAYA_PER_KG),
            hitungTotalHarga()
        );
    }
}