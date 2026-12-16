<?php

namespace Tests\Feature;

use App\Models\SubOrganization;
use App\Models\SubOrganizationOfficer;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SubOrganizationOfficerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_add_an_officer_without_a_photo_to_the_selected_organization(): void
    {
        $organization = SubOrganization::factory()->create();
        $other = SubOrganization::factory()->create();
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.sub-organizations.index'))->assertOk()->assertSee(route('admin.sub-organizations.officers.index', $organization));
        $this->get(route('admin.sub-organizations.edit', $organization))->assertOk()->assertSee('Manage officers');
        $this->get(route('admin.sub-organizations.officers.index', $organization))->assertOk()->assertSee("Add this organization's first officer.", false);
        $this->get(route('admin.sub-organizations.officers.create', $organization))->assertOk()->assertSee('officer-placeholder');

        $this->post(route('admin.sub-organizations.officers.store', $organization), $this->officerData() + ['sub_organization_id' => $other->id, 'id' => 987654])->assertSessionHasNoErrors()->assertRedirect();

        $officer = $organization->officers()->sole();
        $this->assertSame($organization->id, $officer->sub_organization_id);
        $this->assertNotSame(987654, $officer->id);
        $this->assertNull($officer->image);
        $this->assertNull($officer->term_start);
        $this->get(route('admin.sub-organizations.officers.edit', [$organization, $officer]))->assertOk()->assertSee('Officer Example')->assertSee('officer-placeholder');
        $this->get(route('about'))->assertOk()->assertSee('Officer Example')->assertSee('Chapter President')->assertSee('No profile photo for Officer Example');
        $this->assertSame(0, $other->officers()->count());
    }

    public function test_officers_can_be_edited_hidden_reordered_and_deleted(): void
    {
        $organization = SubOrganization::factory()->create();
        $officer = SubOrganizationOfficer::factory()->for($organization)->create(['name' => 'Former Name']);
        $this->actingAs(User::factory()->admin()->create());
        $data = $this->officerData(['name' => 'Updated Name', 'role' => 'Secretary', 'term_start' => 2026, 'term_end' => 2027, 'sort_order' => 7]);

        $this->put(route('admin.sub-organizations.officers.update', [$organization, $officer]), $data)->assertSessionHasNoErrors()->assertRedirect();

        $officer->refresh();
        $this->assertSame('Updated Name', $officer->name);
        $this->assertSame('Secretary', $officer->role);
        $this->assertSame(7, $officer->sort_order);
        $this->assertSame(2027, $officer->term_end);
        $this->get(route('about'))->assertOk()->assertSee('Updated Name')->assertDontSee('Former Name')->assertSee('2026–2027');

        $this->put(route('admin.sub-organizations.officers.update', [$organization, $officer]), array_replace($data, ['is_visible' => false, 'term_start' => '', 'term_end' => '']))->assertSessionHasNoErrors();
        $this->assertNull($officer->fresh()->term_start);
        $this->get(route('about'))->assertOk()->assertDontSee('Updated Name');
        $this->get(route('admin.sub-organizations.officers.index', $organization))->assertOk()->assertSee('Updated Name')->assertSee('Hidden');
        $this->delete(route('admin.sub-organizations.officers.destroy', [$organization, $officer]))->assertRedirect(route('admin.sub-organizations.officers.index', $organization));
        $this->assertModelMissing($officer);
    }

    public function test_public_rosters_are_grouped_ordered_and_respect_parent_and_officer_visibility(): void
    {
        $first = SubOrganization::factory()->create(['name' => 'Example Overseas A', 'sort_order' => 100]);
        $second = SubOrganization::factory()->create(['name' => 'Example School B', 'type' => 'School organization', 'sort_order' => 200]);
        $hidden = SubOrganization::factory()->create(['name' => 'Private Organization', 'is_visible' => false]);
        SubOrganizationOfficer::factory()->for($first)->create(['name' => 'A Last', 'sort_order' => 10]);
        SubOrganizationOfficer::factory()->for($first)->create(['name' => 'A First', 'sort_order' => 0]);
        SubOrganizationOfficer::factory()->for($first)->create(['name' => 'Hidden Officer', 'is_visible' => false]);
        SubOrganizationOfficer::factory()->for($second)->create(['name' => 'B First']);
        SubOrganizationOfficer::factory()->for($hidden)->create(['name' => 'Private Officer']);

        $this->get(route('about'))->assertOk()->assertSeeInOrder(['Example Overseas A', 'A First', 'A Last', 'Example School B', 'B First'])
            ->assertDontSee('Hidden Officer')->assertDontSee('Private Officer');
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.sub-organizations.officers.index', $first))->assertOk()->assertSee('A First')->assertSee('Hidden Officer')->assertDontSee('B First');
    }

    public function test_photos_can_be_uploaded_replaced_kept_and_removed_to_restore_the_silhouette(): void
    {
        Storage::fake('public');
        $organization = SubOrganization::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('admin.sub-organizations.officers.store', $organization), $this->officerData(['image' => UploadedFile::fake()->image('portrait.jpg', 200, 200)]))->assertSessionHasNoErrors();
        $officer = $organization->officers()->sole();
        $firstImage = $officer->image;
        Storage::disk('public')->assertExists(substr($firstImage, 6));
        $this->get('/'.$firstImage)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get(route('about'))->assertOk()->assertSee($firstImage)->assertDontSee('No profile photo for Officer Example');

        $this->put(route('admin.sub-organizations.officers.update', [$organization, $officer]), $this->officerData())->assertSessionHasNoErrors();
        $this->assertSame($firstImage, $officer->fresh()->image);
        $this->put(route('admin.sub-organizations.officers.update', [$organization, $officer]), $this->officerData(['image' => UploadedFile::fake()->image('replacement.png', 300, 300)]))->assertSessionHasNoErrors();
        $secondImage = $officer->fresh()->image;
        Storage::disk('public')->assertMissing(substr($firstImage, 6));
        Storage::disk('public')->assertExists(substr($secondImage, 6));

        $this->put(route('admin.sub-organizations.officers.update', [$organization, $officer]), $this->officerData(['remove_image' => true]))->assertSessionHasNoErrors();
        $this->assertNull($officer->fresh()->image);
        Storage::disk('public')->assertMissing(substr($secondImage, 6));
        $this->get(route('about'))->assertOk()->assertSee('No profile photo for Officer Example');
    }

    public function test_deleting_an_officer_or_organization_cleans_up_only_its_own_portraits(): void
    {
        Storage::fake('public');
        $organization = SubOrganization::factory()->create();
        $other = SubOrganization::factory()->create();
        $this->actingAs(User::factory()->admin()->create());
        foreach ([$organization, $organization, $other] as $parent) {
            $this->post(route('admin.sub-organizations.officers.store', $parent), $this->officerData(['image' => UploadedFile::fake()->image('photo.jpg')]))->assertSessionHasNoErrors();
        }
        [$first, $second] = $organization->officers()->get()->all();
        $unrelated = $other->officers()->sole();

        $this->delete(route('admin.sub-organizations.officers.destroy', [$organization, $first]))->assertRedirect();
        $this->assertModelMissing($first);
        Storage::disk('public')->assertMissing(substr($first->image, 6));
        $this->delete(route('admin.sub-organizations.destroy', $organization))->assertRedirect();

        $this->assertModelMissing($second);
        Storage::disk('public')->assertMissing(substr($second->image, 6));
        $this->assertModelExists($unrelated);
        Storage::disk('public')->assertExists(substr($unrelated->image, 6));
    }

    public function test_nested_routes_cannot_read_change_or_delete_another_organizations_officer(): void
    {
        $organization = SubOrganization::factory()->create();
        $other = SubOrganization::factory()->create();
        $officer = SubOrganizationOfficer::factory()->for($other)->create(['name' => 'Protected Officer']);
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.sub-organizations.officers.edit', [$organization, $officer]))->assertNotFound();
        $this->put(route('admin.sub-organizations.officers.update', [$organization, $officer]), $this->officerData())->assertNotFound();
        $this->delete(route('admin.sub-organizations.officers.destroy', [$organization, $officer]))->assertNotFound();

        $this->assertModelExists($officer);
        $this->assertSame('Protected Officer', $officer->fresh()->name);
    }

    /** @return array<string, array{bool}> */
    public static function unauthorizedUsers(): array
    {
        return ['guest' => [false], 'regular account' => [true]];
    }

    #[DataProvider('unauthorizedUsers')]
    public function test_all_roster_management_actions_require_an_admin(bool $signedIn): void
    {
        $organization = SubOrganization::factory()->create();
        $officer = SubOrganizationOfficer::factory()->for($organization)->create(['name' => 'Protected Officer']);
        if ($signedIn) {
            $this->actingAs(User::factory()->create());
        }
        foreach ([
            ['GET', route('admin.sub-organizations.officers.index', $organization)],
            ['GET', route('admin.sub-organizations.officers.create', $organization)],
            ['GET', route('admin.sub-organizations.officers.edit', [$organization, $officer])],
            ['POST', route('admin.sub-organizations.officers.store', $organization)],
            ['PUT', route('admin.sub-organizations.officers.update', [$organization, $officer])],
            ['DELETE', route('admin.sub-organizations.officers.destroy', [$organization, $officer])],
        ] as [$method, $url]) {
            $response = $this->call($method, $url, $this->officerData());
            if ($signedIn) {
                $response->assertForbidden();
            } else {
                $response->assertRedirect(route('login'));
            }
        }
        $this->assertSame('Protected Officer', $officer->fresh()->name);
        $this->assertDatabaseCount('sub_organization_officers', 1);
    }

    /** @return array<string, array{string, mixed}> */
    public static function invalidDetails(): array
    {
        return [
            'missing name' => ['name', ''],
            'array name' => ['name', ['bad']],
            'long name' => ['name', str_repeat('A', 201)],
            'missing position' => ['role', ''],
            'long position' => ['role', str_repeat('A', 151)],
            'missing term end' => ['term_start', 2026],
            'missing term start' => ['term_end', 2027],
            'invalid start' => ['term_start', 1949],
            'invalid end' => ['term_end', 2101],
            'negative order' => ['sort_order', -1],
            'fractional order' => ['sort_order', 1.2],
            'excessive order' => ['sort_order', 1000],
            'invalid visibility' => ['is_visible', 'bad'],
            'image path instead of upload' => ['image', 'media/officers/other.jpg'],
        ];
    }

    #[DataProvider('invalidDetails')]
    public function test_invalid_officer_details_cannot_be_saved(string $field, mixed $value): void
    {
        $organization = SubOrganization::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('admin.sub-organizations.officers.store', $organization), $this->officerData([$field => $value]))->assertSessionHasErrors();

        $this->assertDatabaseCount('sub_organization_officers', 0);
    }

    public function test_backwards_terms_and_unsafe_or_oversized_photos_are_rejected(): void
    {
        Storage::fake('public');
        $organization = SubOrganization::factory()->create();
        $this->actingAs(User::factory()->admin()->create());
        $this->post(route('admin.sub-organizations.officers.store', $organization), $this->officerData(['term_start' => 2027, 'term_end' => 2026]))->assertSessionHasErrors('term_end');
        foreach ([
            UploadedFile::fake()->createWithContent('portrait.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
            UploadedFile::fake()->image('portrait.jpg')->size(4097),
            UploadedFile::fake()->image('portrait.jpg', 6001, 10),
            UploadedFile::fake()->image('portrait.php'),
        ] as $image) {
            $this->post(route('admin.sub-organizations.officers.store', $organization), $this->officerData(['image' => $image]))->assertSessionHasErrors('image');
        }
        $this->assertDatabaseCount('sub_organization_officers', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_officer_text_is_escaped_in_public_and_admin_rosters(): void
    {
        $organization = SubOrganization::factory()->create();
        $unsafe = '<script>alert("xss")</script>';
        $officer = SubOrganizationOfficer::factory()->for($organization)->create(['name' => $unsafe, 'role' => $unsafe]);

        $this->get(route('about'))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.sub-organizations.officers.index', $organization))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
        $this->get(route('admin.sub-organizations.officers.edit', [$organization, $officer]))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
    }

    /** @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function officerData(array $overrides = []): array
    {
        return array_replace(['name' => 'Officer Example', 'role' => 'Chapter President', 'sort_order' => 0, 'is_visible' => true], $overrides);
    }
}
