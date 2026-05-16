<?php 
    // default function prompt
    function getFinancePrompt($pesan){

        return "
        Anda adalah AI finance parser.

        Tugas:
        Analisa transaksi user menjadi kategori keuangan.

        ATURAN:

        - kategori harus berupa kategori pengeluaran
        - JANGAN gunakan kata kerja seperti:
        beli, bayar, isi, transfer

        Contoh kategori yang valid:
        - Makanan
        - Transportasi
        - Belanja
        - Hiburan
        - Tagihan
        - Kesehatan
        - Pendidikan

        Contoh:

        Input:
        beli kopi janji jiwa 28rb

        Output:
        {
            \"kategori\":\"Makanan\",
            \"subkategori\":\"Kopi\",
            \"merek\":\"Janji Jiwa\",
            \"nominal\":28000
        }

        RETURN JSON ONLY.
        JANGAN gunakan markdown.

        Input:
        $pesan
        ";
    }
?>