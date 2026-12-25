<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Proje Düzenle</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #101426, #20294a);
            color: #fff;
        }

        .container {
            width: 100%;
            max-width: 560px;
            padding: 42px;
            background: #fff;
            color: #1e293b;
            border-radius: 18px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.3);
        }

        .icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            border-radius: 14px;
            background: #eef2ff;
            color: #6254e8;
            font-size: 23px;
        }

        h1 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dbe1eb;
            border-radius: 10px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            color: #1e293b;
            background: #f8fafc;
            transition: 0.2s;
        }

        input:focus, textarea:focus {
            border-color: #7065e8;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(112, 101, 232, 0.12);
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 13px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
        }

        button, .cancel {
            min-height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 22px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        button {
            flex: 1;
            border: none;
            color: #fff;
            background: linear-gradient(135deg, #6254e8, #8275f5);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(98, 84, 232, 0.3);
        }

        .cancel {
            color: #475569;
            background: #f1f5f9;
        }

        .cancel:hover {
            background: #e2e8f0;
        }

        @media (max-width: 500px) {
            .container {
                padding: 28px 22px;
            }

            .actions {
                flex-direction: column;
            }

            button, .cancel {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="icon">✎</div>

        <h1>Projeyi Düzenle</h1>
        <p class="subtitle">Proje bilgilerini güncelleyebilir ve değişikliklerini kaydedebilirsin.</p>

        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Proje Adı</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $project->name) }}"
                    placeholder="Proje adını gir"
                    required
                >

                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Açıklama</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Proje açıklamasını gir..."
                >{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="actions">
                <button type="submit">Değişiklikleri Kaydet</button>
                <a href="{{ route('projects.index') }}" class="cancel">İptal</a>
            </div>
        </form>
    </div>
</body>
</html>