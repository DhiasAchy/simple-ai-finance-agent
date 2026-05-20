<?php

return [
    "api_key" => $_ENV['GROQ_API_KEY'],
    "model" => "llama-3.1-8b-instant",
    "endpoint" => "https://api.groq.com/openai/v1/chat/completions"
];

?>