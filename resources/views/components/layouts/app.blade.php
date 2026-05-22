<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Psychologist appointments' }}</title>
    <style>
        body { margin: 0; font-family: Georgia, 'Times New Roman', serif; color: #223127; background: linear-gradient(135deg, #f5f0e6, #dce9df); }
        main { max-width: 920px; margin: 48px auto; padding: 32px; background: rgba(255, 255, 255, .82); border: 1px solid rgba(34, 49, 39, .12); border-radius: 28px; box-shadow: 0 24px 80px rgba(34, 49, 39, .12); }
        a { color: #2d6a4f; }
        label { display: block; margin: 16px 0 6px; font-weight: 700; }
        input, select, button { width: 100%; box-sizing: border-box; padding: 12px 14px; border-radius: 14px; border: 1px solid #b8c7ba; font: inherit; }
        button { margin-top: 18px; cursor: pointer; color: white; background: #2d6a4f; border: 0; font-weight: 700; }
        .nav { display: flex; justify-content: space-between; gap: 16px; align-items: center; margin-bottom: 28px; }
        .error { color: #9d0208; }
        .status { padding: 12px 14px; border-radius: 14px; background: #e2f3e9; color: #1b4332; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; }
        .card { padding: 18px; border-radius: 20px; background: #fff; border: 1px solid #d7e2d9; }
        .inline { display: inline; }
        .inline button { width: auto; padding: 8px 12px; margin-top: 0; }
    </style>
</head>
<body>
<main>
    @auth
        <div class="nav">
            <strong>{{ auth()->user()->name }}</strong>
            <form class="inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
            </form>
        </div>
    @endauth

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    {{ $slot }}
</main>
</body>
</html>
