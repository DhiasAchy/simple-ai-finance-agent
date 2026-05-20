<?php 
    require_once __DIR__ . '/../vendor/autoload.php';
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Finance Agent</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <style>
        .box-result-ai { background: #bcf601; }
        .text-neon { color: #cef62e; }
        body, input, button {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">
                <h2 class="mb-4">AI Finance Agent</h2>

                <div class="mb-3 mt-2 mt-lg-5 d-flex justify-content-between align-items-center gap-3">
                    <input type="text" id="inputUser" class="form-control form-control-lg rounded-5 shadow-sm"
                    placeholder="Contoh: beli kopi janji jiwa 28rb">

                    <button id="btnKirim" class="btn btn-dark btn-sm rounded-circle">
                        <img src="assets/img/icon-send.png" class="" alt="">
                    </button>
                </div>

                <hr>
                <div id="hasilAI"></div>
                <hr class="my-4">
                <div class="row">
                    <!-- INSIGHT -->
                    <div class="col-md-4 mb-4">

                        <div class="card border-0 rounded-4 h-100">
                            <div class="card-body">
                                <h5 class="mb-3">
                                    Insight Pengeluaran
                                    <span class="badge bg-danger rounded-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-graph-up-arrow" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M0 0h1v15h15v1H0zm10 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V4.9l-3.613 4.417a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61L13.445 4H10.5a.5.5 0 0 1-.5-.5"/>
                                        </svg>
                                    </span>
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
                        <div class="card border-0 rounded-4">
                            <div class="card-body">
                                <h5 class="mb-4">
                                    Histori Transaksi
                                    <span class="badge bg-dark rounded-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-bar-graph" viewBox="0 0 16 16">
                                        <path d="M10 13.5a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-6a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5zm-2.5.5a.5.5 0 0 1-.5-.5v-4a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-.5.5zm-3 0a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5z"/>
                                        <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
                                        </svg>
                                    </span>
                                </h5>
                                <!-- <div id="transactionList"></div> -->
                                <div id="historiTransaksi"></div>

                                <!-- PAGINATION -->
                                <div id="pagination" class="mt-4"></div>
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