<?php

declare(strict_types=1);

namespace App\Validation;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rules\StringRule;

final class PasswordRuleSet
{
    /**
     * @return list<string|StringRule|Password>
     */
    public static function password(): array
    {
        return [
            'required',
            Rule::string(),
            Password::default(),
            'confirmed',
        ];
    }

    /**
     * @return list<string|StringRule>
     */
    public static function currentPassword(): array
    {
        return [
            'required',
            Rule::string(),
            'current_password',
        ];
    }
}
