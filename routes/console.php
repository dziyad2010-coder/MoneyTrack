
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Transaction;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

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

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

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

    Route::resource('transactions', TransactionController::class)
        ->except(['show']);

});
