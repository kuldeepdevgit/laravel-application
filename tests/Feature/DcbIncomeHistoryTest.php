<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DcbIncomeHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/dashboard/dcb-income-history')->assertRedirect('/login');
    }

    public function test_a_member_sees_direct_member_confirmed_order_dcb_history(): void
    {
        $member = User::factory()->create([
            'name' => 'Priya Shah',
            'user_name' => 'GSI300001',
        ]);
        $direct = User::factory()->create([
            'name' => 'Asha Rao',
            'user_name' => 'GSI300002',
            'sponsor_name' => 'gsi300001',
        ]);
        $indirect = User::factory()->create([
            'name' => 'Hidden Downline',
            'user_name' => 'GSI300003',
            'sponsor_name' => 'GSI300002',
        ]);
        $other = User::factory()->create();

        Order::factory()->for($direct)->create([
            'number' => 'NB-710001',
            'name' => 'Asha Rao',
            'status' => 'confirmed',
            'total_dcb' => 25.50,
        ]);
        Order::factory()->for($direct)->create([
            'number' => 'NB-710002',
            'status' => 'pending',
            'total_dcb' => 80,
        ]);
        Order::factory()->for($member)->create([
            'number' => 'NB-710003',
            'status' => 'confirmed',
            'total_dcb' => 70,
        ]);
        Order::factory()->for($indirect)->create([
            'number' => 'NB-710004',
            'status' => 'confirmed',
            'total_dcb' => 15,
        ]);
        Order::factory()->for($other)->create([
            'number' => 'NB-710005',
            'status' => 'confirmed',
            'total_dcb' => 900,
        ]);

        $this->actingAs($member)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('DCB Income History')
            ->assertSeeInOrder(['DCB Income History', 'Franchise Income History', '3x Matrix Level Income', 'Income Wallet']);

        $this->actingAs($member)
            ->get('/dashboard/dcb-income-history')
            ->assertOk()
            ->assertSee('DCB Income History')
            ->assertSee('direct')
            ->assertSee('Credit')
            ->assertSee('Debit')
            ->assertSee('NB-710001')
            ->assertSee('Asha Rao')
            ->assertSee('GSI300002')
            ->assertSee('25.50')
            ->assertSee('₹25.50')
            ->assertDontSee('NB-710002')
            ->assertDontSee('NB-710003')
            ->assertDontSee('NB-710004')
            ->assertDontSee('NB-710005')
            ->assertDontSee('Hidden Downline')
            ->assertDontSee('₹80.00')
            ->assertDontSee('₹70.00')
            ->assertDontSee('₹15.00')
            ->assertDontSee('₹900.00');

        $this->actingAs($other)
            ->get('/dashboard/dcb-income-history')
            ->assertOk()
            ->assertSee('No DCB income history yet')
            ->assertSee('₹0.00')
            ->assertDontSee('NB-710001');
    }
}
