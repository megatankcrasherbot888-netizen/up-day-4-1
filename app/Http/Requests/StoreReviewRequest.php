<?php

namespace App\Http\Requests;

use App\Models\Application;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        if ($user === null) {
            return false;
        }

        $applicationId = $this->input('application_id');
        if (! is_numeric($applicationId)) {
            return true;
        }

        $application = Application::query()->find((int) $applicationId);

        return $application === null || $application->user_id === $user->id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'application_id' => ['required', 'integer', 'exists:applications,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    /**
     * Ensure each application can only receive a single review.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('application_id')) {
                    return;
                }

                $application = Application::query()->find($this->integer('application_id'));

                if ($application !== null && $application->review()->exists()) {
                    $validator->errors()->add('application_id', 'Вы уже оставили отзыв по этой заявке.');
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
            'application_id.required' => 'Выберите заявку на курс, по которой оставляете отзыв.',
            'application_id.exists' => 'Выбранная заявка не найдена.',
            'rating.required' => 'Укажите оценку качества обучения от 1 до 5.',
            'rating.min' => 'Оценка должна быть от 1 до 5.',
            'rating.max' => 'Оценка должна быть от 1 до 5.',
            'comment.required' => 'Напишите текст отзыва о полученных услугах.',
            'comment.min' => 'Отзыв должен содержать минимум :min символов.',
            'comment.max' => 'Отзыв не должен превышать :max символов.',
        ];
    }
}
