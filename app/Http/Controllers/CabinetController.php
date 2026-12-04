<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CabinetController extends Controller
{
    /**
     * Display the listener's personal cabinet with application history and reviews.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $applications = $user->applications()
            ->with(['course.category', 'review'])
            ->latest()
            ->get();

        $reviews = $user->reviews()
            ->with(['course.category', 'application'])
            ->latest()
            ->get();

        $reviewableApplications = $applications->filter(
            fn (Application $application): bool => $application->review === null,
        );

        return view('cabinet.index', [
            'user' => $user,
            'applications' => $applications,
            'reviews' => $reviews,
            'reviewableApplications' => $reviewableApplications,
            'statusCounts' => [
                'total' => $applications->count(),
                'new' => $applications->where('status', ApplicationStatus::New)->count(),
                'in_progress' => $applications->where('status', ApplicationStatus::InProgress)->count(),
                'completed' => $applications->where('status', ApplicationStatus::Completed)->count(),
            ],
        ]);
    }
}
