<?php

namespace Tests\Feature;

use App\Models\FragranceNote;
use App\Models\Refill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RefillTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_refill_page_shows_refills_and_notes(): void
    {
        $note = FragranceNote::create(['name' => 'Bergamot']);
        $refill = Refill::factory()->create(['name' => 'Aventus']);
        $refill->fragranceNotes()->attach($note->id, ['position' => 'top']);

        $response = $this->get('/refills');

        $response->assertOk();
        $response->assertSee('Aventus');
        $response->assertSee('Bergamot');
    }

    public function test_public_refill_page_shows_bottle_sizes_and_prices(): void
    {
        $response = $this->get('/refills');

        $response->assertOk();
        $response->assertSee('Daftar Ukuran & Harga');
        $response->assertSee('Rp 1.000 / ml');

        foreach (Refill::BOTTLE_SIZES as $ml => $price) {
            $response->assertSee("{$ml} ml");
            $response->assertSee($price);
        }
    }

    public function test_non_admin_cannot_manage_refills(): void
    {
        $user = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($user)->get('/admin/refills');

        $response->assertForbidden();
    }

    public function test_admin_can_create_and_update_a_refill_with_notes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $note = FragranceNote::create(['name' => 'Vanilla']);

        $response = $this->actingAs($admin)->post('/admin/refills', [
            'name' => 'Baccarat Rouge 540',
            'sort_order' => 1,
            'fragrance_notes' => [$note->id],
            'fragrance_note_positions' => [$note->id => 'heart'],
        ]);

        $response->assertRedirect('/admin/refills');
        $this->assertDatabaseHas('refills', ['name' => 'Baccarat Rouge 540']);
        $refill = Refill::where('name', 'Baccarat Rouge 540')->firstOrFail();
        $this->assertDatabaseHas('fragrance_note_refill', [
            'refill_id' => $refill->id,
            'fragrance_note_id' => $note->id,
            'position' => 'heart',
        ]);

        $updateResponse = $this->actingAs($admin)->put("/admin/refills/{$refill->id}", [
            'name' => 'Baccarat Rouge 540 Extrait',
            'sort_order' => 2,
            'fragrance_notes' => [$note->id],
            'fragrance_note_positions' => [$note->id => 'base'],
        ]);

        $updateResponse->assertRedirect('/admin/refills');
        $this->assertDatabaseHas('refills', ['name' => 'Baccarat Rouge 540 Extrait']);
        $this->assertDatabaseHas('fragrance_note_refill', [
            'refill_id' => $refill->id,
            'fragrance_note_id' => $note->id,
            'position' => 'base',
        ]);
    }
}
