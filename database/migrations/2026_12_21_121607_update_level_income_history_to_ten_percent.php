<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Recalculate stored two-level income from 20% of order BV to 10%.
     */
    public function up(): void
    {
        DB::table('level_income_history')
            ->where('percentage', 20)
            ->orderBy('id')
            ->lazyById()
            ->each(function (object $row): void {
                DB::table('level_income_history')->where('id', $row->id)->update([
                    'percentage' => 10,
                    'income' => round((float) $row->order_bv * 10 / 100, 2),
                ]);
            });
    }

    /**
     * Restore the previous 20% level share.
     */
    public function down(): void
    {
        DB::table('level_income_history')
            ->where('percentage', 10)
            ->orderBy('id')
            ->lazyById()
            ->each(function (object $row): void {
                DB::table('level_income_history')->where('id', $row->id)->update([
                    'percentage' => 20,
                    'income' => round((float) $row->order_bv * 20 / 100, 2),
                ]);
            });
    }
};
