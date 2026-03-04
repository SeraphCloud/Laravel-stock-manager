<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockMovementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Note: Authorization is handled by the controller using policy injection.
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
            'type' => 'required|in:in,out',
            'quantity' => 'required|numeric|min:0.01',
            'reason' => 'required|string|max:255',
            'reference' => 'nullable|string|max:255',
            'product_id' => 'nullable|exists:products,id|required_without:raw_material_id',
            'raw_material_id' => 'nullable|exists:raw_materials,id|required_without:product_id',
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
            'type.required' => 'O campo tipo é obrigatório.',
            'type.in' => 'O tipo deve ser "Entrada" ou "Saída".',
            'quantity.required' => 'O campo quantidade é obrigatório.',
            'quantity.numeric' => 'A quantidade deve ser um número.',
            'quantity.min' => 'A quantidade deve ser maior que zero.',
            'reason.required' => 'O campo motivo é obrigatório.',
            'product_id.required_without' => 'Selecione um produto ou matéria-prima.',
            'raw_material_id.required_without' => 'Selecione um produto ou matéria-prima.',
        ];
    }
}
