<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/withdrawals/pending')->assertRedirect('/login');
        $this->get('/admin/withdrawals/approved')->assertRedirect('/login');
        $this->get('/admin/withdrawals/rejected')->assertRedirect('/login');
        $this->patch('/admin/withdrawals/1/status')->assertRedirect('/login');
    }

    public function test_a_member_cannot_open_withdrawal_management(): void
    {
        $member = User::factory()->create();
        $withdrawal = Withdrawal::factory()->for($member)->create();

        $this->actingAs($member)
            ->get('/admin/withdrawals/pending')
            ->assertForbidden();

        $this->actingAs($member)
            ->patch('/admin/withdrawals/'.$withdrawal->id.'/status', ['status' => 'approved'])
            ->assertForbidden();
    }

    public function test_the_super_admin_sees_each_withdrawal_list(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->create([
            'name' => 'Asha Rao',
            'user_name' => 'GSI200001',
            'email' => 'asha@example.com',
        ]);
        $other = User::factory()->create([
            'name' => 'Ravi Kumar',
            'user_name' => 'GSI200002',
        ]);

        Withdrawal::factory()->for($member)->create([
            'amount' => 1000,
            'admin_charge' => 150,
            'tds' => 0,
            'grand_amount' => 850,
            'status' => Withdrawal::STATUS_PENDING,
            'created_at' => '2026-12-20 10:00:00',
        ]);
        Withdrawal::factory()->for($other)->approved()->create([
            'amount' => 500,
            'admin_charge' => 75,
            'tds' => 0,
            'grand_amount' => 425,
            'created_at' => '2026-12-21 10:00:00',
        ]);
        Withdrawal::factory()->for($member)->rejected()->create([
            'amount' => 800,
            'admin_charge' => 120,
            'tds' => 0,
            'grand_amount' => 680,
            'created_at' => '2026-12-19 10:00:00',
        ]);

        $this->actingAs($admin)
            ->get('/admin/withdrawals/pending')
            ->assertOk()
            ->assertSee('Withdrawal Management')
            ->assertSee('Pending List')
            ->assertSee('Approve List')
            ->assertSee('Rejected List')
            ->assertSee('Asha Rao')
            ->assertSee('GSI200001')
            ->assertSeeInOrder(['₹1,000.00', '₹150.00', '₹850.00', 'Dec 20, 2026', 'Pending'])
            ->assertSee('Approve')
            ->assertSee('Reject')
            ->assertDontSee('Ravi Kumar')
            ->assertDontSee('₹500.00')
            ->assertDontSee('₹800.00');

        $this->actingAs($admin)
            ->get('/admin/withdrawals/approved')
            ->assertOk()
            ->assertSee('Approve List')
            ->assertSee('Ravi Kumar')
            ->assertSeeInOrder(['₹500.00', '₹75.00', '₹425.00', 'Dec 21, 2026', 'Approved'])
            ->assertDontSee('Asha Rao')
            ->assertDontSee('>Approve</button>', false);

        $this->actingAs($admin)
            ->get('/admin/withdrawals/rejected')
            ->assertOk()
            ->assertSee('Rejected List')
            ->assertSee('Asha Rao')
            ->assertSeeInOrder(['₹800.00', '₹120.00', '₹680.00', 'Dec 19, 2026', 'Rejected'])
            ->assertDontSee('Ravi Kumar')
            ->assertDontSee('₹1,000.00');
    }

    public function test_an_empty_pending_list_says_there_is_no_record(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->get('/admin/withdrawals/pending')
            ->assertOk()
            ->assertSee('No Record')
            ->assertDontSee('>Approve</button>', false);
    }

    public function test_the_super_admin_can_search_a_withdrawal_list(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $asha = User::factory()->create([
            'name' => 'Asha Rao',
            'user_name' => 'GSI200001',
            'email' => 'asha@example.com',
        ]);
        $ravi = User::factory()->create([
            'name' => 'Ravi Kumar',
            'user_name' => 'GSI200002',
            'email' => 'ravi@example.com',
        ]);

        Withdrawal::factory()->for($asha)->create(['amount' => 1000, 'admin_charge' => 150, 'tds' => 0, 'grand_amount' => 850]);
        Withdrawal::factory()->for($ravi)->create(['amount' => 600, 'admin_charge' => 90, 'tds' => 0, 'grand_amount' => 510]);

        $this->actingAs($admin)
            ->get('/admin/withdrawals/pending?q=GSI200002')
            ->assertOk()
            ->assertSee('Ravi Kumar')
            ->assertSee('₹600.00')
            ->assertDontSee('Asha Rao')
            ->assertDontSee('₹1,000.00');
    }

    public function test_the_super_admin_can_approve_or_reject_a_pending_withdrawal(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $approved = Withdrawal::factory()->create([
            'amount' => 1000,
            'admin_charge' => 150,
            'tds' => 0,
            'grand_amount' => 850,
        ]);
        $rejected = Withdrawal::factory()->create([
            'amount' => 800,
            'admin_charge' => 120,
            'tds' => 0,
            'grand_amount' => 680,
        ]);

        $this->actingAs($admin)
            ->from('/admin/withdrawals/pending')
            ->patch('/admin/withdrawals/'.$approved->id.'/status', ['status' => 'approved'])
            ->assertRedirect('/admin/withdrawals/pending')
            ->assertSessionHas('status', 'Withdrawal is now Approved.');

        $this->actingAs($admin)
            ->from('/admin/withdrawals/pending')
            ->patch('/admin/withdrawals/'.$rejected->id.'/status', ['status' => 'rejected'])
            ->assertRedirect('/admin/withdrawals/pending')
            ->assertSessionHas('status', 'Withdrawal is now Rejected.');

        $this->assertSame(Withdrawal::STATUS_APPROVED, $approved->fresh()->status);
        $this->assertSame(Withdrawal::STATUS_REJECTED, $rejected->fresh()->status);

        $this->actingAs($admin)
            ->from('/admin/withdrawals/pending')
            ->patch('/admin/withdrawals/'.$approved->id.'/status', ['status' => 'shipped'])
            ->assertRedirect('/admin/withdrawals/pending')
            ->assertSessionHasErrors('status');

        $this->assertSame(Withdrawal::STATUS_APPROVED, $approved->fresh()->status);
    }

    public function test_an_unknown_withdrawal_list_is_not_found(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->get('/admin/withdrawals/cancelled')
            ->assertNotFound();
    }
}
