<?php

namespace Tests\Feature;

use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvestmentTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_leverage_domain_uses_the_investment_template(): void
    {
        $this->get('http://www.theleveragebiz.com/')
            ->assertOk()
            ->assertSee('Fast payouts in 5 days', false)
            ->assertSee('Leverage Biz', false)
            ->assertSee('/investment-template/css/investment.css', false)
            ->assertDontSee('Green Smart India E Services');

        $this->get('http://theleveragebiz.com/')
            ->assertOk()
            ->assertSee('Funded trading platform', false);
    }

    public function test_other_domains_keep_the_shop_front_page(): void
    {
        $this->get('http://www.gsihomeshop.com/')
            ->assertOk()
            ->assertSee('Green Smart India E Services')
            ->assertDontSee('Fast payouts in 5 days');
    }

    public function test_activating_the_investment_template_changes_the_front_page(): void
    {
        $investment = Template::query()->where('key', 'investment')->firstOrFail();

        $this->patch(route('templates.update', $investment))
            ->assertRedirect(route('templates.index'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Fast payouts in 5 days', false)
            ->assertDontSee('Aero Quiet Headphones');

        $this->assertTrue(Template::query()->where('key', 'investment')->value('is_active'));
        $this->assertFalse(Template::query()->where('key', 'ecommerce')->value('is_active'));
    }
}
