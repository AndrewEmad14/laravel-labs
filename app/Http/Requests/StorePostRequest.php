<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Rules\FirstLetterUppercase;
class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
            'title' => ['bail','required', 'unique:posts', 'min:3',new FirstLetterUppercase], //bail is per field.
            'content' => ['required', 'min:10'],
            'author_id'=>['required','exists:users,id']
        ];
    }
}
