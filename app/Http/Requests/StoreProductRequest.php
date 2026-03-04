<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Note: Authorization is handled by the controller using policy injection.
     * The controller calls $this->authorize() before using this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sku' => 'required|string|unique:products,sku',
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
            'selling_price' => 'required|numeric|min:0',
            'current_quantity' => 'numeric|min:0',
            'minimum_stock' => 'numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sku.required' => 'O campo SKU é obrigatório.',
            'sku.unique' => 'Este SKU já está em uso.',
            'name.required' => 'O campo nome é obrigatório.',
            'name.max' => 'O nome não pode ter mais de 255 caracteres.',
            'unit.required' => 'O campo unidade é obrigatório.',
            'selling_price.required' => 'O campo preço de venda é obrigatório.',
            'selling_price.numeric' => 'O preço de venda deve ser um número.',
            'selling_price.min' => 'O preço de venda não pode ser negativo.',
            'category_id.exists' => 'A categoria selecionada não existe.',
        ];
    }
}
