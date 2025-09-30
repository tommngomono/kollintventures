<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\ExhibitionProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ExhibitionApplicationSubmitted;

class ExhibitionController extends Controller
{
    /**
     * Display exhibitions listing
     */
    public function index(Request $request)
    {
        $query = Exhibition::where('status', 'published');

        // Filter by upcoming/past
        if ($request->filled('time')) {
            if ($request->time === 'upcoming') {
                $query->where('exhibition_date', '>', now());
            } elseif ($request->time === 'past') {
                $query->where('exhibition_date', '<', now());
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('theme', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $exhibitions = $query->orderBy('exhibition_date', 'desc')->paginate(12);

        $upcomingCount = Exhibition::where('status', 'published')
            ->where('exhibition_date', '>', now())
            ->count();

        $pastCount = Exhibition::where('status', 'published')
            ->where('exhibition_date', '<', now())
            ->count();

        return view('exhibitions.index', compact('exhibitions', 'upcomingCount', 'pastCount'));
    }

    /**
     * Show specific exhibition
     */
    public function show(Exhibition $exhibition)
    {
        // Only show published exhibitions
        if ($exhibition->status !== 'published') {
            abort(404);
        }

        $exhibition->load('approvedProjects');
        
        $relatedExhibitions = Exhibition::where('status', 'published')
            ->where('id', '!=', $exhibition->id)
            ->where('exhibition_date', '>', now())
            ->take(3)
            ->get();

        return view('exhibitions.show', compact('exhibition', 'relatedExhibitions'));
    }

    /**
     * Show approved projects for an exhibition
     */
    public function projects(Exhibition $exhibition)
    {
        // Only show published exhibitions
        if ($exhibition->status !== 'published') {
            abort(404);
        }

        $projects = $exhibition->approvedProjects()
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('exhibitions.projects', compact('exhibition', 'projects'));
    }

    /**
     * Submit project application
     */
    public function apply(Request $request, Exhibition $exhibition)
    {
        // Check if registration is open
        if (!$exhibition->isRegistrationOpen()) {
            return back()->with('error', 'Registration for this exhibition is closed.');
        }

        // Check if exhibition is full
        if ($exhibition->isFull()) {
            return back()->with('error', 'This exhibition has reached maximum capacity.');
        }

        // Validate the request
        $validated = $request->validate([
            'participant_name' => 'required|string|max:255',
            'participant_email' => 'required|email|max:255',
            'participant_phone' => 'required|string|max:20',
            'is_student' => 'boolean',
            'institution_name' => 'nullable|string|max:255',
            'course_of_study' => 'nullable|string|max:255',
            'year_of_study' => 'nullable|string|max:50',
            'project_title' => 'required|string|max:255',
            'project_description' => 'required|string',
            'project_category' => 'nullable|string|max:100',
            'demo_link' => 'nullable|url',
            'video_demo_link' => 'nullable|url',
            'team_members' => 'nullable|array',
            'team_members.*' => 'string|max:255',
        ]);

        // Check for duplicate applications
        $existingApplication = ExhibitionProject::where('exhibition_id', $exhibition->id)
            ->where('participant_email', $validated['participant_email'])
            ->first();

        if ($existingApplication) {
            return back()->with('error', 'You have already submitted an application for this exhibition.');
        }

        // Create the application
        $project = ExhibitionProject::create([
            'exhibition_id' => $exhibition->id,
            'user_id' => Auth::id(), // This will be null for non-authenticated users
            'participant_name' => $validated['participant_name'],
            'participant_email' => $validated['participant_email'],
            'participant_phone' => $validated['participant_phone'],
            'is_student' => $request->boolean('is_student'),
            'institution_name' => $validated['institution_name'],
            'course_of_study' => $validated['course_of_study'],
            'year_of_study' => $validated['year_of_study'],
            'project_title' => $validated['project_title'],
            'project_description' => $validated['project_description'],
            'project_category' => $validated['project_category'],
            'demo_link' => $validated['demo_link'],
            'video_demo_link' => $validated['video_demo_link'],
            'team_members' => $validated['team_members'],
            'status' => 'pending',
        ]);

        // Send confirmation email (optional)
        try {
            Mail::to($validated['participant_email'])
                ->send(new ExhibitionApplicationSubmitted($project));
        } catch (\Exception $e) {
            // Log the error but don't fail the application
            \Log::error('Failed to send exhibition application email: ' . $e->getMessage());
        }

        return back()->with('success', 'Your application has been submitted successfully! You will receive an email confirmation shortly.');
    }
}
