<?php

namespace App\Http\Requests;

use App\Rules\CurrentPasswordCheckRule;
use App\Rules\StrongPasswordRule;
use Illuminate\Foundation\Http\FormRequest;

class PasswordNew extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'password' => ['required', 'confirmed', new StrongPasswordRule],
            'password_confirmation' => ['required'],
        ];
    }
}
