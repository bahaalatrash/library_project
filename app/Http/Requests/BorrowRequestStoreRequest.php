<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BorrowRequestStoreRequest extends FormRequest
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
    { /// add validation for quantity  and days//done
        return [
            "address"=>['required', 'string'],
            "payment_method"=>['required',Rule::enum(PaymentMethod::class)],
            "items"=>['required', 'array','min:1'],
            "items.*.book_id"=>['required', 'integer','exists:books,id'],
            "items.*.quantity"=>['required', 'integer','min:1'],
            "items.*.return_date"=>['required', 'date','after:today'],
        ];
    }
}
