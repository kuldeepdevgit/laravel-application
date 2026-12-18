<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('companies', 'company_plan_matching')) {
            return;
        }

        $indexed = collect(Schema::getIndexes('companies'))
            ->pluck('name')
            ->contains('companies_matching_plan_index');

        if ($indexed) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropIndex('companies_matching_plan_index');
            });
        }

        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('company_plan_matching');
        });

        $driver = Schema::getConnection()->getDriverName();

        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        $version = strtolower((string) DB::scalar('select version()'));

        if (str_contains($version, 'mariadb')) {
            return;
        }

        try {
            DB::statement("ALTER TABLE companies ADD INDEX companies_matching_plan_index ((CAST(company_plan->>'$.matching_plan' AS CHAR(20))))");
        } catch (\Throwable) {
            // The plan value stays in company_plan.
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The plan value lives in company_plan. This column is not restored.
    }
};
