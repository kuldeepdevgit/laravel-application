<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('uploads');
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/companies')->assertRedirect('/login');
    }

    public function test_a_member_cannot_open_companies(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get('/admin/companies')
            ->assertForbidden();
    }

    public function test_a_company_plan_page_shows_the_company_name(): void
    {
        $company = Company::factory()->create([
            'name' => 'theleveragebiz.com',
        ]);
        $admin = User::factory()->superAdmin()->create();

        $this->get('/admin/companies/'.$company->id.'/plan-list')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())
            ->get('/admin/companies/'.$company->id.'/plan-list')
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/companies')
            ->assertOk()
            ->assertSee('Plan')
            ->assertSee('/admin/companies/'.$company->id.'/plan-list', false);

        $this->actingAs($admin)
            ->get('/admin/companies/'.$company->id.'/plan-list')
            ->assertOk()
            ->assertSee('Plan')
            ->assertSee('theleveragebiz.com')
            ->assertSee('Companies')
            ->assertSee('Matching')
            ->assertSee('Disabled')
            ->assertSee('role="switch"', false);
    }

    public function test_enabling_or_disabling_a_plan_saves_company_plan_json(): void
    {
        $company = Company::factory()->create([
            'name' => 'theleveragebiz.com',
            'company_plan' => ['later_plan' => 'kept'],
        ]);
        $admin = User::factory()->superAdmin()->create();

        $this->assertTrue(Schema::hasColumn('companies', 'company_plan'));
        $this->assertFalse(Schema::hasColumn('companies', 'company_plan_matching'));
        $this->assertTrue(collect(Schema::getIndexes('companies'))->pluck('name')->contains('companies_matching_plan_index'));

        $headers = ['X-CSRF-TOKEN' => 'test-token'];
        $this->withCredentials()->withSession(['_token' => 'test-token']);

        $this->actingAs(User::factory()->create())
            ->patchJson('/admin/companies/'.$company->id.'/plan-list', [
                'matching_plan' => Company::PLAN_ENABLED,
            ], $headers)
            ->assertForbidden();

        $this->actingAs($admin)
            ->patchJson('/admin/companies/'.$company->id.'/plan-list', [
                'matching_plan' => 'yes',
            ], $headers)
            ->assertUnprocessable();

        $this->actingAs($admin)
            ->patchJson('/admin/companies/'.$company->id.'/plan-list', [
                'matching_plan' => Company::PLAN_ENABLED,
            ], $headers)
            ->assertOk()
            ->assertJson([
                'company_plan' => [
                    'later_plan' => 'kept',
                    'matching_plan' => 'enabled',
                ],
            ]);

        $this->assertSame(
            ['later_plan' => 'kept', 'matching_plan' => 'enabled'],
            $company->fresh()->company_plan,
        );

        $this->actingAs($admin)
            ->patchJson('/admin/companies/'.$company->id.'/plan-list', [
                'matching_plan' => Company::PLAN_DISABLED,
            ], $headers)
            ->assertOk()
            ->assertJsonPath('company_plan.matching_plan', 'disabled');

        $this->assertSame('disabled', $company->fresh()->company_plan['matching_plan']);
        $this->assertSame('kept', $company->fresh()->company_plan['later_plan']);
    }

    public function test_a_leftover_company_plan_matching_column_is_removed(): void
    {
        Schema::table('companies', function (Blueprint $table): void {
            $table->string('company_plan_matching', 20)->nullable();
            $table->index('company_plan_matching', 'companies_plan_matching_col_index');
        });

        $migration = include database_path('migrations/2026_12_18_191500_remove_company_plan_matching_column.php');
        $migration->up();

        $this->assertTrue(Schema::hasColumn('companies', 'company_plan'));
        $this->assertFalse(Schema::hasColumn('companies', 'company_plan_matching'));
    }

    public function test_the_super_admin_can_open_an_empty_company_page(): void
    {
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->get('/admin/companies')
            ->assertOk()
            ->assertSee('Super Admin')
            ->assertSee('Company')
            ->assertSee('No companies yet')
            ->assertSee('Add company')
            ->assertDontSee('Manage Profile')
            ->assertDontSee('Ref Link');
    }

    public function test_the_super_admin_can_add_a_company_with_a_logo(): void
    {
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->post('/admin/companies', [
                'name' => 'Northwind Traders',
                'description' => 'Regional supplies.',
                'email' => 'hello@northwind.test',
                'phone' => '9876543210',
                'address' => '12 Market Road',
                'website' => 'https://northwind.test',
                'website_role' => 'Member',
                'shortcode' => 'gsi',
                'template_id' => $this->templateId(),
                'is_active' => '1',
                'logo' => UploadedFile::fake()->image('logo.jpg', 900, 600),
            ])
            ->assertRedirect('/admin/companies')
            ->assertSessionHas('status', 'Company added.');

        $company = Company::query()->where('name', 'Northwind Traders')->first();

        $this->assertNotNull($company);
        $this->assertSame('northwind-traders', $company->slug);
        $this->assertSame('Regional supplies.', $company->description);
        $this->assertSame('hello@northwind.test', $company->email);
        $this->assertSame('9876543210', $company->phone);
        $this->assertSame('12 Market Road', $company->address);
        $this->assertSame('https://northwind.test', $company->website);
        $this->assertSame('Member', $company->website_role);
        $this->assertSame('GSI', $company->shortcode);
        $this->assertSame($this->templateId(), $company->template_id);
        $this->assertTrue($company->is_active);
        $this->assertMatchesRegularExpression('#^uploads/logo/.+\.jpg$#', (string) $company->logo);
        Storage::disk('uploads')->assertExists(substr((string) $company->logo, strlen('uploads/')));
        $this->assertSame(asset($company->logo), $company->logoUrl());

        $this->actingAs($user)
            ->get('/admin/companies')
            ->assertOk()
            ->assertSee('Northwind Traders')
            ->assertSee('Regional supplies.')
            ->assertSee('hello@northwind.test')
            ->assertSee('9876543210')
            ->assertSee('GSI')
            ->assertSee('Member')
            ->assertSee('Ecommerce')
            ->assertSee('Active');
    }

    public function test_a_company_can_be_added_without_a_logo(): void
    {
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->post('/admin/companies', [
                'name' => 'Contoso',
                'description' => '',
                'email' => '',
                'phone' => '',
                'address' => '',
                'website' => '',
                'website_role' => 'Partner',
                'shortcode' => 'CTS',
                'template_id' => $this->templateId('ai'),
                'is_active' => '0',
            ])
            ->assertRedirect('/admin/companies')
            ->assertSessionHas('status', 'Company added.');

        $company = Company::query()->where('name', 'Contoso')->first();

        $this->assertNotNull($company);
        $this->assertNull($company->description);
        $this->assertNull($company->email);
        $this->assertNull($company->logo);
        $this->assertSame('Partner', $company->website_role);
        $this->assertSame('CTS', $company->shortcode);
        $this->assertSame($this->templateId('ai'), $company->template_id);
        $this->assertFalse($company->is_active);
    }

    public function test_a_company_needs_a_name(): void
    {
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->from('/admin/companies/create')
            ->post('/admin/companies', [
                'name' => '',
                'description' => '',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/companies/create')
            ->assertSessionHasErrors('name');

        $this->assertSame(0, Company::query()->count());
    }

    public function test_contact_details_must_be_valid(): void
    {
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->from('/admin/companies/create')
            ->post('/admin/companies', [
                'name' => 'Northwind',
                'email' => 'not-an-email',
                'website' => 'northwind.test',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/companies/create')
            ->assertSessionHasErrors(['email', 'website', 'shortcode']);

        $this->assertSame(0, Company::query()->count());
    }

    public function test_a_company_name_must_be_unique(): void
    {
        Company::factory()->create(['name' => 'Northwind Traders']);
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->from('/admin/companies/create')
            ->post('/admin/companies', [
                'name' => 'Northwind Traders',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/companies/create')
            ->assertSessionHasErrors('name');
    }

    public function test_the_super_admin_can_edit_a_company_and_replace_its_logo(): void
    {
        Storage::disk('public')->put('companies/old.jpg', 'old-logo');
        $company = Company::factory()->create([
            'name' => 'Northwind Traders',
            'slug' => 'northwind-traders',
            'description' => 'Old copy',
            'email' => 'old@northwind.test',
            'logo' => 'companies/old.jpg',
            'website_role' => 'Member',
            'shortcode' => 'GSI',
            'is_active' => true,
        ]);
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->get('/admin/companies/'.$company->id.'/edit')
            ->assertOk()
            ->assertSee('Edit company')
            ->assertSee('value="Northwind Traders"', false)
            ->assertSee('Website role')
            ->assertSee('Shortcode')
            ->assertSee('Template')
            ->assertSee('Ecommerce')
            ->assertSee('AI')
            ->assertSee('Bootstrap')
            ->assertSee('Investment')
            ->assertSee('value="GSI"', false)
            ->assertSee('Current logo')
            ->assertSee('Crop logo');

        $this->actingAs($user)
            ->put('/admin/companies/'.$company->id, [
                'name' => 'Northwind Goods',
                'description' => 'Updated copy',
                'email' => 'hello@northwind.test',
                'phone' => '9123456780',
                'address' => '8 Harbor Lane',
                'website' => 'https://goods.northwind.test',
                'website_role' => 'Distributor',
                'shortcode' => 'nwg',
                'template_id' => $this->templateId('bootstrap'),
                'is_active' => '0',
                'logo' => UploadedFile::fake()->image('logo.png', 700, 700),
            ])
            ->assertRedirect('/admin/companies')
            ->assertSessionHas('status', 'Company saved.');

        $company->refresh();

        $this->assertSame('Northwind Goods', $company->name);
        $this->assertSame('northwind-goods', $company->slug);
        $this->assertSame('Updated copy', $company->description);
        $this->assertSame('hello@northwind.test', $company->email);
        $this->assertSame('9123456780', $company->phone);
        $this->assertSame('8 Harbor Lane', $company->address);
        $this->assertSame('https://goods.northwind.test', $company->website);
        $this->assertSame('Distributor', $company->website_role);
        $this->assertSame('NWG', $company->shortcode);
        $this->assertSame($this->templateId('bootstrap'), $company->template_id);
        $this->assertFalse($company->is_active);
        $this->assertNotSame('companies/old.jpg', $company->logo);
        $this->assertMatchesRegularExpression('#^uploads/logo/.+\.png$#', (string) $company->logo);
        Storage::disk('public')->assertMissing('companies/old.jpg');
        Storage::disk('uploads')->assertExists(substr((string) $company->logo, strlen('uploads/')));
    }

    public function test_editing_can_keep_the_current_logo(): void
    {
        Storage::disk('public')->put('companies/keep.jpg', 'keep-logo');
        $company = Company::factory()->create([
            'name' => 'Contoso',
            'logo' => 'companies/keep.jpg',
        ]);
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->put('/admin/companies/'.$company->id, [
                'name' => 'Contoso Ltd',
                'description' => '',
                'email' => '',
                'phone' => '',
                'address' => '',
                'website' => '',
                'website_role' => 'Member',
                'shortcode' => 'CTS',
                'template_id' => $this->templateId(),
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/companies');

        $company->refresh();

        $this->assertSame('Contoso Ltd', $company->name);
        $this->assertNull($company->description);
        $this->assertNull($company->email);
        $this->assertSame('companies/keep.jpg', $company->logo);
        Storage::disk('public')->assertExists('companies/keep.jpg');
    }

    public function test_the_super_admin_can_delete_a_company_and_its_logo(): void
    {
        Storage::disk('public')->put('companies/gone.jpg', 'gone-logo');
        $company = Company::factory()->create([
            'name' => 'Fabrikam',
            'logo' => 'companies/gone.jpg',
        ]);
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->delete('/admin/companies/'.$company->id)
            ->assertRedirect('/admin/companies')
            ->assertSessionHas('status', 'Company deleted.');

        $this->assertModelMissing($company);
        Storage::disk('public')->assertMissing('companies/gone.jpg');

        Storage::disk('uploads')->put('logo/live.png', 'live-logo');
        $uploaded = Company::factory()->create([
            'name' => 'Uploaded Co',
            'logo' => 'uploads/logo/live.png',
        ]);

        $this->actingAs($user)
            ->delete('/admin/companies/'.$uploaded->id)
            ->assertRedirect('/admin/companies');

        $this->assertModelMissing($uploaded);
        Storage::disk('uploads')->assertMissing('logo/live.png');
    }

    public function test_search_filters_companies_by_name_or_email(): void
    {
        Company::factory()->create([
            'name' => 'Northwind Traders',
            'email' => 'hello@northwind.test',
            'shortcode' => 'GSI',
        ]);
        Company::factory()->create([
            'name' => 'Contoso',
            'email' => 'hi@contoso.test',
            'shortcode' => 'CTS',
        ]);
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->get('/admin/companies?q=Contoso')
            ->assertOk()
            ->assertSee('Contoso')
            ->assertDontSee('Northwind Traders');

        $this->actingAs($user)
            ->get('/admin/companies?q=hello@northwind.test')
            ->assertOk()
            ->assertSee('Northwind Traders')
            ->assertDontSee('Contoso');

        $this->actingAs($user)
            ->get('/admin/companies?q=GSI')
            ->assertOk()
            ->assertSee('Northwind Traders')
            ->assertDontSee('Contoso');
    }

    public function test_a_shortcode_must_be_unique_and_use_letters_and_numbers(): void
    {
        Company::factory()->create(['shortcode' => 'GSI']);
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->from('/admin/companies/create')
            ->post('/admin/companies', [
                'name' => 'Second Company',
                'website_role' => 'Member',
                'shortcode' => 'GSI',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/companies/create')
            ->assertSessionHasErrors('shortcode');

        $this->actingAs($user)
            ->from('/admin/companies/create')
            ->post('/admin/companies', [
                'name' => 'Second Company',
                'website_role' => 'Member',
                'shortcode' => '1GS',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/companies/create')
            ->assertSessionHasErrors('shortcode');

        $this->assertSame(1, Company::query()->count());
    }

    public function test_each_company_can_use_a_different_template(): void
    {
        $shop = Company::factory()->create([
            'name' => 'Northwind Traders',
            'slug' => 'northwind',
            'template_id' => $this->templateId(),
            'is_active' => true,
        ]);
        $studio = Company::factory()->create([
            'name' => 'Contoso Studio',
            'slug' => 'contoso',
            'template_id' => $this->templateId('ai'),
            'is_active' => true,
        ]);
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->get('/admin/companies')
            ->assertOk()
            ->assertSee('Ecommerce')
            ->assertSee('AI')
            ->assertSee(route('home', ['company' => 'northwind']), false)
            ->assertSee(route('home', ['company' => 'contoso']), false);

        $this->get('/?company='.$shop->slug)
            ->assertOk()
            ->assertSee('Aero Quiet Headphones')
            ->assertDontSee('Introducing AI Design Tool');

        $this->get('/?company='.$studio->slug)
            ->assertOk()
            ->assertSee('Introducing AI Design Tool')
            ->assertDontSee('Aero Quiet Headphones');
    }

    public function test_the_company_form_lists_the_investment_template(): void
    {
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->get('/admin/companies/create')
            ->assertOk()
            ->assertSee('Template')
            ->assertSee('Investment');

        $this->actingAs($user)
            ->post('/admin/companies', [
                'name' => 'Leverage Biz',
                'website' => 'https://www.theleveragebiz.com',
                'website_role' => 'Member',
                'shortcode' => 'LVB',
                'template_id' => $this->templateId('investment'),
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/companies');

        $company = Company::query()->where('shortcode', 'LVB')->first();

        $this->assertNotNull($company);
        $this->assertSame('investment', $company->template()->value('key'));

        $this->get('http://www.theleveragebiz.com/')
            ->assertOk()
            ->assertSee('Fast payouts in 5 days', false)
            ->assertDontSee('Aero Quiet Headphones');
    }

    public function test_a_company_needs_a_template_from_the_list(): void
    {
        $user = User::factory()->superAdmin()->create();

        $this->actingAs($user)
            ->from('/admin/companies/create')
            ->post('/admin/companies', [
                'name' => 'Northwind',
                'website_role' => 'Member',
                'shortcode' => 'GSI',
                'template_id' => 9999,
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/companies/create')
            ->assertSessionHasErrors('template_id');

        $this->assertSame(0, Company::query()->count());
    }

    private function templateId(string $key = 'ecommerce'): int
    {
        return (int) Template::query()->where('key', $key)->value('id');
    }
}
