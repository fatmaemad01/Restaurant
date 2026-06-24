<?php

namespace App\Http\Requests;

use Auth;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
        $user = Auth::user();

        if ($this->isMethod('put')) {
            return [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            ];
        }

        if ($this->isMethod('delete')) {
            $rules = [
                'password' => ['required'],
            ];

            return $rules;
        }

        return [];
    }
}
