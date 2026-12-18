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
        Schema::table('companies', function (Blueprint $table) {
            $table->json('company_plan')->nullable()->after('is_active');
        });

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            DB::statement("CREATE INDEX companies_matching_plan_index ON companies (json_extract(company_plan, '$.matching_plan'))");

            return;
        }

        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        $version = strtolower((string) DB::scalar('select version()'));

        if (! str_contains($version, 'mariadb')) {
            try {
                DB::statement("ALTER TABLE companies ADD INDEX companies_matching_plan_index ((CAST(company_plan->>'$.matching_plan' AS CHAR(20))))");

                return;
            } catch (\Throwable) {
                // Older MySQL builds cannot index a JSON path directly.
            }
        }

        DB::statement("ALTER TABLE companies ADD company_plan_matching varchar(20) GENERATED ALWAYS AS (JSON_UNQUOTE(JSON_EXTRACT(company_plan, '$.matching_plan'))) STORED");
        Schema::table('companies', function (Blueprint $table) {
            $table->index('company_plan_matching', 'companies_matching_plan_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS companies_matching_plan_index');
        }

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropIndex('companies_matching_plan_index');
            });

            if (Schema::hasColumn('companies', 'company_plan_matching')) {
                Schema::table('companies', function (Blueprint $table) {
                    $table->dropColumn('company_plan_matching');
                });
            }
        }

        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('company_plan');
        });
    }
};
