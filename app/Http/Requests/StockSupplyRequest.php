<?php

namespace App\Http\Requests;

use App\Models\InkItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StockSupplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'supply_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ink_item_id' => ['nullable', 'exists:ink_items,id'],
            'items.*.ink_code' => ['nullable', 'required_without:items.*.ink_item_id', 'string', 'max:255'],
            'items.*.manufacturer' => ['nullable', 'string', 'max:255'],
            'items.*.color' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $allowedExistingIds = $this->route('supply')
                ? $this->route('supply')->items()->pluck('ink_item_id')->all()
                : [];

            foreach ($this->input('items', []) as $index => $item) {
                if (empty($item['ink_item_id'])) {
                    continue;
                }

                $ink = InkItem::find($item['ink_item_id']);
                if ($ink && ! $ink->is_active && ! in_array($ink->id, $allowedExistingIds, true)) {
                    $validator->errors()->add("items.$index.ink_item_id", __('messages.inactive_ink_not_allowed'));
                }
            }
        });
    }
}
