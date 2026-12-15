<?php

namespace Tests\Feature;

use App\Models\SubOrganization;
use App\Models\User;
use Database\Seeders\SubOrganizationSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SubOrganizationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_existing_network_profiles_and_contacts_are_imported(): void
    {
        $this->get(route('about'))->assertOk()->assertSee('SAEP-EMEA')->assertSee('SAEP-SCF - Student Chapters Federation')
            ->assertSee('mailto:saephauscay2627@gmail.com')->assertSee('mailto:saepmmclstudentchapter@gmail.com')
            ->assertSee('tel:+639457785796')->assertSee('Founding Governor (2025 publication)');

        $this->assertDatabaseCount('sub_organizations', 4);
        $this->assertDatabaseHas('sub_organizations', ['name' => 'SAEP-EMEA', 'email' => 'shyredeusebio@gmail.com', 'is_visible' => true]);
        $this->assertSame(2, SubOrganization::query()->where('type', 'School organization')->count());
    }

    public function test_admin_can_add_edit_clear_optional_details_and_delete_a_profile(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.sub-organizations.index'))->assertOk()->assertSee('Sub-organizations');
        $this->get(route('admin.sub-organizations.create'))->assertOk()->assertSee('New');
        $data = $this->profileData() + [
            'preview_description' => 'Short community introduction.', 'email' => 'chapter@example.org',
            'phone' => '(+63) 945 778 5796', 'phone_number' => '+639457785796', 'location' => 'Manila',
            'address' => 'Example campus', 'contact_label' => 'Secretariat', 'contact_person' => 'Chapter Secretary',
            'leadership_label' => 'Governor', 'leadership_name' => 'Chapter Governor',
            'website' => 'https://example.org/chapter', 'social_links' => ['Facebook' => 'https://www.facebook.com/example', 'Instagram' => ''],
            'id' => 987654,
        ];

        $this->post(route('admin.sub-organizations.store'), $data)->assertSessionHasNoErrors()->assertRedirect();

        $organization = SubOrganization::query()->where('name', 'Example Chapter')->sole();
        $this->assertNotSame(987654, $organization->id);
        $this->assertSame(['Facebook' => 'https://www.facebook.com/example'], $organization->social_links);
        $this->get(route('admin.sub-organizations.edit', $organization))->assertOk()->assertSee('Chapter Governor')->assertSee('https://www.facebook.com/example');
        $this->get(route('home'))->assertOk()->assertSee('Short community introduction.');
        $this->get(route('about'))->assertOk()->assertSee('Full chapter description.')->assertSee('Secretariat')->assertSee('Chapter Secretary')
            ->assertSee('mailto:chapter@example.org')->assertSee('tel:+639457785796')->assertSee('Example campus')->assertSee('Governor')
            ->assertSee('https://example.org/chapter')->assertSee('https://www.facebook.com/example');

        $data = array_replace($data, ['name' => 'Renamed Chapter', 'description' => 'Updated chapter profile.', 'preview_description' => '', 'email' => '', 'phone' => '', 'phone_number' => '', 'website' => '', 'social_links' => [], 'sort_order' => 8]);
        $this->put(route('admin.sub-organizations.update', $organization), $data)->assertSessionHasNoErrors()->assertRedirect(route('admin.sub-organizations.edit', $organization));

        $organization->refresh();
        $this->assertSame('Renamed Chapter', $organization->name);
        $this->assertSame(8, $organization->sort_order);
        $this->assertNull($organization->email);
        $this->assertNull($organization->website);
        $this->assertSame([], $organization->social_links);
        $this->get(route('home'))->assertOk()->assertSee('Updated chapter profile.')->assertDontSee('Short community introduction.');
        $this->get(route('about'))->assertOk()->assertSee('Renamed Chapter')->assertDontSee('chapter@example.org')->assertDontSee('https://example.org/chapter');

        $this->delete(route('admin.sub-organizations.destroy', $organization))->assertRedirect(route('admin.sub-organizations.index'));
        $this->assertModelMissing($organization);
        $this->get(route('home'))->assertOk()->assertDontSee('Renamed Chapter');
        $this->get(route('about'))->assertOk()->assertDontSee('Renamed Chapter');
    }

    public function test_visibility_and_display_order_apply_on_both_public_pages(): void
    {
        SubOrganization::query()->delete();
        $later = SubOrganization::factory()->create(['name' => 'Later Overseas', 'sort_order' => 10]);
        SubOrganization::factory()->create(['name' => 'First Overseas', 'sort_order' => 0]);
        $hidden = SubOrganization::factory()->create(['name' => 'Hidden Chapter', 'is_visible' => false]);
        SubOrganization::factory()->create(['name' => 'Example School', 'type' => 'School organization', 'sort_order' => 20]);

        foreach (['home', 'about'] as $page) {
            $this->get(route($page))->assertOk()->assertSeeInOrder(['First Overseas', 'Later Overseas', 'Example School'])->assertDontSee('Hidden Chapter');
        }
        $this->get(route('about'))->assertOk()->assertSee('School-Based Organizations');
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.sub-organizations.index'))->assertOk()->assertSee('Hidden Chapter');
        $this->put(route('admin.sub-organizations.update', $hidden), array_replace($this->profileData(), ['name' => 'Hidden Chapter', 'is_visible' => true, 'sort_order' => 30]))->assertSessionHasNoErrors();
        $this->put(route('admin.sub-organizations.update', $later), array_replace($this->profileData(), ['name' => 'Later Overseas', 'is_visible' => false]))->assertSessionHasNoErrors();
        foreach (['home', 'about'] as $page) {
            $this->get(route($page))->assertOk()->assertSee('Hidden Chapter')->assertDontSee('Later Overseas');
        }
    }

    public function test_empty_directory_does_not_restore_deleted_static_profiles(): void
    {
        SubOrganization::query()->delete();

        $this->get(route('home'))->assertOk()->assertViewHas('networkPreview', fn ($preview): bool => $preview->isEmpty())->assertDontSee('<h3>SAEP-EMEA</h3>', false)->assertDontSee('SAEP-MMCL');
        $this->get(route('about'))->assertOk()->assertSee('Organization profiles will appear here.')->assertDontSee('SAEP-EMEA')->assertDontSee('School-Based Organizations');
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.sub-organizations.index'))->assertOk()->assertSee('Add your first organization.');
    }

    /** @return array<string, array{bool}> */
    public static function unauthorizedUsers(): array
    {
        return ['guest' => [false], 'regular account' => [true]];
    }

    #[DataProvider('unauthorizedUsers')]
    public function test_every_management_action_requires_an_admin(bool $signedIn): void
    {
        $organization = SubOrganization::factory()->create(['name' => 'Protected Chapter']);
        if ($signedIn) {
            $this->actingAs(User::factory()->create());
        }
        foreach ([
            ['GET', route('admin.sub-organizations.index')],
            ['GET', route('admin.sub-organizations.create')],
            ['GET', route('admin.sub-organizations.edit', $organization)],
            ['POST', route('admin.sub-organizations.store')],
            ['PUT', route('admin.sub-organizations.update', $organization)],
            ['DELETE', route('admin.sub-organizations.destroy', $organization)],
        ] as [$method, $url]) {
            $response = $this->call($method, $url, $this->profileData());
            if ($signedIn) {
                $response->assertForbidden();
            } else {
                $response->assertRedirect(route('login'));
            }
        }

        $this->assertSame('Protected Chapter', $organization->fresh()->name);
        $this->assertDatabaseMissing('sub_organizations', ['name' => 'Example Chapter']);
    }

    /** @return array<string, array{string, mixed}> */
    public static function invalidDetails(): array
    {
        return [
            'missing name' => ['name', ''],
            'array name' => ['name', ['unexpected']],
            'long name' => ['name', str_repeat('A', 256)],
            'unknown type' => ['type', 'Invalid'],
            'array type' => ['type', ['School organization']],
            'missing description' => ['description', ''],
            'array description' => ['description', ['unexpected']],
            'long description' => ['description', str_repeat('A', 5001)],
            'long preview' => ['preview_description', str_repeat('A', 501)],
            'invalid email' => ['email', 'bad-email'],
            'invalid phone' => ['phone', 'javascript:alert(1)'],
            'invalid dialing number' => ['phone_number', '+63 945'],
            'unsafe website' => ['website', 'javascript:alert(1)'],
            'ftp website' => ['website', 'ftp://example.org/file'],
            'long website' => ['website', 'https://example.org/'.str_repeat('a', 2048)],
            'unsafe social link' => ['social_links', ['Facebook' => 'javascript:alert(1)']],
            'nested social link' => ['social_links', ['Instagram' => ['unexpected']]],
            'unknown social platform' => ['social_links', ['Other' => 'https://example.org']],
            'non-array social links' => ['social_links', 'https://example.org'],
            'negative order' => ['sort_order', -1],
            'fractional order' => ['sort_order', 1.5],
            'excessive order' => ['sort_order', 1000],
            'invalid visibility' => ['is_visible', 'anything'],
        ];
    }

    #[DataProvider('invalidDetails')]
    public function test_invalid_details_are_rejected_without_changing_the_directory(string $field, mixed $value): void
    {
        $organization = SubOrganization::factory()->create(['name' => 'Original Chapter']);
        $data = array_replace($this->profileData(), [$field => $value]);
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('admin.sub-organizations.store'), $data)->assertSessionHasErrors($field === 'social_links' && is_array($value) && ! isset($value['Other']) ? 'social_links.'.array_key_first($value) : $field);
        $this->put(route('admin.sub-organizations.update', $organization), $data)->assertSessionHasErrors();

        $this->assertDatabaseCount('sub_organizations', 5);
        $this->assertSame('Original Chapter', $organization->fresh()->name);
    }

    public function test_duplicate_names_are_rejected_but_the_same_profile_can_keep_its_name(): void
    {
        $organization = SubOrganization::factory()->create(['name' => 'Duplicate Chapter']);
        $data = array_replace($this->profileData(), ['name' => 'Duplicate Chapter']);
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('admin.sub-organizations.store'), $data)->assertSessionHasErrors('name');
        $this->put(route('admin.sub-organizations.update', $organization), $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('sub_organizations', 5);
    }

    public function test_unavailable_profile_management_returns_not_found(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.sub-organizations.edit', 999999))->assertNotFound();
        $this->put(route('admin.sub-organizations.update', 999999), $this->profileData())->assertNotFound();
        $this->delete(route('admin.sub-organizations.destroy', 999999))->assertNotFound();
    }

    public function test_public_and_admin_pages_escape_profile_text(): void
    {
        $unsafe = '<script>alert("xss")</script>';
        $organization = SubOrganization::factory()->create([
            'name' => $unsafe, 'description' => $unsafe, 'preview_description' => $unsafe,
            'leadership_label' => $unsafe, 'leadership_name' => $unsafe, 'contact_label' => $unsafe,
            'contact_person' => $unsafe, 'location' => $unsafe, 'address' => $unsafe,
        ]);

        foreach (['home', 'about'] as $page) {
            $this->get(route($page))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
        }
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.sub-organizations.index'))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
        $this->get(route('admin.sub-organizations.edit', $organization))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
    }

    public function test_seeding_again_preserves_admin_edits_and_hidden_profiles(): void
    {
        $organization = SubOrganization::query()->where('name', 'SAEP-EMEA')->sole();
        $organization->update(['email' => 'updated@example.org', 'is_visible' => false]);

        $this->seed(SubOrganizationSeeder::class);

        $this->assertDatabaseCount('sub_organizations', 4);
        $this->assertSame('updated@example.org', $organization->fresh()->email);
        $this->assertFalse($organization->fresh()->is_visible);
    }

    /** @return array<string, mixed> */
    private function profileData(): array
    {
        return ['name' => 'Example Chapter', 'type' => 'School organization', 'description' => 'Full chapter description.', 'sort_order' => 5, 'is_visible' => true];
    }
}
