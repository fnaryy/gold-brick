<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>@yield('title', 'COLD Bricks')</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f6f4ee;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1f2933;
        }
        .wrapper { max-width: 600px; margin: 0 auto; padding: 24px 16px; }
        .card { background: #ffffff; border-radius: 18px; overflow: hidden; box-shadow: 0 8px 24px rgba(31, 41, 51, 0.08); }
        .header {
            background: linear-gradient(135deg, #cfe9ff 0%, #c9f2e3 100%);
            padding: 28px 32px;
            text-align: center;
        }
        .header h1 { margin: 0; font-size: 22px; letter-spacing: 0.04em; text-transform: uppercase; color: #1f2933; }
        .header .tagline { margin-top: 6px; font-size: 13px; color: #4b5563; }
        .content { padding: 28px 32px 32px; line-height: 1.55; font-size: 15px; }
        .content h2 { font-size: 18px; margin: 0 0 14px; color: #1f2933; }
        .details { margin: 16px 0 18px; padding: 16px 18px; background: #f9fafb; border-radius: 12px; }
        .details p { margin: 4px 0; font-size: 14px; }
        .details strong { color: #1f2933; }
        .footer { text-align: center; font-size: 12px; color: #9ca3af; padding: 18px 0 0; }
        a { color: #2563eb; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <h1>COLD Bricks</h1>
                <div class="tagline">Музей конструктора и образовательная экосистема для детей</div>
            </div>
            <div class="content">
                @yield('content')
            </div>
        </div>
        <div class="footer">
            © {{ now()->year }} COLD Bricks
        </div>
    </div>
</body>
</html>
