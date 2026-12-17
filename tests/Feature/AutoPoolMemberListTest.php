<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserAutoPoolMemberList;
use App\Models\UserAutoPoolTree;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AutoPoolMemberListTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_member_list_stores_side_ids_and_allows_the_same_user_more_than_once(): void
    {
        $member = User::factory()->create();

        $silver = UserAutoPoolMemberList::factory()->create([
            'user_id' => $member->id,
            'left_side_member' => '1,2,3',
            'right_side_member' => '4,5,6',
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        UserAutoPoolMemberList::factory()->create([
            'user_id' => $member->id,
            'left_side_member' => '7,8',
            'right_side_member' => null,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        $diamond = UserAutoPoolMemberList::factory()->diamond()->create([
            'user_id' => $member->id,
            'left_side_member' => '9',
            'right_side_member' => '10,11,12',
        ]);

        $this->assertTrue(Schema::hasTable('user_auto_pool_member_list'));
        $this->assertTrue(Schema::hasColumns('user_auto_pool_member_list', [
            'user_id',
            'left_side_member',
            'right_side_member',
            'pool_type',
        ]));
        $this->assertFalse(Schema::hasIndex('user_auto_pool_member_list', ['user_id'], 'unique'));
        $this->assertFalse(Schema::hasIndex('user_auto_pool_member_list', ['user_id', 'pool_type'], 'unique'));
        $this->assertTrue(Schema::hasIndex('user_auto_pool_member_list', ['user_id']));
        $this->assertTrue(Schema::hasIndex('user_auto_pool_member_list', ['pool_type']));
        $this->assertTrue(Schema::hasIndex('user_auto_pool_member_list', ['user_id', 'pool_type']));
        $this->assertTrue(Schema::hasForeignKey('user_auto_pool_member_list', ['user_id']));

        $this->assertSame(3, $member->autoPoolMemberLists()->count());
        $this->assertSame('1,2,3', $silver->left_side_member);
        $this->assertSame('4,5,6', $silver->right_side_member);
        $this->assertSame(UserAutoPoolTree::POOL_SILVER, $silver->pool_type);
        $this->assertSame('Silver', $silver->poolLabel());
        $this->assertSame(UserAutoPoolTree::POOL_DIAMOND, $diamond->pool_type);
        $this->assertSame('Diamond', $diamond->poolLabel());
        $this->assertTrue($silver->user->is($member));
    }

    public function test_logging_in_updates_the_members_on_each_side(): void
    {
        $member = User::factory()->create([
            'email' => 'pool-login@example.com',
            'password' => 'password1',
        ]);
        $left = User::factory()->create();
        $deep = User::factory()->create();
        $right = User::factory()->create();

        UserAutoPoolTree::factory()->create([
            'user_id' => $member->id,
            'tree_id' => $left->id,
            'position' => UserAutoPoolTree::POSITION_ONE,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        UserAutoPoolTree::factory()->positionTwo()->create([
            'user_id' => $member->id,
            'tree_id' => $right->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        UserAutoPoolTree::factory()->create([
            'user_id' => $left->id,
            'tree_id' => $deep->id,
            'position' => UserAutoPoolTree::POSITION_ONE,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        UserAutoPoolTree::factory()->positionTwo()->create([
            'user_id' => $left->id,
            'tree_id' => UserAutoPoolTree::TREE_NONE,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        UserAutoPoolTree::factory()->create([
            'user_id' => $member->id,
            'tree_id' => UserAutoPoolTree::TREE_NONE,
            'position' => UserAutoPoolTree::POSITION_ONE,
            'pool_type' => UserAutoPoolTree::POOL_GOLD,
        ]);
        UserAutoPoolTree::factory()->positionTwo()->gold()->create([
            'user_id' => $member->id,
            'tree_id' => UserAutoPoolTree::TREE_NONE,
        ]);
        UserAutoPoolMemberList::factory()->create([
            'user_id' => $member->id,
            'left_side_member' => '99',
            'right_side_member' => '98',
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->post('/login', [
            'email' => 'wrong@example.com',
            'password' => 'password1',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseHas('user_auto_pool_member_list', [
            'user_id' => $member->id,
            'left_side_member' => '99',
            'right_side_member' => '98',
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->post('/login', [
            'email' => $member->email,
            'password' => 'password1',
        ])->assertRedirect('/dashboard');

        $this->assertSame(2, UserAutoPoolMemberList::query()->where('user_id', $member->id)->count());
        $this->assertDatabaseHas('user_auto_pool_member_list', [
            'user_id' => $member->id,
            'left_side_member' => $left->id.','.$deep->id,
            'right_side_member' => (string) $right->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        $this->assertDatabaseMissing('user_auto_pool_member_list', [
            'user_id' => $member->id,
            'left_side_member' => '99',
            'right_side_member' => '98',
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $gold = UserAutoPoolMemberList::query()
            ->where('user_id', $member->id)
            ->where('pool_type', UserAutoPoolTree::POOL_GOLD)
            ->first();

        $this->assertInstanceOf(UserAutoPoolMemberList::class, $gold);
        $this->assertNull($gold->left_side_member);
        $this->assertNull($gold->right_side_member);
        $this->assertSame(0, UserAutoPoolMemberList::query()->where('pool_type', UserAutoPoolTree::POOL_DIAMOND)->count());

        $underRight = User::factory()->create();
        UserAutoPoolTree::factory()->create([
            'user_id' => $right->id,
            'tree_id' => $underRight->id,
            'position' => UserAutoPoolTree::POSITION_ONE,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->post('/logout');
        $this->post('/login', [
            'email' => $member->email,
            'password' => 'password1',
        ])->assertRedirect('/dashboard');

        $this->assertSame(2, UserAutoPoolMemberList::query()->where('user_id', $member->id)->count());
        $this->assertDatabaseHas('user_auto_pool_member_list', [
            'user_id' => $member->id,
            'left_side_member' => $left->id.','.$deep->id,
            'right_side_member' => $right->id.','.$underRight->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->post('/logout');
        $this->post('/login', [
            'email' => $left->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('user_auto_pool_member_list', [
            'user_id' => $left->id,
            'left_side_member' => (string) $deep->id,
            'right_side_member' => null,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
    }

    public function test_the_wallet_adds_members_under_a_saved_right_side(): void
    {
        $member = User::factory()->create();
        $right = User::factory()->create();
        $underRight = User::factory()->create();

        UserAutoPoolTree::factory()->positionTwo()->create([
            'user_id' => $member->id,
            'tree_id' => $right->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        UserAutoPoolTree::factory()->create([
            'user_id' => $right->id,
            'tree_id' => $underRight->id,
            'position' => UserAutoPoolTree::POSITION_ONE,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        UserAutoPoolTree::factory()->positionTwo()->create([
            'user_id' => $right->id,
            'tree_id' => UserAutoPoolTree::TREE_NONE,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        UserAutoPoolMemberList::factory()->create([
            'user_id' => $member->id,
            'left_side_member' => null,
            'right_side_member' => (string) $right->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->actingAs($member)
            ->get('/user/autopool/wallet')
            ->assertOk();

        $this->assertDatabaseHas('user_auto_pool_member_list', [
            'user_id' => $member->id,
            'right_side_member' => $right->id.','.$underRight->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
    }
}
