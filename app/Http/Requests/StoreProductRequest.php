<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $storeId = $this->user()->store->id;
        $productId = $this->route('product')?->id;

        return [
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:80'],
            'internal_code' => [
                'nullable',
                'string',
                'max:60',
                Rule::unique('products', 'internal_code')
                    ->where('store_id', $storeId)
                    ->ignore($productId),
            ],
            'default_unit' => ['required', 'string', 'max:20'],
        ];
    }
}
