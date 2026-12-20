<?php

namespace App\Http\Requests;

use App\Admins;
use App\Rules\StrongPasswordRule;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
        $userId = $this->route('user') ? ($this->route('user')->id ?? $this->route('user')) : ($this->route('id') ?? null);

        return [
            'name' => [
                'required', 'min:3'
            ],
            'email' => [
                'required', 
                'email', 
                Rule::unique((new Admins)->getTable())
                    ->ignore($userId)
                    ->whereNull('deleted_at')
            ],
            'password' => [
                $userId ? 'nullable' : 'required', 'confirmed', new StrongPasswordRule
            ]
        ];
    }
}
