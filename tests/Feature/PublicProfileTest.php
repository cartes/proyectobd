<?php

namespace Tests\Feature;

use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProfileTest extends TestCase
{
    use RefreshDatabase;

    private function makeBaby(array $attrs = [], array $detail = []): User
    {
        $user = User::factory()->create();
        $user->forceFill(array_merge(['user_type' => 'sugar_baby', 'is_active' => true], $attrs))->save();
        $user->profileDetail()->create(array_merge([
            'is_private' => false,
            'bio' => 'BIO-SECRETA-123',
            'social_whatsapp' => '+59899111222',
            'social_instagram' => '@ig_secreto',
        ], $detail));

        return $user->fresh();
    }

    private function makeDaddy(array $attrs = []): User
    {
        $user = User::factory()->create();
        $user->forceFill(array_merge(['user_type' => 'sugar_daddy', 'is_active' => true], $attrs))->save();

        return $user->fresh();
    }

    public function test_guest_sees_lite_profile_without_private_data(): void
    {
        $baby = $this->makeBaby();

        $response = $this->get(route('profile.public', $baby));

        $response->assertOk();
        $response->assertSee($baby->name);
        $response->assertSee('noindex, follow', false);
        $response->assertDontSee('BIO-SECRETA-123');
        $response->assertDontSee('59899111222');
        $response->assertDontSee('ig_secreto');
    }

    public function test_pending_primary_photo_is_not_shown_publicly(): void
    {
        $baby = $this->makeBaby();
        $baby->photos()->create([
            'photo_path' => 'profiles/x/pending-photo.jpg',
            'is_primary' => true,
            'moderation_status' => 'pending',
            'order' => 1,
        ]);

        $this->get(route('profile.public', $baby))
            ->assertOk()
            ->assertDontSee('pending-photo');
    }

    public function test_private_inactive_and_daddy_profiles_return_404(): void
    {
        $private = $this->makeBaby([], ['is_private' => true]);
        $inactive = $this->makeBaby(['is_active' => false]);
        $daddy = $this->makeDaddy();

        $this->get(route('profile.public', $private))->assertNotFound();
        $this->get(route('profile.public', $inactive))->assertNotFound();
        $this->get(route('profile.public', $daddy))->assertNotFound();
    }

    public function test_authenticated_user_is_redirected_to_full_profile(): void
    {
        $baby = $this->makeBaby();
        $viewer = $this->makeDaddy();

        $this->actingAs($viewer)
            ->get(route('profile.public', $baby))
            ->assertRedirect(route('profile.show', $baby));
    }

    public function test_only_paid_daddy_sees_baby_whatsapp(): void
    {
        $baby = $this->makeBaby();
        $paidDaddy = $this->makeDaddy(['is_premium' => true, 'premium_until' => now()->addMonth()]);
        $freeDaddy = $this->makeDaddy();
        $premiumBaby = $this->makeBaby(['is_premium' => true, 'premium_until' => now()->addMonth()]);

        $this->actingAs($paidDaddy)->get(route('profile.show', $baby))
            ->assertOk()->assertSee('wa.me/59899111222', false);

        $this->actingAs($freeDaddy)->get(route('profile.show', $baby))
            ->assertOk()->assertDontSee('wa.me/59899111222', false);

        $this->actingAs($premiumBaby)->get(route('profile.show', $baby))
            ->assertOk()->assertDontSee('wa.me/59899111222', false);
    }

    public function test_manual_premium_baby_can_set_profile_private(): void
    {
        SubscriptionPlan::factory()->create([
            'slug' => 'sb-pro',
            'amount' => 4990,
            'features' => ['private_profiles', 'share_data'],
            'is_active' => true,
            'target_user_type' => 'sugar_baby',
        ]);

        $baby = $this->makeBaby(['is_premium' => true, 'premium_until' => now()->addMonth()]);

        $this->actingAs($baby)->put(route('profile.update'), ['is_private' => 1]);

        $this->assertTrue((bool) $baby->profileDetail()->first()->is_private);
    }

    public function test_expired_manual_premium_baby_cannot_set_profile_private(): void
    {
        $baby = $this->makeBaby(['is_premium' => true, 'premium_until' => now()->subDay()]);

        $this->actingAs($baby)->put(route('profile.update'), ['is_private' => 1]);

        $this->assertFalse((bool) $baby->profileDetail()->first()->is_private);
    }

    public function test_age_is_positive_on_public_profile(): void
    {
        $baby = $this->makeBaby(['birth_date' => now()->subYears(26)->subMonth()]);

        $this->assertSame(26, $baby->age);
        $this->get(route('profile.public', $baby))->assertDontSee('-26');
    }
}
