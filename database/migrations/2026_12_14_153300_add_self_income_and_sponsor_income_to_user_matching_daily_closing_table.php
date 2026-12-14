<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Self income is four fifths of total income. Sponsor income is the remaining fifth.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('user_matching_daily_closing', 'self_income')) {
            Schema::table('user_matching_daily_closing', function (Blueprint $table) {
                $table->decimal('self_income', 12, 2)->default(0)->after('total_income');
            });
        }

        if (! Schema::hasColumn('user_matching_daily_closing', 'sponsor_income')) {
            Schema::table('user_matching_daily_closing', function (Blueprint $table) {
                $table->decimal('sponsor_income', 12, 2)->default(0)->after('self_income');
            });
        }

        DB::table('user_matching_daily_closing')
            ->where('total_income', '!=', 0)
            ->where('self_income', 0)
            ->where('sponsor_income', 0)
            ->update([
                'self_income' => DB::raw('ROUND(total_income * 4.0 / 5.0, 2)'),
                'sponsor_income' => DB::raw('ROUND(total_income - ROUND(total_income * 4.0 / 5.0, 2), 2)'),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = array_values(array_filter(
            ['sponsor_income', 'self_income'],
            fn (string $column): bool => Schema::hasColumn('user_matching_daily_closing', $column),
        ));

        if ($columns === []) {
            return;
        }

        Schema::table('user_matching_daily_closing', function (Blueprint $table) use ($columns): void {
            $table->dropColumn($columns);
        });
    }
};
