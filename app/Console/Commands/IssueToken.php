<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class IssueToken extends Command
{
    protected $signature = 'dev:token
        {id? : User ID (defaults to the first user)}
        {--name=postman : Token name}
        {--ability=* : Abilities (defaults to all)}
        {--days= : Expire after N days (omit for no expiry)}';

    protected $description = 'Issue a long-lived Sanctum token for local development';

    public function handle(): int
    {
        if (!app()->isLocal()) {
            $this->error('This command only runs in the local environment.');
            return self::FAILURE;
        }

        $user = $this->argument('id')
            ? User::find($this->argument('id'))
            : User::query()->first();

        if (!$user) {
            $this->error('No matching user found. Seed one first.');
            return self::FAILURE;
        }

        $name = $this->option('name');

        // Replace any existing token with the same name
        $user->tokens()->where('name', $name)->delete();

        $token = $user->createToken(
            $name,
            $this->option('ability') ?: ['*'],
            $this->option('days') ? now()->addDays((int) $this->option('days')) : null,
        );

        $this->info("Token for user #{$user->getKey()} ({$user->email}):");
        $this->line($token->plainTextToken);

        return self::SUCCESS;
    }
}
