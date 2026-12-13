<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class MakeUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:user
                            {--name= : The user\'s name}
                            {--email= : The user\'s email address}
                            {--password= : The user\'s password (prefer the prompt; CLI args end up in shell history)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new user';

    public function handle(): int
    {
        $name = $this->option('name') ?: text(
            label: 'Name',
            required: true,
            validate: fn (string $value) => $this->validateField('name', $value),
        );

        $email = $this->option('email') ?: text(
            label: 'Email address',
            required: true,
            validate: fn (string $value) => $this->validateField('email', $value),
        );

        $password = $this->option('password') ?: password(
            label: 'Password',
            required: true,
            validate: fn (string $value) => $this->validateField('password', $value),
        );

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            $this->rules(),
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        // The default User model hashes the password automatically
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);

        $this->components->info("User [{$user->email}] created successfully (ID: {$user->getKey()}).");

        return self::SUCCESS;
    }

    /**
     * Validation rules for the new user.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', Password::defaults()],
        ];
    }

    protected function validateField(string $field, string $value): ?string
    {
        $validator = Validator::make([$field => $value], [$field => $this->rules()[$field]]);

        return $validator->fails() ? $validator->errors()->first($field) : null;
    }
}
