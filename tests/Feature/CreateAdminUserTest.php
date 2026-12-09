<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CreateAdminUserTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_command_creates_an_administrator_with_a_generated_hashed_password(): void
    {
        $this->artisan('admin:create', ['email' => 'editor@example.com', '--name' => 'Society Editor', '--generate-password' => true])->expectsOutputToContain('Administrator created: editor@example.com')->assertSuccessful();
        $admin = User::query()->where('email', 'editor@example.com')->sole();
        $this->assertTrue($admin->is_admin);
        $this->assertSame('Society Editor', $admin->name);
        $this->assertNotEmpty(password_get_info($admin->password)['algo']);
    }

    public function test_command_rejects_invalid_email_and_does_not_overwrite_an_existing_account(): void
    {
        $user = User::factory()->create(['email' => 'existing@example.com']);
        $password = $user->password;
        $this->artisan('admin:create', ['email' => 'existing@example.com', '--generate-password' => true])->assertFailed();
        $this->assertFalse($user->fresh()->is_admin);
        $this->assertSame($password, $user->fresh()->password);
        $this->artisan('admin:create', ['email' => 'not-an-email', '--generate-password' => true])->assertFailed();
        $this->assertDatabaseCount('users', 1);
    }
}
