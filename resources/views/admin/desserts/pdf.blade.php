<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu Dessert — Kelana©afe</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #2A231F;
            margin: 24px;
        }
        .header {
            border-bottom: 2px solid #A4482C;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #A4482C;
        }
        .meta {
            font-size: 10px;
            color: #6F635B;
            margin-top: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #E5D8CB;
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #F2EEE3;
            font-size: 10px;
            text-transform: uppercase;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">KELANA©AFE</div>
        <div class="meta">Laporan Data Menu Dessert Nusantara · Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;">ID</th>
                <th style="width: 22%;">Nama Dessert</th>
                <th style="width: 12%;">Kategori</th>
                <th style="width: 44%;">Komposisi</th>
                <th style="width: 16%;" class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($desserts as $item)
                <tr>
                    <td>{{ $item->id_dessert }}</td>
                    <td><strong>{{ $item->nama_dessert }}</strong></td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->komposisi }}</td>
                    <td class="text-right">{{ $item->harga_format }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>