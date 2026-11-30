<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pool type is 1 for silver, 2 for gold, and 3 for diamond.
     */
    public function up(): void
    {
        DB::table('user_auto_pool_tree')->where('pool_type', 'silver')->update(['pool_type' => '1']);
        DB::table('user_auto_pool_tree')->where('pool_type', 'gold')->update(['pool_type' => '2']);
        DB::table('user_auto_pool_tree')->whereIn('pool_type', ['diamond', 'daimond'])->update(['pool_type' => '3']);

        Schema::table('user_auto_pool_tree', function (Blueprint $table): void {
            $table->unsignedTinyInteger('pool_type')->default(1)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_auto_pool_tree', function (Blueprint $table): void {
            $table->string('pool_type', 16)->change();
        });

        DB::table('user_auto_pool_tree')->where('pool_type', '1')->update(['pool_type' => 'silver']);
        DB::table('user_auto_pool_tree')->where('pool_type', '2')->update(['pool_type' => 'gold']);
        DB::table('user_auto_pool_tree')->where('pool_type', '3')->update(['pool_type' => 'diamond']);
    }
};
