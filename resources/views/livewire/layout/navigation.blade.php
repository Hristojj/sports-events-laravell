<nav class="sport-nav">
    <div class="sport-nav-inner">
        <a class="sport-brand" href="{{ route('home') }}">
            Спортен календар
        </a>

        <div class="sport-nav-links">
            <a class="sport-nav-link" href="{{ route('dashboard') }}">
                Табло
            </a>

            <a class="sport-nav-link" href="{{ route('home') }}">
                Събития
            </a>

            @if (auth()->user()->is_admin)
                <a class="sport-nav-link" href="{{ route('admin.dashboard') }}">
                    Администрация
                </a>
            @endif
        </div>

        <div class="sport-nav-account">
            <span>{{ auth()->user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sport-nav-logout" type="submit">
                    Изход
                </button>
            </form>
        </div>
    </div>
</nav>