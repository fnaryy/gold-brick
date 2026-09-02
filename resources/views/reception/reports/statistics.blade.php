<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Статистика — {{ $monthLabel }} · Голд Брикс</title>
    <style>
        @page { margin: 16mm; }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Manrope', 'Segoe UI', Arial, sans-serif;
            color: #1d2940;
            background: #eef2f7;
        }

        .sheet {
            max-width: 780px;
            margin: 24px auto;
            padding: 40px 44px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px -12px rgba(29, 41, 64, 0.18);
        }

        .brand {
            display: block;
            width: 260px;
            max-width: 70%;
            height: auto;
            margin: 0 auto 22px;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 22px;
            text-align: center;
        }

        .subtitle {
            margin: 0 0 32px;
            text-align: center;
            font-size: 12px;
            color: #5b6b82;
        }

        h2 {
            margin: 32px 0 12px;
            padding-bottom: 5px;
            font-size: 15px;
            border-bottom: 2px solid #1d2940;
        }

        .totals {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 20px;
        }

        .totals .cell {
            padding: 12px 14px;
            border: 1px solid #d8dee9;
            border-radius: 8px;
        }

        .totals .cell .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #5b6b82;
        }

        .totals .cell .value {
            margin-top: 2px;
            font-size: 20px;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 6px 8px;
            text-align: left;
            border-bottom: 1px solid #d8dee9;
        }

        th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #5b6b82;
        }

        td.num, th.num { text-align: right; white-space: nowrap; }

        tr.total td {
            font-weight: 700;
            border-top: 2px solid #1d2940;
            border-bottom: none;
        }

        .muted { color: #9aa7b8; }

        section { break-inside: avoid; }

        .toolbar {
            max-width: 780px;
            margin: 0 auto 4px;
            text-align: right;
        }

        .btn {
            display: inline-block;
            padding: 9px 18px;
            font: inherit;
            font-weight: 600;
            color: #fff;
            background: #ee6c4d;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }

        @media print {
            body { background: #fff; }
            .sheet { margin: 0; padding: 0; max-width: none; box-shadow: none; border-radius: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <button type="button" class="btn" onclick="window.print()">Печать</button>
    </div>

    <div class="sheet">
        <img class="brand" src="{{ asset('img/logo-footer.png') }}" alt="Голд Брикс">

        <h1>Статистика за {{ $monthLabel }}</h1>
        <p class="subtitle">Сформировано {{ now()->format('d.m.Y в H:i') }}</p>

        <section>
            <h2>Итоги месяца</h2>
            <div class="totals">
                <div class="cell">
                    <div class="label">Выручка за месяц</div>
                    <div class="value">{{ number_format($revenue, 0, ',', ' ') }} ₽</div>
                </div>
                <div class="cell">
                    <div class="label">Посетителей</div>
                    <div class="value">{{ number_format($visitors, 0, ',', ' ') }}</div>
                </div>
                <div class="cell">
                    <div class="label">Продаж (чеков)</div>
                    <div class="value">{{ number_format($count, 0, ',', ' ') }}</div>
                </div>
                <div class="cell">
                    <div class="label">Средний чек</div>
                    <div class="value">{{ number_format($avgCheck, 0, ',', ' ') }} ₽</div>
                </div>
            </div>
        </section>

        <section>
            <h2>По услугам</h2>
            <table>
                <thead>
                    <tr>
                        <th>Услуга</th>
                        <th class="num">Продаж</th>
                        <th class="num">Посетителей</th>
                        <th class="num">Выручка</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($serviceRows as $row)
                        <tr>
                            <td>{{ $row->service_name ?: '—' }}</td>
                            <td class="num">{{ number_format((int) $row->sales_count, 0, ',', ' ') }}</td>
                            <td class="num">{{ number_format((int) $row->visitors, 0, ',', ' ') }}</td>
                            <td class="num">{{ number_format((int) $row->revenue, 0, ',', ' ') }} ₽</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">Продаж за месяц нет.</td></tr>
                    @endforelse

                    @if (count($serviceRows) > 0)
                        <tr class="total">
                            <td>Итого</td>
                            <td class="num">{{ number_format($count, 0, ',', ' ') }}</td>
                            <td class="num">{{ number_format($visitors, 0, ',', ' ') }}</td>
                            <td class="num">{{ number_format($revenue, 0, ',', ' ') }} ₽</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </section>

        <section>
            <h2>По способу оплаты</h2>
            <table>
                <thead>
                    <tr>
                        <th>Способ</th>
                        <th class="num">Продаж</th>
                        <th class="num">Выручка</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $p)
                        <tr>
                            <td>{{ $p['label'] }}</td>
                            <td class="num">{{ number_format($p['sales_count'], 0, ',', ' ') }}</td>
                            <td class="num">{{ number_format($p['revenue'], 0, ',', ' ') }} ₽</td>
                        </tr>
                    @endforeach
                    <tr class="total">
                        <td>Итого</td>
                        <td class="num">{{ number_format($count, 0, ',', ' ') }}</td>
                        <td class="num">{{ number_format($revenue, 0, ',', ' ') }} ₽</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Выручка по дням</h2>
            <table>
                <thead>
                    <tr>
                        <th>Дата</th>
                        <th>День</th>
                        <th class="num">Выручка</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($days as $day)
                        <tr>
                            <td>{{ $day['date'] }}</td>
                            <td>{{ $day['weekday'] }}</td>
                            <td class="num">
                                @if ($day['revenue'] > 0)
                                    {{ number_format($day['revenue'], 0, ',', ' ') }} ₽
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr class="total">
                        <td colspan="2">Итого</td>
                        <td class="num">{{ number_format($revenue, 0, ',', ' ') }} ₽</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
