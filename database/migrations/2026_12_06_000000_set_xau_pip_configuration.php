<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('symbols')
            ->whereRaw('UPPER(name) LIKE ?', ['%XAU%'])
            ->update([
                'pip_value' => 0.01,
                'pip_worth' => 1.00,
            ]);
    }

    public function down(): void
    {
        DB::table('symbols')
            ->whereRaw('UPPER(name) LIKE ?', ['%XAU%'])
            ->update([
                'pip_value' => 1.00,
                'pip_worth' => 100.00,
            ]);
    }
};
