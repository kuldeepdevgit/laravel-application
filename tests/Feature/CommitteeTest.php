<?php

namespace Tests\Feature;

use App\Models\CommitteeHistory;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CommitteeTest extends TestCase
{
    use RefreshDatabase;

    public function test_is_committee_is_indexed(): void
    {
        $columns = collect(Schema::getIndexes('users'))->pluck('columns');

        $this->assertTrue($columns->contains(fn (array $indexed): bool => $indexed === ['is_committee']));
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/committee/members')->assertRedirect('/login');
        $this->get('/admin/committee/history')->assertRedirect('/login');
        $this->post('/admin/committee/members', ['user_name' => 'GSI2000002'])->assertRedirect('/login');
        $this->post('/admin/committee/members/1')->assertRedirect('/login');
    }

    public function test_a_member_cannot_open_committee_pages(): void
    {
        $member = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($member)
            ->get('/admin/committee/members')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/committee/history')
            ->assertForbidden();

        $this->actingAs($member)
            ->post('/admin/committee/members', ['user_name' => $other->user_name])
            ->assertForbidden();

        $this->actingAs($member)
            ->post('/admin/committee/members/'.$other->id)
            ->assertForbidden();
    }

    public function test_the_super_admin_sees_the_committee_menu_and_empty_pages(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Committee')
            ->assertSee('Committee Member')
            ->assertSee('Committee History')
            ->assertSee('Open committee');

        $this->actingAs($admin)
            ->get('/admin/committee/members')
            ->assertOk()
            ->assertSee('Committee')
            ->assertSee('Committee Member')
            ->assertSee('Committee History')
            ->assertSee('Add committee member')
            ->assertSee('No committee members yet')
            ->assertDontSee('Manage Profile')
            ->assertDontSee('Ref Link');

        $this->actingAs($admin)
            ->get('/admin/committee/history')
            ->assertOk()
            ->assertSee('Committee History')
            ->assertSee('No committee history yet');
    }

    public function test_the_super_admin_can_add_and_remove_a_committee_member(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->create([
            'name' => 'Asha Patel',
            'user_name' => 'GSI2000002',
            'email' => 'asha@example.com',
            'phone_number' => '9876543210',
        ]);

        $this->actingAs($admin)
            ->post('/admin/committee/members', [
                'user_name' => 'gsi2000002',
            ])
            ->assertRedirect('/admin/committee/members')
            ->assertSessionHas('status', 'Asha Patel is now a committee member.');

        $this->assertTrue($member->refresh()->isCommittee());
        $this->assertDatabaseHas('committee_histories', [
            'user_id' => $member->id,
            'admin_id' => $admin->id,
            'action' => CommitteeHistory::ACTION_ADDED,
        ]);

        $this->actingAs($admin)
            ->get('/admin/committee/members')
            ->assertOk()
            ->assertSee('Asha Patel')
            ->assertSee('GSI2000002')
            ->assertSee('asha@example.com')
            ->assertSee('9876543210')
            ->assertSee('Remove committee')
            ->assertSee(route('admin.committee.toggle', $member), false);

        $this->actingAs($admin)
            ->get('/admin/committee/history')
            ->assertOk()
            ->assertSee('Asha Patel')
            ->assertSee('GSI2000002')
            ->assertSee('Added')
            ->assertSee('Super Admin');

        $this->actingAs($admin)
            ->from('/admin/committee/members')
            ->post('/admin/committee/members/'.$member->id)
            ->assertRedirect('/admin/committee/members')
            ->assertSessionHas('status', 'Asha Patel is no longer a committee member.');

        $this->assertFalse($member->refresh()->isCommittee());
        $this->assertDatabaseHas('committee_histories', [
            'user_id' => $member->id,
            'admin_id' => $admin->id,
            'action' => CommitteeHistory::ACTION_REMOVED,
        ]);

        $this->actingAs($admin)
            ->get('/admin/committee/members')
            ->assertOk()
            ->assertSee('No committee members yet')
            ->assertSee('Asha Patel is no longer a committee member.')
            ->assertDontSee('GSI2000002');

        $this->actingAs($admin)
            ->get('/admin/committee/history')
            ->assertOk()
            ->assertSee('Added')
            ->assertSee('Removed');
    }

    public function test_committee_member_search_lists_only_matching_members(): void
    {
        $admin = User::factory()->superAdmin()->create();
        User::factory()->committee()->create([
            'name' => 'Asha Patel',
            'user_name' => 'GSI2000002',
            'email' => 'asha@example.com',
        ]);
        User::factory()->committee()->create([
            'name' => 'Rohan Das',
            'user_name' => 'GSI2000003',
            'email' => 'rohan@example.com',
        ]);
        User::factory()->create([
            'name' => 'Meera Shah',
            'user_name' => 'GSI2000004',
        ]);

        $this->actingAs($admin)
            ->get('/admin/committee/members')
            ->assertOk()
            ->assertSee('Asha Patel')
            ->assertSee('Rohan Das')
            ->assertDontSee('Meera Shah');

        $this->actingAs($admin)
            ->get('/admin/committee/members?q=Asha')
            ->assertOk()
            ->assertSee('Asha Patel')
            ->assertDontSee('Rohan Das');

        $this->actingAs($admin)
            ->get('/admin/committee/members?q=nobody-here')
            ->assertOk()
            ->assertSee('No matches')
            ->assertDontSee('Asha Patel');
    }

    public function test_committee_history_search_lists_matching_rows(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $asha = User::factory()->create([
            'name' => 'Asha Patel',
            'user_name' => 'GSI2000002',
        ]);
        $rohan = User::factory()->create([
            'name' => 'Rohan Das',
            'user_name' => 'GSI2000003',
        ]);
        CommitteeHistory::factory()->create([
            'user_id' => $asha->id,
            'admin_id' => $admin->id,
            'company_id' => $asha->company_id,
        ]);
        CommitteeHistory::factory()->removed()->create([
            'user_id' => $rohan->id,
            'admin_id' => $admin->id,
            'company_id' => $rohan->company_id,
        ]);

        $this->actingAs($admin)
            ->get('/admin/committee/history?q=Asha')
            ->assertOk()
            ->assertSee('Asha Patel')
            ->assertDontSee('Rohan Das');

        $this->actingAs($admin)
            ->get('/admin/committee/history?q=removed')
            ->assertOk()
            ->assertSee('Rohan Das')
            ->assertSee('Removed')
            ->assertDontSee('Asha Patel');
    }

    public function test_adding_a_committee_member_requires_a_valid_user_name(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->committee()->create([
            'name' => 'Asha Patel',
            'user_name' => 'GSI2000002',
        ]);

        $this->actingAs($admin)
            ->from('/admin/committee/members')
            ->post('/admin/committee/members', [])
            ->assertRedirect('/admin/committee/members')
            ->assertSessionHasErrors(['user_name' => 'Enter a user name.']);

        $this->actingAs($admin)
            ->from('/admin/committee/members')
            ->post('/admin/committee/members', [
                'user_name' => 'missing-user',
            ])
            ->assertRedirect('/admin/committee/members')
            ->assertSessionHasErrors(['user_name' => 'Enter a valid user name.']);

        $this->actingAs($admin)
            ->from('/admin/committee/members')
            ->post('/admin/committee/members', [
                'user_name' => 'GSI2000002',
            ])
            ->assertRedirect('/admin/committee/members')
            ->assertSessionHasErrors(['user_name' => 'Asha Patel is already a committee member.']);

        $this->assertTrue($member->refresh()->isCommittee());
        $this->assertSame(0, CommitteeHistory::query()->count());
    }

    public function test_the_super_admin_cannot_be_made_a_committee_member(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->post('/admin/committee/members', [
                'user_name' => 'GSI1000001',
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post('/admin/committee/members/'.$admin->id)
            ->assertForbidden();

        $this->assertFalse($admin->refresh()->isCommittee());
        $this->assertSame(0, CommitteeHistory::query()->count());
    }

    public function test_committee_pages_escape_member_names(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $member = User::factory()->committee()->create([
            'name' => "O'Reilly <script>alert('xss')</script>",
            'user_name' => 'GSI2000002',
        ]);
        CommitteeHistory::factory()->create([
            'user_id' => $member->id,
            'admin_id' => $admin->id,
            'company_id' => $member->company_id,
        ]);

        $this->actingAs($admin)
            ->get('/admin/committee/members')
            ->assertOk()
            ->assertSee('O&#039;Reilly &lt;script&gt;alert(&#039;xss&#039;)&lt;/script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false);

        $this->actingAs($admin)
            ->get('/admin/committee/history')
            ->assertOk()
            ->assertSee('O&#039;Reilly &lt;script&gt;alert(&#039;xss&#039;)&lt;/script&gt;', false)
            ->assertDontSee("<script>alert('xss')</script>", false);
    }

    public function test_an_admin_sees_only_committee_members_from_their_company(): void
    {
        $home = Company::factory()->create([
            'name' => 'Green Smart India',
            'website' => 'https://www.gsihomeshop.com',
        ]);
        $leverage = Company::factory()->create([
            'name' => 'The Leverage Biz',
            'website' => 'https://www.theleveragebiz.com',
        ]);

        $homeAdmin = User::factory()->superAdmin()->create([
            'company_id' => $home->id,
        ]);
        $leverageAdmin = User::factory()->create([
            'name' => 'Leverage Admin',
            'user_name' => 'LVB1000001',
            'email' => 'admin@theleveragebiz.com',
            'user_role' => 'super_admin',
            'company_id' => $leverage->id,
        ]);
        $homeMember = User::factory()->committee()->create([
            'name' => 'Home Member',
            'user_name' => 'GSI2000002',
            'email' => 'home@example.com',
            'company_id' => $home->id,
        ]);
        $leverageMember = User::factory()->committee()->create([
            'name' => 'Leverage Member',
            'user_name' => 'LVB2000002',
            'email' => 'leverage@example.com',
            'company_id' => $leverage->id,
        ]);
        CommitteeHistory::factory()->create([
            'user_id' => $homeMember->id,
            'admin_id' => $homeAdmin->id,
            'company_id' => $home->id,
        ]);
        CommitteeHistory::factory()->create([
            'user_id' => $leverageMember->id,
            'admin_id' => $leverageAdmin->id,
            'company_id' => $leverage->id,
        ]);

        $this->actingAs($homeAdmin)
            ->get('/admin/committee/members')
            ->assertOk()
            ->assertSee('Home Member')
            ->assertDontSee('Leverage Member');

        $this->actingAs($homeAdmin)
            ->get('/admin/committee/history')
            ->assertOk()
            ->assertSee('Home Member')
            ->assertDontSee('Leverage Member');

        $this->actingAs($homeAdmin)
            ->get('/admin')
            ->assertOk()
            ->assertSeeInOrder(['Committee members', '1']);

        $this->actingAs($homeAdmin)
            ->from('/admin/committee/members')
            ->post('/admin/committee/members', [
                'user_name' => 'LVB2000002',
            ])
            ->assertRedirect('/admin/committee/members')
            ->assertSessionHasErrors(['user_name' => 'Enter a valid user name.']);

        $this->actingAs($homeAdmin)
            ->post('/admin/committee/members/'.$leverageMember->id)
            ->assertNotFound();

        $this->assertTrue($leverageMember->refresh()->isCommittee());
    }
}
