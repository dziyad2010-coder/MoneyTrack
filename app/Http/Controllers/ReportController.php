<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Download laporan keuangan dalam bentuk PDF.
     */
    public function export(Request $request)
    {
        // Validasi tanggal laporan
        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date'
            ],
        ]);

        // Mengambil transaksi milik pengguna yang sedang login
        $transactions = auth()->user()
            ->transactions()
            ->whereBetween('transaction_date', [
                $validated['start_date'],
                $validated['end_date']
            ])
            ->orderBy('transaction_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Menghitung total pemasukan
        $income = $transactions
            ->where('type', 'income')
            ->sum('amount');

        // Menghitung total pengeluaran
        $expense = $transactions
            ->where('type', 'expense')
            ->sum('amount');

        // Menghitung saldo
        $balance = $income - $expense;

        // Membuat dokumen PDF
        $pdf = Pdf::loadView('reports.pdf', [
            'validated' => $validated,
            'transactions' => $transactions,
            'income' => $income,
            'expense' => $expense,
            'balance' => $balance,
        ]);

        // Mengatur ukuran kertas
        $pdf->setPaper('a4', 'landscape');

        // Download PDF
        return $pdf->download('Laporan-MoneyTrack.pdf');
    }
}
