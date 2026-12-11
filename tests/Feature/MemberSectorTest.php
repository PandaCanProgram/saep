<?php

namespace Tests\Feature;

use App\Models\MemberSector;
use App\Models\User;
use Database\Seeders\MemberSectorSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MemberSectorTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_members_page_starts_with_zero_counts_instead_of_example_figures(): void
    {
        $this->get(route('members'))->assertOk()->assertSee('Airline')->assertSee('Academe')->assertSee('Regulatory')
            ->assertSee('Membership figures will be updated soon.')->assertViewHas('totalActiveMembers', 0);
    }

    public function test_public_totals_and_sector_order_reflect_admin_changes(): void
    {
        MemberSector::query()->delete();
        $airline = MemberSector::factory()->create(['name' => 'Airline', 'active_count' => 500, 'sort_order' => 0]);
        MemberSector::factory()->create(['name' => 'Academe', 'active_count' => 300, 'sort_order' => 1]);
        $regulatory = MemberSector::factory()->create(['name' => 'Regulatory', 'active_count' => 100, 'sort_order' => 2]);

        $this->get(route('members'))->assertOk()->assertViewHas('totalActiveMembers', 900)->assertSeeInOrder(['Airline', 'Academe', 'Regulatory']);
        $this->actingAs(User::factory()->admin()->create())->put(route('admin.member-sectors.update', $airline), ['name' => 'Airline', 'active_count' => 600, 'sort_order' => 0])->assertSessionHasNoErrors()->assertRedirect();
        $this->get(route('members'))->assertOk()->assertViewHas('totalActiveMembers', 1000)->assertSee('1,000');
        $this->delete(route('admin.member-sectors.destroy', $regulatory))->assertRedirect();
        $this->get(route('members'))->assertOk()->assertViewHas('totalActiveMembers', 900)->assertDontSee('Regulatory');
    }

    public function test_admin_can_create_rename_reorder_and_delete_a_work_sector(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.member-sectors.index'))->assertOk()->assertSee('Member statistics');
        $this->get(route('admin.member-sectors.create'))->assertOk()->assertSee('New work sector');
        $this->post(route('admin.member-sectors.store'), ['name' => 'Maintenance', 'active_count' => 125, 'sort_order' => 3, 'id' => 987654])->assertSessionHasNoErrors()->assertRedirect();
        $sector = MemberSector::query()->where('name', 'Maintenance')->sole();
        $this->assertSame(125, $sector->active_count);
        $this->assertNotSame(987654, $sector->id);
        $this->get(route('admin.member-sectors.edit', $sector))->assertOk()->assertSee('Maintenance');

        $this->put(route('admin.member-sectors.update', $sector), ['name' => 'Aircraft Maintenance', 'active_count' => 250, 'sort_order' => 7])->assertSessionHasNoErrors()->assertRedirect(route('admin.member-sectors.edit', $sector));
        $sector->refresh();
        $this->assertSame('Aircraft Maintenance', $sector->name);
        $this->assertSame(250, $sector->active_count);
        $this->assertSame(7, $sector->sort_order);
        $this->get(route('members'))->assertOk()->assertSee('Aircraft Maintenance')->assertViewHas('totalActiveMembers', 250);
        $this->delete(route('admin.member-sectors.destroy', $sector))->assertRedirect(route('admin.member-sectors.index'));
        $this->assertModelMissing($sector);
        $this->get(route('members'))->assertOk()->assertDontSee('Aircraft Maintenance')->assertViewHas('totalActiveMembers', 0);
    }

    /** @return array<string, array{bool}> */
    public static function unauthorizedUsers(): array
    {
        return ['guest' => [false], 'regular account' => [true]];
    }

    #[DataProvider('unauthorizedUsers')]
    public function test_every_statistics_management_action_requires_an_admin(bool $signedIn): void
    {
        $sector = MemberSector::factory()->create(['active_count' => 75]);
        if ($signedIn) {
            $this->actingAs(User::factory()->create());
        }

        foreach ([
            ['GET', route('admin.member-sectors.index')],
            ['GET', route('admin.member-sectors.create')],
            ['GET', route('admin.member-sectors.edit', $sector)],
            ['POST', route('admin.member-sectors.store')],
            ['PUT', route('admin.member-sectors.update', $sector)],
            ['DELETE', route('admin.member-sectors.destroy', $sector)],
        ] as [$method, $url]) {
            $response = $this->call($method, $url, ['name' => 'Unauthorized sector', 'active_count' => 1, 'sort_order' => 0]);
            if ($signedIn) {
                $response->assertForbidden();
            } else {
                $response->assertRedirect(route('login'));
            }
        }

        $this->assertSame(75, $sector->fresh()->active_count);
        $this->assertDatabaseMissing('member_sectors', ['name' => 'Unauthorized sector']);
    }

    /** @return array<string, array{string, mixed}> */
    public static function invalidValues(): array
    {
        return [
            'missing name' => ['name', ''],
            'long name' => ['name', str_repeat('A', 151)],
            'array name' => ['name', ['unexpected']],
            'duplicate name' => ['name', 'Airline'],
            'negative count' => ['active_count', -1],
            'fractional count' => ['active_count', 1.5],
            'missing count' => ['active_count', null],
            'array count' => ['active_count', ['unexpected']],
            'excessive count' => ['active_count', 1000000001],
            'negative order' => ['sort_order', -1],
            'fractional order' => ['sort_order', 1.5],
            'excessive order' => ['sort_order', 1000],
        ];
    }

    #[DataProvider('invalidValues')]
    public function test_invalid_sector_details_cannot_be_saved(string $field, mixed $value): void
    {
        $data = ['name' => 'New work sector', 'active_count' => 5, 'sort_order' => 0];
        $data[$field] = $value;

        $this->actingAs(User::factory()->admin()->create())->post(route('admin.member-sectors.store'), $data)->assertSessionHasErrors($field);

        $this->assertDatabaseCount('member_sectors', 3);
        $this->assertSame(0, MemberSector::query()->sum('active_count'));
    }

    public function test_renaming_to_an_existing_sector_is_rejected_without_changing_counts(): void
    {
        $sector = MemberSector::factory()->create(['name' => 'New sector', 'active_count' => 30]);

        $this->actingAs(User::factory()->admin()->create())->put(route('admin.member-sectors.update', $sector), ['name' => 'Airline', 'active_count' => 100, 'sort_order' => 0])->assertSessionHasErrors(['name' => 'This work sector already exists.']);

        $this->assertSame('New sector', $sector->fresh()->name);
        $this->assertSame(30, $sector->fresh()->active_count);
    }

    public function test_sector_names_are_escaped_in_public_and_admin_views(): void
    {
        $unsafe = '<script>alert("unsafe")</script>';
        MemberSector::factory()->create(['name' => $unsafe]);

        $this->get(route('members'))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.member-sectors.index'))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
    }

    public function test_public_page_handles_all_sectors_being_deleted(): void
    {
        MemberSector::query()->delete();

        $this->get(route('members'))->assertOk()->assertViewHas('totalActiveMembers', 0)->assertSee('Work sector statistics will appear here once they are available.');
    }

    public function test_reseeding_preserves_existing_editor_counts(): void
    {
        $sector = MemberSector::query()->where('name', 'Airline')->sole();
        $sector->update(['active_count' => 450]);

        $this->seed(MemberSectorSeeder::class);

        $this->assertSame(450, $sector->fresh()->active_count);
        $this->assertDatabaseCount('member_sectors', 3);
    }

    public function test_admin_edit_of_a_missing_sector_returns_not_found(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.member-sectors.edit', 999999))->assertNotFound();
    }
}
