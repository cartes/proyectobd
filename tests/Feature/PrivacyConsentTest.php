<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MercadoPagoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrivacyConsentTest extends TestCase
{
    use RefreshDatabase;

    private function registrationData(array $extra = []): array
    {
        $this->seed(\Database\Seeders\CountrySeeder::class);

        return array_merge([
            'name' => 'Persona Prueba',
            'email' => 'consent@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'user_type' => 'sugar_daddy',
            'gender' => 'male',
            'birth_date' => '1990-01-01',
            'country_id' => Country::where('iso_code', 'CL')->value('id'),
        ], $extra);
    }

    private function makeBaby(array $attrs = []): User
    {
        $user = User::factory()->create();
        $user->forceFill(array_merge(['user_type' => 'sugar_baby', 'is_active' => true], $attrs))->save();
        $user->profileDetail()->create(['is_private' => false]);

        return $user->fresh();
    }

    private function subscribe(User $user): Subscription
    {
        return Subscription::factory()->create([
            'user_id' => $user->id,
            'plan_id' => SubscriptionPlan::factory()->create()->id,
            'mp_preapproval_id' => 'pre_123',
        ]);
    }

    public function test_registration_requires_accepting_terms(): void
    {
        $this->post('/register', $this->registrationData())->assertSessionHasErrors('accept_terms');

        $this->assertDatabaseMissing('users', ['email' => 'consent@example.com']);
    }

    public function test_registration_records_consent(): void
    {
        $this->post('/register', $this->registrationData(['accept_terms' => '1']))->assertSessionHasNoErrors();

        $user = User::where('email', 'consent@example.com')->firstOrFail();
        $this->assertNotNull($user->terms_accepted_at);
        $this->assertSame(config('legal.version'), $user->terms_version);
    }

    public function test_baby_public_visibility_is_opt_in(): void
    {
        Storage::fake('public');

        $this->post('/register', $this->registrationData([
            'accept_terms' => '1',
            'user_type' => 'sugar_baby',
            'photo' => \Illuminate\Http\UploadedFile::fake()->image('a.jpg', 600, 600),
        ]))->assertSessionHasNoErrors();

        $this->assertFalse(User::where('email', 'consent@example.com')->firstOrFail()->show_on_public_pages);
    }

    public function test_free_baby_can_leave_public_pages(): void
    {
        $baby = $this->makeBaby();
        $this->get(route('profile.public', $baby))->assertOk();

        $this->actingAs($baby)->put(route('profile.update'), ['show_on_public_pages' => '0']);
        auth()->logout();

        $this->assertFalse($baby->fresh()->show_on_public_pages);
        $this->get(route('profile.public', $baby))->assertNotFound();
    }

    public function test_hidden_baby_is_not_listed_on_country_page(): void
    {
        $this->seed(\Database\Seeders\CountrySeeder::class);
        $country = Country::where('iso_code', 'UY')->firstOrFail();
        $this->makeBaby(['name' => 'Visible Uno', 'country_id' => $country->id]);
        $this->makeBaby(['name' => 'Oculta Dos', 'country_id' => $country->id, 'show_on_public_pages' => false]);

        $this->get(route('archive.country', $country->slug))
            ->assertOk()
            ->assertSee('Visible Uno')
            ->assertDontSee('Oculta Dos');
    }

    public function test_profile_edit_pages_render_privacy_controls(): void
    {
        $this->actingAs($this->makeBaby())->get(route('profile.edit'))
            ->assertOk()->assertSee('show_on_public_pages')->assertSee('Eliminar mi cuenta');
    }

    public function test_account_deletion_requires_password(): void
    {
        $user = $this->makeBaby();

        $this->actingAs($user)->delete(route('account.destroy'), ['delete_password' => 'mala'])
            ->assertSessionHasErrorsIn('accountDeletion', 'delete_password');

        $this->assertNull($user->fresh()->account_deleted_at);
    }

    public function test_account_deletion_anonymizes_and_keeps_payment_history(): void
    {
        Storage::fake('public');
        $user = $this->makeBaby(['is_premium' => true, 'premium_until' => now()->addMonth()]);
        $other = $this->makeBaby();
        $subscription = $this->subscribe($user);
        $transaction = Transaction::factory()->create(['user_id' => $user->id, 'subscription_id' => $subscription->id]);
        \DB::table('likes')->insert(['user_id' => $other->id, 'liked_user_id' => $user->id, 'created_at' => now(), 'updated_at' => now()]);
        Storage::disk('public')->put($user->getStoragePath().'/foto.jpg', 'x');
        $path = $user->getStoragePath();

        $this->mock(MercadoPagoService::class)
            ->shouldReceive('cancelPreApproval')->once()->with('pre_123')->andReturn(['success' => true]);

        $this->actingAs($user)->delete(route('account.destroy'), ['delete_password' => 'password'])
            ->assertRedirect(route('welcome'));

        $this->assertGuest();
        $fresh = $user->fresh();
        $this->assertSame('Cuenta eliminada', $fresh->name);
        $this->assertSame("deleted-{$user->id}@deleted.invalid", $fresh->email);
        $this->assertFalse($fresh->is_premium);
        $this->assertNotNull($fresh->account_deleted_at);
        $this->assertSame('cancelled', $subscription->fresh()->status);
        $this->assertNotNull($transaction->fresh());
        $this->assertDatabaseMissing('profile_details', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('likes', ['liked_user_id' => $user->id]);
        $this->assertDatabaseHas('payment_audit_logs', ['user_id' => $user->id, 'action' => 'subscription_cancelled', 'status' => 'success']);
        Storage::disk('public')->assertMissing($path.'/foto.jpg');
    }

    public function test_account_is_kept_if_mercadopago_cancellation_fails(): void
    {
        $user = $this->makeBaby();
        $subscription = $this->subscribe($user);

        $this->mock(MercadoPagoService::class)
            ->shouldReceive('cancelPreApproval')->once()->andReturn(['success' => false, 'http_code' => 500]);

        $this->actingAs($user)->delete(route('account.destroy'), ['delete_password' => 'password'])
            ->assertSessionHasErrorsIn('accountDeletion', 'delete_password');

        $this->assertNull($user->fresh()->account_deleted_at);
        $this->assertSame('active', $subscription->fresh()->status);
    }

    public function test_legal_pages_render_with_fixed_date(): void
    {
        foreach (['legal.terms', 'legal.privacy'] as $route) {
            $this->get(route($route))->assertOk()->assertSee(config('legal.updated_at'));
        }
    }
}
