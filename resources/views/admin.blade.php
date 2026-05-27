<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Адмін-панель | Dark Arts</title>
    <style>
        /* Базові стилі */
        body { background-color: #0d0d0d; color: #d4d4d4; font-family: 'Courier New', Courier, monospace; margin: 0; padding: 0; }
        
        /* Шапка */
        header { background: #0a0a0a; border-bottom: 1px solid #222; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        h1 { color: #fff; margin: 0; text-transform: uppercase; font-size: 1.5em; letter-spacing: 2px; }
        .back-btn { padding: 10px 20px; background: #1a1a1a; color: #fff; text-decoration: none; border: 1px solid #333; transition: 0.3s; border-radius: 4px; text-transform: uppercase; font-size: 0.9em; }
        .back-btn:hover { background: #333; }

        .container { max-width: 1400px; margin: 40px auto; padding: 0 20px; }
        
        /* Заголовки секцій */
        .section-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #222; padding-bottom: 15px; margin-bottom: 25px; margin-top: 50px; }
        .section-header h2 { margin: 0; color: #fff; text-transform: uppercase; font-size: 1.8em; }

        /* Кнопка додавання */
        .btn-add { background: #1a365d; color: #fff; border: 1px solid #2a4365; padding: 12px 25px; border-radius: 6px; cursor: pointer; text-transform: uppercase; font-weight: bold; font-family: inherit; transition: 0.3s; }
        .btn-add:hover { background: #2b6cb0; }

        /* Форма завантаження */
        .upload-form-container { background: #141414; padding: 25px; border: 1px solid #2a2a2a; border-radius: 8px; margin-bottom: 30px; display: none; animation: slideDown 0.3s ease; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .form-group { margin-bottom: 15px; }
        input, textarea, select { width: 100%; padding: 12px; background: #0a0a0a; border: 1px solid #333; color: #fff; border-radius: 4px; box-sizing: border-box; font-family: inherit; }
        .btn-submit { background: #2a2a2a; color: #fff; border: 1px solid #444; padding: 12px; width: 100%; border-radius: 4px; cursor: pointer; text-transform: uppercase; transition: 0.3s; }
        .btn-submit:hover { background: #444; }

        /* === СІТКА КАРТОК === */
        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
        
        .card { background: #161616; border: 1px solid #2a2a2a; border-radius: 10px; display: flex; flex-direction: column; overflow: hidden; transition: transform 0.2s, box-shadow 0.2s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.5); border-color: #444; }
        
        .card-img-wrapper { height: 220px; overflow: hidden; background: #0a0a0a; display: flex; align-items: center; justify-content: center; }
        .card-img { width: 100%; height: 100%; object-fit: cover; }
        
        .card-body { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }
        .card-title { color: #fff; font-size: 1.2em; font-weight: bold; margin-bottom: 5px; }
        .card-subtitle { color: #888; font-size: 0.9em; margin-bottom: 20px; }
        
        /* Кнопка видалення */
        .btn-delete { background: #7f1d1d; color: #fff; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; text-transform: uppercase; font-weight: bold; transition: 0.3s; margin-top: auto; font-family: inherit; }
        .btn-delete:hover { background: #991b1b; }

        /* Повідомлення про успіх */
        .alert-success { background: #1b4332; color: #75dc9e; padding: 15px; margin-bottom: 20px; border: 1px solid #2d6a4f; border-radius: 6px; text-align: center; }
        
        /* Таблиця для заявок */
        table { width: 100%; border-collapse: collapse; background: #141414; border-radius: 8px; overflow: hidden; border: 1px solid #2a2a2a; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #222; }
        th { background: #1a1a1a; color: #fff; text-transform: uppercase; font-size: 0.9em; }
    </style>
</head>
<body>

    <header>
        <h1>Адмін-панель</h1>
        <a href="{{ url('/') }}" class="back-btn">← Повернутись на сайт</a>
    </header>

    <div class="container">
        @if(session('portfolio_success'))
            <div class="alert-success">{{ session('portfolio_success') }}</div>
        @endif

        <!-- ==================== СЕКЦІЯ ПОРТФОЛІО ==================== -->
        <div class="section-header">
            <h2>Портфоліо робіт</h2>
            <button class="btn-add" onclick="toggleForm('portfolio-form')">+ Завантажити нове фото</button>
        </div>

        <div id="portfolio-form" class="upload-form-container">
            <form action="{{ route('portfolio.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group"><input type="text" name="title" placeholder="Назва роботи (напр. Ворон)" required></div>
                <div class="form-group"><input type="text" name="style" placeholder="Стиль (напр. Графіка)" required></div>
                <div class="form-group"><textarea name="description" placeholder="Короткий опис..." rows="2"></textarea></div>
                <div class="form-group"><input type="file" name="image" required accept="image/*"></div>
                <button type="submit" class="btn-submit">Зберегти роботу</button>
            </form>
        </div>

        <div class="card-grid">
            @foreach($portfolios as $item)
            <div class="card">
                <div class="card-img-wrapper">
                    @if($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}" class="card-img" alt="{{ $item->title }}">
                    @else
                        <span style="color: #555;">Немає фото</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="card-title">{{ $item->title }}</div>
                    <div class="card-subtitle">Стиль: {{ $item->style }}</div>
                    
                    <form action="{{ route('portfolio.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Видалити це фото?');" style="margin-top: auto;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete">Видалити</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- ==================== СЕКЦІЯ МАЙСТРІВ ==================== -->
        <div class="section-header">
            <h2>Команда майстрів</h2>
            <button class="btn-add" onclick="toggleForm('masters-form')">+ Додати майстра</button>
        </div>

        <div id="masters-form" class="upload-form-container">
            <form action="{{ route('master.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group"><input type="text" name="name" placeholder="Ім'я майстра" required></div>
                <div class="form-group"><input type="text" name="experience" placeholder="Досвід (напр. 4 роки)" required></div>
                <div class="form-group"><input type="text" name="styles" placeholder="Стилі (через кому)" required></div>
                <div class="form-group"><textarea name="bio" placeholder="Біографія" rows="3" required></textarea></div>
                <div class="form-group"><input type="file" name="image" required accept="image/*"></div>
                <button type="submit" class="btn-submit">Зберегти майстра</button>
            </form>
        </div>

        <div class="card-grid">
            @foreach($masters as $m)
            <div class="card">
                <div class="card-img-wrapper">
                    @if($m->image_path)
                        <img src="{{ asset('storage/' . $m->image_path) }}" class="card-img" alt="{{ $m->name }}" style="object-position: top;">
                    @else
                        <span style="color: #555;">Немає фото</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="card-title">{{ $m->name }}</div>
                    <div class="card-subtitle">Досвід: {{ $m->experience }} | Стилі: {{ $m->styles }}</div>
                    
                    <form action="{{ route('master.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Видалити цього майстра?');" style="margin-top: auto;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete">Видалити</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- ==================== СЕКЦІЯ ЗАЯВОК ==================== -->
        <div class="section-header">
            <h2>Заявки від клієнтів</h2>
        </div>
        
        <div style="overflow-x: auto; margin-bottom: 100px;">
            <table>
                <tr>
                    <th>Дата</th>
                    <th>Клієнт</th>
                    <th>Телефон</th>
                    <th>Опис ідеї</th>
                    <th>Бажаний майстер</th>
                </tr>
                @foreach($appointments as $app)
                <tr>
                    <td style="color: #888;">{{ $app->created_at->format('d.m.Y') }}</td>
                    <td style="color: #fff; font-weight: bold;">{{ $app->client_name }}</td>
                    <td style="color: #f39c12;">{{ $app->phone }}</td>
                    <td>{{ $app->idea_description }}</td>
                    <td style="color: #3498db;">{{ $app->preferred_master ?? 'Будь-який' }}</td>
                </tr>
                @endforeach
            </table>
        </div>

    </div>

    <!-- Скрипт для відкриття/закриття форм додавання -->
    <script>
        function toggleForm(formId) {
            var form = document.getElementById(formId);
            if (form.style.display === "none" || form.style.display === "") {
                form.style.display = "block";
            } else {
                form.style.display = "none";
            }
        }
    </script>
</body>
</html>