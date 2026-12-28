<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/customers')->assertRedirect('/login');
        $this->get('/admin/committee/members')->assertRedirect('/login');
        $this->get('/admin/committee/history')->assertRedirect('/login');
        $this->get('/admin/categories')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/orders')->assertRedirect('/login');
        $this->get('/admin/companies')->assertRedirect('/login');
        $this->get('/admin/packages')->assertRedirect('/login');
        $this->get('/admin/packages/upgrades')->assertRedirect('/login');
        $this->get('/admin/funds/requests')->assertRedirect('/login');
        $this->get('/admin/funds/address')->assertRedirect('/login');
        $this->get('/admin/funds/send')->assertRedirect('/login');
        $this->get('/admin/funds/history')->assertRedirect('/login');
        $this->get('/admin/banners')->assertRedirect('/login');
        $this->get('/admin/email')->assertRedirect('/login');
        $this->get('/admin/smtp')->assertRedirect('/login');
    }

    public function test_a_member_cannot_open_the_admin_layout(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get('/admin')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/customers')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/committee/members')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/committee/history')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/categories')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/products')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/orders')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/companies')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/packages')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/packages/upgrades')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/funds/requests')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/funds/address')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/funds/send')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/funds/history')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/banners')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/email')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/smtp')
            ->assertForbidden();
    }

    public function test_any_account_with_the_super_admin_role_can_open_the_admin_panel(): void
    {
        User::factory()->create();

        $admin = User::factory()->create([
            'email' => 'desk@example.com',
            'password' => 'password1',
            'user_role' => 'super_admin',
        ]);

        $this->assertNotSame(1, $admin->id);
        $this->assertNotSame('superadmin@software.com', $admin->email);
        $this->assertTrue($admin->isSuperAdmin());

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect('/admin');

        $this->post('/logout');

        $this->post('/login', [
            'email' => 'desk@example.com',
            'password' => 'password1',
        ])->assertRedirect('/admin');
    }

    public function test_the_matching_email_is_not_enough_without_the_super_admin_role(): void
    {
        $wrongRole = User::factory()->superAdmin()->create([
            'user_role' => 'users',
        ]);

        $this->assertSame(1, $wrongRole->id);
        $this->assertSame('superadmin@software.com', $wrongRole->email);
        $this->assertFalse($wrongRole->isSuperAdmin());
        $this->actingAs($wrongRole)->get('/admin')->assertForbidden();
        $this->actingAs($wrongRole)->get('/dashboard')->assertOk()->assertDontSee('Category')->assertDontSee('Company');
    }

    public function test_the_super_admin_sees_the_admin_layout_and_category(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->assertTrue($admin->isSuperAdmin());

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Welcome back, Super Admin')
            ->assertSee('superadmin@software.com')
            ->assertSee('Super Admin')
            ->assertSee('Customer Management')
            ->assertSee('All Customers')
            ->assertSee('Franchise Members')
            ->assertSee('Franchise Members')
            ->assertSee('Open franchise members')
            ->assertSee('Committee')
            ->assertSee('Committee Member')
            ->assertSee('Committee History')
            ->assertSee('Open committee')
            ->assertSee('Category')
            ->assertSee('Product')
            ->assertSee('Order Management')
            ->assertSee('Show all orders')
            ->assertSee('Income Management')
            ->assertSee('Franchise Income History')
            ->assertSee('Open franchise income')
            ->assertSee('Withdrawal Management')
            ->assertSee('Pending List')
            ->assertSee('Approve List')
            ->assertSee('Rejected List')
            ->assertSee('Open withdrawals')
            ->assertSee('Auto Pool Management')
            ->assertSee('Open auto pool')
            ->assertSee('Company')
            ->assertSee('List of Company')
            ->assertSee('List of Template')
            ->assertSee('Investment site')
            ->assertSee('Open investment site')
            ->assertSee('Package Management')
            ->assertSee('List package')
            ->assertSee('Upgrade History')
            ->assertSee('Package Qualification History')
            ->assertSee('Fund Management')
            ->assertSee('Fund Request List')
            ->assertSee('Update Fund Address')
            ->assertSee('Send Fund')
            ->assertSee('Fund Transfer History')
            ->assertSee('Open funds')
            ->assertSee('Banner')
            ->assertSee('Email template')
            ->assertSee('SMTP')
            ->assertSee('Open customers')
            ->assertSee('Open categories')
            ->assertSee('Open products')
            ->assertSee('Open orders')
            ->assertSee('Open companies')
            ->assertSee('Open packages')
            ->assertSee('Open banners')
            ->assertSee('Open email template')
            ->assertSee('Open SMTP')
            ->assertDontSee('Manage Profile')
            ->assertDontSee('Ref Link')
            ->assertDontSee('My Team');

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect('/admin');
    }

    public function test_the_super_admin_is_sent_to_the_admin_layout_after_login(): void
    {
        User::factory()->superAdmin()->create([
            'password' => 'password1',
        ]);

        $this->post('/login', [
            'email' => 'superadmin@software.com',
            'password' => 'password1',
        ])->assertRedirect('/admin');

        $this->assertAuthenticated();
    }
}
