<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Test By Abdullah</title>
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
        .hostcry-tag {
            position: fixed;
            top: 0;
            right: 1.75rem;
            z-index: 5;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .hostcry-tag::before {
            content: "";
            width: 1px;
            height: 1.35rem;
            background: #9a3412;
        }
        .hostcry-tag span {
            padding: 0.55rem 0.75rem 0.7rem;
            background: #1c1917;
            color: #f6f3ee;
            font-family: ui-sans-serif, system-ui, sans-serif;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 10px 22px rgba(28, 25, 23, 0.14);
        }
        .hostcry-tag em {
            font-family: Georgia, "Times New Roman", serif;
            font-style: italic;
            font-weight: 500;
            letter-spacing: 0;
            text-transform: none;
            color: #fdba74;
        }
        @media (max-width: 640px) {
            .hostcry-tag { right: 0.85rem; }
            .hostcry-tag::before { height: 0.85rem; }
        }
    </style>
</head>
<body>
    <p class="hostcry-tag"><span>Host<em>Cry</em></span></p>
    <main>
        <p class="mark">Hostcry Apps</p>
        <h1>Laravel is running in second PR.</h1>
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
