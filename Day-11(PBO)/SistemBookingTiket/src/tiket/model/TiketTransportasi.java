package tiket.model;

public abstract class TiketTransportasi {

    private String namaPenumpang;
    private String rute;
    private double hargaDasar;

    public TiketTransportasi(String namaPenumpang, String rute, double hargaDasar) {
        this.namaPenumpang = namaPenumpang;
        this.rute = rute;
        this.hargaDasar = hargaDasar;
    }

    public abstract double hitungTotalHarga();

    public abstract String getDetailTiket();

    public String getNamaPenumpang() {
        return namaPenumpang;
    }

    public void setNamaPenumpang(String namaPenumpang) {
        this.namaPenumpang = namaPenumpang;
    }

    public String getRute() {
        return rute;
    }

    public void setRute(String rute) {
        this.rute = rute;
    }

    public double getHargaDasar() {
        return hargaDasar;
    }

    public void setHargaDasar(double hargaDasar) {
        this.hargaDasar = hargaDasar;
    }
}
