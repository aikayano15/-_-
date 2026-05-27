<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мій кабінет | Dark Arts</title>
    <style>
        body { background-color: #0d0d0d; color: #d4d4d4; font-family: 'Courier New', Courier, monospace; margin: 0; padding: 20px; }
        header { border-bottom: 1px solid #333; padding-bottom: 20px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        h1 { color: #fff; margin: 0; text-transform: uppercase; }
        
        .btn { padding: 10px 15px; background: #2a2a2a; color: #fff; text-decoration: none; border: 1px solid #444; font-family: inherit; cursor: pointer; text-transform: uppercase; font-size: 0.9em; }
        .btn:hover { background: #444; }
        .btn-danger { background: #4a0000; border-color: #7a0000; }
        .btn-danger:hover { background: #7a0000; }

        .container { max-width: 900px; margin: 0 auto; }
        .card { background: #141414; padding: 30px; border: 1px solid #2a2a2a; margin-bottom: 30px; }
        .card h2 { margin-top: 0; color: #fff; border-bottom: 1px solid #333; padding-bottom: 10px; text-transform: uppercase; }

        .info-text { font-size: 1.1em; margin-bottom: 10px; }
        .info-text span { color: #888; text-transform: uppercase; font-size: 0.9em; margin-right: 10px; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border: 1px solid #333; font-size: 0.95em; }
        th { background: #1a1a1a; color: #fff; text-transform: uppercase; }
        
        .status { font-weight: bold; }
        .status-pending { color: #f39c12; }
        .status-approved { color: #75dc9e; }
        .status-completed { color: #3498db; }
    </style>
</head>
<body>
    <header>
        <h1>Особистий кабінет</h1>
        <div style="display: flex; gap: 10px;">
            <a href="{{ url('/') }}" class="btn">На головну</a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger">Вийти</button>
            </form>
        </div>
    </header>

    <div class="container">
        <div class="card">
            <h2>Профіль</h2>
            <div class="info-text"><span>Ім'я:</span> {{ Auth::user()->name }}</div>
            <div class="info-text"><span>Email:</span> {{ Auth::user()->email }}</div>
            <div class="info-text"><span>Дата реєстрації:</span> {{ Auth::user()->created_at->format('d.m.Y') }}</div>
        </div>

        <div class="card">
            <h2>Мої заявки на сеанс</h2>

            @php
                // Знаходимо заявки в базі, де ім'я збігається з іменем клієнта
                $my_appointments = \App\Models\Appointment::where('client_name', Auth::user()->name)->latest()->get();
            @endphp

            @if($my_appointments->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Опис ідеї</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($my_appointments as $app)
                            <tr>
                                <td>{{ $app->created_at->format('d.m.Y') }}</td>
                                <td>{{ $app->idea_description }}</td>
                                <td>
                                    @if($app->status == 'pending')
                                        <span class="status status-pending">⏳ Очікує розгляду</span>
                                    @elseif($app->status == 'approved')
                                        <span class="status status-approved">✅ Схвалено</span>
                                    @elseif($app->status == 'completed')
                                        <span class="status status-completed">🏁 Виконано</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="color: #888;">У тебе ще немає активних заявок.</p>
                <a href="{{ url('/#booking') }}" class="btn" style="display: inline-block; margin-top: 15px;">Створити заявку</a>
            @endif
        </div>
    </div>
</body>
</html>