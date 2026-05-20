<?php

class MemoryRepository {

    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function findPattern($pesan){

        $pesan = strtolower($pesan);
        $result = mysqli_query(
            $this->conn,
            "SELECT *
            FROM memory_patterns
            ORDER BY frequency DESC"

        );

        $bestMatch = null;
        $bestScore = 0;

        while($row = mysqli_fetch_assoc($result)){

            $keyword = strtolower($row['keyword']);
            similar_text($pesan, $keyword, $percent);

            if(
                strpos($pesan, $keyword) !== false
                || $percent > 40
            ){
                if($percent > $bestScore){
                    $bestScore = $percent;
                    $bestMatch = $row;
                }
            }
        }

        if($bestMatch){

            $this->increaseFrequency($bestMatch['id']);
            $bestMatch['match_score'] = $bestScore;
            return $bestMatch;
        }
        return null;
    }

    public function savePattern(
        $keyword,
        $kategori,
        $subkategori,
        $merek
    ){

        $keyword = strtolower($keyword);
        $check = mysqli_query(
            $this->conn,
            "SELECT id
            FROM memory_patterns
            WHERE keyword = '$keyword'
            LIMIT 1"
        );

        if(mysqli_num_rows($check) > 0){
            $row = mysqli_fetch_assoc($check);
            $this->increaseFrequency($row['id']);
            return;
        }

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO memory_patterns
            (keyword, kategori, subkategori, merek)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $keyword,
            $kategori,
            $subkategori,
            $merek
        );
        mysqli_stmt_execute($stmt);
    }

    public function increaseFrequency($id){
        mysqli_query(
            $this->conn,
            "UPDATE memory_patterns
            SET frequency = frequency + 1
            WHERE id = '$id'"
        );
    }
}