<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Template;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvestmentTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_company_template_is_what_its_domain_shows(): void
    {
        $investment = Template::query()->where('key', 'investment')->firstOrFail();
        $shop = Template::query()->where('key', 'ecommerce')->firstOrFail();

        $leverage = Company::factory()->create([
            'name' => 'Leverage Biz',
            'slug' => 'leverage-biz',
            'website' => 'https://www.theleveragebiz.com',
            'template_id' => $investment->id,
            'is_active' => true,
        ]);
        Company::factory()->create([
            'name' => 'Green Smart India',
            'slug' => 'green-smart-india',
            'website' => 'https://gsihomeshop.com',
            'template_id' => $shop->id,
            'is_active' => true,
        ]);

        $this->get('http://www.theleveragebiz.com/')
            ->assertOk()
            ->assertSee('Fast payouts in 5 days', false)
            ->assertDontSee('Green Smart India E Services');

        $this->get('http://theleveragebiz.com/')
            ->assertOk()
            ->assertSee('Funded trading platform', false);

        $this->get('http://www.gsihomeshop.com/')
            ->assertOk()
            ->assertSee('Green Smart India E Services')
            ->assertDontSee('Fast payouts in 5 days');

        $leverage->update(['template_id' => $shop->id]);

        $this->get('http://www.theleveragebiz.com/')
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
