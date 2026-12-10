<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BorrowRequestUpdateRequest extends FormRequest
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
            'address' => ['nullable', 'string'],
            "payment_method" => ['nullable', Rule::enum(PaymentMethod::class)],
            "items" => ['nullable', 'array', 'min:1'],
            "items.*.book_id" => ['nullable', 'integer', 'exists:books,id'],
            "items.*.quantity" => ['nullable', 'integer', 'min:1'],
            "items.*.return_date" => ['nullable', 'date', 'after:today'],
        ];
    }
}
