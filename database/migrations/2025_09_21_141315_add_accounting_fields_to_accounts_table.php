<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->enum('normal_balance', ['debit', 'credit'])->after('subtype');
            $table->decimal('opening_balance', 15, 2)->default(0)->after('normal_balance');
            $table->decimal('current_balance', 15, 2)->default(0)->after('opening_balance');
        });
    }

    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropColumn(['normal_balance', 'opening_balance', 'current_balance']);
        });
    }
};
