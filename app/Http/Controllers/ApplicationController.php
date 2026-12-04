<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Enums\PaymentMethod;
use App\Enums\PreferredTime;
use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * Show the dedicated form for submitting a new course application.
     */
    public function create(Request $request): View
    {
        $categories = CourseCategory::query()
            ->with(['courses' => fn ($query) => $query->active()->orderBy('id')])
            ->orderBy('id')
            ->get();

        $courses = Course::query()
            ->active()
            ->with('category')
            ->orderBy('course_category_id')
            ->orderBy('id')
            ->get();

        $selectedCourseId = $request->integer('course_id');
        if ($selectedCourseId > 0 && ! $courses->contains('id', $selectedCourseId)) {
            $selectedCourseId = 0;
        }

        return view('applications.create', [
            'categories' => $categories,
            'courses' => $courses,
            'selectedCourseId' => $selectedCourseId > 0 ? $selectedCourseId : null,
            'paymentMethods' => PaymentMethod::cases(),
            'preferredTimes' => PreferredTime::cases(),
        ]);
    }

    /**
     * Persist a newly created course application with initial "Новая" status.
     */
    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $validated = $request->safe()->only([
            'course_id',
            'desired_start_date',
            'preferred_time',
            'payment_method',
        ]);

        Application::query()->create([
            ...$validated,
            'user_id' => $request->user()->id,
            'status' => ApplicationStatus::New,
        ]);

        return redirect()
            ->route('cabinet')
            ->with('success', 'Заявка успешно оформлена и отправлена администратору на согласование. Присвоен статус «Новая».');
    }
}
