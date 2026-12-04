<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RegisterRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:255'],
            'login' => [
                'required',
                'string',
                'min:6',
                'max:64',
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('users', 'login'),
            ],
            'phone' => [
                'required',
                'string',
                'max:32',
                'regex:/^(\+7|8)[\s\-\(\)]*(?:\d[\s\-\(\)]*){10}$/',
            ],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ];
    }

    /**
     * Validate additional domain constraints on the registration payload.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('login')) {
                    return;
                }

                if (mb_strtolower($this->string('login')->toString()) === 'admin26') {
                    $validator->errors()->add('login', 'Этот логин зарезервирован системой.');
                }
            },
        ];
    }

    /**
     * Get custom validation messages in Russian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Укажите ваши фамилию, имя и отчество.',
            'full_name.min' => 'ФИО должно содержать минимум :min символа.',
            'login.required' => 'Придумайте уникальный логин.',
            'login.min' => 'Логин должен содержать минимум :min символов.',
            'login.regex' => 'Логин может содержать только латинские буквы и цифры.',
            'login.unique' => 'Пользователь с таким логином уже зарегистрирован.',
            'phone.required' => 'Укажите контактный номер телефона.',
            'phone.regex' => 'Введите корректный российский номер телефона (например, +7(999)123-45-67).',
            'email.required' => 'Укажите адрес электронной почты (e-mail).',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.unique' => 'Пользователь с таким e-mail уже зарегистрирован.',
            'password.required' => 'Придумайте пароль для входа.',
            'password.min' => 'Пароль должен содержать не менее :min символов.',
        ];
    }
}
