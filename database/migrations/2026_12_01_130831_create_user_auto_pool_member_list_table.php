<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One member can have many rows. Pool type is 1 silver, 2 gold, and 3 diamond.
     * Left and right sides store member ids as 1,2,3.
     */
    public function up(): void
    {
        Schema::create('user_auto_pool_member_list', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('left_side_member')->nullable();
            $table->text('right_side_member')->nullable();
            $table->unsignedTinyInteger('pool_type');
            $table->timestamps();

            $table->index('user_id');
            $table->index(['user_id', 'pool_type']);
            $table->index('pool_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_auto_pool_member_list');
    }
};
