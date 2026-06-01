<?php

namespace App\Http\Requests;

use App\Models\InkItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StockIssueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $issueId = $this->route('issue')?->id;

        return [
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'department_id' => ['required', 'exists:departments,id'],
            'request_number' => ['required', 'string', 'max:255', Rule::unique('stock_issues', 'request_number')->ignore($issueId)],
            'issue_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.ink_item_id' => ['required', 'exists:ink_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $allowedExistingIds = $this->route('issue')
                ? $this->route('issue')->items()->pluck('ink_item_id')->all()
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
