<?php

require_once __DIR__ . "/../repositories/TransactionRepository.php";

class TransactionService {

    private $repository;

    public function __construct($conn){
        $this->repository = new TransactionRepository($conn);
    }

    public function save($data, $pesan){

        $saveData = [
            "kategori" => $data['kategori'] ?? '',
            "subkategori" => $data['subkategori'] ?? '',
            "merek" => $data['merek'] ?? '',
            "nominal" => $data['nominal'] ?? 0,
            "catatan" => $pesan,
            "sumber_dana" => $data['sumber_dana'] ?? null,
        ];

        $this->repository->saveTransaction($saveData);

        $this->repository->saveAILog(
            $pesan,
            json_encode($data)
        );
    }

    public function getTransactions(){
        return $this->repository->getTransactions();
    }

    public function getTopCategory(){
        return $this->repository->getTopCategory();
    }
}