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
            'transaction_date' => $transactionDate
        ]);

        $route = $request->type === 'income' ? 'pemasukan' : 'pengeluaran';
        return redirect()->route($route)->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function update(Request $request, Transaction $transaction)
    {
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
            'transaction_date' => $transactionDate
        ]);
        
        $route = $transaction->type === 'income' ? 'pemasukan' : 'pengeluaran';
        return redirect()->route($route)->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy(Transaction $transaction)
    {
        $type = $transaction->type;
        $transaction->delete();
        
        $route = $type === 'income' ? 'pemasukan' : 'pengeluaran';
        return redirect()->route($route)->with('success', 'Transaksi berhasil dihapus');
    }
}