<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Models\User;
use App\Validation\PasswordRuleSet;
use App\Validation\ProfileRuleSet;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

final readonly class CreateNewUser implements CreatesNewUsers
{
    /**
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...ProfileRuleSet::profile(),
            'password' => PasswordRuleSet::password(),
        ])->validate();

        return User::query()->create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);
    }
}
