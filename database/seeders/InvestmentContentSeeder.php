<?php

namespace Database\Seeders;

use App\Models\InvestmentItem;
use App\Models\InvestmentSetting;
use Illuminate\Database\Seeder;

class InvestmentContentSeeder extends Seeder
{
    public function run(): void
    {
        if (InvestmentSetting::query()->exists()) {
            return;
        }

        $setting = InvestmentSetting::query()->create([
            'brand_mark' => 'LB',
            'brand_lead' => 'Leverage',
            'brand_accent' => 'Biz',
            'brand_name' => 'Leverage Biz',
            'hero_eyebrow' => 'Funded trading platform',
            'hero_title' => 'Fast payouts in 5 days. Affordable plans. High leverage.',
            'hero_lede' => 'Up to ₹1,00,000 trading balance per user. Real-money payouts on profit. No payment for losses. Forex option trading in INR.',
            'plans_button' => 'View Plans',
            'start_button' => 'Get Started',
            'process_kicker' => 'Process',
            'process_title' => 'How it works',
            'process_intro' => 'A simple three-step path from signup to funded trading and real payouts.',
            'membership_kicker' => 'Compare',
            'membership_title' => 'Membership plans',
            'membership_intro' => 'Compare balances, margins, and lifecycle rules across every Leverage Biz plan.',
            'features_kicker' => 'Included',
            'features_title' => 'Features',
            'features_intro' => 'Built for funded traders who want speed, transparency, and real upside.',
            'choose_kicker' => 'Pricing',
            'choose_title' => 'Choose your plan',
            'choose_intro' => 'Pick the funding level that matches your experience and trading goals.',
            'cta_title' => 'Join our community of funded traders',
            'cta_body' => 'Open an account, pick a plan, and trade with funded capital instead of risking a large personal balance.',
            'cta_button' => 'Create Account',
            'reasons_kicker' => 'Program',
            'reasons_title' => 'Why join our program?',
            'reasons_intro' => 'Leverage Biz gives every trader a professional path to funded capital.',
            'footer_text' => 'Funded trading plans with a 5-day cycle and real-money payouts on profit.',
            'copyright' => '©2026 Leverage Biz. All rights reserved.',
            'profit_share' => '50%',
            'cycle_label' => '5 days',
            'loss_rule' => 'No extra payment',
            'terminal_label' => 'LB trader · INR',
            'terms_title' => 'Terms & Conditions',
            'terms_body' => "Leverage Biz membership is the plan you select on the Plans page. The fee is charged for that plan only.\n\nTrading access is issued after payment, usually within 24–48 hours. Each cycle runs for 5 days. A payout can be requested after the profit target for that cycle. A losing cycle is not billed as an extra payment.\n\nWatchList and P&L pages show the rows saved in admin. Create an account only if you understand that trading results vary and a profit share is paid on profit, not guaranteed in advance.",
            'privacy_title' => 'Privacy Policy',
            'privacy_body' => "Account details you submit at registration — name, email, phone, and sponsor code — are stored so you can sign in and use the member area.\n\nLogin and registration use the same member accounts as the rest of the site.\n\nWatchList and P&L rows are the records saved by an admin. They are not saved against your account until you are signed in to your own member area.",
            'watchlist_kicker' => 'Markets',
            'watchlist_title' => 'WatchList',
            'watchlist_intro' => 'Pairs saved by an admin. These figures change only when the list is edited.',
            'watchlist_note' => 'Sign in to follow pairs on your funded account.',
            'pnl_kicker' => 'Statement',
            'pnl_title' => 'P&L',
            'pnl_intro' => 'Profit and loss rows saved by an admin.',
            'pnl_note' => 'Log in to see the statement for your funded account.',
        ]);

        $rows = [
            'stat' => [
                ['title' => '24/7', 'body' => 'On-site chat support'],
                ['title' => '50%', 'body' => 'Payout profit share'],
                ['title' => '5 Days', 'body' => 'Each trading cycle'],
                ['title' => 'No Limit', 'body' => 'Real-money payouts'],
            ],
            'step' => [
                ['title' => 'Setting up', 'body' => 'Select the membership plan, complete payment, and activate your account.'],
                ['title' => 'Trade', 'body' => 'Receive access within 24–48 hours and start trading on your funded balance.'],
                ['title' => 'Real-money payout', 'body' => 'Request payouts after hitting profit targets on the web trader or mobile app.'],
            ],
            'feature' => [
                ['title' => 'Real-money payout on profits'],
                ['title' => 'No payment for losses'],
                ['title' => 'Unlimited accounts per user'],
                ['title' => 'No upper limit on real-money payouts'],
                ['title' => 'Mystery rewards for consistent traders'],
                ['title' => 'Forex option trading in INR'],
            ],
            'plan' => [
                ['title' => '₹1,000', 'body' => 'Start small and fast with leveraged capital and a low entry barrier.', 'detail' => 'Profit share 50%. Cycle length 5 days. Losses are not billed as an extra charge.', 'note' => 'A low entry barrier', 'value' => 'Leveraged capital', 'is_featured' => false],
                ['title' => '₹5,000', 'body' => 'More capital and flexibility for traders ready to scale their strategy.', 'detail' => 'Profit share 50%. Cycle length 5 days. Access is issued within 24–48 hours of payment.', 'note' => 'Traders ready to scale', 'value' => 'Larger funded balance', 'is_featured' => true],
                ['title' => '₹10,000', 'body' => 'Maximum funding for experienced traders who want to operate at scale.', 'detail' => 'Profit share 50%. Cycle length 5 days. Payouts are requested after the profit target.', 'note' => 'Experienced traders', 'value' => 'Up to ₹1,00,000', 'is_featured' => false],
            ],
            'reason' => [
                ['title' => 'Plans for every trader', 'body' => 'From beginners to experienced professionals, choose the funding level that fits you.'],
                ['title' => 'Small investment, huge potential', 'body' => 'Get funded with real capital for as little as ₹1,000.'],
                ['title' => 'Dedicated support', 'body' => 'Round-the-clock assistance to help you trade safely and confidently.'],
            ],
            'quote' => [
                ['title' => 'USD / INR', 'value' => '83.42', 'extra' => '83.51', 'note' => '+0.12%', 'tone' => 'up'],
                ['title' => 'EUR / INR', 'value' => '90.18', 'extra' => '90.34', 'note' => '-0.08%', 'tone' => 'down'],
                ['title' => 'GBP / INR', 'value' => '105.62', 'extra' => '105.90', 'note' => '+0.21%', 'tone' => 'up'],
                ['title' => 'XAU / INR', 'value' => '7,240', 'extra' => '7,268', 'note' => '+0.44%', 'tone' => 'up'],
            ],
            'pnl_stat' => [
                ['title' => '₹4,280', 'body' => 'Sample profit'],
                ['title' => '50%', 'body' => 'Share ready to request'],
                ['title' => '5 Days', 'body' => 'Current cycle'],
            ],
            'trade' => [
                ['title' => 'Day 1', 'note' => 'USD / INR', 'detail' => 'Buy', 'value' => '+₹1,240', 'tone' => 'up'],
                ['title' => 'Day 2', 'note' => 'EUR / INR', 'detail' => 'Sell', 'value' => '−₹460', 'tone' => 'down'],
                ['title' => 'Day 3', 'note' => 'GBP / INR', 'detail' => 'Buy', 'value' => '+₹3,500', 'tone' => 'up'],
            ],
        ];

        foreach ($rows as $kind => $items) {
            foreach ($items as $position => $item) {
                InvestmentItem::query()->create([
                    'investment_setting_id' => $setting->id,
                    'kind' => $kind,
                    'position' => $position + 1,
                    'title' => $item['title'],
                    'body' => $item['body'] ?? null,
                    'detail' => $item['detail'] ?? null,
                    'note' => $item['note'] ?? null,
                    'value' => $item['value'] ?? null,
                    'extra' => $item['extra'] ?? null,
                    'tone' => $item['tone'] ?? null,
                    'is_featured' => (bool) ($item['is_featured'] ?? false),
                ]);
            }
        }
    }
};
