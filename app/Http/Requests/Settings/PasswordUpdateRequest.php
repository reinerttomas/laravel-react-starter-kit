<?php

declare(strict_types=1);

namespace App\Http\Requests\Settings;

use App\Validation\PasswordRuleSet;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class PasswordUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => PasswordRuleSet::currentPassword(),
            'password' => PasswordRuleSet::password(),
        ];
    }
}
