<?php

class RecurringService {

    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function detect($merek){
        $merek = strtolower($merek);
        $result = mysqli_query(
            $this->conn,
            "SELECT COUNT(*) as total
            FROM transaksi
            WHERE LOWER(merek) = '$merek'"
        );

        $row = mysqli_fetch_assoc($result);
        return $row['total'] >= 3;
    }
}