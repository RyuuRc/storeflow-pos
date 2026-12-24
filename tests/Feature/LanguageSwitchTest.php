<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_switch_language_to_indonesian_and_japanese(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Create Free Account');

        $this->post(route('locale.switch', 'id'))
            ->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Buat Akun Gratis');

        $this->post(route('locale.switch', 'ja'))
            ->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('無料アカウント作成');

        $this->post(route('locale.switch', 'fr'))
            ->assertNotFound();
    }

    public function test_authenticated_user_language_preference_persists_in_database(): void
    {
        $user = User::factory()->create(['locale' => 'en']);

        $this->actingAs($user)
            ->post(route('locale.switch', 'id'))
            ->assertRedirect();

        $this->assertSame('id', $user->fresh()->locale);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dasbor')
            ->assertSee('Produk Aktif');

        $this->actingAs($user)
            ->put(route('settings.store.update'), [
                'store_name' => 'Tokyo Shop',
                'currency_symbol' => '¥',
                'locale' => 'ja',
            ])
            ->assertRedirect(route('settings.edit'));

        $this->assertSame('ja', $user->fresh()->locale);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('ダッシュボード')
            ->assertSee('有効な商品');
    }
}
