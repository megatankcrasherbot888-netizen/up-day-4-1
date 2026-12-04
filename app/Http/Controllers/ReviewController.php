<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Store a new listener review for a submitted course application.
     */
    public function store(StoreReviewRequest $request): RedirectResponse
    {
        $validated = $request->safe()->only(['application_id', 'rating', 'comment']);

        $application = Application::query()->findOrFail((int) $validated['application_id']);

        Review::query()->create([
            'user_id' => $request->user()->id,
            'application_id' => $application->id,
            'course_id' => $application->course_id,
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()
            ->route('cabinet')
            ->with('success', 'Спасибо! Ваш отзыв о полученных услугах успешно сохранен.');
    }
}
