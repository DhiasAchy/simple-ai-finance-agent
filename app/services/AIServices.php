<?php

require_once __DIR__ . "/../prompts/finance_prompt.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../repositories/MemoryService.php";
require_once __DIR__ . "/../services/CategoryService.php";

class AIServices {

    private $config;
    private $conn;

    public function __construct(){
        $this->config = require __DIR__ . "/../config/groq.php";
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function parseTransaction($pesan){

        $categoryService = new CategoryService($this->conn);
        $categories = $categoryService->getCategories();

        // $prompt = getFinancePrompt($pesan);
        $prompt = getFinancePrompt($pesan, $categories);

        // MEMORY SERVICE
        $memoryService = new MemoryService($this->conn);

        // CEK MEMORY DULU
        $memory = $memoryService->findPattern($pesan);

        if($memory){

            return [

                "kategori" => $memory['kategori'],
                "subkategori" => $memory['subkategori'],
                "merek" => $memory['merek'],
                // "nominal" => preg_replace('/[^0-9]/', '', $pesan),
                "nominal" => $this->extractNominal($pesan),
                "source" => "memory"

            ];
        }

        // AI REQUEST
        $data = [

            "model" => $this->config['model'],

            "messages" => [

                [
                    "role" => "system",
                    "content" => "Anda adalah AI finance parser"
                ],

                [
                    "role" => "user",
                    "content" => $prompt
                ]

            ],

            "temperature" => 0

        ];

        $payload = json_encode($data);

        $ch = curl_init($this->config['endpoint']);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_HTTPHEADER, [

            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->config['api_key']

        ]);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

        $response = curl_exec($ch);

        curl_close($ch);

        $result = json_decode($response, true);

        // ERROR AI
        if(isset($result['error'])){

            return [
                "error" => $result['error']
            ];
        }

        $text = $result['choices'][0]['message']['content'] ?? '';

        $text = str_replace("```json", "", $text);
        $text = str_replace("```", "", $text);
        $text = trim($text);
        preg_match('/\{.*\}/s', $text, $matches);
        $text = $matches[0] ?? '';

        $json = json_decode($text, true);

        // ERROR JSON
        if(!$json){

            return [

                "error" => "JSON gagal diparse",
                "raw" => $text

            ];
        }

        // SAVE MEMORY BARU
        if(isset($json['merek'])){

            $keyword = strtolower($json['merek']);

            $memoryService->savePattern(

                $keyword,
                $json['kategori'],
                $json['subkategori'],
                $json['merek']

            );
        }

        // SOURCE
        $json['nominal'] = $this->extractNominal($pesan);
        $json['source'] = 'ai';
        return $json;
    }

    private function extractNominal($text){

        $text = strtolower($text);

        // 30rb
        if(preg_match('/(\d+)\s?rb/', $text, $match)){

            return (int)$match[1] * 1000;
        }

        // 2jt
        if(preg_match('/(\d+)\s?jt/', $text, $match)){

            return (int)$match[1] * 1000000;
        }

        // fallback angka biasa
        preg_match('/\d+/', $text, $match);

        return isset($match[0])
            ? (int)$match[0]
            : 0;
    }
}