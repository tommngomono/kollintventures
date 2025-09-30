<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\AidiaTalk;
use App\Models\Resource;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the homepage
     */
    public function index()
    {
        $featuredCompanies = Company::where('is_featured', true)
            ->where('is_public', true)
            ->latest()
            ->take(6)
            ->get();

        $upcomingTalks = AidiaTalk::where('status', 'published')
            ->where('scheduled_at', '>', now())
            ->orderBy('scheduled_at')
            ->take(3)
            ->with('speaker')
            ->get();

        $featuredResources = Resource::where('is_featured', true)
            ->where('is_published', true)
            ->where('access_level', 'public')
            ->latest()
            ->take(4)
            ->get();

        // Calculate stats for floating cards
        $stats = [
            'funded_startups' => Company::where('status', 'active')->count() ?: 25,
            'combined_valuation' => Company::where('status', 'active')->sum('valuation') ?: 50000000,
        ];

        return view('home', compact('featuredCompanies', 'upcomingTalks', 'featuredResources', 'stats'));
    }

    /**
     * Show about page
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Show programs page
     */
    public function programs()
    {
        return view('pages.programs');
    }

    /**
     * Show portfolio page
     */
    public function portfolio()
    {
        $companies = Company::where('is_public', true)
            ->with('founder')
            ->latest()
            ->paginate(12);

        // Get current year exhibition projects (handle missing column gracefully)
        try {
            $exhibitionProjects = Company::exhibition(date('Y'))
                ->where('is_public', true)
                ->with('founder')
                ->orderBy('exhibition_date', 'desc')
                ->take(4)
                ->get();
        } catch (\Exception $e) {
            // If exhibition columns don't exist yet, return empty collection
            $exhibitionProjects = collect();
        }

        return view('pages.portfolio', compact('companies', 'exhibitionProjects'));
    }

    /**
     * Show contact page
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission
     */
    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Here you would typically send an email or store the message
        // For now, we'll just redirect with a success message
        
        return back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}
