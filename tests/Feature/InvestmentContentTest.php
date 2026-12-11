<?php

namespace Tests\Feature;

use App\Models\InvestmentSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvestmentContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_and_members_cannot_edit_the_investment_site(): void
    {
        $this->get('/admin/investment')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->get('/admin/investment')
            ->assertForbidden();
    }

    public function test_the_public_pages_use_the_saved_content(): void
    {
        $this->get('/investment')
            ->assertOk()
            ->assertSee('Fast payouts in 5 days', false)
            ->assertSee('USD / INR', false);

        $this->get('/investment/plans')
            ->assertOk()
            ->assertSee('₹5,000', false);

        $this->get('/investment/watchlist')
            ->assertOk()
            ->assertSee('GBP / INR', false);

        $this->get('/investment/pnl')
            ->assertOk()
            ->assertSee('Day 1', false);

        $this->get('/investment/terms')
            ->assertOk()
            ->assertSee('Terms & Conditions', false);
    }

    public function test_a_super_admin_can_change_the_investment_site(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $setting = InvestmentSetting::query()->firstOrFail();
        $payload = $setting->only(array_keys(InvestmentSetting::LIMITS));
        $payload['hero_title'] = 'Desk headline from admin';
        $payload['stats'] = [
            ['title' => '9/5', 'body' => 'Weekday desk'],
        ];
        $payload['steps'] = [
            ['title' => 'Open', 'body' => 'Create the account.'],
        ];
        $payload['features'] = [
            ['title' => 'Admin controlled feature'],
        ];
        $payload['plans'] = [
            ['title' => '₹2,000', 'body' => 'A plan saved in admin.', 'detail' => 'Paid after review.', 'note' => 'New traders', 'value' => '₹20,000', 'is_featured' => '1'],
        ];
        $payload['reasons'] = [
            ['title' => 'One desk', 'body' => 'Edited in admin.'],
        ];
        $payload['quotes'] = [
            ['title' => 'JPY / INR', 'value' => '0.55', 'extra' => '0.56', 'note' => '+0.03%', 'tone' => 'up'],
        ];
        $payload['pnl_stats'] = [
            ['title' => '₹900', 'body' => 'Saved profit'],
        ];
        $payload['trades'] = [
            ['title' => 'Day 4', 'note' => 'JPY / INR', 'detail' => 'Buy', 'value' => '+₹900', 'tone' => 'up'],
        ];

        $this->actingAs($admin)
            ->put('/admin/investment', $payload)
            ->assertRedirect(route('admin.investment.edit'))
            ->assertSessionHas('status', 'Investment site saved.');

        $this->get('/investment')
            ->assertOk()
            ->assertSee('Desk headline from admin', false)
            ->assertSee('9/5', false)
            ->assertSee('Admin controlled feature', false)
            ->assertSee('₹2,000', false)
            ->assertSee('JPY / INR', false)
            ->assertDontSee('Fast payouts in 5 days', false);

        $this->get('/investment/pnl')
            ->assertOk()
            ->assertSee('Day 4', false)
            ->assertSee('₹900', false)
            ->assertDontSee('Day 1', false);
    }
};
