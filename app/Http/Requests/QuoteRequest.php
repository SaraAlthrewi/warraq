<?php

namespace App\Http\Requests;

use App\Enums\Mood;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class QuoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // FR-05: 3 to 155 characters. FR-08: exactly one of the five moods.
            'content' => ['required', 'string', 'min:3', 'max:155'],
            'mood' => ['required', Rule::enum(Mood::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'content' => 'quote',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mood.required' => 'Choose the chapter this quote belongs to.',
            'mood.Illuminate\Validation\Rules\Enum' => 'Choose one of the five chapters.',
        ];
    }
}
