<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Enums\PreferredTime;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'course_id' => [
                'required',
                'integer',
                Rule::exists('courses', 'id')->where('is_active', true),
            ],
            'desired_start_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', Rule::enum(PreferredTime::class)],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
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
            'course_id.required' => 'Выберите курс для прохождения обучения.',
            'course_id.exists' => 'Выбранный курс недоступен для записи.',
            'desired_start_date.required' => 'Укажите удобную дату начала обучения.',
            'desired_start_date.date' => 'Введите корректную дату начала обучения.',
            'desired_start_date.after_or_equal' => 'Дата начала обучения не может быть раньше сегодняшнего дня.',
            'preferred_time.required' => 'Выберите предпочтительное время начала занятий.',
            'preferred_time.enum' => 'Выберите корректное время начала занятий.',
            'payment_method.required' => 'Выберите подходящий способ оплаты.',
            'payment_method.enum' => 'Выбран некорректный способ оплаты.',
        ];
    }
}
