<?php

require_once __DIR__ . "/../prompts/finance_prompt.php";

class AIServices {

    private $config;

    public function __construct(){
        $this->config = require __DIR__ . "/../config/groq.php";
    }

    public function parseTransaction($pesan){

        $prompt = getFinancePrompt($pesan);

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

        if(isset($result['error'])){
            return [
                "error" => $result['error']
            ];
        }

        $text = $result['choices'][0]['message']['content'] ?? '';

        $text = str_replace("```json", "", $text);
        $text = str_replace("```", "", $text);
        $text = trim($text);

        $json = json_decode($text, true);

        if(!$json){
            return [
                "error" => "JSON gagal diparse",
                "raw" => $text
            ];
        }

        return $json;
    }
}