<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\GeneralLedger;
use App\Models\Account;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index()
    {
        $journalEntries = JournalEntry::with(['ledgerEntries.account', 'transaction'])
            ->where('user_id', auth()->id())
            ->orderBy('entry_date', 'desc')
            ->paginate(20);

        return view('journal.index', compact('journalEntries'));
    }

    public function generalLedger()
    {
        $accounts = Account::with(['ledgerEntries' => function ($query) {
            $query->orderBy('posting_date', 'desc');
        }])->where('is_active', true)->get();

        return view('journal.general-ledger', compact('accounts'));
    }

    public function trialBalance(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        
        $accounts = Account::where('is_active', true)
            ->with(['ledgerEntries' => function ($query) use ($date) {
                $query->where('posting_date', '<=', $date);
            }])
            ->get();
            
        $trialBalance = $accounts->map(function ($account) {
            $totalDebits = $account->ledgerEntries->sum('debit_amount');
            $totalCredits = $account->ledgerEntries->sum('credit_amount');
            
            return [
                'account' => $account,
                'debit_balance' => $account->normal_balance === 'debit' ? 
                    ($account->opening_balance + $totalDebits - $totalCredits) : 0,
                'credit_balance' => $account->normal_balance === 'credit' ? 
                    ($account->opening_balance + $totalCredits - $totalDebits) : 0
            ];
        });
        
        $totalDebits = $trialBalance->sum('debit_balance');
        $totalCredits = $trialBalance->sum('credit_balance');

        return view('journal.trial-balance', compact('trialBalance', 'totalDebits', 'totalCredits', 'date'));
    }
}
