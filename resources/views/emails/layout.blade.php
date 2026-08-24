<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>@yield('title', 'Голд Брикс')</title>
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
            background: linear-gradient(135deg, #fff3cf 0%, #f4c52d 100%);
            padding: 26px 32px 22px;
            text-align: center;
        }
        .logo-plate { display: inline-block; background: #3a3a3c; border-radius: 16px; padding: 14px 22px; }
        .header img { display: block; margin: 0 auto; max-width: 240px; height: auto; }
        .header .tagline { margin-top: 12px; font-size: 13px; color: #6b5a12; }
        .content { padding: 28px 32px 32px; line-height: 1.55; font-size: 15px; }
        .content h2 { font-size: 18px; margin: 0 0 14px; color: #1f2933; }
        .details { margin: 16px 0 18px; padding: 16px 18px; background: #fdf7e3; border-left: 4px solid #f4c52d; border-radius: 12px; }
        .details p { margin: 4px 0; font-size: 14px; }
        .details strong { color: #1f2933; }
        .footer { text-align: center; font-size: 12px; color: #9ca3af; padding: 20px 0 0; }
        .footer img { height: 20px; width: auto; vertical-align: middle; margin-right: 6px; opacity: 0.85; }
        a { color: #b8860b; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <div class="logo-plate" style="display:inline-block; background:#3a3a3c; border-radius:16px; padding:14px 22px;">
                    <img src="{{ asset('img/logo-footer.png') }}" alt="Голд Брикс" width="220" height="64">
                </div>
                <div class="tagline">Музей конструктора и образовательная экосистема для детей</div>
            </div>
            <div class="content">
                @yield('content')
            </div>
        </div>
        <div class="footer">
            <img src="{{ asset('img/kubik.png') }}" alt="" width="20" height="18">© {{ now()->year }} Голд Брикс
        </div>
    </div>
</body>
</html>
