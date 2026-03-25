<?php

declare(strict_types=1);

namespace App\Http\Requests\Settings;

use App\Validation\ProfileRuleSet;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ProfileRuleSet::profile($this->user()->id);
    }
}
