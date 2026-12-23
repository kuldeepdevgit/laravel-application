<?php

namespace Tests\Feature;

use App\Models\CommitteeMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CommitteeMemberTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_committee_members_table_has_the_requested_columns_and_indexes(): void
    {
        $this->assertTrue(Schema::hasTable('committee_members'));
        $this->assertTrue(Schema::hasColumns('committee_members', [
            'id',
            'company_id',
            'name',
            'phone_number',
            'address',
            'photo',
            'status',
            'created_at',
            'updated_at',
        ]));
        $this->assertTrue(Schema::hasIndex('committee_members', ['name']));
        $this->assertTrue(Schema::hasIndex('committee_members', ['phone_number']));
        $this->assertTrue(Schema::hasIndex('committee_members', ['address']));
        $this->assertTrue(Schema::hasIndex('committee_members', ['status']));
        $this->assertTrue(Schema::hasIndex('committee_members', ['company_id', 'status']));
        $this->assertTrue(Schema::hasForeignKey('committee_members', ['company_id']));
    }

    public function test_a_committee_member_row_can_be_stored(): void
    {
        $member = CommitteeMember::factory()->create([
            'name' => 'Asha Patel',
            'phone_number' => '9876543210',
            'address' => '12 Green Street',
            'photo' => 'uploads/committee/asha.jpg',
            'status' => CommitteeMember::STATUS_ACTIVE,
        ]);

        $this->assertDatabaseHas('committee_members', [
            'id' => $member->id,
            'name' => 'Asha Patel',
            'phone_number' => '9876543210',
            'address' => '12 Green Street',
            'photo' => 'uploads/committee/asha.jpg',
            'status' => CommitteeMember::STATUS_ACTIVE,
        ]);
        $this->assertTrue($member->isActive());
        $this->assertSame('Active', $member->statusLabel());

        $inactive = CommitteeMember::factory()->inactive()->create();

        $this->assertFalse($inactive->isActive());
        $this->assertSame('Inactive', $inactive->statusLabel());
    }
}
