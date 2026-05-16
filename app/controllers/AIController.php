<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/response.php";
require_once __DIR__ . "/../services/AIServices.php";
require_once __DIR__ . "/../services/TransactionService.php";

class AIController {

    public function handle(){

        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $pesan = $_POST['pesan'] ?? '';

        if(empty($pesan)){
            jsonResponse([
                "error" => "Pesan kosong"
            ]);
        }

        $database = new Database();
        $conn = $database->connect();

        $aiService = new AIServices();

        $result = $aiService->parseTransaction($pesan);

        if(isset($result['error'])){
            jsonResponse($result);
        }

        $transactionService = new TransactionService($conn);

        $transactionService->save($result, $pesan);

        jsonResponse($result);
    }
}