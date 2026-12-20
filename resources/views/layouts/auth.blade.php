<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · SecondBazzar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="auth">
    <aside class="auth-panel">
        <span class="circle circle-lg"></span>
        <span class="circle circle-md"></span>
        <span class="circle circle-sm"></span>

        <a href="{{ route('home') }}" class="brand">
            <span class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/></svg>
            </span>
            SecondBazzar
        </a>

        <div class="panel-content">
            @yield('panel')
        </div>

        <small class="panel-foot">&copy; {{ date('Y') }} SecondBazzar. All rights reserved.</small>
    </aside>

    <main class="auth-main">
        @yield('content')
    </main>
</div>
<script>
    // Sending the email can take a few seconds: show progress and stop double submits.
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            if (btn.disabled) return;
            setTimeout(function () { btn.disabled = true; }, 0);
            btn.dataset.label = btn.textContent;
            btn.textContent = btn.dataset.loading || 'Please wait...';
            btn.classList.add('is-loading');
        });
    });
</script>
</body>
</html>
