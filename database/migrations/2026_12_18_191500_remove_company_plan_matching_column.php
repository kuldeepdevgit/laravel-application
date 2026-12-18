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
        $driver = Schema::getConnection()->getDriverName();

        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            $this->dropWithSchemaBuilder();

            return;
        }

        $schema = DB::getDatabaseName();
        $column = DB::selectOne(
            'select column_name from information_schema.columns where table_schema = ? and table_name = ? and column_name = ? limit 1',
            [$schema, 'companies', 'company_plan_matching']
        );

        if ($column === null) {
            return;
        }

        $indexes = DB::select(
            'select distinct index_name from information_schema.statistics where table_schema = ? and table_name = ? and column_name = ? and index_name <> ?',
            [$schema, 'companies', 'company_plan_matching', 'PRIMARY']
        );

        foreach ($indexes as $index) {
            $name = str_replace('`', '``', (string) $index->index_name);
            DB::statement('alter table `companies` drop index `'.$name.'`');
        }

        DB::statement('alter table `companies` drop column `company_plan_matching`');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The plan value lives in company_plan. This column is not restored.
    }

    private function dropWithSchemaBuilder(): void
    {
        if (! Schema::hasColumn('companies', 'company_plan_matching')) {
            return;
        }

        foreach (Schema::getIndexes('companies') as $index) {
            $columns = array_map(strtolower(...), $index['columns'] ?? []);

            if (! in_array('company_plan_matching', $columns, true)) {
                continue;
            }

            Schema::table('companies', function (Blueprint $table) use ($index): void {
                $table->dropIndex($index['name']);
            });
        }

        Schema::table('companies', function (Blueprint $table): void {
            $table->dropColumn('company_plan_matching');
        });
    }
};
