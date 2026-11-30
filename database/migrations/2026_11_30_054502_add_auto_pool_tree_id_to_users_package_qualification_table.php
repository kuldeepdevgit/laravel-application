<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Record the auto pool seat a qualified member entered.
     */
    public function up(): void
    {
        Schema::table('users_package_qualification', function (Blueprint $table) {
            $table->foreignId('auto_pool_tree_id')
                ->nullable()
                ->constrained('user_auto_pool_tree')
                ->nullOnDelete();
        });

        if (! Schema::hasIndex('users_package_qualification', ['auto_pool_tree_id'])) {
            Schema::table('users_package_qualification', function (Blueprint $table) {
                $table->index('auto_pool_tree_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users_package_qualification', function (Blueprint $table) {
            $table->dropForeign(['auto_pool_tree_id']);
        });

        $indexes = collect(Schema::getIndexes('users_package_qualification'))
            ->filter(fn (array $index): bool => $index['columns'] === ['auto_pool_tree_id'])
            ->pluck('name');

        Schema::table('users_package_qualification', function (Blueprint $table) use ($indexes): void {
            foreach ($indexes as $name) {
                $table->dropIndex($name);
            }

            $table->dropColumn('auto_pool_tree_id');
        });
    }
};
