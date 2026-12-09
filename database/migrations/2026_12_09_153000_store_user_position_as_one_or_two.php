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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('binary_position')->nullable()->after('sponsor_name');
        });

        DB::table('users')->where('position', 'left')->update(['binary_position' => 1]);
        DB::table('users')->where('position', 'right')->update(['binary_position' => 2]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('position');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('binary_position', 'position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('binary_position', ['left', 'right'])->nullable()->after('sponsor_name');
        });

        DB::table('users')->where('position', 1)->update(['binary_position' => 'left']);
        DB::table('users')->where('position', 2)->update(['binary_position' => 'right']);

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('position');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('binary_position', 'position');
        });
    }
};
