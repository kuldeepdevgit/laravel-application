<?php

namespace Tests\Feature;

use App\Models\Income;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawalFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/dashboard/withdrawal-now')->assertRedirect('/login');
        $this->post('/dashboard/withdrawal-now', ['amount' => 500])->assertRedirect('/login');
    }

    public function test_the_form_shows_the_current_balance_and_the_charges(): void
    {
        $member = User::factory()->create();
        Income::factory()->for($member)->create([
            'amount' => 1000,
            'order_bv' => 10000,
        ]);

        $this->actingAs($member)
            ->get('/dashboard/withdrawal-now')
            ->assertOk()
            ->assertSee('Withdrawal Form')
            ->assertSee('Current Balance')
            ->assertSee('₹1,000.00')
            ->assertSee('Withdrawal Amount Available')
            ->assertSee('1000.00')
            ->assertSee('Franchise Sponsor Customer Working Withdrawal 15%')
            ->assertDontSee('Fees (15%)')
            ->assertSee('150.00')
            ->assertSee('Grand Payout')
            ->assertSee('850.00')
            ->assertSee('Minimum withdrawal ₹500.00')
            ->assertDontSee('Admin Charge')
            ->assertDontSee('TDS')
            ->assertSee('<button class="btn dash-btn" type="submit" >Submit</button>', false);
    }

    public function test_a_member_can_submit_a_withdrawal_request(): void
    {
        $member = User::factory()->create();
        Income::factory()->for($member)->create([
            'amount' => 1000,
            'order_bv' => 10000,
        ]);

        $this->actingAs($member)
            ->post('/dashboard/withdrawal-now', ['amount' => '1000.00'])
            ->assertRedirect('/dashboard/withdrawal-list')
            ->assertSessionHas('status', 'Withdrawal request submitted.');

        $withdrawal = Withdrawal::query()->first();

        $this->assertNotNull($withdrawal);
        $this->assertSame($member->id, $withdrawal->user_id);
        $this->assertSame('1000.00', $withdrawal->amount);
        $this->assertSame('150.00', $withdrawal->admin_charge);
        $this->assertSame('0.00', $withdrawal->tds);
        $this->assertSame('850.00', $withdrawal->grand_amount);
        $this->assertSame(Withdrawal::STATUS_PENDING, $withdrawal->status);

        $this->actingAs($member)
            ->get('/dashboard/withdrawal-list')
            ->assertOk()
            ->assertSee('Withdrawal request submitted.')
            ->assertSee('₹1,000.00')
            ->assertSee('Fees')
            ->assertSee('₹150.00')
            ->assertSee('₹850.00')
            ->assertDontSee('Admin Charge')
            ->assertDontSee('TDS')
            ->assertSee('Pending');

        $this->actingAs($member)
            ->get('/dashboard/wallet')
            ->assertOk()
            ->assertSeeInOrder([
                'Total Withdrawal',
                '₹1,000.00',
                'Total Available Balance',
                '₹0.00',
            ]);
    }

    public function test_a_member_with_the_minimum_balance_can_submit_a_withdrawal(): void
    {
        $member = User::factory()->create();
        Income::factory()->for($member)->create([
            'amount' => 500,
            'order_bv' => 5000,
        ]);

        $this->actingAs($member)
            ->get('/dashboard/withdrawal-now')
            ->assertOk()
            ->assertSee('₹500.00')
            ->assertSee('500.00')
            ->assertSee('<button class="btn dash-btn" type="submit" >Submit</button>', false);

        $this->actingAs($member)
            ->post('/dashboard/withdrawal-now', ['amount' => '500.00'])
            ->assertRedirect('/dashboard/withdrawal-list')
            ->assertSessionHas('status', 'Withdrawal request submitted.');

        $this->assertSame('500.00', Withdrawal::query()->first()?->amount);
    }

    public function test_a_member_cannot_withdraw_less_than_the_minimum(): void
    {
        $member = User::factory()->create();
        Income::factory()->for($member)->create([
            'amount' => 2000,
            'order_bv' => 20000,
        ]);

        $this->actingAs($member)
            ->from('/dashboard/withdrawal-now')
            ->post('/dashboard/withdrawal-now', ['amount' => '499.99'])
            ->assertRedirect('/dashboard/withdrawal-now')
            ->assertSessionHasErrors('amount');

        $this->assertSame(0, Withdrawal::query()->count());
    }

    public function test_a_member_cannot_withdraw_more_than_the_available_amount(): void
    {
        $member = User::factory()->create();
        Income::factory()->for($member)->create([
            'amount' => 1000,
            'order_bv' => 10000,
        ]);

        $this->actingAs($member)
            ->from('/dashboard/withdrawal-now')
            ->post('/dashboard/withdrawal-now', ['amount' => '1000.01'])
            ->assertRedirect('/dashboard/withdrawal-now')
            ->assertSessionHasErrors('amount');

        $this->assertSame(0, Withdrawal::query()->count());
    }

    public function test_a_member_below_the_minimum_available_amount_cannot_submit_a_withdrawal(): void
    {
        $member = User::factory()->create();
        Income::factory()->for($member)->create([
            'amount' => 49,
            'order_bv' => 490,
        ]);

        $this->actingAs($member)
            ->get('/dashboard/withdrawal-now')
            ->assertOk()
            ->assertSee('₹49.00')
            ->assertSee('49.00')
            ->assertSee('Minimum withdrawal ₹500.00')
            ->assertSee('<button class="btn dash-btn" type="submit" disabled>Submit</button>', false);

        $this->actingAs($member)
            ->from('/dashboard/withdrawal-now')
            ->post('/dashboard/withdrawal-now', ['amount' => '49.00'])
            ->assertRedirect('/dashboard/withdrawal-now')
            ->assertSessionHasErrors('amount');

        $this->assertSame(0, Withdrawal::query()->count());
    }
}
