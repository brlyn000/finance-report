<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use App\Models\Account;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $selectedYear = $request->get('year', now()->year);
        
        // Total stats for selected year
        $totalIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereYear('transaction_date', $selectedYear)
            ->sum('amount');
        $totalExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $selectedYear)
            ->sum('amount');
        $balance = $totalIncome - $totalExpense;
        
        // Monthly stats for selected year
        $monthlyIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereYear('transaction_date', $selectedYear)
            ->whereMonth('transaction_date', now()->month)
            ->sum('amount');
        $monthlyExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $selectedYear)
            ->whereMonth('transaction_date', now()->month)
            ->sum('amount');
        
        // Average calculations for selected year
        $incomeCount = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereYear('transaction_date', $selectedYear)
            ->count();
        $expenseCount = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $selectedYear)
            ->count();
        $avgIncome = $incomeCount > 0 ? $totalIncome / $incomeCount : 0;
        $avgExpense = $expenseCount > 0 ? $totalExpense / $expenseCount : 0;
        
        // Recent transactions for selected year
        $recentTransactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->whereYear('transaction_date', $selectedYear)
            ->orderBy('transaction_date', 'desc')
            ->limit(10)
            ->get();
        
        // Category breakdown for selected year
        $expenseByCategory = Transaction::with('category')
            ->where('user_id', $userId)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $selectedYear)
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->get();
        
        // Monthly trend data for chart (Jan - Dec) for selected year
        $monthlyTrendData = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyTrendData[] = [
                'month' => date('M', mktime(0, 0, 0, $month, 1)),
                'income' => Transaction::where('user_id', $userId)->where('type', 'income')
                    ->whereYear('transaction_date', $selectedYear)
                    ->whereMonth('transaction_date', $month)
                    ->sum('amount'),
                'expense' => Transaction::where('user_id', $userId)->where('type', 'expense')
                    ->whereYear('transaction_date', $selectedYear)
                    ->whereMonth('transaction_date', $month)
                    ->sum('amount')
            ];
        }
        
        // Available years for dropdown
        $availableYears = Transaction::where('user_id', $userId)
            ->selectRaw('YEAR(transaction_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        // Calculate percentage changes from previous year
        $previousYear = $selectedYear - 1;
        $prevYearIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereYear('transaction_date', $previousYear)
            ->sum('amount');
        $prevYearExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $previousYear)
            ->sum('amount');
        
        $incomeChangeYear = $prevYearIncome > 0 ? (($totalIncome - $prevYearIncome) / $prevYearIncome) * 100 : 0;
        $expenseChangeYear = $prevYearExpense > 0 ? (($totalExpense - $prevYearExpense) / $prevYearExpense) * 100 : 0;
        $balanceChangeYear = ($prevYearIncome + $prevYearExpense) > 0 ? ((($totalIncome - $totalExpense) - ($prevYearIncome - $prevYearExpense)) / ($prevYearIncome + $prevYearExpense)) * 100 : 0;
        
        // Comparison data (last 3 months)
        $comparisonData = [];
        for ($i = 2; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $comparisonData[] = [
                'month' => $date->format('M'),
                'income' => Transaction::where('user_id', $userId)->where('type', 'income')
                    ->whereYear('transaction_date', $date->year)
                    ->whereMonth('transaction_date', $date->month)
                    ->sum('amount'),
                'expense' => Transaction::where('user_id', $userId)->where('type', 'expense')
                    ->whereYear('transaction_date', $date->year)
                    ->whereMonth('transaction_date', $date->month)
                    ->sum('amount')
            ];
        }
        
        return view('laporan', compact(
            'totalIncome', 'totalExpense', 'balance',
            'monthlyIncome', 'monthlyExpense',
            'avgIncome', 'avgExpense',
            'recentTransactions', 'expenseByCategory',
            'monthlyTrendData', 'comparisonData',
            'selectedYear', 'availableYears',
            'incomeChangeYear', 'expenseChangeYear', 'balanceChangeYear'
        ));
    }
    
    public function exportPdf(Request $request)
    {
        $userId = auth()->id();
        $selectedYear = $request->get('year', now()->year);
        
        $totalIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereYear('transaction_date', $selectedYear)
            ->sum('amount');
        $totalExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $selectedYear)
            ->sum('amount');
        $balance = $totalIncome - $totalExpense;
        
        $transactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->whereYear('transaction_date', $selectedYear)
            ->orderBy('transaction_date', 'desc')
            ->get();
        
        $expenseByCategory = Transaction::with('category')
            ->where('user_id', $userId)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $selectedYear)
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->get();
        
        $pdf = Pdf::loadView('laporan-pdf', compact(
            'totalIncome', 'totalExpense', 'balance',
            'transactions', 'expenseByCategory', 'selectedYear'
        ));
        
        return $pdf->download('laporan-keuangan-' . $selectedYear . '.pdf');
    }
    
    public function journal(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $search = $request->get('search');
        $userId = auth()->id();
        
        $query = Transaction::with(['account', 'category'])
            ->where('user_id', $userId)
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month);
            
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', '%' . $search . '%')
                  ->orWhereHas('category', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('account', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('code', 'like', '%' . $search . '%');
                  });
            });
        }
            
        $transactions = $query->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
        
        return view('laporan.journal', compact('transactions', 'month', 'year', 'search'));
    }
    
    public function journalPdf(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $userId = auth()->id();
        
        $transactions = Transaction::with(['account', 'category'])
            ->where('user_id', $userId)
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();
        
        $totalDebit = $transactions->sum('debit');
        $totalCredit = $transactions->sum('credit');
        
        $pdf = Pdf::loadView('laporan.journal-pdf', compact('transactions', 'month', 'year', 'totalDebit', 'totalCredit'));
        
        $monthName = date('F', mktime(0, 0, 0, $month, 1));
        return $pdf->download("general-journal-{$monthName}-{$year}.pdf");
    }
    
    public function ledger(Request $request)
    {
        $userId = auth()->id();
        $accountId = $request->get('account_id');
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $viewAll = $request->get('view_all');
        $search = $request->get('search');
        
        $accounts = Account::orderBy('code')->get();
        $account = null;
        $transactions = collect();
        $allAccountsData = [];
        
        if ($viewAll) {
            foreach ($accounts as $acc) {
                $query = Transaction::with(['account', 'category'])
                    ->where('user_id', $userId)
                    ->where('account_id', $acc->id)
                    ->whereYear('transaction_date', $year)
                    ->whereMonth('transaction_date', $month);
                    
                if ($search) {
                    $query->where(function($q) use ($search) {
                        $q->where('description', 'like', '%' . $search . '%')
                          ->orWhereHas('category', function($q) use ($search) {
                              $q->where('name', 'like', '%' . $search . '%');
                          });
                    });
                }
                
                $accTransactions = $query->orderBy('transaction_date')->get();
                
                if ($accTransactions->count() > 0) {
                    $allAccountsData[] = [
                        'account' => $acc,
                        'transactions' => $accTransactions
                    ];
                }
            }
        } elseif ($accountId) {
            $account = Account::findOrFail($accountId);
            $query = Transaction::with(['account', 'category'])
                ->where('user_id', $userId)
                ->where('account_id', $accountId)
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $month);
                
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('description', 'like', '%' . $search . '%')
                      ->orWhereHas('category', function($q) use ($search) {
                          $q->where('name', 'like', '%' . $search . '%');
                      });
                });
            }
                
            $transactions = $query->orderBy('transaction_date')->get();
        }
        
        return view('laporan.ledger', compact('accounts', 'account', 'transactions', 'allAccountsData', 'month', 'year', 'accountId', 'viewAll', 'search'));
    }
    
    public function ledgerPdf(Request $request)
    {
        $userId = auth()->id();
        $accountId = $request->get('account_id');
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $viewAll = $request->get('view_all');
        
        $monthName = date('F', mktime(0, 0, 0, $month, 1));
        
        if ($viewAll) {
            $accounts = Account::orderBy('code')->get();
            $allAccountsData = [];
            
            foreach ($accounts as $account) {
                $transactions = Transaction::with(['account', 'category'])
                    ->where('user_id', $userId)
                    ->where('account_id', $account->id)
                    ->whereYear('transaction_date', $year)
                    ->whereMonth('transaction_date', $month)
                    ->orderBy('transaction_date')
                    ->get();
                
                if ($transactions->count() > 0) {
                    $allAccountsData[] = [
                        'account' => $account,
                        'transactions' => $transactions
                    ];
                }
            }
            
            $pdf = Pdf::loadView('laporan.ledger-pdf', compact('allAccountsData', 'month', 'year'));
            return $pdf->download("general-ledger-all-accounts-{$monthName}-{$year}.pdf");
        }
        
        if ($accountId) {
            $account = Account::findOrFail($accountId);
            $transactions = Transaction::with(['account', 'category'])
                ->where('user_id', $userId)
                ->where('account_id', $accountId)
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $month)
                ->orderBy('transaction_date')
                ->get();
            
            $pdf = Pdf::loadView('laporan.ledger-pdf', compact('account', 'transactions', 'month', 'year'));
            $accountCode = str_replace(' ', '-', $account->code);
            return $pdf->download("general-ledger-{$accountCode}-{$monthName}-{$year}.pdf");
        }
        
        return redirect()->back()->with('error', 'Please select an account');
    }
    
    public function transactions(Request $request)
    {
        $userId = auth()->id();
        $month = $request->get('month');
        $year = $request->get('year', now()->year);
        $type = $request->get('type');
        $search = $request->get('search');
        
        $query = Transaction::with(['category', 'account'])
            ->where('user_id', $userId)
            ->whereYear('transaction_date', $year);
        
        if ($month) {
            $query->whereMonth('transaction_date', $month);
        }
        
        if ($type) {
            $query->where('type', $type);
        }
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', '%' . $search . '%')
                  ->orWhereHas('category', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('account', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('code', 'like', '%' . $search . '%');
                  });
            });
        }
        
        $transactions = $query->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(20);
        
        // Calculate totals for current filter
        $totalIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereYear('transaction_date', $year)
            ->when($month, function($q) use ($month) {
                return $q->whereMonth('transaction_date', $month);
            })
            ->sum('amount');
            
        $totalExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $year)
            ->when($month, function($q) use ($month) {
                return $q->whereMonth('transaction_date', $month);
            })
            ->sum('amount');
        
        $categories = Category::where('user_id', $userId)->get();
        $accounts = Account::orderBy('code')->get();
        
        return view('laporan.transactions', compact(
            'transactions', 'totalIncome', 'totalExpense', 
            'categories', 'accounts', 'month', 'year', 'type', 'search'
        ));
    }
    
    public function trialBalance(Request $request)
    {
        $userId = auth()->id();
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        
        $accounts = Account::with(['transactions' => function($query) use ($userId, $month, $year) {
            $query->where('user_id', $userId)
                  ->whereYear('transaction_date', $year)
                  ->whereMonth('transaction_date', $month);
        }])->orderBy('code')->get();
        
        $trialBalanceData = [];
        $totalDebit = 0;
        $totalCredit = 0;
        
        foreach ($accounts as $account) {
            $debitSum = $account->transactions->sum('debit');
            $creditSum = $account->transactions->sum('credit');
            
            if ($debitSum > 0 || $creditSum > 0) {
                $netBalance = $debitSum - $creditSum;
                
                if (in_array($account->type, ['asset', 'expense'])) {
                    if ($netBalance > 0) {
                        $debitAmount = $netBalance;
                        $creditAmount = 0;
                    } else {
                        $debitAmount = 0;
                        $creditAmount = abs($netBalance);
                    }
                } else {
                    if ($netBalance < 0) {
                        $debitAmount = 0;
                        $creditAmount = abs($netBalance);
                    } else {
                        $debitAmount = $netBalance;
                        $creditAmount = 0;
                    }
                }
                
                if ($debitAmount > 0 || $creditAmount > 0) {
                    $trialBalanceData[] = [
                        'account' => $account,
                        'debit' => $debitAmount,
                        'credit' => $creditAmount
                    ];
                    
                    $totalDebit += $debitAmount;
                    $totalCredit += $creditAmount;
                }
            }
        }
        
        return view('laporan.trial-balance', compact(
            'trialBalanceData', 'totalDebit', 'totalCredit', 'month', 'year'
        ));
    }
    
    public function trialBalancePdf(Request $request)
    {
        $userId = auth()->id();
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        
        $accounts = Account::with(['transactions' => function($query) use ($userId, $month, $year) {
            $query->where('user_id', $userId)
                  ->whereYear('transaction_date', $year)
                  ->whereMonth('transaction_date', $month);
        }])->orderBy('code')->get();
        
        $trialBalanceData = [];
        $totalDebit = 0;
        $totalCredit = 0;
        
        foreach ($accounts as $account) {
            $debitSum = $account->transactions->sum('debit');
            $creditSum = $account->transactions->sum('credit');
            
            if ($debitSum > 0 || $creditSum > 0) {
                $netBalance = $debitSum - $creditSum;
                
                if (in_array($account->type, ['asset', 'expense'])) {
                    if ($netBalance > 0) {
                        $debitAmount = $netBalance;
                        $creditAmount = 0;
                    } else {
                        $debitAmount = 0;
                        $creditAmount = abs($netBalance);
                    }
                } else {
                    if ($netBalance < 0) {
                        $debitAmount = 0;
                        $creditAmount = abs($netBalance);
                    } else {
                        $debitAmount = $netBalance;
                        $creditAmount = 0;
                    }
                }
                
                if ($debitAmount > 0 || $creditAmount > 0) {
                    $trialBalanceData[] = [
                        'account' => $account,
                        'debit' => $debitAmount,
                        'credit' => $creditAmount
                    ];
                    
                    $totalDebit += $debitAmount;
                    $totalCredit += $creditAmount;
                }
            }
        }
        
        $pdf = Pdf::loadView('laporan.trial-balance-pdf', compact(
            'trialBalanceData', 'totalDebit', 'totalCredit', 'month', 'year'
        ));
        
        $monthName = date('F', mktime(0, 0, 0, $month, 1));
        return $pdf->download("trial-balance-{$monthName}-{$year}.pdf");
    }
}