<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Finance Agent</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4">
                <h2 class="mb-4">AI Finance Agent</h2>

                <div class="mb-3">
                    <input type="text" id="inputUser" class="form-control form-control-lg"
                    placeholder="Contoh: beli kopi janji jiwa 28rb">
                </div>

                <button id="btnKirim" class="btn btn-dark btn-lg">
                    Simpan Transaksi
                </button>

                <hr>
                <div id="hasilAI"></div>
                <hr class="my-4">
                <div class="row">
                    <!-- INSIGHT -->
                    <div class="col-md-4 mb-4">

                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body">

                                <h5 class="mb-3">
                                    Insight Pengeluaran
                                </h5>

                                <div id="topCategoryInsight">

                                    <div class="text-muted">
                                        Belum ada data.
                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>
                    <!-- HISTORY -->
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body">
                                <h5 class="mb-4">
                                    Histori Transaksi
                                </h5>
                                <div id="transactionList"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="assets/js/app.js"></script>
</body>
</html>