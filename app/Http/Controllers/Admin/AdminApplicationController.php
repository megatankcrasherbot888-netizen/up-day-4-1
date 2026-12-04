<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminApplicationController extends Controller
{
    /**
     * Display all user applications and reviews in the admin panel.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->trim()->toString();
        $searchQuery = $request->string('q')->trim()->toString();

        $applicationsQuery = Application::query()
            ->with(['user', 'course.category', 'review'])
            ->latest();

        $parsedStatus = ApplicationStatus::tryFrom($statusFilter);
        if ($parsedStatus !== null) {
            $applicationsQuery->where('status', $parsedStatus->value);
        }

        if ($searchQuery !== '') {
            $likePattern = '%'.$searchQuery.'%';
            $applicationsQuery->where(function ($query) use ($likePattern): void {
                $query->whereHas('user', function ($userQuery) use ($likePattern): void {
                    $userQuery->where('full_name', 'like', $likePattern)
                        ->orWhere('login', 'like', $likePattern)
                        ->orWhere('email', 'like', $likePattern)
                        ->orWhere('phone', 'like', $likePattern);
                })->orWhereHas('course', function ($courseQuery) use ($likePattern): void {
                    $courseQuery->where('title', 'like', $likePattern);
                });
            });
        }

        $applications = $applicationsQuery->get();

        $groupedCounts = Application::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => (int) $groupedCounts->sum(),
            'new' => (int) ($groupedCounts[ApplicationStatus::New->value] ?? 0),
            'in_progress' => (int) ($groupedCounts[ApplicationStatus::InProgress->value] ?? 0),
            'completed' => (int) ($groupedCounts[ApplicationStatus::Completed->value] ?? 0),
        ];

        $reviews = Review::query()
            ->with(['user', 'course.category'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.index', [
            'applications' => $applications,
            'statuses' => ApplicationStatus::cases(),
            'statusFilter' => $parsedStatus?->value ?? '',
            'searchQuery' => $searchQuery,
            'stats' => $stats,
            'reviews' => $reviews,
        ]);
    }

    /**
     * Update the status and optional admin comment for a specific application.
     */
    public function updateStatus(UpdateApplicationStatusRequest $request, Application $application): RedirectResponse
    {
        $validated = $request->safe()->only(['status', 'admin_comment']);

        $application->update($validated);

        return back()->with(
            'success',
            sprintf('Статус заявки #%d изменен на «%s».', $application->id, $application->status->label()),
        );
    }
}
