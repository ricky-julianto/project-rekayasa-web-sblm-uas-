<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk HOLLOW.MARCH</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #222;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #222;
            color: white;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA PRODUK</h2>
    <p>HOLLOW.MARCH</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Tanggal Ditambahkan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($products as $product)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $product->nama_produk }}</td>
                    <td>{{ $product->kategori ?? '-' }}</td>
                    <td>Rp {{ number_format((float) $product->harga, 0, ',', '.') }}</td>
                    <td>{{ $product->status }}</td>
                    <td>{{ $product->created_at ? $product->created_at->format('d-m-Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>