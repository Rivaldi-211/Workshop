package tiket.main;

import tiket.gui.FormPemesanan;

public class Main {
    public static void main(String[] args) {
        java.awt.EventQueue.invokeLater(() -> {
            new FormPemesanan().setVisible(true);
        });
    }
}