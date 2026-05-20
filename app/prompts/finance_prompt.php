<?php

    function getFinancePrompt($pesan, $categories = []){
        $categoryList = implode("\n- ", $categories);
        return "

            Anda adalah AI finance parser.

            Tugas:
            Analisa transaksi user menjadi kategori keuangan.

            ATURAN:

            - kategori HARUS dari daftar berikut:

            - $categoryList

            - JANGAN gunakan kata kerja seperti:
            beli, bayar, isi, transfer

            RETURN JSON ONLY.

            Format:

            {
                \"kategori\":\"\",
                \"subkategori\":\"\",
                \"merek\":\"\",
                \"nominal\":0
            }

            Input:
            $pesan

        ";
    }

?>