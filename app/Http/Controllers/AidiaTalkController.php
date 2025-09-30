<?php

namespace App\Http\Controllers;

use App\Models\Talk;
use App\Models\TalkRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AidiaTalkController extends Controller
{
    /**
     * Show all Aidia Talks
     */
    public function index(Request $request)
    {
        $query = Talk::where('status', 'published');

        // Filter by topic
        if ($request->filled('topic')) {
            $query->where('topic', 'like', '%' . $request->topic . '%');
        }

        // Filter by upcoming/past
        if ($request->filled('time')) {
            if ($request->time === 'upcoming') {
                $query->where('scheduled_at', '>', now());
            } elseif ($request->time === 'past') {
                $query->where('scheduled_at', '<', now());
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('host_name', 'like', "%{$search}%")
                  ->orWhere('topic', 'like', "%{$search}%");
            });
        }

        $talks = $query->orderBy('scheduled_at', 'desc')->paginate(12);

        $upcomingCount = Talk::where('status', 'published')
            ->where('scheduled_at', '>', now())
            ->count();

        $pastCount = Talk::where('status', 'published')
            ->where('scheduled_at', '<', now())
            ->count();

        return view('aidia-talks.index', compact('talks', 'upcomingCount', 'pastCount'));
    }

    /**
     * Show specific talk
     */
    public function show(Talk $talk)
    {
        $isRegistered = false;
        if (Auth::check()) {
            $isRegistered = TalkRegistration::where('talk_id', $talk->id)
                ->where('user_id', Auth::id())
                ->exists();
        }

        $relatedTalks = Talk::where('status', 'published')
            ->where('id', '!=', $talk->id)
            ->where('scheduled_at', '>', now())
            ->take(3)
            ->get();

        return view('aidia-talks.show', compact('talk', 'isRegistered', 'relatedTalks'));
    }

    /**
     * Register for a talk
     */
    public function register(Request $request, Talk $talk)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Please login to register for talks.');
        }

        $user = Auth::user();

        // Check if already registered
        $existingRegistration = TalkRegistration::where('talk_id', $talk->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingRegistration) {
            return back()->with('info', 'You are already registered for this talk.');
        }

        // Check if talk is full
        if ($talk->max_attendees && $talk->registrations()->count() >= $talk->max_attendees) {
            return back()->with('error', 'This talk is full. Registration is closed.');
        }

        // Check if talk is in the past
        if ($talk->scheduled_at->isPast()) {
            return back()->with('error', 'Cannot register for past talks.');
        }

        TalkRegistration::create([
            'talk_id' => $talk->id,
            'user_id' => $user->id,
            'questions' => $request->questions,
        ]);

        return back()->with('success', 'Successfully registered for the talk! You will receive a confirmation email soon.');
    }

    /**
     * Unregister from a talk
     */
    public function unregister(Talk $talk)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $registration = TalkRegistration::where('talk_id', $talk->id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$registration) {
            return back()->with('error', 'You are not registered for this talk.');
        }

        // Don't allow unregistration if talk is starting soon (within 2 hours)
        if ($talk->scheduled_at->diffInHours(now()) < 2 && $talk->scheduled_at->isFuture()) {
            return back()->with('error', 'Cannot unregister within 2 hours of the talk start time.');
        }

        $registration->delete();

        return back()->with('success', 'Successfully unregistered from the talk.');
    }
}
