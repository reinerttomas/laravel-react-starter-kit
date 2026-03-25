<?php

declare(strict_types=1);

namespace App\Validation;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\StringRule;
use Illuminate\Validation\Rules\Unique;

final class ProfileRuleSet
{
    /**
     * @return array<string, list<string>>
     */
    public static function profile(?int $userId = null): array
    {
        return [
            'name' => self::name(),
            'email' => self::email($userId),
        ];
    }

    /**
     * @return list<string|StringRule>
     */
    public static function name(): array
    {
        return [
            'required',
            Rule::string()->max(255),
        ];
    }

    /**
     * @return list<string|StringRule|Unique>
     */
    public static function email(?int $userId = null): array
    {
        return [
            'required',
            Rule::string()->max(255),
            'email',
            $userId === null
                ? Rule::unique(User::class)
                : Rule::unique(User::class)->ignore($userId),
        ];
    }
}
