<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Company;
use App\Models\TeamApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkillsController extends Controller
{
    /**
     * Show skills portal
     */
    public function index()
    {
        $userSkills = Auth::user()->skills()->with('companies')->get();
        
        $matchingProjects = collect();
        
        if ($userSkills->count() > 0) {
            $skillIds = $userSkills->pluck('id');
            
            $matchingProjects = Company::whereHas('requiredSkills', function($query) use ($skillIds) {
                $query->whereIn('skill_id', $skillIds);
            })
            ->where('is_public', true)
            ->where('status', 'active')
            ->with(['founder', 'requiredSkills'])
            ->get();
        }

        $allSkills = Skill::active()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        $myApplications = TeamApplication::where('user_id', Auth::id())
            ->with('company')
            ->latest()
            ->get();

        return view('skills.index', compact(
            'userSkills',
            'matchingProjects',
            'allSkills',
            'myApplications'
        ));
    }

    /**
     * Add skill to user
     */
    public function addSkill(Request $request)
    {
        $request->validate([
            'skill_id' => 'required|exists:skills,id',
            'proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'years_experience' => 'nullable|integer|min:0|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        // Check if user already has this skill
        if ($user->skills()->where('skill_id', $request->skill_id)->exists()) {
            return back()->with('error', 'You already have this skill in your profile.');
        }

        $user->skills()->attach($request->skill_id, [
            'proficiency_level' => $request->proficiency_level,
            'years_experience' => $request->years_experience,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Skill added to your profile successfully!');
    }

    /**
     * Update user skill
     */
    public function updateSkill(Request $request, Skill $skill)
    {
        $request->validate([
            'proficiency_level' => 'required|in:beginner,intermediate,advanced,expert',
            'years_experience' => 'nullable|integer|min:0|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        Auth::user()->skills()->updateExistingPivot($skill->id, [
            'proficiency_level' => $request->proficiency_level,
            'years_experience' => $request->years_experience,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Skill updated successfully!');
    }

    /**
     * Remove skill from user
     */
    public function removeSkill(Skill $skill)
    {
        Auth::user()->skills()->detach($skill->id);
        
        return back()->with('success', 'Skill removed from your profile.');
    }

    /**
     * Apply to join a project team
     */
    public function applyToProject(Request $request, Company $company)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'skills_offered' => 'required|string|max:500',
            'commitment_level' => 'required|in:part_time,full_time,volunteer',
            'hours_per_week' => 'nullable|integer|min:1|max:60',
        ]);

        $user = Auth::user();

        // Check if user already applied
        if (TeamApplication::where('user_id', $user->id)
            ->where('company_id', $company->id)
            ->exists()) {
            return back()->with('error', 'You have already applied to join this project.');
        }

        TeamApplication::create([
            'user_id' => $user->id,
            'company_id' => $company->id,
            'message' => $request->message,
            'skills_offered' => $request->skills_offered,
            'commitment_level' => $request->commitment_level,
            'hours_per_week' => $request->hours_per_week,
        ]);

        return back()->with('success', 'Application submitted successfully! The project owner will review your application.');
    }

    /**
     * Show project details for teaming
     */
    public function showProject(Company $company)
    {
        $company->load(['founder', 'requiredSkills', 'teamApplications.user']);
        
        $userSkills = Auth::user()->skills->pluck('id')->toArray();
        $matchingSkills = $company->requiredSkills->whereIn('id', $userSkills);
        
        $hasApplied = TeamApplication::where('user_id', Auth::id())
            ->where('company_id', $company->id)
            ->exists();

        return view('skills.project-details', compact(
            'company',
            'matchingSkills',
            'hasApplied'
        ));
    }
}
