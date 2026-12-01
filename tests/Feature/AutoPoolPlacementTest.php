<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use App\Models\UserAutoPoolTree;
use App\Models\UserPackageQualification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AutoPoolPlacementTest extends TestCase
{
    use RefreshDatabase;

    public function test_qualified_members_enter_the_sponsor_side_in_qualification_order(): void
    {
        $this->assertTrue(Schema::hasColumn('users_package_qualification', 'auto_pool_tree_id'));
        $this->assertTrue(Schema::hasColumn('users_package_qualification', 'status'));
        $this->assertTrue(Schema::hasIndex('users_package_qualification', ['auto_pool_tree_id']));
        $this->assertTrue(Schema::hasIndex('users_package_qualification', ['status']));
        $this->assertTrue(Schema::hasForeignKey('users_package_qualification', ['auto_pool_tree_id']));

        $silver = Package::query()->where('package_name', 'SILVER PACKAGE')->firstOrFail();
        $gold = Package::query()->where('package_name', 'GOLD PACKAGE')->firstOrFail();
        $diamond = Package::query()->where('package_name', 'DAIMOND')->firstOrFail();
        $sponsor = User::factory()->create([
            'name' => 'Sponsor One',
            'user_name' => 'GSI8000001',
            'position' => 'left',
            'sponsor_name' => null,
        ]);
        $left = User::factory()->create([
            'name' => 'Left Child',
            'user_name' => 'GSI8000002',
            'sponsor_name' => 'GSI8000001',
            'position' => 'left',
        ]);
        $right = User::factory()->create([
            'name' => 'Right Child',
            'user_name' => 'GSI8000003',
            'sponsor_name' => 'GSI8000001',
            'position' => 'right',
        ]);
        $laterLeft = User::factory()->create([
            'name' => 'Later Left',
            'user_name' => 'GSI8000004',
            'sponsor_name' => 'GSI8000001',
            'position' => 'left',
        ]);
        $waiting = User::factory()->create([
            'user_name' => 'GSI8000005',
            'sponsor_name' => 'GSI8000001',
            'position' => 'right',
        ]);

        $rightRow = UserPackageQualification::factory()->create([
            'user_id' => $right->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-20 10:00:00',
        ]);
        $sponsorRow = UserPackageQualification::factory()->create([
            'user_id' => $sponsor->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-18 10:00:00',
        ]);
        $leftRow = UserPackageQualification::factory()->create([
            'user_id' => $left->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-19 10:00:00',
        ]);
        $spillRow = UserPackageQualification::factory()->create([
            'user_id' => $laterLeft->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-21 10:00:00',
        ]);
        UserPackageQualification::factory()->create([
            'user_id' => $waiting->id,
            'package_id' => $silver->id,
            'is_qualified' => false,
            'qualified_at' => '2026-11-17 10:00:00',
        ]);
        $goldRow = UserPackageQualification::factory()->create([
            'user_id' => $sponsor->id,
            'package_id' => $gold->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-22 10:00:00',
        ]);
        $diamondRow = UserPackageQualification::factory()->create([
            'user_id' => $left->id,
            'package_id' => $diamond->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-23 10:00:00',
        ]);

        $this->assertSame(5, UserAutoPoolTree::placeQualified());

        $sponsorSeat = $sponsorRow->refresh()->autoPoolTree;
        $leftSeat = $leftRow->refresh()->autoPoolTree;
        $rightSeat = $rightRow->refresh()->autoPoolTree;
        $spillSeat = $spillRow->refresh()->autoPoolTree;
        $goldSeat = $goldRow->refresh()->autoPoolTree;
        $diamondSeat = $diamondRow->refresh()->autoPoolTree;

        $this->assertInstanceOf(UserAutoPoolTree::class, $sponsorSeat);
        $this->assertSame($sponsor->id, $sponsorSeat->user_id);
        $this->assertSame($left->id, $sponsorSeat->tree_id);
        $this->assertSame(UserAutoPoolTree::POSITION_ONE, $sponsorSeat->position);
        $this->assertSame(UserAutoPoolTree::POOL_SILVER, $sponsorSeat->pool_type);
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $sponsor->id,
            'tree_id' => $right->id,
            'position' => UserAutoPoolTree::POSITION_TWO,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->assertInstanceOf(UserAutoPoolTree::class, $leftSeat);
        $this->assertSame($left->id, $leftSeat->user_id);
        $this->assertSame($laterLeft->id, $leftSeat->tree_id);
        $this->assertSame(UserAutoPoolTree::POSITION_ONE, $leftSeat->position);
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $left->id,
            'tree_id' => UserAutoPoolTree::TREE_NONE,
            'position' => UserAutoPoolTree::POSITION_TWO,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->assertInstanceOf(UserAutoPoolTree::class, $rightSeat);
        $this->assertSame($right->id, $rightSeat->user_id);
        $this->assertSame(UserAutoPoolTree::TREE_NONE, $rightSeat->tree_id);
        $this->assertSame(UserAutoPoolTree::POSITION_ONE, $rightSeat->position);
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $right->id,
            'tree_id' => UserAutoPoolTree::TREE_NONE,
            'position' => UserAutoPoolTree::POSITION_TWO,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->assertInstanceOf(UserAutoPoolTree::class, $spillSeat);
        $this->assertSame($laterLeft->id, $spillSeat->user_id);
        $this->assertSame(UserAutoPoolTree::TREE_NONE, $spillSeat->tree_id);
        $this->assertSame(UserAutoPoolTree::POSITION_ONE, $spillSeat->position);
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $laterLeft->id,
            'tree_id' => UserAutoPoolTree::TREE_NONE,
            'position' => UserAutoPoolTree::POSITION_TWO,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);

        $this->assertInstanceOf(UserAutoPoolTree::class, $goldSeat);
        $this->assertSame(UserAutoPoolTree::POOL_GOLD, $goldSeat->pool_type);
        $this->assertSame(UserAutoPoolTree::TREE_NONE, $goldSeat->tree_id);
        $this->assertSame($sponsor->id, $goldSeat->user_id);
        $this->assertSame(2, UserAutoPoolTree::query()->where('user_id', $sponsor->id)->where('pool_type', UserAutoPoolTree::POOL_GOLD)->count());

        $this->assertNull($diamondSeat);
        $this->assertSame(UserPackageQualification::STATUS_WAITING, $diamondRow->status);
        $this->assertSame(0, UserAutoPoolTree::query()->where('pool_type', UserAutoPoolTree::POOL_DIAMOND)->count());

        $this->assertSame(0, UserAutoPoolTree::query()->where('user_id', $waiting->id)->count());
        $waitingRow = $waiting->packageQualifications()->first();
        $this->assertNull($waitingRow?->auto_pool_tree_id);
        $this->assertSame(UserPackageQualification::STATUS_WAITING, $waitingRow?->status);
        $this->assertSame(UserPackageQualification::STATUS_ENTERED, $sponsorRow->status);
        $this->assertSame(0, UserAutoPoolTree::placeQualified());
        $this->assertSame(10, UserAutoPoolTree::query()->count());
    }

    public function test_refreshing_a_qualification_enters_the_member_in_the_auto_pool(): void
    {
        $sponsor = User::factory()->create([
            'user_name' => 'GSI8100001',
            'sponsor_name' => null,
            'position' => 'left',
        ]);
        $direct = User::factory()->create([
            'user_name' => 'GSI8100002',
            'sponsor_name' => 'GSI8100001',
            'position' => 'right',
        ]);
        $deeper = User::factory()->create([
            'user_name' => 'GSI8100003',
            'sponsor_name' => 'GSI8100002',
        ]);

        Order::factory()->for($sponsor)->create([
            'status' => 'confirmed',
            'total_bv' => 1500,
        ]);
        Order::factory()->for($direct)->create([
            'status' => 'confirmed',
            'total_bv' => 4500,
        ]);
        Order::factory()->for($deeper)->create([
            'status' => 'confirmed',
            'total_bv' => 4500,
        ]);

        UserPackageQualification::refreshFor($sponsor);

        $row = $sponsor->packageQualifications()->whereNotNull('package_id')->first();
        $seat = $row?->autoPoolTree;

        $this->assertInstanceOf(UserPackageQualification::class, $row);
        $this->assertTrue($row->is_qualified);
        $this->assertInstanceOf(UserAutoPoolTree::class, $seat);
        $this->assertSame($sponsor->id, $seat->user_id);
        $this->assertSame(UserAutoPoolTree::POOL_SILVER, $seat->pool_type);
        $this->assertSame(UserAutoPoolTree::TREE_NONE, $seat->tree_id);
        $this->assertSame(2, UserAutoPoolTree::query()->where('user_id', $sponsor->id)->where('tree_id', UserAutoPoolTree::TREE_NONE)->count());

        UserPackageQualification::refreshFor($direct);

        $directRow = $direct->packageQualifications()->where('is_qualified', true)->first();
        $directSeat = $directRow?->autoPoolTree;

        $this->assertInstanceOf(UserPackageQualification::class, $directRow);
        $this->assertInstanceOf(UserAutoPoolTree::class, $directSeat);
        $this->assertSame($direct->id, $directSeat->user_id);
        $this->assertSame(UserAutoPoolTree::TREE_NONE, $directSeat->tree_id);
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $sponsor->id,
            'tree_id' => $direct->id,
            'position' => UserAutoPoolTree::POSITION_ONE,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        $this->assertSame(2, UserAutoPoolTree::query()->where('user_id', $direct->id)->where('tree_id', UserAutoPoolTree::TREE_NONE)->count());
    }

    public function test_the_place_command_records_the_entered_member(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->create([
            'name' => 'Pool Avery',
            'user_name' => 'GSI8200001',
            'sponsor_name' => null,
        ]);
        $silver = Package::query()->where('package_name', 'SILVER PACKAGE')->firstOrFail();

        UserPackageQualification::factory()->create([
            'user_id' => $member->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-25 10:00:00',
        ]);

        $this->artisan('auto-pool:place')
            ->expectsOutputToContain('Entered 1 qualified members into the auto pool.')
            ->assertSuccessful();

        $this->actingAs($admin)
            ->get('/admin/packages/qualifications')
            ->assertOk()
            ->assertSee('Auto pool')
            ->assertSee('GSI8200001')
            ->assertSee('Silver');

        $this->assertDatabaseHas('users_package_qualification', [
            'user_id' => $member->id,
            'status' => UserPackageQualification::STATUS_ENTERED,
        ]);
    }

    public function test_the_autopool_cron_url_seats_qualified_members(): void
    {
        $earlier = User::factory()->create([
            'name' => 'Earlier Member',
            'user_name' => 'GSI8300001',
            'sponsor_name' => null,
        ]);
        $later = User::factory()->create([
            'name' => 'Later Member',
            'user_name' => 'GSI8300002',
            'sponsor_name' => 'GSI8300001',
            'position' => 'right',
        ]);
        $silver = Package::query()->where('package_name', 'SILVER PACKAGE')->firstOrFail();

        UserPackageQualification::factory()->create([
            'user_id' => $later->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-26 10:00:00',
        ]);
        UserPackageQualification::factory()->create([
            'user_id' => $earlier->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-25 10:00:00',
        ]);

        $this->get('/cron-job-service/autopool')
            ->assertOk()
            ->assertSee('Entered 1 qualified member into the auto pool.');

        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $earlier->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
            'position' => UserAutoPoolTree::POSITION_ONE,
            'tree_id' => UserAutoPoolTree::TREE_NONE,
        ]);
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $earlier->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
            'position' => UserAutoPoolTree::POSITION_TWO,
            'tree_id' => UserAutoPoolTree::TREE_NONE,
        ]);
        $this->assertDatabaseHas('users_package_qualification', [
            'user_id' => $earlier->id,
            'status' => UserPackageQualification::STATUS_ENTERED,
        ]);
        $this->assertDatabaseHas('users_package_qualification', [
            'user_id' => $later->id,
            'auto_pool_tree_id' => null,
            'status' => UserPackageQualification::STATUS_WAITING,
        ]);
        $this->assertSame(2, UserAutoPoolTree::query()->count());

        $this->get('/cron-job-service/autopool')
            ->assertOk()
            ->assertSee('Entered 1 qualified member into the auto pool.');

        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $earlier->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
            'tree_id' => $later->id,
            'position' => UserAutoPoolTree::POSITION_ONE,
        ]);
        $this->assertSame(2, UserAutoPoolTree::query()->where('user_id', $later->id)->where('tree_id', UserAutoPoolTree::TREE_NONE)->count());
        $this->assertSame(4, UserAutoPoolTree::query()->count());
    }

    public function test_auto_pool_placement_uses_qualifications_with_status_zero(): void
    {
        $waiting = User::factory()->create([
            'user_name' => 'GSI8400001',
            'sponsor_name' => null,
        ]);
        $entered = User::factory()->create([
            'user_name' => 'GSI8400002',
            'sponsor_name' => null,
        ]);
        $silver = Package::query()->where('package_name', 'SILVER PACKAGE')->firstOrFail();

        UserPackageQualification::factory()->create([
            'user_id' => $entered->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-01 10:00:00',
            'status' => 1,
        ]);
        UserPackageQualification::factory()->create([
            'user_id' => $waiting->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-02 10:00:00',
            'status' => 0,
        ]);

        $this->get('/cron-job-service/autopool')
            ->assertOk()
            ->assertSee('Entered 1 qualified member into the auto pool.');

        $this->assertSame(2, UserAutoPoolTree::query()->where('user_id', $waiting->id)->where('tree_id', UserAutoPoolTree::TREE_NONE)->count());
        $this->assertDatabaseMissing('user_auto_pool_tree', [
            'user_id' => $entered->id,
        ]);
        $this->assertSame(1, UserPackageQualification::query()->where('user_id', $waiting->id)->value('status'));
        $this->assertSame(1, UserPackageQualification::query()->where('user_id', $entered->id)->value('status'));
    }

    public function test_tree_id_is_updated_before_the_new_member_rows_are_inserted(): void
    {
        $sponsor = User::factory()->create([
            'user_name' => 'GSI8500001',
            'sponsor_name' => null,
            'position' => 'left',
        ]);
        $left = User::factory()->create([
            'user_name' => 'GSI8500002',
            'sponsor_name' => 'GSI8500001',
            'position' => 'left',
        ]);
        $right = User::factory()->create([
            'user_name' => 'GSI8500003',
            'sponsor_name' => 'GSI8500001',
            'position' => 'right',
        ]);
        $silver = Package::query()->where('package_name', 'SILVER PACKAGE')->firstOrFail();

        UserPackageQualification::factory()->create([
            'user_id' => $left->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-01 10:00:00',
            'status' => 0,
        ]);
        UserPackageQualification::factory()->create([
            'user_id' => $right->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-02 10:00:00',
            'status' => 0,
        ]);
        UserPackageQualification::factory()->create([
            'user_id' => $sponsor->id,
            'package_id' => $silver->id,
            'is_qualified' => true,
            'qualified_at' => '2026-11-03 10:00:00',
            'status' => 0,
        ]);

        $this->assertSame(1, UserAutoPoolTree::placeNextQualified());
        $this->assertSame(2, UserAutoPoolTree::query()->where('user_id', $sponsor->id)->where('tree_id', UserAutoPoolTree::TREE_NONE)->count());
        $this->assertSame(0, UserAutoPoolTree::query()->where('user_id', $left->id)->count());
        $this->assertSame(0, UserPackageQualification::query()->where('user_id', $left->id)->value('status'));

        $this->assertSame(1, UserAutoPoolTree::placeNextQualified());
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $sponsor->id,
            'tree_id' => $left->id,
            'position' => UserAutoPoolTree::POSITION_ONE,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        $this->assertSame(2, UserAutoPoolTree::query()->where('user_id', $left->id)->where('tree_id', UserAutoPoolTree::TREE_NONE)->count());
        $this->assertSame(0, UserAutoPoolTree::query()->where('user_id', $right->id)->count());

        $this->assertSame(1, UserAutoPoolTree::placeNextQualified());
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $sponsor->id,
            'tree_id' => $right->id,
            'position' => UserAutoPoolTree::POSITION_TWO,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
        ]);
        $this->assertSame(2, UserAutoPoolTree::query()->where('user_id', $right->id)->where('tree_id', UserAutoPoolTree::TREE_NONE)->count());
    }

    public function test_placement_takes_the_left_seat_before_the_right_seat(): void
    {
        $sponsor = User::factory()->create([
            'user_name' => 'GSI8600001',
            'sponsor_name' => null,
        ]);
        $first = User::factory()->create([
            'user_name' => 'GSI8600002',
            'sponsor_name' => 'GSI8600001',
            'position' => 'right',
        ]);
        $second = User::factory()->create([
            'user_name' => 'GSI8600003',
            'sponsor_name' => 'GSI8600001',
            'position' => 'right',
        ]);
        $third = User::factory()->create([
            'user_name' => 'GSI8600004',
            'sponsor_name' => 'GSI8600001',
            'position' => 'right',
        ]);
        $silver = Package::query()->where('package_name', 'SILVER PACKAGE')->firstOrFail();

        foreach ([$sponsor, $first, $second, $third] as $index => $member) {
            UserPackageQualification::factory()->create([
                'user_id' => $member->id,
                'package_id' => $silver->id,
                'is_qualified' => true,
                'qualified_at' => '2026-11-0'.($index + 1).' 10:00:00',
                'status' => 0,
            ]);
        }

        $this->assertSame(4, UserAutoPoolTree::placeQualified());
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $sponsor->id,
            'tree_id' => $first->id,
            'position' => UserAutoPoolTree::POSITION_ONE,
        ]);
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $sponsor->id,
            'tree_id' => $second->id,
            'position' => UserAutoPoolTree::POSITION_TWO,
        ]);
        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $first->id,
            'tree_id' => $third->id,
            'position' => UserAutoPoolTree::POSITION_ONE,
        ]);
        $this->assertDatabaseMissing('user_auto_pool_tree', [
            'user_id' => $second->id,
            'tree_id' => $third->id,
        ]);
    }
}
