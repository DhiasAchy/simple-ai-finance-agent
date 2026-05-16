<<<<<<< HEAD
# Panduan Membuat AI Agent Finance App dari Nol

## Tech Stack

### Frontend

* HTML
* Bootstrap 5
* jQuery
* Chart.js

### Backend

* PHP Native

### Database

* MySQL

### AI

* Google AI Studio (Gemini API)

---

# Tujuan Project

Kita akan membuat AI Agent sederhana yang bisa:

✅ menerima input natural language
✅ memahami transaksi user
✅ mengubah ke JSON
✅ menyimpan ke database
✅ menampilkan transaksi
✅ menjadi fondasi AI finance assistant

Contoh:

```text
Input:
"Beli kopi janji jiwa 28rb"

AI:
- kategori: Makanan & Minuman
- subkategori: Kopi
- merek: Janji Jiwa
- nominal: 28000
```

---

# PHASE 1 — Persiapan

# Step 1 — Install Tools

## Install XAMPP

Download:

[https://www.apachefriends.org/](https://www.apachefriends.org/)

Install:

* Apache
* MySQL
* PHP

Setelah install:

Jalankan:

* Apache
* MySQL

Lalu buka:

```text
http://localhost
```

Kalau muncul halaman XAMPP berarti berhasil.

---

# Step 2 — Install VS Code

Download:

[https://code.visualstudio.com/](https://code.visualstudio.com/)

Install extension:

## Wajib

* PHP Intelephense
* Live Server
* Bootstrap 5 snippets
* SQLTools
* Thunder Client

---

# Step 3 — Buat Folder Project

Masuk ke:

```text
C:\xampp\htdocs
```

Buat folder:

```text
ai-finance-agent
```

---

# Step 4 — Struktur Folder

Buat struktur seperti ini:

```text
ai-finance-agent/
│
├── index.html
├── assets/
│   ├── css/
│   ├── js/
│   │   └── app.js
│
├── api/
│   ├── ai.php
│   ├── db.php
│   ├── save_transaction.php
│   └── get_transactions.php
│
└── database/
    └── ai_finance.sql
```

---

# PHASE 2 — Database

# Step 5 — Buat Database

Buka:

```text
http://localhost/phpmyadmin
```

Klik:

```text
New
```

Nama database:

```text
ai_finance
```

---

# Step 6 — Buat Table transaksi

Masuk ke tab SQL.

Paste:

```sql
CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    kategori VARCHAR(100),
    subkategori VARCHAR(100),
    merek VARCHAR(100),
    nominal INT,
    catatan TEXT
);
```

Klik Run.

---

# Step 7 — Buat Table ai_logs

Paste:

```sql
CREATE TABLE ai_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_input TEXT,
    ai_response LONGTEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

---

# PHASE 3 — Frontend

# Step 8 — Buat index.html

Isi file:

```html
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Finance Agent</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

  <div class="card shadow border-0 rounded-4">
    <div class="card-body p-4">

      <h2 class="mb-4">AI Finance Agent</h2>

      <div class="mb-3">
        <input type="text" id="inputUser" class="form-control form-control-lg"
        placeholder="Contoh: beli kopi janji jiwa 28rb">
      </div>

      <button id="btnKirim" class="btn btn-dark btn-lg">
        Simpan Transaksi
      </button>

      <hr>

      <div id="hasilAI"></div>

    </div>
  </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/app.js"></script>

</body>
</html>
```

---

# Step 9 — Buat app.js

Lokasi:

```text
assets/js/app.js
```

Isi:

```javascript
$(document).ready(function(){

    $("#btnKirim").click(function(){

        let pesan = $("#inputUser").val();

        $.ajax({
            url: "api/ai.php",
            method: "POST",
            data: {
                pesan: pesan
            },
            success: function(response){

                let data = JSON.parse(response);

                $("#hasilAI").html(`
                    <div class="alert alert-success mt-4">
                        <h5>Transaksi Berhasil</h5>

                        <p><b>Kategori:</b> ${data.kategori}</p>
                        <p><b>Subkategori:</b> ${data.subkategori}</p>
                        <p><b>Merek:</b> ${data.merek}</p>
                        <p><b>Nominal:</b> Rp ${data.nominal}</p>
                    </div>
                `);

            }
        });

    });

});
```

---

# PHASE 4 — Koneksi Database

# Step 10 — Buat db.php

Lokasi:

```text
api/db.php
```

Isi:

```php
<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ai_finance";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Koneksi database gagal");
}
```

---

# PHASE 5 — Setup Google AI Studio

# Step 11 — Buat API Key Gemini

Buka:

[https://aistudio.google.com/](https://aistudio.google.com/)

Login akun Google.

Lalu:

## Klik:

```text
Get API Key
```

## Lalu:

```text
Create API Key
```

Copy API key.

Contoh:

```text
AIzaSyXXXXXXX
```

---

# PHASE 6 — AI Integration

# Step 12 — Buat ai.php

Lokasi:

```text
api/ai.php
```

Isi:

````php
<?php

include "db.php";

$pesan = $_POST['pesan'];

$apiKey = "MASUKKAN_API_KEY_GEMINI";

$prompt = "
Analisa transaksi berikut.

Return JSON ONLY.

Format:
{
  \"kategori\":\"\",
  \"subkategori\":\"\",
  \"merek\":\"\",
  \"nominal\":0
}

Input:
$pesan
";

$data = [
    "contents" => [
        [
            "parts" => [
                [
                    "text" => $prompt
                ]
            ]
        ]
    ]
];

$payload = json_encode($data);

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=$apiKey";

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

$response = curl_exec($ch);

curl_close($ch);

$result = json_decode($response, true);

$text = $result['candidates'][0]['content']['parts'][0]['text'];

$text = str_replace("```json", "", $text);
$text = str_replace("```", "", $text);
$text = trim($text);

$json = json_decode($text, true);

$kategori = $json['kategori'];
$subkategori = $json['subkategori'];
$merek = $json['merek'];
$nominal = $json['nominal'];

mysqli_query($conn, "INSERT INTO transaksi
(kategori, subkategori, merek, nominal, catatan)
VALUES
('$kategori','$subkategori','$merek','$nominal','$pesan')");

mysqli_query($conn, "INSERT INTO ai_logs
(user_input, ai_response)
VALUES
('$pesan','$text')");

header('Content-Type: application/json');
echo json_encode($json);
````

---

# PHASE 7 — TESTING

# Step 13 — Jalankan Project

Buka browser:

```text
http://localhost/ai-finance-agent
```

---

# Step 14 — Test Input

Coba:

```text
beli kopi janji jiwa 28rb
```

Kalau berhasil:

✅ AI memahami transaksi
✅ data masuk database
✅ tampil di browser

---

# Step 15 — Cek Database

Buka:

```text
phpMyAdmin
```

Lihat table:

```text
transaksi
```

Data harus sudah masuk.

---

# PHASE 8 — Debugging

# Jika Error 500

Cek:

```text
C:\xampp\apache\logs\error.log
```

---

# Jika AI Tidak Respon

Pastikan:

✅ API key benar
✅ internet aktif
✅ PHP curl aktif

---

# Cara Aktifkan CURL di XAMPP

Buka:

```text
xampp/php/php.ini
```

Cari:

```text
;extension=curl
```

Hapus titik koma:

```text
extension=curl
```

Restart Apache.

---

# PHASE 9 — Next Upgrade

# Setelah Basic Berhasil

Kita bisa lanjut:

## Level 1

* tabel transaksi realtime
* edit transaksi
* hapus transaksi
* dashboard saldo

## Level 2

* AI reporting
* AI recommendation
* grafik pengeluaran
* reminder otomatis

## Level 3

* voice input
* OCR struk
* WhatsApp bot
* Telegram bot

## Level 4

* memory AI
* vector database
* RAG system
* multi-user

---

# Konsep Penting AI Agent

AI agent modern sebenarnya sederhana:

```text
User Input
↓
AI memahami intent
↓
AI memilih action
↓
Backend menjalankan tool
↓
Database menyimpan memory
↓
AI memberikan response
```

---

# Skill yang Perlu Difokuskan

## Prioritas Tinggi

### 1. Prompt Engineering

Belajar:

* role prompt
* structured output
* context management

---

### 2. Workflow Design

Belajar:

* alur automation
* decision flow
* action routing

---

### 3. JSON Handling

Karena AI agent modern sangat bergantung pada:

```json
{
  "tool":"save_transaction"
}
```

---

### 4. API Integration

Karena hampir semua AI system modern berbasis API.

---

# Roadmap Project

## Minggu 1

* setup project
* koneksi AI
* save transaksi

## Minggu 2

* dashboard
* laporan
* grafik

## Minggu 3

* AI reporting
* reminder
* recommendation

## Minggu 4

* polishing UI
* optimization
* persiapan WebView Android

---

# Target Jangka Panjang

Project ini bisa berkembang menjadi:

* AI finance assistant
* AI UMKM assistant
* AI business operator
* AI personal productivity system
* AI workflow platform

---

# Catatan Penting

Jangan fokus dulu ke:

❌ framework AI rumit
❌ multi-agent
❌ Docker kompleks
❌ server GPU
❌ local LLM berat

Fokus dulu ke:

✅ workflow nyata
✅ UX user
✅ automation berguna
✅ database rapi
✅ AI output stabil

Karena itu yang paling menentukan kualitas AI agent sebenarnya.
=======
# simple-ai-finance-agent
lanjutan dari simple finance shortcut menggunakan iphone yang sudah ditambahkan ai agent
>>>>>>> 77d5866640ee366d212d203c1153e1b1fd0e93c8
