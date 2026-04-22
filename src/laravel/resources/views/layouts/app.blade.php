<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel MVC Tutorial</title>
    <style>
        :root {
            --base: #16324f;
            --accent: #f26b38;
            --light: #f5f1e8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Hiragino Sans", "Yu Gothic", sans-serif;
            color: var(--base);
            background:
                linear-gradient(135deg, var(--base) 0 18%, transparent 18%),
                linear-gradient(180deg, var(--light) 0%, #ebe5da 100%);
            min-height: 100vh;
        }

        .container {
            width: min(860px, calc(100% - 32px));
            margin: 0 auto;
            padding-bottom: 40px;
        }

        header {
            padding: 40px 0 24px;
        }

        .brand {
            display: inline-block;
            text-decoration: none;
            color: var(--light);
            background: var(--base);
            padding: 18px 22px;
            border-left: 8px solid var(--accent);
            border-radius: 20px;
            box-shadow: 0 18px 40px rgba(22, 50, 79, 0.22);
        }

        .brand small {
            display: block;
            color: var(--light);
            opacity: 0.8;
            margin-bottom: 8px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .brand h1 {
            margin: 0;
            font-size: 34px;
            line-height: 1.2;
        }

        .card {
            background: #fffdf9;
            border: 3px solid var(--base);
            border-radius: 22px;
            padding: 24px;
            box-shadow: 12px 12px 0 rgba(22, 50, 79, 0.12);
            margin-bottom: 20px;
        }

        .topbar,
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .topbar {
            border-left: 10px solid var(--accent);
        }

        h2 {
            margin: 0 0 8px;
            font-size: 28px;
            line-height: 1.2;
        }

        .button,
        button {
            display: inline-block;
            border: none;
            border-radius: 999px;
            background: var(--accent);
            color: var(--light);
            text-decoration: none;
            padding: 11px 18px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: inset 0 -2px 0 rgba(0, 0, 0, 0.12);
            cursor: pointer;
        }

        .button.secondary {
            background: var(--light);
            color: var(--base);
            border: 2px solid var(--base);
        }

        .button.danger,
        button.danger {
            background: var(--base);
            color: var(--light);
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            border: 2px solid var(--base);
            border-radius: 12px;
            padding: 12px 14px;
            font: inherit;
            background: #fffdf9;
        }

        textarea {
            min-height: 180px;
            resize: vertical;
        }

        .field {
            margin-bottom: 18px;
        }

        .help,
        .muted {
            color: var(--base);
            opacity: 0.75;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 16px;
            margin-bottom: 18px;
            border: 2px solid var(--base);
            font-weight: 700;
        }

        .alert.success {
            background: var(--light);
            color: var(--base);
            border-left: 10px solid var(--accent);
        }

        .alert.error {
            background: #fffdf9;
            color: var(--base);
            border-left: 10px solid var(--accent);
        }

        .post-list {
            display: grid;
            gap: 18px;
        }

        .post-item h2 {
            margin: 0 0 10px;
            font-size: 26px;
        }

        .post-item p {
            margin: 0 0 16px;
            line-height: 1.7;
            white-space: pre-wrap;
        }

        .code-block {
            margin: 0;
            padding: 18px;
            border-radius: 16px;
            background: var(--base);
            color: var(--light);
            overflow-x: auto;
            line-height: 1.6;
        }

        code {
            background: rgba(22, 50, 79, 0.08);
            padding: 2px 6px;
            border-radius: 6px;
        }

        .api-card {
            margin-bottom: 0;
        }

        .post-item {
            position: relative;
            overflow: hidden;
        }

        .post-item::before {
            content: "";
            position: absolute;
            inset: 0 auto 0 0;
            width: 10px;
            background: var(--accent);
        }

        form.inline {
            display: inline;
        }

        ul {
            margin: 10px 0 0;
            padding-left: 20px;
        }

        @media (max-width: 640px) {
            .brand {
                width: 100%;
            }

            .brand h1 {
                font-size: 28px;
            }

            .card {
                padding: 20px;
                box-shadow: 8px 8px 0 rgba(22, 50, 79, 0.12);
            }

            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <a href="{{ route('posts.index') }}" class="brand">
                <small>Laravel MVC tutorial</small>
                <h1>かんたん投稿アプリ</h1>
            </a>
        </header>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                <strong>入力内容を確認してください。</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
