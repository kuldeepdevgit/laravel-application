<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per member. Left and right teams store member ids as 1,2,3.
     */
    public function up(): void
    {
        if (Schema::hasTable('user_matching_binaryabtree')) {
            return;
        }

        Schema::create('user_matching_binaryabtree', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->longText('user_leftlist')->nullable();
            $table->longText('user_onlyleft')->nullable();
            $table->longText('user_rightlist')->nullable();
            $table->longText('user_onlyright')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_matching_binaryabtree');
    }
};
