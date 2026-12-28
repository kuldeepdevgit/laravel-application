<?php

namespace Tests\Feature;

use App\Models\Income;
use App\Models\LevelIncomeHistory;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\User;
use App\Models\UserAutoPoolMemberList;
use App\Models\UserAutoPoolTree;
use App\Models\UserMatchingDailyClosing;
use App\Models\WalletEntry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    public function test_approving_an_order_credits_the_franchise_sponsor_wallet_once(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $buyer = User::factory()->create([
            'name' => 'Asha Rao',
            'user_name' => 'GSI200001',
        ]);
        $sponsor = User::factory()->franchise()->create([
            'name' => 'Franchise Sponsor',
            'user_name' => 'GSI100001',
        ]);
        $order = Order::factory()->for($buyer)->create([
            'number' => 'NB-500005',
            'name' => 'Asha Rao',
            'status' => 'pending',
            'total_bv' => 1600,
        ]);
        OrderPayment::factory()->for($order)->for($buyer)->create([
            'franchise_sponsor_id' => 'gsi100001',
        ]);

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$order->id.'/status', ['status' => 'confirmed'])
            ->assertRedirect();

        $entry = WalletEntry::query()->first();

        $this->assertNotNull($entry);
        $this->assertSame($sponsor->id, $entry->user_id);
        $this->assertSame(Income::query()->first()->id, $entry->income_id);
        $this->assertSame($order->id, $entry->order_id);
        $this->assertSame(WalletEntry::CREDIT, $entry->direction);
        $this->assertSame(WalletEntry::SOURCE_FRANCHISE, $entry->source);
        $this->assertSame('Franchise income · NB-500005', $entry->description);
        $this->assertSame('160.00', $entry->amount);
        $this->assertSame('160.00', $entry->balance);

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$order->id.'/status', ['status' => 'pending'])
            ->assertRedirect();

        $this->actingAs($admin)
            ->patch('/admin/orders/'.$order->id.'/status', ['status' => 'confirmed'])
            ->assertRedirect();

        $this->assertSame(1, WalletEntry::query()->count());

        $this->actingAs($sponsor)
            ->get('/dashboard/wallet')
            ->assertOk()
            ->assertSee('Income Wallet')
            ->assertSee('Income Heading')
            ->assertSee('Total Income')
            ->assertSee('Total Franchise Income')
            ->assertSee('Total Available Balance')
            ->assertSee('₹160.00')
            ->assertDontSee('Wallet History')
            ->assertDontSee('Franchise income · NB-500005')
            ->assertSeeInOrder(['DCB Income History', 'Franchise Income History', '3x Matrix Level Income', 'Income Wallet']);

        $this->actingAs($sponsor)
            ->get('/dashboard/franchise-income-history')
            ->assertOk()
            ->assertSee('Credit')
            ->assertSee('Debit')
            ->assertSee('₹160.00');
    }

    public function test_a_debit_reduces_the_wallet_balance_and_is_listed_separately(): void
    {
        $sponsor = User::factory()->create([
            'user_name' => 'GSI100001',
        ]);

        Income::factory()->for($sponsor)->create([
            'amount' => 160,
            'order_bv' => 1600,
        ]);

        WalletEntry::post(
            user: $sponsor,
            direction: WalletEntry::CREDIT,
            amount: 160,
            source: WalletEntry::SOURCE_FRANCHISE,
            description: 'Franchise income · NB-700007',
        );

        WalletEntry::post(
            user: $sponsor,
            direction: WalletEntry::DEBIT,
            amount: 40,
            source: 'adjustment',
            description: 'Wallet debit',
        );

        $this->assertSame('120.00', WalletEntry::query()->latest('id')->first()->balance);

        $this->actingAs($sponsor)
            ->get('/dashboard/wallet')
            ->assertOk()
            ->assertSee('₹160.00')
            ->assertDontSee('₹120.00')
            ->assertDontSee('₹40.00')
            ->assertDontSee('Total Wallet Debit')
            ->assertDontSee('Wallet History')
            ->assertDontSee('Wallet debit')
            ->assertDontSee('Franchise income · NB-700007');

        try {
            WalletEntry::post(
                user: $sponsor,
                direction: WalletEntry::DEBIT,
                amount: 500,
                source: 'adjustment',
                description: 'Too large',
            );
            $this->fail('A debit larger than the balance was accepted.');
        } catch (InvalidArgumentException $exception) {
            $this->assertSame('The wallet balance is not enough for this debit.', $exception->getMessage());
        }

        $this->assertSame(2, WalletEntry::query()->count());
    }

    public function test_another_member_sees_an_empty_wallet(): void
    {
        $sponsor = User::factory()->create();
        $other = User::factory()->create();

        WalletEntry::factory()->for($sponsor)->create([
            'amount' => 160,
            'balance' => 160,
            'description' => 'Franchise income · NB-600006',
        ]);

        $this->actingAs($other)
            ->get('/dashboard/wallet')
            ->assertOk()
            ->assertSee('₹0.00')
            ->assertDontSee('Wallet History')
            ->assertDontSee('No wallet entries yet')
            ->assertDontSee('NB-600006');
    }

    public function test_the_income_wallet_lists_every_income_type(): void
    {
        $member = User::factory()->create();
        $left = User::factory()->create();
        $right = User::factory()->create();
        $other = User::factory()->create();

        Income::factory()->for($member)->create([
            'amount' => 160,
            'order_bv' => 1600,
        ]);
        Income::factory()->for($other)->create([
            'amount' => 900,
            'order_bv' => 9000,
        ]);
        LevelIncomeHistory::factory()->credited()->create([
            'user_id' => $member->id,
            'level' => LevelIncomeHistory::LEVEL_ONE,
            'income' => 150,
        ]);
        LevelIncomeHistory::factory()->credited()->levelTwo()->create([
            'user_id' => $member->id,
            'income' => 80,
        ]);
        UserMatchingDailyClosing::factory()->create([
            'user_id' => $member->id,
            'total_income' => 50,
            'self_income' => 40,
            'sponsor_income' => 10,
        ]);
        UserAutoPoolMemberList::factory()->create([
            'user_id' => $member->id,
            'left_side_member' => $left->id.','.$other->id,
            'right_side_member' => (string) $right->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->actingAs($member)
            ->get('/dashboard/wallet')
            ->assertOk()
            ->assertSeeInOrder([
                'Income Heading',
                'Income',
                'Total DCB Income',
                '₹0.00',
                'Total Franchise Income',
                '₹160.00',
                'Total Matrix Level Income',
                '₹230.00',
                '4x Matrix Total Income',
                '₹50.00',
                '2x Matrix Silver Self Income',
                '₹9.00',
                '2x Matrix Silver Sponsor Income',
                '₹9.00',
                '2x Matrix Gold Self Income',
                '₹0.00',
                '2x Matrix Gold Sponsor Income',
                '₹0.00',
                '2x Matrix Diamond Self Income',
                '₹0.00',
                '2x Matrix Diamond Sponsor Income',
                '₹0.00',
                'Total Withdrawal',
                '₹0.00',
                'Total Income',
                '₹458.00',
                'Total Available Balance',
                '₹458.00',
            ])
            ->assertDontSee('₹900.00')
            ->assertDontSee('3x Matrix Level 1 Income')
            ->assertDontSee('3x Matrix Level 2 Income')
            ->assertDontSee('4x Matrix Self Income')
            ->assertDontSee('4x Matrix Sponsor Income')
            ->assertDontSee('Total Wallet Debit')
            ->assertDontSee('Wallet History');
    }

    public function test_the_income_wallet_lists_total_dcb_income_first_from_direct_member_orders(): void
    {
        $member = User::factory()->create([
            'name' => 'Priya Shah',
            'user_name' => 'GSI300001',
        ]);
        $direct = User::factory()->create([
            'sponsor_name' => 'gsi300001',
        ]);
        $namedDirect = User::factory()->create([
            'sponsor_name' => 'Priya Shah',
        ]);
        $indirect = User::factory()->create([
            'sponsor_name' => $direct->user_name,
        ]);
        $other = User::factory()->create();

        Order::factory()->for($member)->create([
            'status' => 'confirmed',
            'total_dcb' => 70,
        ]);
        Order::factory()->for($direct)->create([
            'status' => 'confirmed',
            'total_dcb' => 25.50,
        ]);
        Order::factory()->for($namedDirect)->create([
            'status' => 'confirmed',
            'total_dcb' => 10,
        ]);
        Order::factory()->for($direct)->create([
            'status' => 'pending',
            'total_dcb' => 80,
        ]);
        Order::factory()->for($direct)->create([
            'status' => 'rejected',
            'total_dcb' => 40,
        ]);
        Order::factory()->for($indirect)->create([
            'status' => 'confirmed',
            'total_dcb' => 15,
        ]);
        Order::factory()->for($other)->create([
            'status' => 'confirmed',
            'total_dcb' => 900,
        ]);

        $this->actingAs($member)
            ->get('/dashboard/wallet')
            ->assertOk()
            ->assertSeeInOrder([
                'Income Heading',
                'Income',
                'Total DCB Income',
                '₹35.50',
                'Total Franchise Income',
                'Total Income',
                '₹35.50',
                'Total Available Balance',
                '₹35.50',
            ])
            ->assertDontSee('₹70.00')
            ->assertDontSee('₹80.00')
            ->assertDontSee('₹40.00')
            ->assertDontSee('₹15.00')
            ->assertDontSee('₹900.00');
    }

    public function test_the_income_wallet_counts_closing_history_total_income(): void
    {
        $member = User::factory()->create([
            'user_name' => 'GSI300001',
        ]);
        $direct = User::factory()->create([
            'sponsor_name' => 'GSI300001',
        ]);
        $other = User::factory()->create();

        UserMatchingDailyClosing::factory()->create([
            'user_id' => $member->id,
            'matching_date' => '2026-12-02',
            'total_income' => 1450,
            'self_income' => 725,
            'sponsor_income' => 725,
        ]);
        UserMatchingDailyClosing::factory()->create([
            'user_id' => $member->id,
            'matching_date' => '2026-12-13',
            'total_income' => 1350,
            'self_income' => 675,
            'sponsor_income' => 675,
        ]);
        UserMatchingDailyClosing::factory()->create([
            'user_id' => $member->id,
            'matching_date' => '2026-12-01',
            'total_income' => 80,
            'self_income' => 40,
            'sponsor_income' => 80,
            'deleted_at' => 1,
        ]);
        UserMatchingDailyClosing::factory()->create([
            'user_id' => $direct->id,
            'total_income' => 50,
            'self_income' => 25,
            'sponsor_income' => 25.50,
        ]);
        UserMatchingDailyClosing::factory()->create([
            'user_id' => $other->id,
            'total_income' => 900,
            'self_income' => 450,
            'sponsor_income' => 900,
        ]);

        $this->actingAs($member)
            ->get('/dashboard/matching-closing-history')
            ->assertOk()
            ->assertSeeInOrder([
                'Total Income',
                '₹2,800.00',
            ])
            ->assertDontSee('Self Income')
            ->assertDontSee('Sponsor Income')
            ->assertDontSee('₹1,400.00');

        $this->actingAs($member)
            ->get('/dashboard/wallet')
            ->assertOk()
            ->assertSeeInOrder([
                '4x Matrix Total Income',
                '₹2,800.00',
                'Total Income',
                '₹2,800.00',
                'Total Available Balance',
                '₹2,800.00',
            ])
            ->assertDontSee('4x Matrix Self Income')
            ->assertDontSee('4x Matrix Sponsor Income')
            ->assertDontSee('₹1,400.00')
            ->assertDontSee('₹25.50')
            ->assertDontSee('₹80.00')
            ->assertDontSee('₹900.00');
    }
}
