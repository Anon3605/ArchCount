<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEntryRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->role === 'architect';
    }

    public function rules()
    {
        return [
            'project_id' => 'required|exists:projects,id',
            'type' => 'required|in:revenue,expense',
            'amount' => 'required|numeric|min:0',
            'note' => 'nullable|string',
        ];
    }
}