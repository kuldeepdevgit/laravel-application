<?php

namespace Tests\Feature;

use App\Mail\TemplateMessage;
use App\Models\Company;
use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_register_and_forgot_pages_are_available(): void
    {
        $this->get('/login')->assertOk()->assertSee('Forgot password?')->assertSee('Create an account')->assertSee('Show password')->assertSee('bi-eye', false)->assertSee('Green Smart India E Services')->assertSee('images/green-smart-india.png', false)->assertDontSee('>Feature<', false)->assertDontSee('>FAQ<', false)->assertDontSee('>Docs<', false)->assertDontSee('>Buy<', false);
        $this->get('/register')->assertOk()->assertSee('Create an account')->assertSee('Sponsor name')->assertSee('Phone number')->assertDontSee('Select position')->assertSee('Green Smart India E Services')->assertSee('images/green-smart-india.png', false)->assertDontSee('Confirm password')->assertDontSee('>Feature<', false)->assertDontSee('>FAQ<', false)->assertDontSee('>Docs<', false)->assertDontSee('>Buy<', false);
        $this->get('/ai')->assertOk()->assertSee('>Feature<', false)->assertSee('>Pricing<', false)->assertSee('>FAQ<', false)->assertSee('>Docs<', false)->assertSee('>Buy<', false);
        $this->get('/forgot-password')->assertOk()->assertSee('Forgot password');
    }

    public function test_a_sponsor_username_returns_the_full_name(): void
    {
        User::factory()->create([
            'name' => 'Jordan Lee',
            'user_name' => 'GSI6185588',
        ]);

        $this->getJson('/register/sponsor?ref=GSI6185588')
            ->assertOk()
            ->assertJson(['name' => 'Jordan Lee']);

        $this->getJson('/register/sponsor?ref=nobody')
            ->assertNotFound()
            ->assertJson(['name' => null]);
    }

    public function test_a_referral_link_fills_the_sponsor_name(): void
    {
        $this->get('/register?ref=GSI6185588')
            ->assertOk()
            ->assertSee('value="GSI6185588"', false);
    }

    public function test_registration_rejects_an_unknown_sponsor(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Test User',
            'sponsor_name' => 'Nobody',
            'position' => 1,
            'phone_number' => '9876543210',
            'email' => 'avery@example.com',
            'password' => 'password1',
        ])->assertRedirect('/register')->assertSessionHasErrors('sponsor_name');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', [
            'email' => 'avery@example.com',
        ]);
    }

    public function test_a_visitor_can_register_and_log_out(): void
    {
        User::factory()->create([
            'name' => 'Jordan Lee',
            'user_name' => 'GSI1000001',
        ]);

        $this->post('/register', [
            'name' => 'Test User',
            'sponsor_name' => 'Jordan Lee',
            'position' => 1,
            'phone_number' => '9876543210',
            'email' => 'avery@example.com',
            'password' => 'password1',
        ])->assertRedirect('/registered')->assertSessionHas('signup_password', 'password1');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'avery@example.com',
            'sponsor_name' => 'Jordan Lee',
            'position' => 0,
            'a_match' => 1,
            'phone_number' => '9876543210',
            'user_role' => 'users',
        ]);
        $userName = User::query()->where('email', 'avery@example.com')->value('user_name');
        $this->assertMatchesRegularExpression('/^GS\d{6}$/', $userName);

        $this->get('/registered')
            ->assertOk()
            ->assertSee('Username')
            ->assertSee($userName)
            ->assertSee('password1')
            ->assertSee('Dashboard');

        $this->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Save your username and password')
            ->assertDontSee('password1');

        $this->get('/registered')->assertRedirect('/dashboard');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/register', [
            'name' => 'Second User',
            'sponsor_name' => 'gsi1000001',
            'position' => 2,
            'phone_number' => '9123456789',
            'email' => 'second@example.com',
            'password' => 'password1',
        ])->assertRedirect('/registered');

        $secondName = User::query()->where('email', 'second@example.com')->value('user_name');

        $this->assertDatabaseHas('users', [
            'email' => 'second@example.com',
            'sponsor_name' => 'gsi1000001',
            'position' => 0,
            'a_match' => 1,
        ]);
        $this->assertMatchesRegularExpression('/^GS\d{6}$/', $secondName);
        $this->assertNotSame($userName, $secondName);
    }

    public function test_registration_shows_position_only_when_matching_is_enabled(): void
    {
        $company = Company::factory()->create([
            'website' => 'https://theleveragebiz.com',
            'shortcode' => 'LV',
            'company_plan' => ['matching_plan' => Company::PLAN_ENABLED],
            'is_active' => true,
        ]);
        User::factory()->create([
            'name' => 'Jordan Lee',
            'user_name' => 'LV1000001',
            'company_id' => $company->id,
        ]);

        $this->get('http://theleveragebiz.com/register')
            ->assertOk()
            ->assertSee('Position')
            ->assertSee('Left')
            ->assertSee('Right');

        $this->withSession(['_token' => 'test-token'])
            ->post('http://theleveragebiz.com/register', [
                'name' => 'Matched User',
                'sponsor_name' => 'Jordan Lee',
                'phone_number' => '9876543210',
                'email' => 'matched@example.com',
                'password' => 'password1',
                '_token' => 'test-token',
            ])->assertSessionHasErrors('position');

        $this->withSession(['_token' => 'test-token'])
            ->post('http://theleveragebiz.com/register', [
                'name' => 'Matched User',
                'sponsor_name' => 'Jordan Lee',
                'position' => 2,
                'phone_number' => '9876543210',
                'email' => 'matched@example.com',
                'password' => 'password1',
                '_token' => 'test-token',
            ])->assertRedirect('/registered');

        $this->assertDatabaseHas('users', [
            'email' => 'matched@example.com',
            'position' => 2,
            'a_match' => 0,
        ]);

        $company->update(['company_plan' => ['matching_plan' => Company::PLAN_DISABLED]]);

        $this->withSession(['_token' => 'test-token'])
            ->post('/logout', ['_token' => 'test-token']);

        $this->get('http://theleveragebiz.com/register')
            ->assertOk()
            ->assertDontSee('Select position');

        $this->withSession(['_token' => 'test-token'])
            ->post('http://theleveragebiz.com/register', [
                'name' => 'Plain User',
                'sponsor_name' => 'Jordan Lee',
                'position' => 1,
                'phone_number' => '9123456789',
                'email' => 'plain@example.com',
                'password' => 'password1',
                '_token' => 'test-token',
            ])->assertRedirect('/registered');

        $this->assertDatabaseHas('users', [
            'email' => 'plain@example.com',
            'position' => 0,
            'a_match' => 1,
        ]);
    }

    public function test_registration_uses_the_active_company_shortcode(): void
    {
        Company::factory()->create([
            'name' => 'Inactive Co',
            'shortcode' => 'ZZZ',
            'is_active' => false,
        ]);
        Company::factory()->create([
            'name' => 'Green Smart India',
            'shortcode' => 'GS',
            'is_active' => true,
        ]);
        User::factory()->create([
            'name' => 'Jordan Lee',
            'user_name' => 'GSI1000001',
        ]);

        $this->post('/register', [
            'name' => 'Test User',
            'sponsor_name' => 'Jordan Lee',
            'position' => 1,
            'phone_number' => '9876543210',
            'email' => 'avery@example.com',
            'password' => 'password1',
        ])->assertRedirect('/registered');

        $userName = User::query()->where('email', 'avery@example.com')->value('user_name');
        $this->assertMatchesRegularExpression('/^GS\d{6}$/', $userName);

        $this->post('/logout');

        $this->post('/register', [
            'name' => 'Second User',
            'sponsor_name' => $userName,
            'position' => 2,
            'phone_number' => '9123456789',
            'email' => 'second@example.com',
            'password' => 'password1',
        ])->assertRedirect('/registered');

        $secondName = User::query()->where('email', 'second@example.com')->value('user_name');
        $this->assertMatchesRegularExpression('/^GS\d{6}$/', $secondName);
        $this->assertNotSame($userName, $secondName);
    }

    public function test_a_user_can_log_in(): void
    {
        $user = User::factory()->create([
            'email' => 'avery@example.com',
            'password' => 'password1',
        ]);

        $this->post('/login', [
            'email' => 'wrong@example.com',
            'password' => 'password1',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password1',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_a_user_can_reset_a_forgotten_password(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'avery@example.com',
        ]);

        $this->post('/forgot-password', [
            'email' => 'missing@example.com',
        ])->assertSessionHasErrors('email');

        $this->post('/forgot-password', [
            'email' => $user->email,
        ])->assertSessionHas('status');

        $token = '';
        Mail::assertSent(TemplateMessage::class, function (TemplateMessage $mail) use (&$token): bool {
            if ($mail->template->key !== EmailTemplate::FORGOT_PASSWORD) {
                return false;
            }

            $token = basename((string) parse_url($mail->tokens['{reset_url}'], PHP_URL_PATH));

            return $token !== '';
        });

        $this->get('/reset-password/'.$token.'?email='.urlencode($user->email))
            ->assertOk()
            ->assertSee('Choose a new password');

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'new-password',
        ])->assertRedirect('/dashboard');
    }

    public function test_registration_stores_the_website_company(): void
    {
        $company = Company::factory()->create([
            'website' => 'https://www.theleveragebiz.com',
            'shortcode' => 'LVB',
            'is_active' => true,
        ]);
        User::factory()->create([
            'name' => 'Jordan Lee',
            'user_name' => 'LVB000001',
            'company_id' => $company->id,
        ]);

        $this->post('http://www.theleveragebiz.com/register', [
            'name' => 'Test User',
            'sponsor_name' => 'Jordan Lee',
            'position' => 1,
            'phone_number' => '9876543210',
            'email' => 'avery@example.com',
            'password' => 'password1',
        ])->assertRedirect('/registered');

        $this->assertDatabaseHas('users', [
            'email' => 'avery@example.com',
            'company_id' => $company->id,
            'user_role' => 'users',
        ]);

        $userName = User::query()->where('email', 'avery@example.com')->value('user_name');
        $this->assertMatchesRegularExpression('/^LVB\d{6}$/', $userName);
    }

    public function test_each_company_website_uses_its_own_shortcode(): void
    {
        $homeShop = Company::factory()->create([
            'name' => 'gsihomeshop',
            'website' => 'https://www.gsihomeshop.com',
            'shortcode' => 'GS',
            'is_active' => true,
        ]);
        $leverage = Company::factory()->create([
            'name' => 'theleveragebiz.com',
            'website' => 'https://theleveragebiz.com/',
            'shortcode' => 'LV',
            'is_active' => true,
        ]);
        User::factory()->create([
            'name' => 'Home Sponsor',
            'user_name' => 'GS1000001',
            'company_id' => $homeShop->id,
        ]);
        User::factory()->create([
            'name' => 'Leverage Sponsor',
            'user_name' => 'LV1000001',
            'company_id' => $leverage->id,
        ]);

        $this->post('http://www.gsihomeshop.com/register', [
            'name' => 'Home User',
            'sponsor_name' => 'Home Sponsor',
            'position' => 1,
            'phone_number' => '9876543210',
            'email' => 'home@example.com',
            'password' => 'password1',
        ])->assertRedirect('/registered');

        $homeName = User::query()->where('email', 'home@example.com')->value('user_name');
        $this->assertMatchesRegularExpression('/^GS\d{6}$/', $homeName);
        $this->assertDatabaseHas('users', [
            'email' => 'home@example.com',
            'company_id' => $homeShop->id,
        ]);

        $this->post('/logout');

        $this->post('http://theleveragebiz.com/register', [
            'name' => 'Leverage User',
            'sponsor_name' => 'Leverage Sponsor',
            'position' => 2,
            'phone_number' => '9123456789',
            'email' => 'leverage@example.com',
            'password' => 'password1',
        ])->assertRedirect('/registered');

        $leverageName = User::query()->where('email', 'leverage@example.com')->value('user_name');
        $this->assertMatchesRegularExpression('/^LV\d{6}$/', $leverageName);
        $this->assertDatabaseHas('users', [
            'email' => 'leverage@example.com',
            'company_id' => $leverage->id,
        ]);

        $leverage->update(['shortcode' => 'LX']);
        $homeShop->update(['shortcode' => 'GH']);

        $this->post('/logout');

        $this->post('http://www.theleveragebiz.com/register', [
            'name' => 'Next Leverage User',
            'sponsor_name' => 'Leverage Sponsor',
            'position' => 1,
            'phone_number' => '9000000001',
            'email' => 'next-leverage@example.com',
            'password' => 'password1',
        ])->assertRedirect('/registered');

        $this->post('/logout');

        $this->post('http://gsihomeshop.com/register', [
            'name' => 'Next Home User',
            'sponsor_name' => 'Home Sponsor',
            'position' => 2,
            'phone_number' => '9000000002',
            'email' => 'next-home@example.com',
            'password' => 'password1',
        ])->assertRedirect('/registered');

        $this->assertMatchesRegularExpression('/^LX\d{6}$/', User::query()->where('email', 'next-leverage@example.com')->value('user_name'));
        $this->assertMatchesRegularExpression('/^GH\d{6}$/', User::query()->where('email', 'next-home@example.com')->value('user_name'));
        $this->assertSame($homeName, User::query()->where('email', 'home@example.com')->value('user_name'));
        $this->assertSame($leverageName, User::query()->where('email', 'leverage@example.com')->value('user_name'));
    }
}
