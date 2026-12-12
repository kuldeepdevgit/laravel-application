<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Website-owned tables. Templates stay shared.
     *
     * @return list<string>
     */
    private function tables(): array
    {
        return [
            'users',
            'smtp_settings',
            'email_templates',
            'banners',
            'categories',
            'products',
            'package',
            'fund_addresses',
            'investment_settings',
            'investment_items',
            'orders',
            'order_items',
            'order_payments',
            'incomes',
            'wallet_entries',
            'level_income_history',
            'users_package_qualification',
            'user_auto_pool_tree',
            'user_auto_pool_member_list',
            'user_matching_binaryabtree',
            'user_matching_daily_closing',
        ];
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('level_income_history', function (Blueprint $table): void {
            $table->dropForeign(['pay_user_id']);
            $table->foreign('pay_user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        foreach ($this->tables() as $name) {
            Schema::table($name, function (Blueprint $table) use ($name): void {
                $table->foreignId('company_id')
                    ->nullable()
                    ->after('id')
                    ->index($name.'_company_id_index')
                    ->constrained()
                    ->cascadeOnDelete();
            });
        }

        $companyId = DB::table('companies')
            ->where('website', 'like', '%gsihomeshop.com%')
            ->orderBy('id')
            ->value('id');

        if ($companyId === null) {
            $companyId = DB::table('companies')->orderBy('id')->value('id');
        }

        if ($companyId === null) {
            return;
        }

        foreach ($this->tables() as $name) {
            $query = DB::table($name)->whereNull('company_id');

            if ($name === 'users') {
                $query->where(function ($users): void {
                    $users->whereNull('user_role')
                        ->orWhere('user_role', '!=', 'super_admin');
                });
            }

            $query->update(['company_id' => $companyId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (array_reverse($this->tables()) as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->dropConstrainedForeignId('company_id');
            });
        }

        Schema::table('level_income_history', function (Blueprint $table): void {
            $table->dropForeign(['pay_user_id']);
            $table->foreign('pay_user_id')->references('id')->on('users')->restrictOnDelete();
        });
    }
};
