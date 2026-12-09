<?php

namespace Tests\Feature;

use App\Models\Officer;
use App\Models\User;
use Database\Seeders\OfficerSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminOfficerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_edit_and_delete_an_officer_with_a_photo(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.officers.create'))->assertOk();
        $this->post(route('admin.officers.store'), $this->officerData(['image' => UploadedFile::fake()->image('portrait.jpg')]))->assertSessionHasNoErrors();
        $officer = Officer::query()->sole();
        $firstImage = $officer->image;
        $this->get(route('officers'))->assertOk()->assertSee('Engr. Maria Santos')->assertSee($firstImage);
        $this->get(route('home'))->assertOk()->assertSee('Engr. Maria Santos');
        $this->get(route('admin.officers.edit', $officer))->assertOk()->assertSee('Engr. Maria Santos');
        $this->put(route('admin.officers.update', $officer), $this->officerData(['name' => 'Engr. Maria S. Santos', 'image' => UploadedFile::fake()->image('replacement.png')]))->assertSessionHasNoErrors();
        $officer->refresh();
        Storage::disk('public')->assertMissing(substr($firstImage, 6));
        Storage::disk('public')->assertExists(substr($officer->image, 6));
        $this->get(route('officers'))->assertSee('Engr. Maria S. Santos')->assertSee($officer->image);
        $this->get(route('admin.officers.index', ['q' => 'Maria']))->assertOk()->assertSee('Engr. Maria S. Santos');
        $this->delete(route('admin.officers.destroy', $officer))->assertRedirect(route('admin.officers.index'));
        $this->assertModelMissing($officer);
        Storage::disk('public')->assertMissing(substr($officer->image, 6));
        $this->get(route('officers'))->assertOk()->assertDontSee('Engr. Maria S. Santos');
    }

    public function test_latest_visible_term_is_default_and_previous_terms_remain_accessible(): void
    {
        Officer::factory()->create(['name' => 'Previous board president', 'term_start' => 2024, 'term_end' => 2025]);
        Officer::factory()->create(['name' => 'Current board president', 'term_start' => 2026, 'term_end' => 2027]);
        Officer::factory()->create(['name' => 'Hidden future board', 'term_start' => 2028, 'term_end' => 2029, 'is_visible' => false]);
        $this->get(route('officers'))->assertOk()->assertSee('Current board president')->assertDontSee('Previous board president')->assertDontSee('Hidden future board')->assertDontSee('View original board roster');
        $this->get(route('home'))->assertOk()->assertSee('Current board president')->assertDontSee('Previous board president')->assertDontSee('Hidden future board');
        $this->get(route('officers', ['term' => '2024-2025']))->assertOk()->assertSee('Previous board president')->assertDontSee('Current board president');
        $this->get(route('officers', ['term' => '2000-2001']))->assertNotFound();
    }

    public function test_hidden_officers_do_not_appear_and_sort_order_controls_roster_order(): void
    {
        Officer::factory()->create(['name' => 'Third officer', 'sort_order' => 3]);
        Officer::factory()->create(['name' => 'First officer', 'sort_order' => 0]);
        Officer::factory()->create(['name' => 'Private officer', 'is_visible' => false]);
        $this->get(route('officers'))->assertOk()->assertSeeInOrder(['First officer', 'Third officer'])->assertDontSee('Private officer');
    }

    public function test_admin_can_hide_an_officer_and_remove_the_original_poster_photo(): void
    {
        $this->seed(OfficerSeeder::class);
        $officer = Officer::query()->first();
        $this->assertNotNull($officer->portrait_left);
        $this->actingAs(User::factory()->admin()->create())->put(route('admin.officers.update', $officer), $this->officerData(['remove_image' => true, 'is_visible' => false]))->assertSessionHasNoErrors();
        $officer->refresh();
        $this->assertNull($officer->image);
        $this->assertNull($officer->portrait_left);
        $this->assertNull($officer->portrait_top);
        $this->assertFalse($officer->is_visible);
        $this->get(route('officers'))->assertDontSee($officer->name);
    }

    public function test_invalid_term_and_unsafe_upload_preserve_the_existing_profile(): void
    {
        Storage::fake('public');
        $officer = Officer::factory()->create(['name' => 'Original officer']);
        $this->actingAs(User::factory()->admin()->create())->put(route('admin.officers.update', $officer), $this->officerData(['term_end' => 2020, 'sort_order' => -1, 'image' => UploadedFile::fake()->create('photo.php', 10, 'application/x-php')]))->assertSessionHasErrors(['term_end', 'sort_order', 'image']);
        $this->assertSame('Original officer', $officer->fresh()->name);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_seeded_roster_does_not_overwrite_client_edits(): void
    {
        $this->seed(OfficerSeeder::class);
        $this->assertDatabaseCount('officers', 8);
        $officer = Officer::query()->first();
        $officer->update(['name' => 'Updated by society editor']);
        $this->seed(OfficerSeeder::class);
        $this->assertDatabaseCount('officers', 8);
        $this->assertSame('Updated by society editor', $officer->fresh()->name);
    }

    /** @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function officerData(array $overrides = []): array
    {
        return [...['name' => 'Engr. Maria Santos', 'role' => 'President', 'term_start' => 2026, 'term_end' => 2027, 'sort_order' => 0, 'is_visible' => true], ...$overrides];
    }
}
