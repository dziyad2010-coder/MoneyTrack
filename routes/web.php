
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| Login dan Registrasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

});

/*
|--------------------------------------------------------------------------
| Halaman yang Membutuhkan Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        $user = auth()->user();

        $income = $user->transactions()
            ->where('type', 'income')
            ->sum('amount');

        $expense = $user->transactions()
            ->where('type', 'expense')
            ->sum('amount');

        $monthlyIncome = $user->transactions()
            ->where('type', 'income')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        $monthlyExpense = $user->transactions()
            ->where('type', 'expense')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount');

        $balance = $income - $expense;
        $monthlyBalance = $monthlyIncome - $monthlyExpense;

        $transactions = $user->transactions()
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        for ($i = 5; $i >= 0; $i--) {

            $month = now()->subMonths($i);

            $chartLabels[] = $month->translatedFormat('M');

            $chartIncome[] = (float) $user->transactions()
                ->where('type', 'income')
                ->whereMonth('transaction_date', $month->month)
                ->whereYear('transaction_date', $month->year)
                ->sum('amount');

            $chartExpense[] = (float) $user->transactions()
                ->where('type', 'expense')
                ->whereMonth('transaction_date', $month->month)
                ->whereYear('transaction_date', $month->year)
                ->sum('amount');
        }

        return view('dashboard.index', compact(
            'income',
            'expense',
            'balance',
            'monthlyIncome',
            'monthlyExpense',
            'monthlyBalance',
            'transactions',
            'chartLabels',
            'chartIncome',
            'chartExpense'
        ));

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Transaksi
    |--------------------------------------------------------------------------
    */

    Route::resource('transactions', TransactionController::class)
        ->except(['show']);

    /*
    |--------------------------------------------------------------------------
    | Kategori
    |--------------------------------------------------------------------------
    */

    Route::get('/categories', function () {

        $user = auth()->user();

        $categories = $user->transactions()
            ->selectRaw('category, type, SUM(amount) as total, COUNT(*) as total_transactions')
            ->groupBy('category', 'type')
            ->orderBy('category')
            ->get();

        return view('categories.index', compact('categories'));

    })->name('categories.index');

    /*
    |--------------------------------------------------------------------------
    | Laporan
    |--------------------------------------------------------------------------
    */

    Route::get('/reports', function (Request $request) {

        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->toDateString();

        $transactions = auth()->user()->transactions()
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        $income = $transactions
            ->where('type', 'income')
            ->sum(fn ($item) => (float) $item->amount);

        $expense = $transactions
            ->where('type', 'expense')
            ->sum(fn ($item) => (float) $item->amount);

        $balance = $income - $expense;

        return view('reports.index', compact(
            'transactions',
            'income',
            'expense',
            'balance',
            'startDate',
            'endDate'
        ));

    })->name('reports.index');

    // Download PDF harus berada di dalam middleware auth.
    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export');

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Akun
    |--------------------------------------------------------------------------
    */

    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::put('/settings', [SettingsController::class, 'update'])
        ->name('settings.update');

});
