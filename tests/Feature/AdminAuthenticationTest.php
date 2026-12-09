<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Officer;
use App\Models\SocietyEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_are_sent_to_sign_in_for_every_admin_section(): void
    {
        foreach (['admin.dashboard', 'admin.articles.index', 'admin.articles.create', 'admin.events.index', 'admin.events.create', 'admin.officers.index', 'admin.officers.create', 'admin.password.edit'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    public function test_regular_accounts_cannot_access_any_content_actions(): void
    {
        $article = Article::factory()->create();
        $event = SocietyEvent::factory()->create();
        $officer = Officer::factory()->create();
        $this->actingAs(User::factory()->create());

        foreach (['admin.dashboard', 'admin.articles.index', 'admin.events.index', 'admin.officers.index', 'admin.password.edit'] as $route) {
            $this->get(route($route))->assertForbidden();
        }
        foreach (['articles' => $article, 'events' => $event, 'officers' => $officer] as $resource => $model) {
            $this->get(route('admin.'.$resource.'.create'))->assertForbidden();
            $this->get(route('admin.'.$resource.'.edit', $model))->assertForbidden();
            $this->post(route('admin.'.$resource.'.store'), [])->assertForbidden();
            $this->put(route('admin.'.$resource.'.update', $model), [])->assertForbidden();
            $this->delete(route('admin.'.$resource.'.destroy', $model))->assertForbidden();
            $this->assertModelExists($model);
        }
        $this->get(route('admin.articles.preview', $article))->assertForbidden();
        $this->get(route('admin.events.preview', $event))->assertForbidden();
        $this->put(route('admin.password.update'), [])->assertForbidden();
    }

    public function test_admin_can_sign_in_and_sign_out(): void
    {
        $admin = User::factory()->admin()->create();
        $this->get(route('login'))->assertOk()->assertSee('Sign in to SAEP.');
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Recently edited');
        $this->post(route('admin.logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_bad_credentials_and_non_admin_credentials_cannot_sign_in(): void
    {
        $user = User::factory()->create();
        $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $admin = User::factory()->admin()->create();
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'incorrect'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_failed_sign_ins_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.login.store'), ['email' => 'missing@example.com', 'password' => 'incorrect'])->assertSessionHasErrors('email');
        }
        $this->post(route('admin.login.store'), ['email' => 'missing@example.com', 'password' => 'incorrect'])->assertTooManyRequests();
    }

    public function test_sign_in_does_not_redirect_to_an_external_intended_url(): void
    {
        $admin = User::factory()->admin()->create();
        $this->withSession(['url.intended' => 'https://example.com/admin'])->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_change_password_but_must_provide_current_password(): void
    {
        $admin = User::factory()->admin()->create();
        $newPassword = 'A-new-Saep-Password8!';
        $this->actingAs($admin)->get(route('admin.password.edit'))->assertOk();
        $this->put(route('admin.password.update'), ['current_password' => 'wrong', 'password' => $newPassword, 'password_confirmation' => $newPassword])->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('password', $admin->fresh()->password));
        $this->put(route('admin.password.update'), ['current_password' => 'password', 'password' => $newPassword, 'password_confirmation' => $newPassword])->assertRedirect(route('admin.password.edit'));
        $this->assertTrue(Hash::check($newPassword, $admin->fresh()->password));
        $this->post(route('admin.logout'));
        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => $newPassword])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_weak_or_mismatched_passwords_are_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->put(route('admin.password.update'), ['current_password' => 'password', 'password' => 'short', 'password_confirmation' => 'short'])->assertSessionHasErrors('password');
        $this->put(route('admin.password.update'), ['current_password' => 'password', 'password' => 'Strong-Password12!', 'password_confirmation' => 'Different-Password12!'])->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('password', $admin->fresh()->password));
    }
}
