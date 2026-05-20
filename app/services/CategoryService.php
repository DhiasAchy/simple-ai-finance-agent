<?php

require_once __DIR__ . "/../repositories/CategoryRepository.php";

class CategoryService {

    private $repository;

    public function __construct($conn){
        $this->repository = new CategoryRepository($conn);
    }

    public function getCategories(){
        return $this->repository->getAll();
    }
}