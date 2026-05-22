<?php

    require_once __DIR__ . '/../../app/config/database.php';

    $database = new Database();
    $conn = $database->connect();
    $page = isset($_GET['page'])
        ? (int) $_GET['page']
        : 1;
    $limit = 5;
    $offset = ($page - 1) * $limit;
    $search = isset($_GET['search'])
        ? mysqli_real_escape_string($conn, $_GET['search'])
        : '';
    $kategori = isset($_GET['kategori'])
        ? mysqli_real_escape_string($conn, $_GET['kategori'])
        : '';
    $where = "WHERE 1=1";

    if($search != ''){
        $where .= "
            AND (
                kategori LIKE '%$search%'
                OR subkategori LIKE '%$search%'
                OR merek LIKE '%$search%'
                OR catatan LIKE '%$search%'
            )
        ";
    }

    if($kategori != ''){
        $where .= "
            AND kategori = '$kategori'
        ";
    }

    $totalQuery = mysqli_query(
        $conn,
        "SELECT COUNT(*) as total
        FROM transaksi
        $where"
    );

    $totalData = mysqli_fetch_assoc($totalQuery)['total'];
    $totalPages = ceil($totalData / $limit);
    $totalNominalQuery = mysqli_query(
        $conn,
        "SELECT SUM(nominal) as total_pengeluaran
        FROM transaksi
        $where"
    );

    $totalNominal = mysqli_fetch_assoc($totalNominalQuery);
    $topQuery = mysqli_query(
        $conn,
        "SELECT
            kategori,
            SUM(nominal) as total
        FROM transaksi
        $where
        GROUP BY kategori
        ORDER BY total DESC
        LIMIT 1"
    );

    $topCategory = mysqli_fetch_assoc($topQuery);
    $query = mysqli_query(
        $conn,
        "SELECT *
        FROM transaksi
        $where
        ORDER BY id DESC
        LIMIT $limit OFFSET $offset"
    );

    $data = [];
    while($row = mysqli_fetch_assoc($query)){
        $data[] = $row;
    }

    $categoryQuery = mysqli_query(
        $conn,
        "SELECT DISTINCT kategori
        FROM transaksi
        ORDER BY kategori ASC"
    );

    $categories = [];
    while($cat = mysqli_fetch_assoc($categoryQuery)){
        $categories[] = $cat['kategori'];
    }

    header('Content-Type: application/json');
    echo json_encode([
        "data" => $data,
        "top_category" => $topCategory,
        "total_pengeluaran" => $totalNominal['total_pengeluaran'] ?? 0,
        "categories" => $categories,
        "pagination" => [
            "current_page" => $page,
            "total_pages" => $totalPages,
            "total_data" => $totalData
        ]
    ]);