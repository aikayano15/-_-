<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dark Arts | Tattoo Studio</title>
    <style>
        /* Базові стилі */
        body { background-color: #0d0d0d; color: #d4d4d4; font-family: 'Courier New', Courier, monospace; margin: 0; padding: 0; line-height: 1.6; overflow-x: hidden; }
        
        .navbar { position: fixed; top: 0; left: 0; width: 100%; background: #0a0a0a; border-bottom: 1px solid #222; z-index: 1000; display: flex; justify-content: center; align-items: center; gap: 15px; padding: 10px 20px; box-sizing: border-box; }
        .tab-btn { color: #777; text-decoration: none; text-transform: uppercase; font-size: 0.9em; letter-spacing: 2px; padding: 12px 24px; border: 1px solid transparent; background: none; font-family: inherit; cursor: pointer; transition: all 0.3s ease; }
        .tab-btn:hover { color: #fff; }
        .tab-btn.active { color: #fff; border: 1px solid #333; background: #141414; border-bottom: 1px solid transparent; font-weight: bold; }
        
        .btn-auth { border: 1px solid #444; padding: 8px 16px; text-decoration: none; color: #aaa; text-transform: uppercase; font-size: 0.85em; transition: 0.3s; }
        .btn-auth:hover { background: #2a2a2a; color: #fff; }

        header { padding: 140px 20px 40px; text-align: center; border-bottom: 1px solid #1a1a1a; background: linear-gradient(180deg, #161616 0%, #0d0d0d 100%); }
        h1 { font-size: 3em; letter-spacing: 4px; color: #ffffff; text-transform: uppercase; margin: 0; }
        .subtitle { font-size: 1.1em; color: #666; margin-top: 10px; text-transform: uppercase; letter-spacing: 2px; }
        
        .tab-section { display: none; padding: 60px 20px 100px; max-width: 1100px; margin: 0 auto; animation: fadeIn 0.4s ease; }
        .tab-section.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        h2 { text-align: center; color: #fff; font-size: 2em; margin-bottom: 40px; text-transform: uppercase; border-bottom: 1px solid #222; padding-bottom: 15px; }

        /* Секція Портфоліо */
        .portfolio-grid { display: flex; flex-wrap: wrap; gap: 25px; justify-content: center; }
        .portfolio-item { background: #141414; padding: 25px; border: 1px solid #2a2a2a; width: 300px; display: flex; flex-direction: column; }
        .portfolio-item h3 { color: #fff; border-bottom: 1px solid #333; padding-bottom: 10px; margin-top: 0; }
        .portfolio-image { width: 100%; height: 250px; object-fit: cover; margin-bottom: 15px; border: 1px solid #222; cursor: pointer; transition: 0.3s; }
        .portfolio-image:hover { opacity: 0.7; }

        /* Секція Майстри */
        .masters-grid { display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; }
        .master-card { background: #141414; border: 1px solid #2a2a2a; width: 320px; display: flex; flex-direction: column; text-align: center; padding: 30px 20px; transition: transform 0.3s; }
        .master-card:hover { transform: translateY(-5px); border-color: #444; }
        .master-photo { width: 140px; height: 140px; border-radius: 50%; border: 2px solid #333; margin: 0 auto 20px; object-fit: cover; background: #0a0a0a; display: flex; align-items: center; justify-content: center; color: #555;}
        .master-name { color: #fff; font-size: 1.5em; margin: 0 0 5px 0; text-transform: uppercase; letter-spacing: 2px; }
        .master-exp { color: #f39c12; font-size: 0.9em; font-weight: bold; margin-bottom: 15px; text-transform: uppercase; }
        .master-styles { color: #aaa; font-size: 0.9em; margin-bottom: 15px; font-style: italic; border-bottom: 1px solid #222; padding-bottom: 15px; }
        .master-bio { color: #ccc; font-size: 0.95em; line-height: 1.5; }

        /* Секція Прайс-листу */
        .price-table { width: 100%; border-collapse: collapse; background: #141414; border: 1px solid #2a2a2a; }
        .price-table td { padding: 20px; border-bottom: 1px solid #222; font-size: 1.1em; }
        .price-table tr:hover { background: #1a1a1a; }
        .price-name { color: #fff; font-weight: bold; }
        .price-value { text-align: right; color: #fff; font-family: monospace; font-size: 1.2em; }

        /* Форма запису */
        .booking-form-container { max-width: 550px; margin: 0 auto; background: #141414; padding: 40px; border: 1px solid #2a2a2a; }
        .alert-success { background: #1b4332; color: #75dc9e; padding: 15px; margin-bottom: 25px; border: 1px solid #2d6a4f; text-align: center; font-weight: bold; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #aaa; text-transform: uppercase; font-size: 0.9em; }
        input[type="text"], textarea, select { width: 100%; padding: 12px; background: #0a0a0a; border: 1px solid #333; color: #fff; box-sizing: border-box; font-family: inherit; }
        button[type="submit"] { width: 100%; padding: 15px; background: #2a2a2a; border: 1px solid #444; color: #fff; font-size: 1.1em; cursor: pointer; text-transform: uppercase; letter-spacing: 2px; font-family: inherit; }
        button[type="submit"]:hover { background: #444; }

        /* Модальне вікно (Lightbox) */
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.9); }
        .modal-content { margin: auto; display: block; max-width: 90%; max-height: 80vh; margin-top: 80px; border: 2px solid #333; animation: zoom 0.3s; }
        @keyframes zoom { from {transform:scale(0)} to {transform:scale(1)} }
        #caption { margin: auto; display: block; width: 80%; text-align: center; color: #ccc; padding: 15px 0; }
        .close-modal { position: absolute; top: 20px; right: 35px; color: #f1f1f1; font-size: 40px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

    <nav class="navbar">
        <button class="tab-btn active" onclick="openTab(event, 'portfolio-tab')">Портфоліо</button>
        <button class="tab-btn" onclick="openTab(event, 'masters-tab')">Майстри</button>
        <button class="tab-btn" onclick="openTab(event, 'price-tab')">Прайс-лист</button>
        <button class="tab-btn" onclick="openTab(event, 'booking-tab')">Запис на сеанс</button>
        
        <div style="width: 2px; height: 25px; background: #333; margin: 0 10px;"></div>

        @auth
            @if(Auth::user()->email === 'admin@admin.com')
                <a href="{{ route('admin') }}" class="btn-auth" style="color: #f39c12; border-color: #f39c12;">Адмінка</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn-auth">Кабінет</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn-auth">Увійти</a>
        @endauth
    </nav>

    <header>
        <h1>Dark Arts Tattoo</h1>
        <div class="subtitle">Студія художнього татуювання</div>
    </header>

    <div id="portfolio-tab" class="tab-section active">
        <h2>Наші роботи</h2>
        <div class="portfolio-grid">
            @forelse($portfolios as $item)
                <div class="portfolio-item">
                    <h3>{{ $item->title }}</h3>
                    @if($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" class="portfolio-image">
                    @else
                        <div class="portfolio-image" style="display:flex; align-items:center; justify-content:center; background:#111; color:#555;">Немає фото</div>
                    @endif
                    <p style="color: #888; font-size: 0.9em; margin-bottom: 5px;">Стиль: {{ $item->style }}</p>
                    <p style="margin-top: 5px;">{{ $item->description }}</p>
                </div>
            @empty
                <p style="text-align: center; width: 100%; color: #666;">Портфоліо поки порожнє.</p>
            @endforelse
        </div>
    </div>

    <!-- ДИНАМІЧНА СЕКЦІЯ МАЙСТРІВ -->
    <div id="masters-tab" class="tab-section">
        <h2>Наша команда</h2>
        <div class="masters-grid">
            @forelse($masters as $m)
                <div class="master-card">
                    @if($m->image_path)
                        <img src="{{ asset('storage/' . $m->image_path) }}" alt="{{ $m->name }}" class="master-photo">
                    @else
                        <div class="master-photo">Немає фото</div>
                    @endif
                    <h3 class="master-name">{{ $m->name }}</h3>
                    <div class="master-exp">Досвід: {{ $m->experience }}</div>
                    <div class="master-styles">Стилі: {{ $m->styles }}</div>
                    <div class="master-bio">{{ $m->bio }}</div>
                </div>
            @empty
                <p style="text-align: center; width: 100%; color: #666;">Майстрів ще не додано.</p>
            @endforelse
        </div>
    </div>

    <div id="price-tab" class="tab-section">
        <h2>Прайс-лист послуг</h2>
        <div style="max-width: 750px; margin: 0 auto;">
            <table class="price-table">
                <tr><td class="price-name">Розробка індивідуального ескізу та консультація</td><td class="price-value">Безкоштовно</td></tr>
                <tr><td class="price-name">Міні-татуювання (до 5 см)</td><td class="price-value">від 1 500 грн</td></tr>
                <tr><td class="price-name">Контурні роботи середнього розміру (до 15 см)</td><td class="price-value">від 3 500 грн</td></tr>
                <tr><td class="price-name">Складне художнє тату (Дарк-фентезі, Графіка)</td><td class="price-value">від 5 000 грн</td></tr>
                <tr><td class="price-name">Повний сеанс роботи майстра (день, до 6 годин)</td><td class="price-value">8 000 грн</td></tr>
            </table>
        </div>
    </div>

    <div id="booking-tab" class="tab-section">
        <div class="booking-form-container">
            <h2>Записатись на сеанс</h2>
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            <form action="{{ route('appointment.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Твоє ім'я:</label>
                    <input type="text" name="client_name" required value="{{ Auth::check() ? Auth::user()->name : '' }}">
                </div>
                <div class="form-group">
                    <label>Телефон:</label>
                    <input type="text" name="phone" required placeholder="+38 (0__) ___-__-__">
                </div>
                
                <div class="form-group">
                    <label>Обери майстра (необов'язково):</label>
                    <!-- Динамічний список майстрів у формі -->
                    <select name="preferred_master" style="cursor: pointer;">
                        <option value="">-- Будь-який вільний майстер --</option>
                        @foreach($masters as $m)
                            <option value="{{ $m->name }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Опиши ідею тату (стиль, місце, розмір):</label>
                    <textarea name="idea_description" rows="5" required placeholder="Місце нанесення, приблизний розмір та стиль..."></textarea>
                </div>
                <button type="submit">Надіслати заявку</button>
            </form>
        </div>
    </div>

    <div id="imageModal" class="modal">
        <span class="close-modal">&times;</span>
        <img class="modal-content" id="expandedImg">
        <div id="caption"></div>
    </div>

    <script>
        function openTab(evt, tabName) {
            var sections = document.getElementsByClassName("tab-section");
            for (var i = 0; i < sections.length; i++) {
                sections[i].classList.remove("active");
            }

            var buttons = document.getElementsByClassName("tab-btn");
            for (var i = 0; i < buttons.length; i++) {
                buttons[i].classList.remove("active");
            }

            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        var modal = document.getElementById("imageModal");
        var modalImg = document.getElementById("expandedImg");
        var captionText = document.getElementById("caption");
        var images = document.querySelectorAll(".portfolio-image");
        
        images.forEach(function(img) {
            img.onclick = function() {
                if(this.src) {
                    modal.style.display = "block";
                    modalImg.src = this.src;
                    captionText.innerHTML = this.alt;
                }
            }
        });

        document.getElementsByClassName("close-modal")[0].onclick = function() { modal.style.display = "none"; }
        modal.onclick = function(event) { if (event.target !== modalImg) { modal.style.display = "none"; } }
    </script>
</body>
</html>