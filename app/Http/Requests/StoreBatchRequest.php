<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $storeId = $this->user()->store->id;

        return [
            'product_id' => [
                'required',
                Rule::exists('products', 'id')->where('store_id', $storeId),
            ],
            'quantity' => ['required', 'numeric', 'min:0.001', 'max:999999'],
            'unit' => ['required', 'string', 'max:20'],
            'storage_location' => ['nullable', 'string', 'max:120'],
            'received_at' => ['nullable', 'date'],
            'expires_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
