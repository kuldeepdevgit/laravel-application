<?php

namespace Tests\Feature;

use App\Helpers\MatchingHelper;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class MatchingHelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tree_with_one_parent_per_member_passes(): void
    {
        $left = User::factory()->create(['sponsor_name' => 'Sponsor']);
        $right = User::factory()->create(['sponsor_name' => 'Sponsor']);
        $parent = User::factory()->create([
            'sponsor_name' => '0',
            'left_id' => $left->id,
            'right_id' => $right->id,
        ]);

        MatchingHelper::validate();

        $this->assertDatabaseHas('users', [
            'id' => $parent->id,
            'left_id' => $left->id,
            'right_id' => $right->id,
        ]);
    }

    public function test_two_left_pointers_to_the_same_member_stop_validation(): void
    {
        $child = User::factory()->create();
        User::factory()->create(['left_id' => $child->id, 'right_id' => 0]);
        User::factory()->create(['left_id' => $child->id, 'right_id' => 0]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Something Went Wrong Left Side');

        MatchingHelper::validate();
    }

    public function test_two_right_pointers_to_the_same_member_stop_validation(): void
    {
        $child = User::factory()->create();
        User::factory()->create(['left_id' => 0, 'right_id' => $child->id]);
        User::factory()->create(['left_id' => 0, 'right_id' => $child->id]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Something Went Wrong Right Side');

        MatchingHelper::validate();
    }

    public function test_a_member_on_both_sides_stops_validation(): void
    {
        $child = User::factory()->create();
        User::factory()->create(['left_id' => $child->id, 'right_id' => 0]);
        User::factory()->create(['left_id' => 0, 'right_id' => $child->id]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Something Went Wrong 2');

        MatchingHelper::validate();
    }

    public function test_placed_members_are_marked_matched(): void
    {
        $root = User::factory()->create([
            'id' => 1,
            'sponsor_name' => 'Sponsor',
            'a_match' => 0,
        ]);
        $open = User::factory()->create([
            'sponsor_name' => '0',
            'a_match' => 0,
        ]);
        $left = User::factory()->create([
            'sponsor_name' => 'Sponsor',
            'a_match' => 0,
        ]);
        $right = User::factory()->create([
            'sponsor_name' => 'Sponsor',
            'a_match' => 0,
        ]);
        $waiting = User::factory()->create([
            'sponsor_name' => 'Sponsor',
            'a_match' => 0,
        ]);
        User::factory()->create([
            'sponsor_name' => 'Sponsor',
            'a_match' => 1,
            'left_id' => $left->id,
            'right_id' => $right->id,
        ]);
        User::factory()->create([
            'sponsor_name' => 'Sponsor',
            'a_match' => 1,
            'left_id' => $root->id,
            'right_id' => $open->id,
        ]);

        MatchingHelper::updateTreeStatus();

        $this->assertSame(0, $root->refresh()->a_match);
        $this->assertSame(0, $open->refresh()->a_match);
        $this->assertSame(1, $left->refresh()->a_match);
        $this->assertSame(1, $right->refresh()->a_match);
        $this->assertSame(0, $waiting->refresh()->a_match);
    }

    public function test_only_ten_placed_members_are_marked_in_one_run(): void
    {
        User::factory()->create([
            'id' => 1,
            'sponsor_name' => '0',
            'a_match' => 1,
        ]);
        $pending = User::factory()->count(11)->create([
            'sponsor_name' => 'Sponsor',
            'a_match' => 0,
        ]);

        foreach ($pending as $member) {
            User::factory()->create([
                'sponsor_name' => 'Sponsor',
                'a_match' => 1,
                'left_id' => $member->id,
                'right_id' => 0,
            ]);
        }

        MatchingHelper::updateTreeStatus();

        $this->assertSame(10, User::query()->whereIn('id', $pending->pluck('id'))->where('a_match', 1)->count());
        $this->assertSame(0, $pending->last()->refresh()->a_match);
    }
}
