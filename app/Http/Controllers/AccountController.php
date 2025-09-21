<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::orderBy('code')->get()->groupBy('type');
        return view('accounts.index', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:accounts|max:10',
            'name' => 'required|max:255',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'subtype' => 'required',
            'description' => 'nullable|max:255'
        ]);

        Account::create($request->all());
        return redirect()->route('accounts.index')->with('success', 'Account created successfully');
    }

    public function update(Request $request, Account $account)
    {
        $request->validate([
            'code' => 'required|max:10|unique:accounts,code,' . $account->id,
            'name' => 'required|max:255',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'subtype' => 'required',
            'description' => 'nullable|max:255'
        ]);

        $account->update($request->all());
        return redirect()->route('accounts.index')->with('success', 'Account updated successfully');
    }

    public function destroy(Account $account)
    {
        if ($account->transactions()->count() > 0) {
            return redirect()->route('accounts.index')->with('error', 'Cannot delete account with transactions');
        }
        
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully');
    }
}
