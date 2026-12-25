<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_ref'      => ['required', 'string', 'max:100'],
            'ordered_at'        => ['required', 'date'],
            'status'            => ['required', Rule::in(Order::STATUSES)],
            'items'             => ['required', 'array', 'min:1', 'max:50'],
            'items.*.item_name' => ['required', 'string', 'max:100'],
            'items.*.quantity'  => ['required', 'integer', 'min:1', 'max:100'],
            'items.*.price'     => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:10000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_ref'      => 'customer / table',
            'ordered_at'        => 'order date and time',
            'items.*.item_name' => 'item name',
            'items.*.quantity'  => 'quantity',
            'items.*.price'     => 'price',
        ];
    }
}
