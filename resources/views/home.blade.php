
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Not Defterim</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        h1 {
            color: #222;
        }

        .note-form {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 12px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Not Defterim</h1>
        <p>Kişisel notlarını burada saklayabilirsin.</p>

        <div class="note-form">

            <h2>Yeni Not Ekle</h2>

            <input type="text" placeholder="Not başlığı">

            <textarea rows="4" placeholder="Not içeriği"></textarea>

            <button>Notu Kaydet</button>

        </div>

    </div>

</body>
</html>
