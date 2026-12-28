<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Спортен календар</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6f8;
            color: #172b3a;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #102a3a;
            color: white;
        }

        .header-content {
            width: min(1100px, 92%);
            min-height: 76px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            color: white;
            font-size: 21px;
            font-weight: bold;
            text-decoration: none;
        }

        .login {
            padding: 10px 18px;
            border: 1px solid #a9d8c8;
            border-radius: 8px;
            color: white;
            text-decoration: none;
        }

        .main {
            width: min(1100px, 92%);
            margin: 48px auto;
        }

        .intro {
            margin-bottom: 32px;
        }

        .eyebrow {
            color: #27765f;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        h1 {
            max-width: 700px;
            margin: 12px 0;
            font-size: clamp(32px, 5vw, 52px);
            line-height: 1.1;
        }

        .intro p {
            max-width: 620px;
            color: #526574;
            font-size: 18px;
            line-height: 1.6;
        }

        .section-heading {
            margin: 40px 0 18px;
            font-size: 25px;
        }

        .events {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .event-card {
            padding: 22px;
            border: 1px solid #e1e8eb;
            border-radius: 14px;
            background: white;
            box-shadow: 0 8px 24px rgba(16, 42, 58, 0.06);
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .sport {
            padding: 7px 11px;
            border-radius: 20px;
            background: #e6f4ee;
            color: #21664f;
            font-size: 14px;
            font-weight: bold;
        }

        .duration {
            color: #62727e;
            font-size: 13px;
        }

        .event-card h3 {
            margin: 20px 0;
            font-size: 21px;
        }

        .event-info {
            margin: 10px 0;
            color: #526574;
            line-height: 1.5;
        }

        .event-info strong {
            color: #172b3a;
        }

        .description {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #edf0f2;
            color: #526574;
            line-height: 1.5;
        }

        .empty {
            padding: 28px;
            border-radius: 12px;
            background: white;
            color: #526574;
        }

        .filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            align-items: end;
            gap: 14px;
            margin: 28px 0;
            padding: 20px;
            border: 1px solid #e1e8eb;
            border-radius: 14px;
            background: white;
        }

        .filter-field label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: bold;
        }

        .filter-field input,
        .filter-field select {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5da;
            border-radius: 7px;
            background: white;
        }

        .filter-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .filter-submit {
            padding: 10px 16px;
            border: 0;
            border-radius: 7px;
            background: #21664f;
            color: white;
            cursor: pointer;
        }

        .filter-reset {
            color: #526574;
            text-decoration: none;
        }

        .event-image {
            width: 100%;
            height: 190px;
            margin-bottom: 18px;
            border-radius: 9px;
            object-fit: cover;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .register {
            padding: 10px 18px;
            border-radius: 8px;
            background: #21664f;
            color: white;
            text-decoration: none;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-actions form {
            margin: 0;
        }

        .register {
            padding: 10px 18px;
            border-radius: 8px;
            background: #21664f;
            color: white;
            text-decoration: none;
        }

        .logout-button {
            padding: 10px 18px;
            border: 1px solid #a9d8c8;
            border-radius: 8px;
            background: transparent;
            color: white;
            font: inherit;
            cursor: pointer;
        }

        @media (max-width: 600px) {
            .header-content {
                min-height: 68px;
            }

            .brand {
                font-size: 17px;
            }

            .main {
                margin-top: 32px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <a class="brand" href="{{ route('home') }}">Спортен календар</a>

            @guest
                <div class="header-actions">
                    <a class="login" href="{{ route('login') }}">Вход</a>
                    <a class="register" href="{{ route('register') }}">Регистрация</a>
                </div>
            @endguest

            @auth
                <div class="header-actions">
                    <a class="login" href="{{ route('dashboard') }}">Табло</a>

                    @if (auth()->user()->is_admin)
                        <a class="register" href="{{ route('admin.dashboard') }}">Администрация</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit">Изход</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="main">
        <section class="intro">
            <span class="eyebrow">СПОРТНИ СЪБИТИЯ В БЪЛГАРИЯ</span>
            <h1>Намери събитие. Бъди част от играта.</h1>
            <p>Разгледай предстоящи турнири, срещи и състезания, организирани от спортни клубове и организации.</p>
        </section>
        
        <form method="GET" action="{{ route('home') }}" class="filters">
            <div class="filter-field">
                <label for="date">Дата на провеждане</label>
                <input id="date" name="date" type="date" value="{{ request('date') }}">
            </div>

            <div class="filter-field">
                <label for="sport_id">Спорт</label>
                <select id="sport_id" name="sport_id">
                    <option value="">Всички спортове</option>
                    @foreach ($sports as $sport)
                        <option value="{{ $sport->id }}" @selected(request('sport_id') == $sport->id)>
                            {{ $sport->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="organizer_id">Организатор</label>
                <select id="organizer_id" name="organizer_id">
                    <option value="">Всички организатори</option>
                    @foreach ($organizers as $organizer)
                        <option value="{{ $organizer->id }}" @selected(request('organizer_id') == $organizer->id)>
                            {{ $organizer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="filter-submit">Търси</button>
                <a href="{{ route('home') }}" class="filter-reset">Изчисти</a>
            </div>
        </form>

        <h2 class="section-heading">
            {{ $isFiltered ? 'Резултати от търсенето' : 'Последно добавени събития' }}
        </h2>

        <section class="events">
            @forelse ($events as $event)
                <article class="event-card">
                    @if ($event->image_path)
                    <img
                        src="{{ asset('storage/' . $event->image_path) }}"
                        alt="{{ $event->title }}"
                        class="event-image"
                    >
                    @endif
                    <div class="card-top">
                        <span class="sport">{{ $event->sport->name }}</span>
                        <span class="duration">{{ $event->duration_minutes }} минути</span>
                    </div>

                    <h3>{{ $event->title }}</h3>

                    <p class="event-info">
                        <strong>Дата и час:</strong>
                        {{ $event->starts_at->format('d.m.Y H:i') }}
                    </p>

                    <p class="event-info">
                        <strong>Организатор:</strong>
                        {{ $event->organizer->name }}
                    </p>

                    @if ($event->description)
                        <p class="description">{{ $event->description }}</p>
                    @endif
                </article>
            @empty
                <p class="empty">
                    {{ $isFiltered ? 'Няма събития, които отговарят на търсенето.' : 'Все още няма добавени събития.' }}
                </p>
            @endforelse
        </section>
    </main>
</body>
</html>