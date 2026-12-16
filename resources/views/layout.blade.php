
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Student Portal</title>

    <style>
        :root {
            color-scheme: light;
            --bg-blue: #dbeafe;
            --bg-purple: #e0e7ff;
            --bg-light: #f3e8ff;
            --card: #ffffff;
            --text: #243447;
            --muted: #718096;
            --line: #dce3eb;
            --primary: #2563eb;
            --secondary: #7c3aed;
            --danger: #dc4545;
        }

        * {
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
        }

        body {
            margin: 0;
            width: 100%;
            min-height: 100vh;
            background: linear-gradient(
                135deg,
                var(--bg-blue) 0%,
                var(--bg-purple) 50%,
                var(--bg-light) 100%
            );
            background-attachment: fixed;
            color: var(--text);
            font: 1rem/1.6 system-ui, sans-serif;
            overflow-x: hidden;
        }

        /* HEADER */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            width: 100%;
            padding: .8rem clamp(1rem, 4vw, 2rem);
            background: #ffffff;
            border-bottom: 1px solid var(--line);
        }

        header strong {
            font-size: 1.1rem;
            color: var(--text);
        }

        header form {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: .75rem;
            margin: 0;
        }

        header form span {
            overflow-wrap: anywhere;
        }

        /* MAIN CONTENT */
        main {
            width: calc(100% - 2rem);
            max-width: 30rem;
            min-width: 0;
            margin: 2rem auto;
            padding: clamp(1rem, 4vw, 2rem);
            background: #ffffff;
            color: var(--text);
            border: 1px solid rgba(220, 227, 235, .9);
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(59, 91, 150, .10);
        }

        /* WIDE PAGES */
        main.wide {
            width: calc(100% - 2rem);
            max-width: 90rem;
        }

        /* FULL WIDTH LOGIN PAGE */
        main.full {
            width: 100%;
            max-width: none;
            min-height: calc(100vh - 58px);
            margin: 0;
            padding: 0;
            border: none;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        h1, h2, h3 {
            color: var(--text);
        }

        /* FORM ELEMENTS */
        input,
        select,
        textarea {
            width: 100%;
            max-width: 100%;
            padding: .75rem .9rem;
            margin: .3rem 0 .8rem;
            font: inherit;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #ffffff;
            color: var(--text);
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
        }

        /* BUTTONS */
        button,
        .button {
            padding: .7rem 1rem;
            background: linear-gradient(
                135deg,
                var(--primary),
                var(--secondary)
            );
            border: none;
            border-radius: 10px;
            color: #ffffff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        button:hover,
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(79, 70, 229, .2);
        }

        button:disabled {
            opacity: .7;
            cursor: not-allowed;
            transform: none;
        }

        button.danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        header button,
        td button,
        .toolbar button {
            width: auto;
            margin: 0;
        }

        a {
            color: #4f46e5;
            font-weight: 600;
        }

        .button {
            display: inline-block;
            text-decoration: none;
        }

        /* TOOLBAR */
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            margin: 1rem 0;
        }

        .toolbar input {
            flex: 1;
            min-width: min(14rem, 100%);
            width: auto;
            margin: 0;
        }

        .toolbar select {
            width: 12rem;
            margin: 0;
        }

        /* TABLES */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }

        th,
        td {
            padding: .8rem;
            text-align: left;
            vertical-align: top;
            border-bottom: 1px solid #e5e7eb;
            color: var(--text);
        }

        th {
            background: linear-gradient(
                135deg,
                #eff6ff,
                #f3e8ff
            );
            font-weight: 700;
        }

        tr:hover td {
            background: #f8faff;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .5rem;
        }

        .actions form {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            margin: 0;
        }

        /* MESSAGES */
        .error {
            color: #b91c1c;
        }

        .success {
            color: #047857;
            font-weight: 600;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            header {
                padding: .8rem 1rem;
            }

            main,
            main.wide {
                width: calc(100% - 1.5rem);
                margin: 1rem auto;
                padding: 1.25rem;
            }

            main.full {
                width: 100%;
                margin: 0;
                padding: 0;
            }
        }

        @media (max-width: 480px) {
            header {
                align-items: flex-start;
                gap: .5rem;
            }

            header form {
                width: 100%;
                justify-content: space-between;
            }

            header form span {
                font-size: .85rem;
            }

            main,
            main.wide {
                width: calc(100% - 1rem);
                margin: .5rem auto;
                padding: 1rem;
                border-radius: 12px;
            }

            main.full {
                width: 100%;
                margin: 0;
                padding: 0;
                border-radius: 0;
            }

            .toolbar {
                flex-direction: column;
            }

            .toolbar input,
            .toolbar select {
                width: 100%;
            }

            th,
            td {
                padding: .6rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<header>
    <strong>Student Portal</strong>

    @auth
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <span>
                {{ auth()->user()->name }}
                ({{ auth()->user()->role }})
            </span>

            <button type="submit">Log out</button>
        </form>
    @endauth
</header>

<main class="@yield('size')">

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    @yield('content')

</main>

</body>
</html>
