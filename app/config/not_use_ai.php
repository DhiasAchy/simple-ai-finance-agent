<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// include "db.php";
require_once __DIR__ . "/../../app/config/database.php";
// include "prompts/finance_prompt.php";
require_once __DIR__ . "/../../app/prompts/finance_prompt.php";

$pesan = $_POST['pesan'] ?? '';

if(empty($pesan)){
    echo json_encode([
        "error" => "Pesan kosong"
    ]);
    exit;
}

$apiKey = getenv('GROQ_API_KEY');

/*$prompt = "
Anda adalah AI finance parser.

Tugas:
Analisa transaksi user dan ubah menjadi JSON valid.

RETURN JSON ONLY.
JANGAN gunakan markdown.
JANGAN gunakan ```json.

Format wajib:

{
  \"kategori\":\"\",
  \"subkategori\":\"\",
  \"merek\":\"\",
  \"nominal\":0
}

Input:
$pesan
";*/

$prompt = getFinancePrompt($pesan); 

$data = [
    // "model" => "llama3-70b-8192",
    "model" => "llama-3.1-8b-instant",
    "messages" => [
        [
            "role" => "system",
            "content" => "Anda adalah AI finance parser."
        ],
        [
            "role" => "user",
            "content" => $prompt
        ]
    ],
    "temperature" => 0
];

$payload = json_encode($data);

$url = "https://api.groq.com/openai/v1/chat/completions";

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

$response = curl_exec($ch);

if(curl_errno($ch)){
    echo json_encode([
        "error" => curl_error($ch)
    ]);
    exit;
}

curl_close($ch);

$result = json_decode($response, true);

if(isset($result['error'])){
    echo json_encode($result);
    exit;
}

$text = $result['choices'][0]['message']['content'] ?? '';

$text = str_replace("```json", "", $text);
$text = str_replace("```", "", $text);
$text = trim($text);

$json = json_decode($text, true);

if(!$json){
    echo json_encode([
        "error" => "JSON gagal diparse",
        "raw_response" => $text
    ]);
    exit;
}

$kategori = $json['kategori'] ?? '';
$subkategori = $json['subkategori'] ?? '';
$merek = $json['merek'] ?? '';
$nominal = $json['nominal'] ?? 0;
$sumberDana = $json['sumber_dana'] ?? '';

mysqli_query($conn, "INSERT INTO transaksi
(kategori, subkategori, merek, nominal, catatan, sumber_dana)
VALUES
('$kategori','$subkategori','$merek','$nominal','$pesan','$sumberDana')");

mysqli_query($conn, "INSERT INTO ai_logs
(user_input, ai_response)
VALUES
('$pesan','$text')");

echo json_encode($json);