<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * user_paid is 1 for paid and 2 for unpaid.
     */
    public function up(): void
    {
        DB::table('users')->whereRaw('LOWER(user_paid) = ?', ['paid'])->update(['user_paid' => '1']);
        DB::table('users')->whereRaw('LOWER(user_paid) = ?', ['unpaid'])->update(['user_paid' => '2']);
        DB::table('users')->whereNull('user_paid')->update(['user_paid' => '2']);
        DB::table('users')->whereNotIn('user_paid', ['1', '2'])->update(['user_paid' => '2']);

        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedTinyInteger('user_paid')->default(2)->change();
        });

        $indexed = collect(Schema::getIndexes('users'))->pluck('columns');

        if (! $indexed->contains(fn (array $columns): bool => $columns === ['user_paid'])) {
            Schema::table('users', function (Blueprint $table): void {
                $table->index('user_paid');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('user_paid', 10)->default('unpaid')->change();
        });

        DB::table('users')->where('user_paid', '1')->update(['user_paid' => 'paid']);
        DB::table('users')->where('user_paid', '2')->update(['user_paid' => 'unpaid']);
    }
};
