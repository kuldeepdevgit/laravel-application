<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_uploaded_logo_follows_the_current_website(): void
    {
        Company::factory()->create([
            'name' => 'Leverage Biz',
            'website' => 'https://www.theleveragebiz.com',
            'logo' => 'uploads/logo/leverage.png',
            'is_active' => true,
        ]);

        $this->get('http://www.theleveragebiz.com/login')
            ->assertOk()
            ->assertSee('uploads/logo/leverage.png', false)
            ->assertSee('Leverage Biz', false)
            ->assertDontSee('images/green-smart-india.png', false);

        $this->get('http://theleveragebiz.com/register')
            ->assertOk()
            ->assertSee('uploads/logo/leverage.png', false);

        $this->get('http://www.theleveragebiz.com/investment')
            ->assertOk()
            ->assertSee('uploads/logo/leverage.png', false);

        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->get('http://www.theleveragebiz.com/admin')
            ->assertOk()
            ->assertSee('uploads/logo/leverage.png', false)
            ->assertDontSee('images/green-smart-india.png', false);

        $member = User::factory()->create();

        $this->actingAs($member)
            ->get('http://www.theleveragebiz.com/dashboard')
            ->assertOk()
            ->assertSee('uploads/logo/leverage.png', false)
            ->assertDontSee('images/green-smart-india.png', false);

        $this->actingAs($member)
            ->get('http://www.gsihomeshop.com/dashboard')
            ->assertOk()
            ->assertSee('images/green-smart-india.png', false)
            ->assertDontSee('uploads/logo/leverage.png', false);
    }
};
