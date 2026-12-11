<?php

use Database\Seeders\InvestmentContentSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investment_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brand_mark', 8);
            $table->string('brand_lead', 40);
            $table->string('brand_accent', 40);
            $table->string('brand_name', 80);
            $table->string('hero_eyebrow', 80);
            $table->string('hero_title', 180);
            $table->text('hero_lede');
            $table->string('plans_button', 40);
            $table->string('start_button', 40);
            $table->string('process_kicker', 40);
            $table->string('process_title', 120);
            $table->text('process_intro');
            $table->string('membership_kicker', 40);
            $table->string('membership_title', 120);
            $table->text('membership_intro');
            $table->string('features_kicker', 40);
            $table->string('features_title', 120);
            $table->text('features_intro');
            $table->string('choose_kicker', 40);
            $table->string('choose_title', 120);
            $table->text('choose_intro');
            $table->string('cta_title', 180);
            $table->text('cta_body');
            $table->string('cta_button', 40);
            $table->string('reasons_kicker', 40);
            $table->string('reasons_title', 120);
            $table->text('reasons_intro');
            $table->text('footer_text');
            $table->string('copyright', 180);
            $table->string('profit_share', 40);
            $table->string('cycle_label', 40);
            $table->string('loss_rule', 80);
            $table->string('terminal_label', 80);
            $table->string('terms_title', 120);
            $table->text('terms_body');
            $table->string('privacy_title', 120);
            $table->text('privacy_body');
            $table->string('watchlist_kicker', 40);
            $table->string('watchlist_title', 120);
            $table->text('watchlist_intro');
            $table->string('watchlist_note', 180);
            $table->string('pnl_kicker', 40);
            $table->string('pnl_title', 120);
            $table->text('pnl_intro');
            $table->string('pnl_note', 180);
            $table->timestamps();
        });

        Schema::create('investment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('investment_setting_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 20);
            $table->unsignedInteger('position');
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->text('detail')->nullable();
            $table->string('note')->nullable();
            $table->string('value')->nullable();
            $table->string('extra')->nullable();
            $table->string('tone', 10)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['investment_setting_id', 'kind', 'position']);
        });

        (new InvestmentContentSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_items');
        Schema::dropIfExists('investment_settings');
    }
};
