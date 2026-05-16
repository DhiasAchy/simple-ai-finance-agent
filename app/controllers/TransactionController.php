<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/response.php";
require_once __DIR__ . "/../services/TransactionService.php";

class TransactionController {

    public function getTransactions(){

        $database = new Database();
        $conn = $database->connect();

        $service = new TransactionService($conn);

        $transactions = $service->getTransactions();

        $topCategory = $service->getTopCategory();

        jsonResponse([
            "transactions" => $transactions,
            "top_category" => $topCategory
        ]);
    }
}

?>