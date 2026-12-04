<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the main portal page with course directions, catalog, and reviews.
     */
    public function index(Request $request): View
    {
        $selectedCategorySlug = $request->string('category')->trim()->toString();

        $categories = CourseCategory::query()
            ->withCount(['courses' => fn ($query) => $query->active()])
            ->orderBy('id')
            ->get();

        $coursesQuery = Course::query()
            ->active()
            ->with('category')
            ->orderBy('course_category_id')
            ->orderBy('id');

        if ($selectedCategorySlug !== '') {
            $coursesQuery->whereHas(
                'category',
                fn ($query) => $query->where('slug', $selectedCategorySlug),
            );
        }

        $courses = $coursesQuery->get();

        $reviews = Review::query()
            ->with(['user', 'course.category'])
            ->latest()
            ->take(6)
            ->get();

        return view('home', [
            'categories' => $categories,
            'courses' => $courses,
            'reviews' => $reviews,
            'selectedCategorySlug' => $selectedCategorySlug,
        ]);
    }
}
