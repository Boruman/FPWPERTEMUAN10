<!DOCTYPE html>
<html>
<head>
    <title>Rekap Mutasi Stok Bulanan</title>
    <style>
        @page { margin: 40px 30px; }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            font-size: 12px;
            color: #2d2d2d;
        }

        /* ===== HEADER ===== */
        .header {
            text-align: center;
            border-bottom: 3px double #444;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header .logo {
            font-weight: bold;
            font-size: 26px;
            color: #1f4e79;
            margin-bottom: 3px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            color: #000;
            letter-spacing: 0.5px;
        }

        .header h4 {
            margin: 4px 0 0 0;
            font-size: 14px;
            font-weight: normal;
            color: #555;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #bbb;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #1f4e79;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* ===== FOOTER DATE ===== */
        .date {
            text-align: right;
            margin-top: 30px;
            font-size: 12px;
        }

        /* ===== SIGNATURE SECTION ===== */
        .signature-section {
            margin-top: 70px;
            text-align: center;
            font-size: 12px;
        }

        .signature-section strong {
            display: block;
            margin-bottom: 60px;
        }

        .signature-line {
            display: inline-block;
            border-top: 1px solid #000;
            padding-top: 4px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* ===== FOOTER STYLE ===== */
        footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="logo">GS</div>
        <h2>PT. Gudang Syafiq</h2>
        <h4>Rekap Mutasi Stok Bulanan</h4>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Unit</th>
                <th>Jenis</th>
                <th>Informasi</th>
                <th>Jumlah</th>
                <th>Produsen</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->product_name }}</td>
                <td>{{ $p->unit }}</td>
                <td>{{ $p->type }}</td>
                <td>{{ $p->information }}</td>
                <td>{{ $p->qty }}</td>
                <td>{{ $p->producer }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- DATE -->
    <div class="date">
        Karawang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    </div>

    <!-- SIGNATURE SECTION -->
    <div class="signature-section">
        <strong>Kepala Gudang</strong>
        <div class="signature-line">(___________________)</div><br>
        <span>NIP. ......................</span>
    </div>

    <!-- FOOTER -->
    <footer>
        <em>Dicetak secara otomatis oleh sistem gudang PT. Gudang Syafiq</em>
    </footer>

</body>
</html>
