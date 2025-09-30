<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Skill;
use App\Models\Company;
use App\Models\TeamApplication;
use Illuminate\Support\Facades\Hash;

class SkilledPersonnelController extends Controller
{
    /**
     * Show the skilled personnel dashboard
     */
    public function dashboard()
    {
        $user = auth()->user();
        
        // Get user's skills
        $userSkills = $user->skills()->count();
        
        // Get matching opportunities
        $matchingOpportunities = Company::whereHas('requiredSkills', function ($query) use ($user) {
            $query->whereIn('skill_id', $user->skills()->pluck('skills.id'));
        })->where('is_public', true)->count();
        
        // Get user's applications
        $applications = TeamApplication::where('user_id', $user->id)
            ->with('company')
            ->latest()
            ->take(5)
            ->get();
        
        // Get recent opportunities
        $recentOpportunities = Company::where('is_public', true)
            ->whereHas('requiredSkills')
            ->with('requiredSkills')
            ->latest()
            ->take(6)
            ->get();

        return view('skilled-personnel.dashboard', compact(
            'userSkills', 
            'matchingOpportunities', 
            'applications', 
            'recentOpportunities'
        ));
    }

    /**
     * Show user's skills management page
     */
    public function skills()
    {
        $user = auth()->user();
        $userSkills = $user->skills()->get();
        $availableSkills = Skill::whereNotIn('id', $userSkills->pluck('id'))->get();
        
        return view('skilled-personnel.skills', compact('userSkills', 'availableSkills'));
    }

    /**
     * Add a skill to user's profile
     */
    public function addSkill(Request $request)
    {
        $request->validate([
            'skill_id' => 'required|exists:skills,id',
            'proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'years_experience' => 'required|integer|min:0|max:50',
            'description' => 'nullable|string|max:500'
        ]);

        $user = auth()->user();
        
        // Check if user already has this skill
        if ($user->skills()->where('skill_id', $request->skill_id)->exists()) {
            return back()->with('error', 'You already have this skill in your profile.');
        }

        $user->skills()->attach($request->skill_id, [
            'proficiency_level' => $request->proficiency_level,
            'years_experience' => $request->years_experience,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Skill added successfully!');
    }

    /**
     * Remove a skill from user's profile
     */
    public function removeSkill(Skill $skill)
    {
        auth()->user()->skills()->detach($skill->id);
        return back()->with('success', 'Skill removed successfully!');
    }

    /**
     * Show available project opportunities
     */
    public function opportunities()
    {
        $user = auth()->user();
        $userSkillIds = $user->skills()->pluck('skills.id');
        
        // Get all approved companies (opportunities for skilled personnel to join)
        $opportunities = Company::where('is_public', true)
            ->where('status', 'active')
            ->with(['requiredSkills', 'founder', 'application'])
            ->latest()
            ->paginate(12);

        return view('skilled-personnel.opportunities', compact('opportunities'));
    }

    /**
     * Apply to a project
     */
    public function applyToProject(Request $request, Company $company)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'skills' => 'required|array|min:1',
            'skills.*' => 'exists:skills,id'
        ]);

        $user = auth()->user();
        
        // Check if user already applied
        if (TeamApplication::where('user_id', $user->id)->where('company_id', $company->id)->exists()) {
            return back()->with('error', 'You have already applied to this project.');
        }

        $application = TeamApplication::create([
            'user_id' => $user->id,
            'company_id' => $company->id,
            'message' => $request->message,
            'skills_offered' => $request->skills,
            'status' => 'pending'
        ]);

        // Send email notification to entrepreneur
        try {
            $emailData = [
                'applicant' => $user,
                'company' => $company,
                'application' => $application,
            ];

            Mail::to($company->founder->email)->send(
                new \App\Mail\TeamApplicationNotification($emailData)
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send team application notification email: ' . $e->getMessage());
        }

        return back()->with('success', 'Application submitted successfully!');
    }

    /**
     * Show user's applications
     */
    public function applications()
    {
        $applications = TeamApplication::where('user_id', auth()->id())
            ->with('company')
            ->latest()
            ->paginate(10);

        return view('skilled-personnel.applications', compact('applications'));
    }

    /**
     * Show profile page
     */
    public function profile()
    {
        $user = auth()->user();
        return view('skilled-personnel.profile', compact('user'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'country' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'bio' => 'nullable|string|max:1000',
            'linkedin_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'website_url' => 'nullable|url|max:255',
            'current_password' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Check current password if new password is provided
        if ($request->filled('password')) {
            if (!$request->filled('current_password') || !Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
        }

        $updateData = $request->only([
            'name', 'email', 'phone', 'country', 'city', 'bio', 
            'linkedin_url', 'twitter_url', 'website_url'
        ]);

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return back()->with('success', 'Profile updated successfully!');
    }
}
