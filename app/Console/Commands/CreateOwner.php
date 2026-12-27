<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateOwner extends Command
{
    protected $signature = 'owner:create';

    protected $description = 'Create the portfolio owner using interactive prompts';

    public function handle(): int
    {
        if (User::where('is_owner', true)->exists()) {
            $this->error('An owner already exists.');

            return self::FAILURE;
        }

        $data = [
            'name' => trim((string) $this->ask('Name')),
            'email' => Str::lower(trim((string) $this->ask('Email'))),
            'password' => $this->secret('Password', false),
            'password_confirmation' => $this->secret('Confirm password', false),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required', 'string', 'min:12', 'confirmed',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('The password exceeds the bcrypt limit of 72 bytes.');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        return DB::transaction(function () use ($validator) {
            if (User::where('is_owner', true)->exists()) {
                $this->error('An owner already exists.');

                return self::FAILURE;
            }

            $owner = new User($validator->validated());
            $owner->is_owner = true;
            $owner->save();
            $this->info('Portfolio owner created.');

            return self::SUCCESS;
        });
    }
}
