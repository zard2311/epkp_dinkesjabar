<?php

namespace App\Http\Requests;

use App\Rules\ChangePasswordCheckRule;
use App\Rules\StrongPasswordRule;
use Illuminate\Foundation\Http\FormRequest;

class PasswordChange extends FormRequest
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
            'old_password' => ['required', 'min:6', new ChangePasswordCheckRule],
            'password' => ['required', 'confirmed', 'different:old_password', new StrongPasswordRule],
            'password_confirmation' => ['required'],
        ];
    }

    public function attributes()
    {
        return [
            'old_password' => __('current password'),
        ];
    }
}
