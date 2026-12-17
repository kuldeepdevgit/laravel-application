<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_paid_and_activation_date_are_indexed(): void
    {
        $columns = collect(Schema::getIndexes('users'))->pluck('columns');

        $this->assertTrue($columns->contains(fn (array $indexed): bool => $indexed === ['user_paid']));
        $this->assertTrue($columns->contains(fn (array $indexed): bool => $indexed === ['activation_date']));
        $this->assertTrue($columns->contains(fn (array $indexed): bool => $indexed === ['is_franchise']));
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/customers')->assertRedirect('/login');
        $this->get('/admin/franchises')->assertRedirect('/login');
        $this->post('/admin/customers/1/login')->assertRedirect('/login');
        $this->post('/admin/customers/1/franchise')->assertRedirect('/login');
        $this->post('/impersonation/stop')->assertRedirect('/login');
    }

    public function test_a_member_cannot_open_customer_management(): void
    {
        $member = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($member)
            ->get('/admin/customers')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/customers/'.$other->id.'/edit')
            ->assertForbidden();

        $this->actingAs($member)
            ->put('/admin/customers/'.$other->id, [
                'name' => 'Changed Name',
                'user_name' => 'GSI3000003',
                'email' => 'changed@example.com',
                'phone_number' => '9876543210',
            ])
            ->assertForbidden();

        $this->actingAs($member)
            ->post('/admin/customers/'.$other->id.'/login')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/franchises')
            ->assertForbidden();

        $this->actingAs($member)
            ->post('/admin/customers/'.$other->id.'/franchise')
            ->assertForbidden();
    }

    public function test_the_super_admin_sees_every_account_in_the_table(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->create([
            'name' => 'Asha Patel',
            'user_name' => 'GSI2000002',
            'email' => 'asha@example.com',
            'phone_number' => '9876543210',
            'sponsor_name' => 'Super Admin',
            'position' => 1,
            'user_paid' => User::PAID,
            'activation_date' => '2026-03-04',
        ]);

        $this->actingAs($admin)
            ->get('/admin/customers')
            ->assertOk()
            ->assertSee('Customer Management')
            ->assertSee('Asha Patel')
            ->assertSee('GSI2000002')
            ->assertSee('asha@example.com')
            ->assertSee('9876543210')
            ->assertSee('Super Admin')
            ->assertSee('Left')
            ->assertSee('Customer')
            ->assertSee('User paid')
            ->assertSee('Activation date')
            ->assertSee('Paid')
            ->assertSee('Unpaid')
            ->assertSee('Mar 4, 2026')
            ->assertSee('Edit')
            ->assertSee('Make franchise')
            ->assertSee('All Customers')
            ->assertSee('Franchise Members')
            ->assertSee('Auto login')
            ->assertSee('target="_blank"', false)
            ->assertSee(route('admin.customers.login', $member), false)
            ->assertSee(route('admin.customers.franchise', $member), false)
            ->assertDontSee(route('admin.customers.login', $admin), false)
            ->assertDontSee(route('admin.customers.franchise', $admin), false)
            ->assertDontSee('Manage Profile')
            ->assertDontSee('Ref Link');
    }

    public function test_search_matches_a_customer_and_hides_the_rest(): void
    {
        $admin = User::factory()->superAdmin()->create();
        User::factory()->create([
            'name' => 'Asha Patel',
            'email' => 'asha@example.com',
        ]);
        User::factory()->create([
            'name' => 'Rohan Das',
            'email' => 'rohan@example.com',
        ]);

        $this->actingAs($admin)
            ->get('/admin/customers?q=Asha')
            ->assertOk()
            ->assertSee('Asha Patel')
            ->assertDontSee('Rohan Das');

        $this->actingAs($admin)
            ->get('/admin/customers?q=nobody-here')
            ->assertOk()
            ->assertSee('No matches')
            ->assertDontSee('Rohan Das');
    }

    public function test_the_super_admin_can_edit_a_customer_without_changing_the_password(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->create([
            'name' => 'Asha Patel',
            'user_name' => 'GSI2000002',
            'email' => 'asha@example.com',
            'phone_number' => '9876543210',
        ]);

        $this->actingAs($admin)
            ->get('/admin/customers/'.$member->id.'/edit')
            ->assertOk()
            ->assertSee('Edit customer')
            ->assertSee('Asha Patel')
            ->assertSee('Save customer')
            ->assertDontSee('Manage Profile');

        $this->actingAs($admin)
            ->put('/admin/customers/'.$member->id, [
                'name' => 'Asha R. Patel',
                'user_name' => 'GSI2000002',
                'email' => 'asha.patel@example.com',
                'phone_number' => '9123456780',
                'sponsor_name' => 'Super Admin',
                'position' => 2,
                'address' => '12 Market Road',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'zip_code' => '411001',
                'usdt_bep20' => '0x1111111111111111111111111111111111111111',
            ])
            ->assertRedirect('/admin/customers')
            ->assertSessionHas('status', 'Customer saved.');

        $member->refresh();

        $this->assertSame('Asha R. Patel', $member->name);
        $this->assertSame('asha.patel@example.com', $member->email);
        $this->assertSame('9123456780', $member->phone_number);
        $this->assertSame(2, $member->position);
        $this->assertSame('12 Market Road', $member->address);
        $this->assertSame('Pune', $member->city);
        $this->assertSame('Maharashtra', $member->state);
        $this->assertSame('411001', $member->zip_code);
        $this->assertSame('0x1111111111111111111111111111111111111111', $member->usdt_bep20);
        $this->assertSame('users', $member->user_role);
        $this->assertTrue(Hash::check('password', $member->password));
    }

    public function test_a_new_password_replaces_the_customer_password(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->create([
            'user_name' => 'GSI2000002',
            'email' => 'asha@example.com',
            'phone_number' => '9876543210',
        ]);

        $this->actingAs($admin)
            ->put('/admin/customers/'.$member->id, [
                'name' => $member->name,
                'user_name' => 'GSI2000002',
                'email' => 'asha@example.com',
                'phone_number' => '9876543210',
                'password' => 'newpassword1',
                'password_confirmation' => 'newpassword1',
            ])
            ->assertRedirect('/admin/customers');

        $this->assertTrue(Hash::check('newpassword1', $member->refresh()->password));
    }

    public function test_a_duplicate_email_is_rejected(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->create([
            'user_name' => 'GSI2000002',
            'email' => 'asha@example.com',
            'phone_number' => '9876543210',
        ]);
        User::factory()->create([
            'email' => 'taken@example.com',
        ]);

        $this->actingAs($admin)
            ->from('/admin/customers/'.$member->id.'/edit')
            ->put('/admin/customers/'.$member->id, [
                'name' => $member->name,
                'user_name' => 'GSI2000002',
                'email' => 'taken@example.com',
                'phone_number' => '9876543210',
            ])
            ->assertRedirect('/admin/customers/'.$member->id.'/edit')
            ->assertSessionHasErrors('email');

        $this->assertSame('asha@example.com', $member->refresh()->email);
    }

    public function test_the_super_admin_email_cannot_be_changed(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->put('/admin/customers/'.$admin->id, [
                'name' => 'Super Admin',
                'user_name' => 'GSI1000001',
                'email' => 'other@software.com',
                'phone_number' => '9876543210',
            ])
            ->assertRedirect('/admin/customers');

        $admin->refresh();

        $this->assertSame('superadmin@software.com', $admin->email);
        $this->assertSame('9876543210', $admin->phone_number);
        $this->assertTrue($admin->isSuperAdmin());
    }

    public function test_auto_login_opens_the_customer_dashboard_and_can_return(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->create([
            'name' => 'Asha Patel',
            'user_name' => 'GSI2000002',
        ]);

        $this->actingAs($admin)
            ->post('/admin/customers/'.$member->id.'/login')
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($admin);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Signed in as Asha Patel')
            ->assertSee('Back to admin')
            ->assertSee('Manage Profile')
            ->assertSee(route('admin.dashboard'), false);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Customer Management')
            ->assertSee('Viewing Asha Patel')
            ->assertSee('Your admin sign-in is still active.')
            ->assertSee('All Customers');

        $this->get('/admin/customers')
            ->assertOk()
            ->assertSee('Make franchise');

        $this->assertAuthenticatedAs($admin);

        $this->post('/impersonation/stop')
            ->assertRedirect('/admin/customers')
            ->assertSessionHas('status', 'Signed back in as Super Admin.');

        $this->assertAuthenticatedAs($admin);

        $this->get('/dashboard')
            ->assertRedirect('/admin');

        $this->get('/admin/customers')
            ->assertOk()
            ->assertSee('Asha Patel')
            ->assertDontSee('Viewing Asha Patel');
    }

    public function test_auto_login_cannot_target_the_super_admin(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->post('/admin/customers/'.$admin->id.'/login')
            ->assertForbidden();

        $this->assertAuthenticatedAs($admin);
    }

    public function test_a_member_cannot_return_to_admin_without_an_auto_login(): void
    {
        $member = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($member)
            ->post('/impersonation/stop')
            ->assertForbidden();

        $this->actingAs($member)
            ->withSession(['impersonated_user_id' => $other->id])
            ->post('/impersonation/stop')
            ->assertForbidden();

        $this->assertAuthenticatedAs($member);
    }

    public function test_the_super_admin_can_make_and_remove_a_franchise_member(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->create([
            'name' => 'Asha Patel',
            'user_name' => 'GSI2000002',
            'email' => 'asha@example.com',
            'phone_number' => '9876543210',
        ]);

        $this->actingAs($admin)
            ->get('/admin/customers/'.$member->id.'/edit')
            ->assertOk()
            ->assertSee('Make franchise')
            ->assertSee('GSI2000002');

        $this->actingAs($admin)
            ->from('/admin/customers')
            ->post('/admin/customers/'.$member->id.'/franchise')
            ->assertRedirect('/admin/customers')
            ->assertSessionHas('status', 'Asha Patel is now a franchise member.');

        $this->assertTrue($member->refresh()->isFranchise());

        $this->actingAs($admin)
            ->put('/admin/customers/'.$member->id, [
                'name' => 'Asha Patel',
                'user_name' => 'GSI2000002',
                'email' => 'asha@example.com',
                'phone_number' => '9876543210',
            ])
            ->assertRedirect('/admin/customers');

        $this->assertTrue($member->refresh()->isFranchise());

        $this->actingAs($admin)
            ->get('/admin/franchises')
            ->assertOk()
            ->assertSee('Franchise Members')
            ->assertSee('All Customers')
            ->assertSee('Asha Patel')
            ->assertSee('GSI2000002')
            ->assertSee('asha@example.com')
            ->assertSee('9876543210')
            ->assertSee('Remove franchise')
            ->assertSee('target="_blank"', false)
            ->assertSee(route('admin.customers.franchise', $member), false);

        $this->actingAs($admin)
            ->from('/admin/franchises')
            ->post('/admin/customers/'.$member->id.'/franchise')
            ->assertRedirect('/admin/franchises')
            ->assertSessionHas('status', 'Asha Patel is no longer a franchise member.');

        $this->assertFalse($member->refresh()->isFranchise());

        $this->actingAs($admin)
            ->get('/admin/franchises')
            ->assertOk()
            ->assertSee('No franchise members yet')
            ->assertSee('Asha Patel is no longer a franchise member.')
            ->assertDontSee('GSI2000002');
    }

    public function test_franchise_member_search_lists_only_franchise_members(): void
    {
        $admin = User::factory()->superAdmin()->create();
        User::factory()->franchise()->create([
            'name' => 'Asha Patel',
            'user_name' => 'GSI2000002',
        ]);
        User::factory()->franchise()->create([
            'name' => 'Rohan Das',
            'user_name' => 'GSI2000003',
        ]);
        User::factory()->create([
            'name' => 'Meera Shah',
            'user_name' => 'GSI2000004',
        ]);

        $this->actingAs($admin)
            ->get('/admin/franchises')
            ->assertOk()
            ->assertSee('Asha Patel')
            ->assertSee('Rohan Das')
            ->assertDontSee('Meera Shah');

        $this->actingAs($admin)
            ->get('/admin/franchises?q=Asha')
            ->assertOk()
            ->assertSee('Asha Patel')
            ->assertDontSee('Rohan Das');

        $this->actingAs($admin)
            ->get('/admin/franchises?q=nobody-here')
            ->assertOk()
            ->assertSee('No matches')
            ->assertDontSee('Rohan Das');
    }

    public function test_the_super_admin_cannot_be_made_a_franchise_member(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->get('/admin/customers/'.$admin->id.'/edit')
            ->assertOk()
            ->assertDontSee('Make franchise');

        $this->actingAs($admin)
            ->post('/admin/customers/'.$admin->id.'/franchise')
            ->assertForbidden();

        $this->assertFalse($admin->refresh()->isFranchise());
    }

    public function test_an_admin_sees_only_users_from_their_company(): void
    {
        $home = Company::factory()->create([
            'name' => 'Green Smart India',
            'website' => 'https://www.gsihomeshop.com',
        ]);
        $leverage = Company::factory()->create([
            'name' => 'The Leverage Biz',
            'website' => 'https://www.theleveragebiz.com',
        ]);

        $homeAdmin = User::factory()->superAdmin()->create([
            'company_id' => $home->id,
        ]);
        $leverageAdmin = User::factory()->create([
            'name' => 'Leverage Admin',
            'user_name' => 'LVB1000001',
            'email' => 'admin@theleveragebiz.com',
            'user_role' => 'super_admin',
            'company_id' => $leverage->id,
        ]);
        $homeMember = User::factory()->franchise()->create([
            'name' => 'Home Member',
            'user_name' => 'GSI2000002',
            'email' => 'home@example.com',
            'company_id' => $home->id,
        ]);
        User::factory()->create([
            'name' => 'Second Home Member',
            'user_name' => 'GSI2000003',
            'email' => 'second-home@example.com',
            'company_id' => $home->id,
        ]);
        $leverageMember = User::factory()->create([
            'name' => 'Leverage Member',
            'user_name' => 'LVB2000002',
            'email' => 'leverage@example.com',
            'company_id' => $leverage->id,
        ]);

        $this->actingAs($homeAdmin)
            ->get('/admin/customers')
            ->assertOk()
            ->assertSee('Home Member')
            ->assertSee('Second Home Member')
            ->assertSee('superadmin@software.com')
            ->assertDontSee('Leverage Member')
            ->assertDontSee('Leverage Admin')
            ->assertDontSee('admin@theleveragebiz.com');

        $this->actingAs($homeAdmin)
            ->get('/admin/customers?q=Leverage')
            ->assertOk()
            ->assertSee('No matches')
            ->assertDontSee('Leverage Member');

        $this->actingAs($homeAdmin)
            ->get('/admin/franchises')
            ->assertOk()
            ->assertSee('Home Member')
            ->assertDontSee('Leverage Member');

        $this->actingAs($homeAdmin)
            ->get('/admin')
            ->assertOk()
            ->assertSeeInOrder(['Customers', '3'])
            ->assertSeeInOrder(['Franchise members', '1']);

        $this->actingAs($leverageAdmin)
            ->get('/admin/customers')
            ->assertOk()
            ->assertSee('Leverage Member')
            ->assertSee('Leverage Admin')
            ->assertDontSee('Home Member')
            ->assertDontSee('superadmin@software.com');

        $this->actingAs($leverageAdmin)
            ->get('/admin')
            ->assertOk()
            ->assertSeeInOrder(['Customers', '2'])
            ->assertSeeInOrder(['Franchise members', '0']);

        $this->actingAs($homeAdmin)
            ->get('/admin/customers/'.$leverageMember->id.'/edit')
            ->assertNotFound();

        $this->actingAs($homeAdmin)
            ->post('/admin/customers/'.$leverageMember->id.'/login')
            ->assertNotFound();

        $this->actingAs($leverageAdmin)
            ->post('/admin/customers/'.$homeMember->id.'/franchise')
            ->assertNotFound();

        $this->assertTrue($homeMember->refresh()->isFranchise());
    }
}
