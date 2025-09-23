<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    protected $fillable = [
        'user_id', 'transaction_id', 'reference_number', 'entry_date',
        'description', 'type', 'total_amount'
    ];

    protected $casts = [
        'entry_date' => 'date',
        'total_amount' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function ledgerEntries()
    {
        return $this->hasMany(GeneralLedger::class);
    }
}
