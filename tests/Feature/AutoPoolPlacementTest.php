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

        $this->assertSame(6, UserAutoPoolTree::placeQualified());

        $sponsorSeat = $sponsorRow->refresh()->autoPoolTree;
        $leftSeat = $leftRow->refresh()->autoPoolTree;
        $rightSeat = $rightRow->refresh()->autoPoolTree;
        $spillSeat = $spillRow->refresh()->autoPoolTree;
        $goldSeat = $goldRow->refresh()->autoPoolTree;
        $diamondSeat = $diamondRow->refresh()->autoPoolTree;

        $this->assertInstanceOf(UserAutoPoolTree::class, $sponsorSeat);
        $this->assertSame($sponsor->id, $sponsorSeat->user_id);
        $this->assertSame(UserAutoPoolTree::TREE_NONE, $sponsorSeat->tree_id);
        $this->assertSame(UserAutoPoolTree::POSITION_ONE, $sponsorSeat->position);
        $this->assertSame(UserAutoPoolTree::POOL_SILVER, $sponsorSeat->pool_type);

        $this->assertInstanceOf(UserAutoPoolTree::class, $leftSeat);
        $this->assertSame($sponsor->id, $leftSeat->tree_id);
        $this->assertSame(UserAutoPoolTree::POSITION_ONE, $leftSeat->position);

        $this->assertInstanceOf(UserAutoPoolTree::class, $rightSeat);
        $this->assertSame($sponsor->id, $rightSeat->tree_id);
        $this->assertSame(UserAutoPoolTree::POSITION_TWO, $rightSeat->position);

        $this->assertInstanceOf(UserAutoPoolTree::class, $spillSeat);
        $this->assertSame($left->id, $spillSeat->tree_id);
        $this->assertSame(UserAutoPoolTree::POSITION_ONE, $spillSeat->position);
        $this->assertSame($laterLeft->id, $spillSeat->user_id);

        $this->assertInstanceOf(UserAutoPoolTree::class, $goldSeat);
        $this->assertSame(UserAutoPoolTree::POOL_GOLD, $goldSeat->pool_type);
        $this->assertSame(UserAutoPoolTree::TREE_NONE, $goldSeat->tree_id);
        $this->assertSame($sponsor->id, $goldSeat->user_id);

        $this->assertInstanceOf(UserAutoPoolTree::class, $diamondSeat);
        $this->assertSame(UserAutoPoolTree::POOL_DIAMOND, $diamondSeat->pool_type);
        $this->assertSame($left->id, $diamondSeat->user_id);

        $this->assertSame(0, UserAutoPoolTree::query()->where('user_id', $waiting->id)->count());
        $waitingRow = $waiting->packageQualifications()->first();
        $this->assertNull($waitingRow?->auto_pool_tree_id);
        $this->assertSame(UserPackageQualification::STATUS_WAITING, $waitingRow?->status);
        $this->assertSame(UserPackageQualification::STATUS_ENTERED, $sponsorRow->status);
        $this->assertSame(0, UserAutoPoolTree::placeQualified());
        $this->assertSame(6, UserAutoPoolTree::query()->count());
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

        UserPackageQualification::refreshFor($direct);

        $directRow = $direct->packageQualifications()->where('is_qualified', true)->first();
        $directSeat = $directRow?->autoPoolTree;

        $this->assertInstanceOf(UserPackageQualification::class, $directRow);
        $this->assertInstanceOf(UserAutoPoolTree::class, $directSeat);
        $this->assertSame($sponsor->id, $directSeat->tree_id);
        $this->assertSame(UserAutoPoolTree::POSITION_TWO, $directSeat->position);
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
        $this->assertSame(1, UserAutoPoolTree::query()->count());

        $this->get('/cron-job-service/autopool')
            ->assertOk()
            ->assertSee('Entered 1 qualified member into the auto pool.');

        $this->assertDatabaseHas('user_auto_pool_tree', [
            'user_id' => $later->id,
            'pool_type' => UserAutoPoolTree::POOL_SILVER,
            'tree_id' => $earlier->id,
            'position' => UserAutoPoolTree::POSITION_TWO,
        ]);
        $this->assertSame(2, UserAutoPoolTree::query()->count());
    }
}
