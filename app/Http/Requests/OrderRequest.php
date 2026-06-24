<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if ($this->isMethod('post')) {
            // Store order
            return [
                // 'name' => 'required|string|max:255',
                'phone' => 'required|string|max:10',
                'address' => 'required|string|max:500',
            ];
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            // Update status
            $rules = ['status' => 'required|in:pending,in_progress,completed,canceled'];

            if ($this->input('status') === 'canceled') {
                $rules['cancel_reason'] = 'required|string|max:1000';
            }

            return $rules;
        }

        return [];

    }
}
