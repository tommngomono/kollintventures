<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Company;
use App\Models\TeamApplication;
use App\Models\Investment;
use App\Models\Document;
use App\Models\User;
use App\Models\AidiaTalk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EntrepreneurController extends Controller
{
    /**
     * Show entrepreneur dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $application = $user->applications()->latest()->first();
        $company = $user->companies()->first();
        
        $upcomingTalks = AidiaTalk::where('status', 'published')
            ->where('scheduled_at', '>', now())
            ->orderBy('scheduled_at')
            ->take(3)
            ->get();

        return view('entrepreneur.dashboard', compact('application', 'company', 'upcomingTalks'));
    }

    /**
     * Show application form
     */
    public function application()
    {
        $user = Auth::user();
        $application = $user->applications()->latest()->first();

        if ($application && $application->isSubmitted()) {
            return redirect()->route('entrepreneur.dashboard')
                ->with('info', 'You have already submitted an application.');
        }

        return view('entrepreneur.application', compact('application'));
    }

    /**
     * Submit application
     */
    public function submitApplication(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'idea_description' => 'required|string|max:2000',
            'problem_solving' => 'required|string|max:2000',
            'target_market' => 'required|string|max:1000',
            'business_model' => 'nullable|string|max:1000',
            'stage' => 'required|in:idea,prototype,mvp,revenue',
            'funding_needed' => 'nullable|numeric|min:0|max:1000000',
            'funding_usage' => 'nullable|string|max:1000',
            'industry' => 'required|string|max:100',
            'competitive_advantage' => 'nullable|string|max:1000',
            'traction' => 'nullable|string|max:1000',
            'website_url' => 'nullable|url',
            'demo_url' => 'nullable|url',
            'application_documents.*' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $user = Auth::user();
        
        $validatedData = $request->only([
            'company_name', 'idea_description', 'problem_solving', 'target_market',
            'business_model', 'stage', 'funding_needed', 'funding_usage',
            'industry', 'competitive_advantage', 'traction', 'website_url', 'demo_url'
        ]);
        
        $application = $user->applications()->updateOrCreate(
            ['user_id' => $user->id],
            array_merge($validatedData, [
                'status' => 'submitted',
                'submitted_at' => now(),
            ])
        );

        // Handle document uploads during application
        if ($request->hasFile('application_documents')) {
            foreach ($request->file('application_documents') as $index => $file) {
                $filename = time() . '_' . $index . '_' . Str::slug($request->company_name) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('documents/applications/' . $application->id, $filename, 'public');
                
                // Store document info in application documents array
                $documents = $application->documents ?? [];
                $documents[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'uploaded_at' => now()->toDateTimeString(),
                ];
                $application->update(['documents' => $documents]);
            }
        }

        return redirect()->route('entrepreneur.dashboard')
            ->with('success', 'Your application has been submitted successfully! We will review it and get back to you soon.');
    }

    /**
     * Show edit application form
     */
    public function editApplication()
    {
        $user = Auth::user();
        $application = $user->applications()->latest()->first();

        if (!$application || $application->status !== 'draft') {
            return redirect()->route('entrepreneur.dashboard')
                ->with('error', 'Application cannot be edited at this time.');
        }

        return view('entrepreneur.application', compact('application'));
    }

    /**
     * Show entrepreneur's applications
     */
    public function applications()
    {
        $user = Auth::user();
        $applications = $user->applications()->latest()->paginate(10);
        
        return view('entrepreneur.applications', compact('applications'));
    }

    /**
     * Update application
     */
    public function updateApplication(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'idea_description' => 'required|string|max:2000',
            'problem_solving' => 'required|string|max:2000',
            'target_market' => 'required|string|max:1000',
            'business_model' => 'nullable|string|max:1000',
            'stage' => 'required|in:idea,prototype,mvp,revenue',
            'funding_needed' => 'nullable|numeric|min:0|max:1000000',
            'funding_usage' => 'nullable|string|max:1000',
            'industry' => 'required|string|max:100',
            'competitive_advantage' => 'nullable|string|max:1000',
            'traction' => 'nullable|string|max:1000',
            'website_url' => 'nullable|url',
            'demo_url' => 'nullable|url',
        ]);

        $user = Auth::user();
        $application = $user->applications()->latest()->first();

        if (!$application || $application->status !== 'draft') {
            return redirect()->route('entrepreneur.dashboard')
                ->with('error', 'Application cannot be updated at this time.');
        }

        $validatedData = $request->only([
            'company_name', 'idea_description', 'problem_solving', 'target_market',
            'business_model', 'stage', 'funding_needed', 'funding_usage',
            'industry', 'competitive_advantage', 'traction', 'website_url', 'demo_url'
        ]);

        $application->update($validatedData);

        return redirect()->route('entrepreneur.dashboard')
            ->with('success', 'Your application has been updated successfully!');
    }

    /**
     * Show profile
     */
    public function profile()
    {
        $user = Auth::user();
        return view('entrepreneur.profile', compact('user'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'country' => 'required|string|max:100',
            'city' => 'nullable|string|max:100',
            'bio' => 'nullable|string|max:1000',
            'linkedin_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'website_url' => 'nullable|url',
        ]);

        $validatedData = $request->only([
            'name', 'email', 'phone', 'country', 'city', 'bio',
            'linkedin_url', 'twitter_url', 'website_url'
        ]);

        Auth::user()->update($validatedData);

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Show team applications for entrepreneur's company
     */
    public function teamApplications()
    {
        $user = Auth::user();
        
        // Get the entrepreneur's company
        $company = Company::where('founder_id', $user->id)->first();
        
        if (!$company) {
            return redirect()->route('entrepreneur.dashboard')
                ->with('error', 'You need to have an approved application first.');
        }

        // Get team applications for this company
        $teamApplications = TeamApplication::where('company_id', $company->id)
            ->with(['user', 'company'])
            ->latest()
            ->paginate(10);

        return view('entrepreneur.team-applications', compact('teamApplications', 'company'));
    }

    /**
     * Update team application status
     */
    public function updateTeamApplicationStatus(Request $request, TeamApplication $teamApplication)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
            'message' => 'nullable|string|max:500',
        ]);

        // Check if the entrepreneur owns this company
        $user = Auth::user();
        if ($teamApplication->company->founder_id !== $user->id) {
            return back()->with('error', 'Unauthorized action.');
        }

        $teamApplication->update([
            'status' => $request->status,
            'response_message' => $request->message,
            'responded_at' => now(),
        ]);

        // Send email notification to the applicant
        try {
            $emailData = [
                'applicant' => $teamApplication->user,
                'company' => $teamApplication->company,
                'application' => $teamApplication,
                'status' => $request->status,
                'message' => $request->message,
            ];

            Mail::to($teamApplication->user->email)->send(
                new \App\Mail\TeamApplicationStatusUpdate($emailData)
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send team application status update email: ' . $e->getMessage());
        }

        $statusMessage = match($request->status) {
            'accepted' => 'Team application accepted successfully! The applicant has been notified.',
            'rejected' => 'Team application rejected. The applicant has been notified.',
            'pending' => 'Team application status updated to pending.',
            default => 'Team application updated successfully.'
        };

        return back()->with('success', $statusMessage);
    }

    /**
     * Show company management page
     */
    public function company()
    {
        $user = Auth::user();
        $company = Company::where('founder_id', $user->id)->first();
        
        if (!$company) {
            return redirect()->route('entrepreneur.dashboard')
                ->with('error', 'You need to have an approved application first.');
        }

        $company->load(['investments.investor', 'teamApplications.user']);
        
        return view('entrepreneur.company', compact('company'));
    }

    /**
     * Update company revenue information
     */
    public function updateRevenue(Request $request)
    {
        $request->validate([
            'monthly_revenue' => 'nullable|numeric|min:0',
            'annual_revenue' => 'nullable|numeric|min:0',
            'revenue_growth_rate' => 'nullable|numeric|min:-100|max:1000',
        ]);

        $user = Auth::user();
        $company = Company::where('founder_id', $user->id)->first();
        
        if (!$company) {
            return back()->with('error', 'Company not found.');
        }

        $company->update([
            'monthly_revenue' => $request->monthly_revenue,
            'annual_revenue' => $request->annual_revenue,
            'revenue_growth_rate' => $request->revenue_growth_rate,
            'revenue_updated_at' => now(),
        ]);

        return back()->with('success', 'Revenue information updated successfully!');
    }

    /**
     * Upload company documents
     */
    public function uploadDocuments(Request $request)
    {
        $user = Auth::user();
        $company = Company::where('founder_id', $user->id)->first();
        
        if (!$company) {
            return back()->with('error', 'Company not found.');
        }

        $request->validate([
            'document_type' => 'required|in:financial,legal,business',
            'document_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'document' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // 10MB max
            'requires_action' => 'boolean',
        ]);

        $file = $request->file('document');
        $filename = time() . '_' . Str::slug($request->document_name) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents/' . $company->id, $filename, 'public');
        
        // Create document record (no specific investor - super admin handles everything)
        $document = Document::create([
            'company_id' => $company->id,
            'uploaded_by' => $user->id,
            'name' => $request->document_name,
            'original_filename' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $request->document_type,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'requires_action' => $request->boolean('requires_action'),
            'specific_investor_id' => null, // No longer targeting specific investors
            'description' => $request->description,
            'status' => $request->boolean('requires_action') ? 'pending' : 'completed',
        ]);

        // Send email notification to super admin only if document requires action
        if ($document->requires_action) {
            try {
                $superAdmin = User::where('role', 'super_admin')->first();
                if ($superAdmin) {
                    Mail::to($superAdmin->email)->send(
                        new \App\Mail\DocumentActionRequired([
                            'document' => $document,
                            'company' => $company,
                            'entrepreneur' => $user,
                        ])
                    );
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send document action required email: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Document uploaded successfully!' . 
            ($document->requires_action ? ' Kollint Ventures has been notified and will handle the documentation.' : ''));
    }

    /**
     * Show entrepreneur's documents
     */
    public function documents()
    {
        $user = Auth::user();
        $company = Company::where('founder_id', $user->id)->first();
        
        if (!$company) {
            return redirect()->route('entrepreneur.dashboard')
                ->with('error', 'You need to have an approved application first.');
        }

        $documents = $company->documents()
            ->with(['specificInvestor', 'uploadedBy'])
            ->orderBy('file_type')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('entrepreneur.documents', compact('documents', 'company'));
    }

    /**
     * Upload a new version of a document
     */
    public function uploadDocumentVersion(Request $request, Document $document)
    {
        $user = Auth::user();
        
        // Verify user owns this company
        if ($document->company->founder_id !== $user->id) {
            return back()->with('error', 'Unauthorized access to this document.');
        }

        $request->validate([
            'document_file' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'upload_description' => 'required|string|max:500',
        ]);

        $file = $request->file('document_file');
        $filename = 'entrepreneur_v' . time() . '_' . $document->id . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents/' . $document->company_id . '/versions', $filename, 'public');

        // Update document with new version
        $document->update([
            'current_version_path' => $path,
            'last_uploaded_by' => $user->id,
            'last_upload_description' => $request->upload_description,
            'entrepreneur_signed_at' => now(),
            'entrepreneur_signed_path' => $path,
        ]);

        // Send notification to super admin only
        try {
            $superAdmin = User::where('role', 'super_admin')->first();
            if ($superAdmin) {
                Mail::to($superAdmin->email)->send(
                    new \App\Mail\DocumentUpdated([
                        'document' => $document,
                        'company' => $document->company,
                        'uploader' => $user,
                        'description' => $request->upload_description,
                    ])
                );
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send document update notification: ' . $e->getMessage());
        }

        return back()->with('success', 'Document updated successfully! Kollint Ventures has been notified.');
    }

    /**
     * Show investments received
     */
    public function investments()
    {
        $user = Auth::user();
        $company = Company::where('founder_id', $user->id)->first();
        
        if (!$company) {
            return redirect()->route('entrepreneur.dashboard')
                ->with('error', 'You need to have an approved application first.');
        }

        $investments = Investment::where('company_id', $company->id)
            ->with('investor')
            ->latest()
            ->paginate(10);

        return view('entrepreneur.investments', compact('investments', 'company'));
    }
}
