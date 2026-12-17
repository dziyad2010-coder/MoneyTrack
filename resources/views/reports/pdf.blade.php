
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan MoneyTrack</title>

    <style>
        @page {
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            border-bottom: 3px solid #FF5A09;
            padding-bottom: 12px;
        }

        h1 {
            color: #FF5A09;
            font-size: 26px;
            margin-bottom: 5px;
        }

        h3 {
            color: #FFFFFF;
        }

        p {
            line-height: 1.6;
        }

        .summary {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }

        .summary td {
            width: 33.33%;
            padding: 12px;
            border: 1px solid #ddd;
        }

        .summary strong {
            display: block;
            margin-bottom: 8px;
        }

        .amount {
            font-size: 14px;
            font-weight: bold;
        }

        .income {
            color: green;
        }

        .expense {
            color: #d93636;
        }

        .balance {
            color: #FF5A09;
        }

        table.transactions {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .transactions th,
        .transactions td {
            border: 1px solid #ddd;
            padding: 9px;
            text-align: left;
        }

        .transactions th {
            background-color: #FFFFFF;
            color: white;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            color: #777;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>MoneyTrack.</h1>
        <h3>Laporan Keuangan</h3>
    </div>

    <p>
        <strong>Nama Pengguna:</strong>
        {{ auth()->user()->name }}
    </p>

    <p>
        <strong>Periode:</strong>
        {{ $validated['start_date'] }}
        sampai
        {{ $validated['end_date'] }}
    </p>

    <table class="summary">
        <tr>
            <td>
                <strong>Total Pemasukan</strong>

                <span class="amount income">
                    Rp {{ number_format((float) $income, 0, ',', '.') }}
                </span>
            </td>

            <td>
                <strong>Total Pengeluaran</strong>

                <span class="amount expense">
                    Rp {{ number_format((float) $expense, 0, ',', '.') }}
                </span>
            </td>

            <td>
                <strong>Saldo</strong>

                <span class="amount balance">
                    Rp {{ number_format((float) $balance, 0, ',', '.') }}
                </span>
            </td>
        </tr>
    </table>

    <h3>Detail Transaksi</h3>

    <table class="transactions">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($transactions as $transaction)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $transaction->name }}</td>

                    <td>{{ $transaction->category }}</td>

                    <td>
                        {{ $transaction->transaction_date->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>

                    <td>
                        Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="6" style="text-align: center;">
                        Tidak ada transaksi.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div class="footer">
        Laporan ini dibuat secara otomatis oleh MoneyTrack.
        <br>
        Kelola keuangan dengan lebih mudah dan teratur.
    </div>

</body>
</html>
