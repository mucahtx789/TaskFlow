
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Görevler</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        main { max-width: 900px; margin: auto; }
        .card {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 10px;
        }
        input, textarea, select, button {
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        input, textarea { width: 100%; }
        button { cursor: pointer; }
        .add { background: #2563eb; color: white; border: 0; }
        .delete { background: #fee2e2; color: #b91c1c; }
        .success { color: #15803d; }
        .task-actions { display: flex; gap: 10px; align-items: center; }
        .task-actions form { display: flex; gap: 5px; align-items: center; }
        .status { font-weight: bold; }
    </style>
</head>
<body>
<main>
    <a href="{{ route('projects.index') }}">← Projelere dön</a>

    <h1>{{ $project->name }}</h1>
    <p>{{ $project->description }}</p>
    <h2>Görevler</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <div class="card">
        <h3>Yeni Görev Ekle</h3>

        <form action="{{ route('tasks.store', $project) }}" method="POST">
            @csrf

            <input type="text" name="title" placeholder="Görev başlığı"
                   value="{{ old('title') }}" required>

            <textarea name="description" placeholder="Açıklama">{{ old('description') }}</textarea>

            <label>Son teslim tarihi</label>
            <input type="date" name="due_date">

            <button class="add" type="submit">Görev Ekle</button>
        </form>
    </div>

    @forelse($tasks as $task)
        <div class="card">
            <h3>{{ $task->title }}</h3>
            <p>{{ $task->description }}</p>
            <p>
                Son tarih:
                {{ $task->due_date ? $task->due_date : 'Belirtilmedi' }}
            </p>

            <div class="task-actions">
                <form action="{{ route('tasks.update', [$project, $task]) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <select name="status">
                        <option value="pending" @selected($task->status === 'pending')>
                            Bekliyor
                        </option>
                        <option value="in_progress" @selected($task->status === 'in_progress')>
                            Devam Ediyor
                        </option>
                        <option value="completed" @selected($task->status === 'completed')>
                            Tamamlandı
                        </option>
                    </select>

                    <button type="submit">Durumu Güncelle</button>
                </form>

                <form action="{{ route('tasks.destroy', [$project, $task]) }}"
                      method="POST"
                      onsubmit="return confirm('Görevi silmek istiyor musun?')">
                    @csrf
                    @method('DELETE')

                    <button class="delete" type="submit">Sil</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card">
            Henüz görev eklenmemiş.
        </div>
    @endforelse
</main>
</body>
</html>
