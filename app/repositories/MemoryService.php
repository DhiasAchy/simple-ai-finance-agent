<?php

require_once __DIR__ . "/../repositories/MemoryRepository.php";

class MemoryService {

    private $repository;

    public function __construct($conn){
        $this->repository = new MemoryRepository($conn);
    }

    public function findPattern($pesan){
        return $this->repository->findPattern($pesan);
    }

    public function savePattern($keyword, $kategori, $subkategori, $merek){
        $this->repository->savePattern(
            $keyword,
            $kategori,
            $subkategori,
            $merek
        );
    }
}