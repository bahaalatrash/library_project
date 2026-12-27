<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookStoreRequest extends FormRequest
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
            "category_id"=>['required','integer','exists:categories,id'],
            "title" => ['required', 'string'],
            "author" => ['required', 'string'],
            "quantity" => ['required', 'integer'],
            "available_quantity" => ['required', 'integer'],
            "price" => ['required', 'decimal:1,100'],
            "description" => ['nullable', 'string'],
            "image_path" => ['nullable', 'string']
        ];
    }
}
