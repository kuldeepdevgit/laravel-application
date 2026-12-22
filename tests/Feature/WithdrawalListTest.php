<?php

namespace Tests\Feature;

use App\Models\Income;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalListTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/dashboard/withdrawal-list')->assertRedirect('/login');
    }

    public function test_a_member_sees_an_empty_withdrawal_list(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/dashboard/withdrawal-list')
            ->assertOk()
            ->assertSee('Withdrawal List')
            ->assertSeeInOrder([
                '#',
                'Total WithDrawal',
                'Fees',
                'Grand WithDrawal',
                'Request Date',
                'Status',
                'No Record',
            ]);
    }

    public function test_a_member_sees_their_own_withdrawal_requests(): void
    {
        $member = User::factory()->create();
        $other = User::factory()->create();

        Withdrawal::factory()->for($member)->create([
            'amount' => 1000,
            'admin_charge' => 100,
            'tds' => 0,
            'grand_amount' => 900,
            'status' => Withdrawal::STATUS_PENDING,
            'created_at' => '2026-12-20 10:00:00',
        ]);
        Withdrawal::factory()->for($member)->approved()->create([
            'amount' => 500,
            'admin_charge' => 50,
            'tds' => 10,
            'grand_amount' => 440,
            'created_at' => '2026-12-21 10:00:00',
        ]);
        Withdrawal::factory()->for($other)->create([
            'amount' => 2500,
            'admin_charge' => 250,
            'tds' => 0,
            'grand_amount' => 2250,
        ]);

        $this->actingAs($member)
            ->get('/dashboard/withdrawal-list')
            ->assertOk()
            ->assertSeeInOrder([
                '₹500.00',
                '₹60.00',
                '₹440.00',
                'Dec 21, 2026',
                'Approved',
                '₹1,000.00',
                '₹100.00',
                '₹900.00',
                'Dec 20, 2026',
                'Pending',
            ])
            ->assertDontSee('₹2,500.00')
            ->assertDontSee('>Admin</th>', false)
            ->assertDontSee('>TDS</th>', false)
            ->assertDontSee('No Record');
    }

    public function test_pending_and_approved_withdrawals_reduce_the_income_wallet(): void
    {
        $member = User::factory()->create();

        Income::factory()->for($member)->create([
            'amount' => 160,
            'order_bv' => 1600,
        ]);
        Withdrawal::factory()->for($member)->create([
            'amount' => 40,
            'admin_charge' => 4,
            'tds' => 0,
            'grand_amount' => 36,
        ]);
        Withdrawal::factory()->for($member)->approved()->create([
            'amount' => 20,
            'admin_charge' => 2,
            'tds' => 0,
            'grand_amount' => 18,
        ]);
        Withdrawal::factory()->for($member)->rejected()->create([
            'amount' => 80,
            'admin_charge' => 8,
            'tds' => 0,
            'grand_amount' => 72,
        ]);

        $this->actingAs($member)
            ->get('/dashboard/wallet')
            ->assertOk()
            ->assertSeeInOrder([
                'Total Withdrawal',
                '₹60.00',
                'Total Income',
                '₹160.00',
                'Total Available Balance',
                '₹100.00',
            ]);
    }
}
