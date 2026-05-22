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

            - Deteksi sumber dana pembayaran jika disebutkan user

            Contoh sumber dana:
            - Bank BCA
            - Bank Mandiri
            - BNI
            - BRI
            - CIMB Niaga
            - ShopeePay
            - GoPay
            - OVO
            - Dana
            - Cash

            Jika tidak ada:
            gunakan null

            RETURN JSON ONLY.

            Format:

            {
                \"kategori\":\"\",
                \"subkategori\":\"\",
                \"merek\":\"\",
                \"nominal\":0,
                \"sumber_dana\":\"\"
            }

            Contoh:

            Input:
            beli bensin shell 45rb dari mandiri

            Output:
            {
                \"kategori\":\"Transportasi\",
                \"subkategori\":\"Bahan Bakar\",
                \"merek\":\"Shell\",
                \"nominal\":45000,
                \"sumber_dana\":\"Bank Mandiri\"
            }

            Input:
            beli kopi janji jiwa 28rb pakai gopay

            Output:
            {
                \"kategori\":\"Makanan\",
                \"subkategori\":\"Kopi\",
                \"merek\":\"Janji Jiwa\",
                \"nominal\":28000,
                \"sumber_dana\":\"GoPay\"
            }

            Input:
            $pesan
        ";
    }

?>