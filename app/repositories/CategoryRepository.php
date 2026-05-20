<?php

class CategoryRepository {

    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function getAll(){
        $result = mysqli_query(
            $this->conn,
            "SELECT nama FROM categories"
        );

        $categories = [];
        while($row = mysqli_fetch_assoc($result)){
            $categories[] = $row['nama'];
        }
        return $categories;
    }
}