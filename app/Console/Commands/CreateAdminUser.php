<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create {email : Administrator email address} {--name=SAEP Administrator : Display name} {--generate-password : Generate a strong initial password}';

    protected $description = 'Create an administrator without changing existing accounts';

    public function handle(): int
    {
        if (! $this->option('generate-password') && ! $this->input->isInteractive()) {
            $this->error('Use --generate-password when running without interaction.');

            return self::FAILURE;
        }

        $password = $this->option('generate-password') ? Str::password(20) : $this->secret('Create a password (at least 12 characters, upper/lowercase, number, symbol)');
        $data = ['email' => Str::lower(trim($this->argument('email'))), 'name' => $this->option('name'), 'password' => $password];
        $validator = Validator::make($data, ['email' => ['required', 'email', 'max:254', 'unique:users,email'], 'name' => ['required', 'string', 'max:150'], 'password' => ['required', 'string', 'max:1024', Password::min(12)->letters()->mixedCase()->numbers()->symbols()]]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User($data);
        $user->is_admin = true;
        $user->save();
        $this->info('Administrator created: '.$user->email);
        if ($this->option('generate-password')) {
            $this->line('Initial password: '.$password);
        }
        $this->line('Sign in at /admin and change the initial password under Password.');

        return self::SUCCESS;
    }
}
