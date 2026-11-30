<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Status is 0 until the member enters the auto pool, then 1. auto_pool_tree_id stays blank until then.
     */
    public function up(): void
    {
        Schema::table('users_package_qualification', function (Blueprint $table) {
            $table->unsignedTinyInteger('status')->default(0);
            $table->index('status');
        });

        DB::table('users_package_qualification')
            ->whereNotNull('auto_pool_tree_id')
            ->update(['status' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users_package_qualification', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
