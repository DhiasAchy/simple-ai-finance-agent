<?php

require_once __DIR__ . "/../../app/controllers/AIController.php";
require_once __DIR__ . '/../../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
$dotenv->load();

require_once __DIR__ . '/../../app/controllers/AIController.php';

$controller = new AIController();
$controller->handle();