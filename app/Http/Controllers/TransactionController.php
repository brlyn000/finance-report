<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use App\Models\Account;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function income()
    {
        $transactions = Transaction::with(['category', 'account'])
            ->where('user_id', auth()->id())
            ->where('type', 'income')
            ->orderBy('transaction_date', 'desc')
            ->get();
        $categories = Category::where('type', 'income')->get();
        $accounts = Account::where('type', 'revenue')->where('is_active', true)->orderBy('code')->get();
        $totalIncome = $transactions->sum('amount');
        $monthlyIncome = $transactions->where('transaction_date', '>=', now()->startOfMonth())->sum('amount');
        $avgIncome = $transactions->count() > 0 ? $totalIncome / $transactions->count() : 0;
        return view('pemasukan', compact('transactions', 'categories', 'accounts', 'totalIncome', 'monthlyIncome', 'avgIncome'));
    }

    public function expense()
    {
        $transactions = Transaction::with(['category', 'account'])
            ->where('user_id', auth()->id())
            ->where('type', 'expense')
            ->orderBy('transaction_date', 'desc')
            ->get();
        $categories = Category::where('type', 'expense')->get();
        $accounts = Account::where('type', 'expense')->where('is_active', true)->orderBy('code')->get();
        $totalExpense = $transactions->sum('amount');
        $monthlyExpense = $transactions->where('transaction_date', '>=', now()->startOfMonth())->sum('amount');
        $avgExpense = $transactions->count() > 0 ? $totalExpense / $transactions->count() : 0;
        return view('pengeluaran', compact('transactions', 'categories', 'accounts', 'totalExpense', 'monthlyExpense', 'avgExpense'));
    }

    public function store(Request $request)
    {
        // Handle AJAX requests
        if ($request->wantsJson() || $request->has('transaction_date')) {
            return $this->storeAjax($request);
        }
        
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'account_id' => 'nullable|exists:accounts,id',
            'type' => 'required|in:income,expense',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'month' => 'required|string|size:2',
            'year' => 'required|integer|min:1900|max:2100'
        ]);

        $transactionDate = $request->year . '-' . $request->month . '-01';

        Transaction::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'account_id' => $request->account_id,
            'type' => $request->type,
            'description' => $request->description,
            'amount' => $request->amount,
            'transaction_date' => $transactionDate,
            'debit' => $request->type === 'expense' ? $request->amount : 0,
            'credit' => $request->type === 'income' ? $request->amount : 0
        ]);

        return redirect()->route('laporan.transactions')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function update(Request $request, Transaction $transaction)
    {
        // Handle AJAX requests
        if ($request->wantsJson() || $request->has('transaction_date') || $request->has('_method')) {
            return $this->updateAjax($request, $transaction);
        }
        
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'account_id' => 'nullable|exists:accounts,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'month' => 'required|string|size:2',
            'year' => 'required|integer|min:1900|max:2100'
        ]);

        $transactionDate = $request->year . '-' . $request->month . '-01';

        $transaction->update([
            'category_id' => $request->category_id,
            'account_id' => $request->account_id,
            'description' => $request->description,
            'amount' => $request->amount,
            'transaction_date' => $transactionDate,
            'debit' => $transaction->type === 'expense' ? $request->amount : 0,
            'credit' => $transaction->type === 'income' ? $request->amount : 0
        ]);
        
        return redirect()->route('laporan.transactions')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy(Transaction $transaction)
    {
        // Preserve filter parameters
        $filters = request()->only(['month', 'year', 'type']);
        
        $type = $transaction->type;
        $transaction->delete();
        
        // Check if we're on transactions page or old pages
        if (request()->routeIs('laporan.transactions')) {
            return redirect()->route('laporan.transactions', $filters)->with('success', 'Transaction deleted successfully');
        }
        
        return redirect()->route('laporan.transactions', $filters)->with('success', 'Transaksi berhasil dihapus');
    }
    
    public function destroyAll(Request $request)
    {
        $userId = auth()->id();
        
        // Get filter parameters to preserve them
        $filters = $request->only(['month', 'year', 'type']);
        
        // Build query with same filters as the view
        $query = Transaction::where('user_id', $userId);
        
        if (isset($filters['year'])) {
            $query->whereYear('transaction_date', $filters['year']);
        }
        
        if (isset($filters['month'])) {
            $query->whereMonth('transaction_date', $filters['month']);
        }
        
        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }
        
        $deletedCount = $query->count();
        $query->delete();
        
        return redirect()->route('laporan.transactions', $filters)
            ->with('success', "Successfully deleted {$deletedCount} transactions");
    }
    
    public function show(Transaction $transaction)
    {
        // Check if transaction belongs to current user
        if ($transaction->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        // Always return JSON for AJAX requests
        return response()->json([
            'id' => $transaction->id,
            'description' => $transaction->description,
            'amount' => $transaction->amount,
            'debit' => $transaction->debit ?? 0,
            'credit' => $transaction->credit ?? 0,
            'type' => $transaction->type,
            'category_id' => $transaction->category_id,
            'account_id' => $transaction->account_id,
            'transaction_date' => $transaction->transaction_date->format('Y-m-d')
        ]);
    }
    
    public function storeAjax(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'account_id' => 'required|exists:accounts,id',
            'type' => 'required|in:income,expense',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date'
        ]);

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'account_id' => $request->account_id,
            'type' => $request->type,
            'description' => $request->description,
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
            'debit' => $request->type === 'expense' ? $request->amount : 0,
            'credit' => $request->type === 'income' ? $request->amount : 0
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'transaction' => $transaction]);
        }

        return redirect()->back()->with('success', 'Transaction added successfully');
    }
    
    public function updateAjax(Request $request, Transaction $transaction)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'account_id' => 'required|exists:accounts,id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date'
        ]);

        // Preserve filter parameters
        $filters = $request->only(['month', 'year', 'type']);
        
        // Determine type based on debit/credit amounts
        $debit = $request->input('debit', 0);
        $credit = $request->input('credit', 0);
        $type = $debit > 0 ? 'expense' : 'income';
        $amount = $debit > 0 ? $debit : $credit;

        $transaction->update([
            'category_id' => $request->category_id,
            'account_id' => $request->account_id,
            'description' => $request->description,
            'amount' => $amount,
            'type' => $type,
            'transaction_date' => $request->transaction_date,
            'debit' => $debit,
            'credit' => $credit
        ]);
        
        if ($request->wantsJson() || $request->has('_method')) {
            return response()->json(['success' => true, 'transaction' => $transaction]);
        }
        
        return redirect()->route('laporan.transactions', $filters)->with('success', 'Transaction updated successfully');
    }
}