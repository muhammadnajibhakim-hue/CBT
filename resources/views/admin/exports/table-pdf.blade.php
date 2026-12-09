<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #15342b;
            margin: 24px;
        }

        .header {
            border-bottom: 2px solid #087a55;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .company {
            font-size: 14px;
            font-weight: bold;
            color: #087a55;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            color: #0a211a;
            margin: 4px 0 2px;
        }

        .meta {
            font-size: 10px;
            color: #64756f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th {
            background-color: #0b2e22;
            color: #ffffff;
            text-align: left;
            padding: 8px 10px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        td {
            border-bottom: 1px solid #dde6e1;
            padding: 7px 10px;
            vertical-align: top;
        }

        tr:nth-child(even) td {
            background-color: #f6f8f7;
        }

        .empty {
            text-align: center;
            color: #64756f;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">PT Cibedug 3 Sejahtera</div>
        <div class="title">{{ $title }}</div>
        <div class="meta">Dicetak pada: {{ $printedAt }} | Total data: {{ count($rows) }}</div>
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}" class="empty">Belum ada data yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
