        package tiket.model;

public class TiketBus extends TiketTransportasi {
    private static final double RETRIBUSI = 10000.0;

    public TiketBus(String namaPenumpang, String rute, double hargaDasar) {
        super(namaPenumpang, rute, hargaDasar);
    }

    @Override
    public double hitungTotalHarga() {
        return getHargaDasar() + RETRIBUSI;
    }

    @Override
    public String getDetailTiket() {
        return String.format(
            "=== E-TIKET BUS ===\n" +
            "Nama Penumpang : %s\n" +
            "Rute           : %s\n" +
            "Harga Dasar    : Rp %,.2f\n" +
            "Retribusi      : Rp %,.2f\n" +
            "-----------------------------------\n" +
            "TOTAL BAYAR    : Rp %,.2f\n",
            getNamaPenumpang(), getRute(), getHargaDasar(),
            RETRIBUSI, hitungTotalHarga()
        );
    }
}