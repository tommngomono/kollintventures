<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    /**
     * Show this year's projects page
     */
    public function thisYear(Request $request)
    {
        $currentYear = date('Y');
        $selectedYear = $request->get('year');

        // Get current year exhibition projects
        $currentYearProjects = Company::exhibition($currentYear)
            ->where('is_public', true)
            ->with('founder')
            ->orderBy('exhibition_date', 'desc')
            ->get();

        // Get previous projects (filtered by year if specified)
        $previousProjectsQuery = Company::exhibition()
            ->where('exhibition_year', '<', $currentYear)
            ->where('is_public', true)
            ->with('founder');

        if ($selectedYear) {
            $previousProjectsQuery->where('exhibition_year', $selectedYear);
        }

        $previousProjects = $previousProjectsQuery
            ->orderBy('exhibition_year', 'desc')
            ->orderBy('exhibition_date', 'desc')
            ->get();

        // Get available previous years
        $previousYears = Company::exhibition()
            ->where('exhibition_year', '<', $currentYear)
            ->distinct()
            ->pluck('exhibition_year')
            ->sort()
            ->reverse()
            ->values();

        return view('pages.this-year-projects', compact(
            'currentYearProjects',
            'previousProjects',
            'previousYears',
            'currentYear'
        ));
    }

    /**
     * Show all projects with filtering
     */
    public function index(Request $request)
    {
        $query = Company::where('is_public', true)->with('founder');

        // Filter by stage
        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }

        // Filter by industry
        if ($request->filled('industry')) {
            $query->where('industry', $request->industry);
        }

        // Filter by exhibition status
        if ($request->filled('exhibition')) {
            if ($request->exhibition === 'yes') {
                $query->where('is_exhibition_project', true);
            } elseif ($request->exhibition === 'no') {
                $query->where('is_exhibition_project', false);
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('industry', 'like', "%{$search}%");
            });
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(12);

        // Get filter options
        $stages = ['ideation', 'implementation', 'scaling', 'funded'];
        $industries = Company::where('is_public', true)
            ->distinct()
            ->pluck('industry')
            ->filter()
            ->sort();

        return view('pages.projects', compact('projects', 'stages', 'industries'));
    }
}
