<?php

require_once __DIR__ . '/../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

$limit = 5;

$offset = ($page - 1) * $limit;

$totalQuery = mysqli_query(

    $conn,

    "SELECT COUNT(*) as total
    FROM transaksi"
);

$totalData = mysqli_fetch_assoc($totalQuery)['total'];

$totalPages = ceil($totalData / $limit);

$query = mysqli_query(

    $conn,

    "SELECT *
    FROM transaksi
    ORDER BY id DESC
    LIMIT $limit OFFSET $offset"
);

$data = [];

while($row = mysqli_fetch_assoc($query)){

    $data[] = $row;
}

echo json_encode([

    "data" => $data,

    "pagination" => [

        "current_page" => $page,
        "total_pages" => $totalPages,
        "total_data" => $totalData

    ]

]);