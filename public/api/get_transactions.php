<?php

require_once __DIR__ . "/../../app/controllers/TransactionController.php";

$controller = new TransactionController();
$controller->getTransactions();