<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per member, matching date, and closing type.
     * Carry side is 1 for left, 2 for right, and 0 when both sides match.
     */
    public function up(): void
    {
        if (Schema::hasTable('user_matching_daily_closing')) {
            return;
        }

        Schema::create('user_matching_daily_closing', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('matching_date');
            $table->decimal('myteamleftpaidmember', 12, 2)->default(0);
            $table->decimal('myteamrightpaidmember', 12, 2)->default(0);
            $table->decimal('total_pair', 12, 2)->default(0);
            $table->decimal('flash_out', 12, 2)->default(0);
            $table->decimal('carry_fard', 12, 2)->default(0);
            $table->unsignedTinyInteger('c_type')->default(0);
            $table->decimal('total_income', 12, 2)->default(0);
            $table->decimal('self_income', 12, 2)->default(0);
            $table->decimal('sponsor_income', 12, 2)->default(0);
            $table->decimal('grand_income', 12, 2)->default(0);
            $table->decimal('upgrade_wallet', 12, 2)->default(0);
            $table->date('recalculation_date')->nullable();
            $table->string('website_role')->nullable();
            $table->string('closing_type')->default('normal');
            $table->unsignedInteger('deleted_at')->default(0);

            $table->unique(['user_id', 'matching_date', 'closing_type']);
            $table->index(['user_id', 'matching_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_matching_daily_closing');
    }
};
