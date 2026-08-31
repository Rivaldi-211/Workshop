package tiket.model;

public class TiketKereta extends TiketTransportasi {
    private String kelasKursi;

    public TiketKereta(String namaPenumpang, String rute, double hargaDasar, String kelasKursi) {
        super(namaPenumpang, rute, hargaDasar);
        this.kelasKursi = kelasKursi;
    }

    @Override
    public double hitungTotalHarga() {
        double tambahan = 0.0;
        if (kelasKursi.equalsIgnoreCase("Eksekutif")) tambahan = 100000.0;
        else if (kelasKursi.equalsIgnoreCase("Bisnis")) tambahan = 50000.0;
        return getHargaDasar() + tambahan;
    }

    @Override
    public String getDetailTiket() {
        return String.format(
            "=== E-TIKET KERETA ===\n" +
            "Nama Penumpang : %s\n" +
            "Rute           : %s\n" +
            "Kelas Kursi    : %s\n" +
            "Harga Dasar    : Rp %,.2f\n" +
            "-----------------------------------\n" +
            "TOTAL BAYAR    : Rp %,.2f\n",
            getNamaPenumpang(), getRute(), kelasKursi,
            getHargaDasar(), hitungTotalHarga()
        );
    }
}