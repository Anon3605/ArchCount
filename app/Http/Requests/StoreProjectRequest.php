<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->role === 'manager';
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'unique:projects,code', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'architect_ids' => ['nullable', 'array'],
            'architect_ids.*' => ['exists:users,id', Rule::where('role', 'architect')],
        ];
    }
}