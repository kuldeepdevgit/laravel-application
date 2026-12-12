<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Company;
use App\Models\EmailTemplate;
use App\Models\FundAddress;
use App\Models\InvestmentSetting;
use App\Models\LevelIncomeHistory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Package;
use App\Models\Product;
use App\Models\User;
use App\Models\UserMatchingBinaryAbTree;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyOwnershipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_company_id_is_indexed_and_deletes_with_the_company(): void
    {
        $users = collect(Schema::getIndexes('users'));
        $packages = collect(Schema::getIndexes('package'));

        $this->assertTrue($users->contains(fn (array $index): bool => $index['columns'] === ['company_id']));
        $this->assertTrue($packages->contains(fn (array $index): bool => $index['columns'] === ['company_id']));

        $userKey = collect(Schema::getForeignKeys('users'))
            ->first(fn (array $key): bool => $key['columns'] === ['company_id']);
        $packageKey = collect(Schema::getForeignKeys('package'))
            ->first(fn (array $key): bool => $key['columns'] === ['company_id']);

        $this->assertNotNull($userKey);
        $this->assertSame('companies', $userKey['foreign_table']);
        $this->assertSame('cascade', $userKey['on_delete']);
        $this->assertNotNull($packageKey);
        $this->assertSame('cascade', $packageKey['on_delete']);
    }

    public function test_deleting_a_company_removes_only_that_companys_rows(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $leverage = Company::factory()->create(['name' => 'The Leverage Biz']);
        $gsi = Company::factory()->create(['name' => 'GSI Home Shop']);
        $admin->update(['company_id' => $leverage->id]);

        $member = User::factory()->create(['company_id' => $leverage->id]);
        $payer = User::factory()->create(['company_id' => $leverage->id]);
        $gsiMember = User::factory()->create(['company_id' => $gsi->id]);

        $history = LevelIncomeHistory::factory()->create([
            'company_id' => $leverage->id,
            'user_id' => $member->id,
            'pay_user_id' => $payer->id,
        ]);
        $order = Order::factory()->create(['user_id' => $member->id]);
        $item = OrderItem::factory()->create(['order_id' => $order->id]);
        $this->assertSame($leverage->id, $order->company_id);
        $this->assertSame($leverage->id, $item->company_id);

        $package = Package::factory()->create(['company_id' => $leverage->id]);
        $gsiPackage = Package::factory()->create(['company_id' => $gsi->id]);

        Storage::disk('public')->put('products/gone.jpg', 'gone');
        Storage::disk('public')->put('products/stay.jpg', 'stay');
        Storage::disk('public')->put('funds/gone.jpg', 'proof');
        $product = Product::factory()->create([
            'company_id' => $leverage->id,
            'image' => 'products/gone.jpg',
        ]);
        $gsiProduct = Product::factory()->create([
            'company_id' => $gsi->id,
            'image' => 'products/stay.jpg',
        ]);
        $address = FundAddress::factory()->create([
            'company_id' => $leverage->id,
            'wallet_screenshot' => 'funds/gone.jpg',
        ]);
        $banner = Banner::factory()->create(['company_id' => $gsi->id]);
        $tree = UserMatchingBinaryAbTree::factory()->create([
            'company_id' => $leverage->id,
            'user_id' => $member->id,
        ]);
        $note = EmailTemplate::query()->create([
            'company_id' => $leverage->id,
            'key' => 'leverage-note',
            'name' => 'Leverage note',
            'subject' => 'Hello',
            'body' => 'Body',
        ]);
        $welcomeId = EmailTemplate::query()->where('key', EmailTemplate::WELCOME)->value('id');
        $settingId = InvestmentSetting::query()->value('id');

        $this->actingAs($admin)
            ->delete('/admin/companies/'.$leverage->id)
            ->assertRedirect('/admin/companies')
            ->assertSessionHas('status', 'Company deleted.');

        $this->assertModelMissing($leverage);
        $this->assertModelMissing($member);
        $this->assertModelMissing($payer);
        $this->assertModelMissing($history);
        $this->assertModelMissing($order);
        $this->assertModelMissing($item);
        $this->assertModelMissing($package);
        $this->assertModelMissing($product);
        $this->assertModelMissing($address);
        $this->assertModelMissing($tree);
        $this->assertModelMissing($note);
        Storage::disk('public')->assertMissing('products/gone.jpg');
        Storage::disk('public')->assertMissing('funds/gone.jpg');

        $admin->refresh();
        $this->assertNull($admin->company_id);
        $this->assertModelExists($gsi);
        $this->assertModelExists($gsiMember);
        $this->assertModelExists($gsiPackage);
        $this->assertModelExists($gsiProduct);
        $this->assertModelExists($banner);
        Storage::disk('public')->assertExists('products/stay.jpg');
        $this->assertDatabaseHas('email_templates', ['id' => $welcomeId]);
        $this->assertDatabaseHas('investment_settings', ['id' => $settingId]);
    }
}
