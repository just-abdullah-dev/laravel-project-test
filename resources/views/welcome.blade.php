<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel on Hostcry</title>
    <style>
        :root { color-scheme: light; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Georgia, "Times New Roman", serif;
            background: #f6f3ee;
            color: #1c1917;
        }
        main {
            width: min(32rem, calc(100% - 2rem));
            padding: 2rem;
            background: #fff;
            border: 1px solid #e7e0d6;
            border-radius: 16px;
        }
        p { line-height: 1.5; }
        .mark {
            margin: 0;
            font-family: ui-sans-serif, system-ui, sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #9a3412;
        }
        h1 { margin: 0.4rem 0 0.75rem; font-size: 2rem; font-weight: 500; }
        dl {
            display: grid;
            grid-template-columns: 7rem 1fr;
            gap: 0.4rem 1rem;
            margin: 1.5rem 0 0;
            font-family: ui-sans-serif, system-ui, sans-serif;
            font-size: 0.95rem;
        }
        dt { color: #78716c; }
        dd { margin: 0; }
    </style>
</head>
<body>
    <main>
        <p class="mark">Hostcry Apps</p>
        <h1>Laravel is running.</h1>
        <p>This page is a basic Laravel app. If you can see it on your Hostcry URL, Laravel can be deployed on the beta platform.</p>
        <dl>
            <dt>Laravel</dt>
            <dd>{{ $laravel }}</dd>
            <dt>PHP</dt>
            <dd>{{ $php }}</dd>
            <dt>Health</dt>
            <dd><a href="{{ url('/up') }}">/up</a></dd>
        </dl>
    </main>
</body>
</html>
