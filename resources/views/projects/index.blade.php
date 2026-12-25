<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Projelerim</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        header {
            background: #1e293b;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        main {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        a, button {
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            padding: 10px 15px;
            font-size: 14px;
        }
        .add { background: #2563eb; color: white; }
        .edit { background: #e2e8f0; color: #1e293b; }
        .delete { background: #fee2e2; color: #b91c1c; }
        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px #00000008;
        }
        .card h3 { margin-top: 0; }
        .actions { display: flex; gap: 8px; margin-top: 18px; }
        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<header>
    <h2>TaskFlow</h2>

    <div>
        <span>{{ auth()->user()->name }}</span>

        <form action="{{ route('logout') }}" method="POST"
              style="display:inline;">
            @csrf
            <button type="submit">Çıkış Yap</button>
        </form>
    </div>
</header>

<main>
    <div class="top">
        <div>
            <h1>Projelerim</h1>
            <p>Projelerini tek bir yerden yönet.</p>
        </div>

        <a href="{{ route('projects.create') }}" class="add">
            + Yeni Proje
        </a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @forelse($projects as $project)
        <div class="card">
            <h3>{{ $project->name }}</h3>

            <p>{{ $project->description ?? 'Açıklama eklenmemiş.' }}</p>

            <small>Oluşturulma: {{ $project->created_at->format('d.m.Y') }}</small>

            <div class="actions">
                <a href="{{ route('projects.edit', $project) }}" class="edit">
                    Düzenle
                </a>
                <a href="{{ route('tasks.index', $project) }}" class="add">
                    Görevleri Gör
                </a>
                <form action="{{ route('projects.destroy', $project) }}"
                      method="POST"
                      onsubmit="return confirm('Bu projeyi silmek istediğine emin misin?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete">Sil</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty">
            <h3>Henüz projen yok.</h3>
            <p>İlk projenin oluşturulmasıyla başlayabilirsin.</p>
        </div>
    @endforelse
</main>

</body>
</html>