<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Quyết định "có cho phép" ai đó làm gì hay không, dựa trên các rules đó.
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * quy tắc, quy định
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'email' => 'required|email',
            'password' => 'required|min:3'
        ];
    }
    public function messages()
    {
        return [
            'email.required' => 'Vui lòng đăng nhập email',
            'email.email' => 'Email không đúng định dạng',
            'password.required' => 'Vui lòng nhập password',
            'password.password' => 'Mật khầu phải có ít nhất 3 ký tự'
        ];
    }
}
