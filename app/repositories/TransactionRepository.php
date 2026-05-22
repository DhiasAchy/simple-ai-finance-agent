<?php

class TransactionRepository {

    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function saveTransaction($data){

        $stmt = $this->conn->prepare(
            "INSERT INTO transaksi
            (kategori, subkategori, merek, nominal, catatan, sumber_dana)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssiss",
            $data['kategori'],
            $data['subkategori'],
            $data['merek'],
            $data['nominal'],
            $data['catatan'],
            $data['sumber_dana']
        );

        return $stmt->execute();
    }

    public function saveAILog($userInput, $aiResponse){

        $stmt = $this->conn->prepare(
            "INSERT INTO ai_logs
            (user_input, ai_response)
            VALUES (?, ?)"
        );

        $stmt->bind_param(
            "ss",
            $userInput,
            $aiResponse
        );

        return $stmt->execute();
    }

    public function getTransactions(){

        $result = mysqli_query(
            $this->conn,
            "SELECT * FROM transaksi ORDER BY id DESC LIMIT 20"
        );

        $data = [];

        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }

        return $data;
    }

    public function getTopCategory(){

        $result = mysqli_query(
            $this->conn,
            "SELECT kategori, SUM(nominal) as total
            FROM transaksi
            GROUP BY kategori
            ORDER BY total DESC
            LIMIT 1"
        );

        return mysqli_fetch_assoc($result);
    }
}