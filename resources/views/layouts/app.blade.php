<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Меридиан Банк — финансовые калькуляторы')</title>

    <meta name="description" content="@yield('meta_description', 'Онлайн-калькуляторы Меридиан Банка: расчёт ипотеки, автокредита, потребительского кредита и пенсионных накоплений. Ежемесячный платёж, переплата и необходимый доход за пару секунд.')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Меридиан Банк">
    <meta property="og:title" content="@yield('title', 'Меридиан Банк — финансовые калькуляторы')">
    <meta property="og:description" content="@yield('meta_description', 'Онлайн-калькуляторы Меридиан Банка: ипотека, автокредит, потребительский кредит и пенсионные накопления.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "FinancialService",
        "name": "Меридиан Банк",
        "description": "Онлайн-сервис финансовых калькуляторов: ипотека, автокредит, потребительский кредит и пенсионные накопления.",
        "url": "{{ url('/') }}",
        "areaServed": "RU",
        "availableLanguage": "ru"
    }
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="mb-logo">М</span> Меридиан Банк
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
                    aria-controls="nav" aria-expanded="false" aria-label="Открыть меню навигации">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-grid"></i> Калькуляторы
                        </a>
                    </li>
                    @if (auth()->check())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('my.calculations') ? 'active' : '' }}" href="{{ route('my.calculations') }}">
                                <i class="bi bi-clock-history"></i> Мои расчёты
                            </a>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-shield-lock"></i> Админка
                                </a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">
                                            <i class="bi bi-box-arrow-right"></i> Выйти
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Войти</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-gold btn-sm px-3" href="{{ route('register') }}">Регистрация</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    @if (session('status'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="mb-footer mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span>© {{ date('Y') }} Меридиан Банк.</span>
            <span class="small">Расчёты носят справочный характер и не являются публичной офертой.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    @stack('scripts')

@if (config('services.metrika_id'))
        <script type="text/javascript">
            (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
            (window,document,"script","https://mc.yandex.ru/metrika/tag.js","ym");
            ym({{ config('services.metrika_id') }}, "init", {clickmap:true, trackLinks:true, accurateTrackBounce:true});
        </script>
        <noscript><div><img src="https://mc.yandex.ru/watch/{{ config('services.metrika_id') }}" style="position:absolute; left:-9999px;" alt=""></div></noscript>
    @endif

</body>
</html>
