<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Portal</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #eef2f6; color: #14263d; margin: 0; }
        main { max-width: 32rem; margin: 3rem auto; padding: 1.5rem; background: #fff; border-top: 6px solid #1d4f91; }
        input, select, textarea, button { box-sizing: border-box; width: 100%; padding: .65rem; margin: .25rem 0 .9rem; font: inherit; }
        button { background: #1d4f91; color: #fff; border: 0; cursor: pointer; }
        .error { color: #a4161a; }
    </style>
</head>
<body>
<main>
    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif
    @yield('content')
</main>
</body>
</html>