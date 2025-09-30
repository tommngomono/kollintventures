<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Application;
use App\Models\Company;
use App\Models\Document;
use App\Models\TeamApplication;
use App\Models\CompanyValuation;
use App\Models\Talk;
use App\Models\Exhibition;
use App\Models\ExhibitionProject;
use App\Mail\AdminCommunication;
use App\Mail\ApplicationStatusUpdate;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
{{ ... }}
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'entrepreneurs' => User::where('role', 'entrepreneur')->count(),
            'investors' => User::where('role', 'investor')->count(),
            'skilled_personnel' => User::where('role', 'skilled_personnel')->count(),
            'verified_users' => User::where('is_verified', true)->count(),
            'unverified_users' => User::where('is_verified', false)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Show all users
     */
    public function users()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    /**
     * Show applications
     */
    public function applications()
    {
        $applications = Application::with(['user', 'company'])
            ->latest()
            ->paginate(20);
            
        return view('admin.applications', compact('applications'));
    }

    /**
     * Review application
     */
    public function reviewApplication(Application $application)
    {
        return view('admin.applications.review', compact('application'));
    }

    /**
     * Update application status
     */
    public function updateApplication(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'feedback' => 'nullable|string|max:1000',
            'stage' => 'nullable|in:idea,implementation,scaling',
        ]);

        $oldStatus = $application->status;
        
        $application->update([
            'status' => $request->status,
            'admin_feedback' => $request->feedback,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        // Update company stage if provided and application is approved
        if ($request->status === 'approved' && $request->stage && $application->company) {
            $application->company->update([
                'stage' => $request->stage,
                'is_public' => true, // Make company public when approved
                'status' => 'active'
            ]);
        }

        // Send email notification to entrepreneur
        if ($oldStatus !== $request->status) {
            $this->sendApplicationStatusEmail($application);
        }

        return back()->with('success', 'Application updated successfully!');
    }

    /**
     * Send application status email
     */
    private function sendApplicationStatusEmail(Application $application)
    {
        try {
            $emailData = [
                'user' => $application->user,
                'application' => $application,
                'company' => $application->company,
                'status' => $application->status,
            ];

            Mail::send('emails.application-status', $emailData, function ($mail) use ($application) {
                $mail->to($application->user->email, $application->user->name)
                     ->subject('Application Status Update - Kollint Ventures')
                     ->from(config('mail.from.address'), 'Kollint Ventures');
            });
        } catch (\Exception $e) {
            // Log error but don't fail the application update
            \Log::error('Failed to send application status email: ' . $e->getMessage());
        }
    }

    /**
     * Show companies
     */
    public function companies()
    {
        $companies = Company::with('founder')->latest()->paginate(20);
        return view('admin.companies', compact('companies'));
    }

    /**
     * Update company stage
     */
    public function updateCompanyStage(Request $request, Company $company)
    {
        $request->validate([
            'stage' => 'required|in:idea,implementation,scaling',
            'is_public' => 'boolean',
            'status' => 'required|in:active,inactive,completed',
        ]);

        $company->update([
            'stage' => $request->stage,
            'is_public' => $request->boolean('is_public'),
            'status' => $request->status,
        ]);

        return back()->with('success', 'Company updated successfully!');
    }

    /**
     * Show communications page
     */
    public function communications()
    {
        $userCounts = [
            'all' => User::count(),
            'entrepreneurs' => User::where('role', 'entrepreneur')->count(),
            'investors' => User::where('role', 'investor')->count(),
            'skilled_personnel' => User::where('role', 'skilled_personnel')->count(),
            'verified' => User::where('is_verified', true)->count(),
            'unverified' => User::where('is_verified', false)->count(),
        ];

        return view('admin.communications', compact('userCounts'));
    }

    /**
     * Send communication email
     */
    public function sendCommunication(Request $request)
    {
        \Log::info('Communication form submitted', $request->all());
        
        $request->validate([
            'recipient_groups' => 'required|array|min:1',
            'recipient_groups.*' => 'in:all,entrepreneurs,investors,skilled_personnel,verified,unverified',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            $users = collect();
            
            foreach ($request->recipient_groups as $group) {
                switch ($group) {
                    case 'all':
                        $users = $users->merge(User::all());
                        break;
                    case 'entrepreneurs':
                        $users = $users->merge(User::where('role', 'entrepreneur')->get());
                        break;
                    case 'investors':
                        $users = $users->merge(User::where('role', 'investor')->get());
                        break;
                    case 'skilled_personnel':
                        $users = $users->merge(User::where('role', 'skilled_personnel')->get());
                        break;
                    case 'verified':
                        $users = $users->merge(User::where('is_verified', true)->get());
                        break;
                    case 'unverified':
                        $users = $users->merge(User::where('is_verified', false)->get());
                        break;
                }
            }

            // Remove duplicates
            $users = $users->unique('id');
            
            $senderName = auth()->user()->name;
            $subject = $request->subject;
            $emailContent = $request->message;

            foreach ($users as $user) {
                try {
                    Mail::to($user->email, $user->name)->send(
                        new AdminCommunication($user, $subject, $emailContent, $senderName)
                    );
                } catch (\Exception $emailError) {
                    \Log::error("Failed to send email to {$user->email}: " . $emailError->getMessage());
                    // Continue with other users even if one fails
                }
            }

            return back()->with('success', "Email sent successfully to {$users->count()} users.");
            
        } catch (\Exception $e) {
            \Log::error('Email sending failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to send emails: ' . $e->getMessage());
        }
    }


    /**
     * Show individual application details for review
     */
    public function showApplicationDetails(Application $application)
    {
        $application->load(['user', 'company']);
        return view('admin.application-review', compact('application'));
    }

    /**
     * Update application decision and feedback
     */
    public function updateApplicationDetails(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'stage' => 'nullable|in:idea,implementation,scaling',
            'feedback' => 'nullable|string|max:2000',
            'investment_percentage' => 'nullable|numeric|min:1|max:49',
            'min_investment' => 'nullable|numeric|min:100',
        ]);

        $oldStatus = $application->status;
        
        \Log::info('Application status check', [
            'old_status' => $oldStatus,
            'new_status' => $request->status,
            'should_create_company' => ($request->status === 'approved' && $oldStatus !== 'approved')
        ]);
        
        // Update application
        $application->update([
            'status' => $request->status,
            'stage' => $request->stage,
            'feedback' => $request->feedback,
            'investment_percentage' => $request->investment_percentage,
            'min_investment' => $request->min_investment,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        // If approved, create or update company
        if ($request->status === 'approved') {
            try {
                \Log::info('Creating company for application', [
                    'application_id' => $application->id,
                    'user_id' => $application->user_id,
                    'company_name' => $application->company_name
                ]);

                $company = Company::updateOrCreate(
                    ['founder_id' => $application->user_id],
                    [
                        'application_id' => $application->id,
                        'founder_id' => $application->user_id,
                        'name' => $application->company_name,
                        'slug' => \Illuminate\Support\Str::slug($application->company_name),
                        'description' => $application->idea_description,
                        'industry' => $application->industry,
                        'stage' => $request->stage,
                        'status' => 'active',
                        'is_public' => true,
                        'location' => $application->user->country ?? $application->user->city ?? 'Kenya',
                        'founded_date' => now()->toDateString(),
                        'funding_goal' => $application->funding_needed,
                        'website_url' => $application->website_url,
                        'investment_percentage' => $request->investment_percentage,
                        'min_investment' => $request->min_investment,
                    ]
                );

                \Log::info('Company created successfully', [
                    'company_id' => $company->id,
                    'company_name' => $company->name
                ]);

                // Link application to company
                $application->update(['company_id' => $company->id]);
                
                \Log::info('Application linked to company', [
                    'application_id' => $application->id,
                    'company_id' => $company->id
                ]);

            } catch (\Exception $e) {
                \Log::error('Failed to create company', [
                    'error' => $e->getMessage(),
                    'application_id' => $application->id,
                    'trace' => $e->getTraceAsString()
                ]);
                
                return back()->with('error', 'Application approved but failed to create company: ' . $e->getMessage());
            }
        }

        // Send email notification to entrepreneur
        try {
            $emailData = [
                'user' => $application->user,
                'application' => $application,
                'status' => $request->status,
                'feedback' => $request->feedback,
                'company_stage' => $request->stage,
            ];

            Mail::to($application->user->email)->send(
                new ApplicationStatusUpdate($emailData)
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send application status email: ' . $e->getMessage());
        }

        $statusMessage = match($request->status) {
            'approved' => 'Application approved successfully! Company has been created and entrepreneur notified.',
            'rejected' => 'Application rejected. Entrepreneur has been notified with feedback.',
            'pending' => 'Application status updated to pending.',
            default => 'Application updated successfully.'
        };

        return back()->with('success', $statusMessage);
    }

    /**
     * Show admin settings page
     */
    public function settings()
    {
        return view('admin.settings');
    }

    /**
     * Update admin password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully!');
    }

    /**
     * Show individual company details
     */
    public function showCompany(Company $company)
    {
        $company->load([
            'founder', 
            'application', 
            'teamApplications.user',
            'documents' => function($query) {
                $query->orderBy('file_type')->orderBy('created_at', 'desc');
            },
            'investments.investor'
        ]);
        return view('admin.company-details', compact('company'));
    }

    /**
     * Show all team applications
     */
    public function teamApplications()
    {
        $teamApplications = TeamApplication::with(['user', 'company', 'company.founder'])
            ->latest()
            ->paginate(15);

        return view('admin.team-applications', compact('teamApplications'));
    }

    /**
     * Update team application status (admin override)
     */
    public function updateTeamApplicationStatus(Request $request, TeamApplication $teamApplication)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $teamApplication->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            'admin_reviewed_at' => now(),
            'admin_reviewed_by' => auth()->id(),
        ]);

        // Send email notification to the applicant
        try {
            $emailData = [
                'applicant' => $teamApplication->user,
                'company' => $teamApplication->company,
                'application' => $teamApplication,
                'status' => $request->status,
                'message' => $request->admin_notes,
            ];

            Mail::to($teamApplication->user->email)->send(
                new \App\Mail\TeamApplicationStatusUpdate($emailData)
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send team application status update email: ' . $e->getMessage());
        }

        $statusMessage = match($request->status) {
            'accepted' => 'Team application approved successfully! The applicant has been notified.',
            'rejected' => 'Team application rejected. The applicant has been notified.',
            'pending' => 'Team application status updated to pending.',
            default => 'Team application updated successfully.'
        };

        return back()->with('success', $statusMessage);
    }

    /**
     * Show documents requiring admin signature
     */
    public function documents()
    {
        $documents = Document::where('requires_action', true)
            ->where('status', '!=', 'completed')
            ->with(['company.founder', 'uploadedBy', 'specificInvestor'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.documents', compact('documents'));
    }

    /**
     * Sign a document as admin
     */
    public function signDocument(Request $request, Document $document)
    {
        $request->validate([
            'signed_document' => 'required|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $file = $request->file('signed_document');
        $filename = 'admin_signed_' . $document->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents/' . $document->company_id . '/signed', $filename, 'public');

        // Update document with admin signature
        $document->update([
            'admin_signed_path' => $path,
            'admin_signed_at' => now(),
            'status' => $document->isFullySigned() ? 'completed' : 'signed_by_admin',
            'completed_at' => $document->isFullySigned() ? now() : null,
        ]);

        // Send email notifications
        try {
            // Notify entrepreneur
            Mail::to($document->company->founder->email)->send(
                new \App\Mail\DocumentSigned([
                    'document' => $document,
                    'company' => $document->company,
                    'signer' => auth()->user(),
                    'signer_type' => 'admin',
                    'completed' => $document->status === 'completed',
                ])
            );

            // Notify investor if document is completed
            if ($document->status === 'completed' && $document->specific_investor_id) {
                Mail::to($document->specificInvestor->email)->send(
                    new \App\Mail\DocumentSigned([
                        'document' => $document,
                        'company' => $document->company,
                        'signer' => auth()->user(),
                        'signer_type' => 'admin',
                        'completed' => true,
                    ])
                );
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send document signed notification: ' . $e->getMessage());
        }

        return back()->with('success', 'Document signed successfully! All parties have been notified.');
    }

    /**
     * Upload a new version of a document (admin signed)
     */
    public function uploadDocumentVersion(Request $request, Document $document)
    {
        $request->validate([
            'document_file' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'upload_description' => 'required|string|max:500',
        ]);

        $file = $request->file('document_file');
        $filename = 'admin_v' . time() . '_' . $document->id . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents/' . $document->company_id . '/versions', $filename, 'public');

        // Update document with new version
        $document->update([
            'current_version_path' => $path,
            'last_uploaded_by' => auth()->id(),
            'last_upload_description' => $request->upload_description,
            'admin_signed_at' => now(),
            'admin_signed_path' => $path,
            'status' => $document->isFullySigned() ? 'completed' : 'signed_by_admin',
            'completed_at' => $document->isFullySigned() ? now() : null,
        ]);

        // Send notifications
        try {
            // Notify entrepreneur
            Mail::to($document->company->founder->email)->send(
                new \App\Mail\DocumentUpdated([
                    'document' => $document,
                    'company' => $document->company,
                    'uploader' => auth()->user(),
                    'description' => $request->upload_description,
                ])
            );

            // Notify investor if applicable
            if ($document->specific_investor_id) {
                Mail::to($document->specificInvestor->email)->send(
                    new \App\Mail\DocumentUpdated([
                        'document' => $document,
                        'company' => $document->company,
                        'uploader' => auth()->user(),
                        'description' => $request->upload_description,
                    ])
                );
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send document update notification: ' . $e->getMessage());
        }

        return back()->with('success', 'Document uploaded successfully! All parties have been notified.');
    }

    /**
     * Send feedback on a document to entrepreneur
     */
    public function sendDocumentFeedback(Request $request, Document $document)
    {
        $request->validate([
            'feedback' => 'required|string|max:1000',
        ]);

        // Update document with feedback
        $document->update([
            'admin_feedback' => $request->feedback,
            'feedback_sent_at' => now(),
        ]);

        // Send email to entrepreneur
        try {
            Mail::to($document->company->founder->email)->send(
                new \App\Mail\DocumentFeedback([
                    'document' => $document,
                    'company' => $document->company,
                    'feedback' => $request->feedback,
                    'admin' => auth()->user(),
                ])
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send document feedback email: ' . $e->getMessage());
        }

        return back()->with('success', 'Feedback sent successfully! The entrepreneur has been notified.');
    }

    /**
     * Update company valuation
     */
    public function updateCompanyValuation(Request $request, Company $company)
    {
        $request->validate([
            'valuation_amount' => 'required|numeric|min:1000',
            'supporting_document' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'valuation_notes' => 'nullable|string|max:1000',
        ]);

        // Handle file upload
        $file = $request->file('supporting_document');
        $filename = 'valuation_' . time() . '_' . $company->id . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('valuations/' . $company->id, $filename, 'public');

        // Calculate new share price
        $sharePrice = $request->valuation_amount / $company->total_shares;

        // Create valuation record
        $valuation = CompanyValuation::create([
            'company_id' => $company->id,
            'valuation_amount' => $request->valuation_amount,
            'share_price' => $sharePrice,
            'total_shares' => $company->total_shares,
            'available_shares' => $company->available_shares,
            'valuation_notes' => $request->valuation_notes,
            'supporting_document_path' => $path,
            'supporting_document_name' => $file->getClientOriginalName(),
            'valuation_type' => 'update',
            'valued_by' => auth()->id(),
            'effective_date' => now(),
        ]);

        // Update company with new valuation
        $company->update([
            'current_valuation' => $request->valuation_amount,
            'share_price' => $sharePrice,
            'last_valuation_update' => now(),
            'last_valuation_by' => auth()->id(),
        ]);

        // Send notification to founder
        try {
            Mail::to($company->founder->email)->send(
                new \App\Mail\CompanyValuationUpdated([
                    'company' => $company,
                    'valuation' => $valuation,
                    'admin' => auth()->user(),
                ])
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send valuation update notification: ' . $e->getMessage());
        }

        return back()->with('success', 'Company valuation updated successfully! The founder has been notified.');
    }

    /**
     * Update company basic information
     */
    public function updateCompanyBasic(Request $request, Company $company)
    {
        $request->validate([
            'stage' => 'required|in:idea,implementation,scaling',
            'status' => 'required|in:active,inactive,completed',
            'is_public' => 'nullable|boolean',
        ]);

        $company->update([
            'stage' => $request->stage,
            'status' => $request->status,
            'is_public' => $request->has('is_public'),
        ]);

        return back()->with('success', 'Company information updated successfully!');
    }

    /**
     * Update company share structure
     */
    public function updateCompanyShares(Request $request, Company $company)
    {
        $request->validate([
            'total_shares' => 'required|integer|min:1000',
            'available_shares' => 'required|integer|min:100',
            'share_price' => 'required|numeric|min:0.01',
            'supporting_document' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Validate that available shares don't exceed 49% of total
        $maxAvailableShares = floor($request->total_shares * 0.49);
        if ($request->available_shares > $maxAvailableShares) {
            return back()->with('error', 'Available shares cannot exceed 49% of total shares (' . number_format($maxAvailableShares) . ' shares).');
        }

        // Handle file upload if provided
        $documentPath = null;
        $documentName = null;
        if ($request->hasFile('supporting_document')) {
            $file = $request->file('supporting_document');
            $filename = 'shares_' . time() . '_' . $company->id . '.' . $file->getClientOriginalExtension();
            $documentPath = $file->storeAs('share-structures/' . $company->id, $filename, 'public');
            $documentName = $file->getClientOriginalName();
        }

        // Calculate new valuation based on share price and total shares
        $newValuation = $request->share_price * $request->total_shares;

        // Update company share structure
        $company->update([
            'total_shares' => $request->total_shares,
            'available_shares' => $request->available_shares,
            'share_price' => $request->share_price,
            'current_valuation' => $newValuation,
            'last_valuation_update' => now(),
            'last_valuation_by' => auth()->id(),
        ]);

        // Create share structure record if document provided
        if ($documentPath) {
            CompanyValuation::create([
                'company_id' => $company->id,
                'valuation_amount' => $newValuation,
                'share_price' => $request->share_price,
                'total_shares' => $request->total_shares,
                'available_shares' => $request->available_shares,
                'valuation_notes' => $request->notes,
                'supporting_document_path' => $documentPath,
                'supporting_document_name' => $documentName,
                'valuation_type' => 'share_structure_update',
                'valued_by' => auth()->id(),
                'effective_date' => now(),
            ]);
        }

        return back()->with('success', 'Share structure updated successfully!');
    }

    /**
     * Show individual company details
     */
    public function companyDetails(Company $company)
    {
        $company->load([
            'founder', 
            'application', 
            'teamApplications.user',
            'documents' => function($query) {
                $query->orderBy('file_type')->orderBy('created_at', 'desc');
            },
            'investments.investor',
            'valuations' => function($query) {
                $query->orderBy('effective_date', 'desc');
            },
            'lastValuationBy'
        ]);
        
        return view('admin.company-details', compact('company'));
    }

    /**
     * Show talks management page
     */
    public function talks()
    {
        $talks = Talk::with('creator')
            ->orderBy('scheduled_at', 'desc')
            ->paginate(10);
            
        return view('admin.talks', compact('talks'));
    }

    /**
     * Store a new talk
     */
    public function storeTalk(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'host_name' => 'required|string|max:255',
            'host_title' => 'nullable|string|max:255',
            'host_company' => 'nullable|string|max:255',
            'host_bio' => 'nullable|string',
            'host_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'topic' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'scheduled_at' => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'max_attendees' => 'nullable|integer|min:1',
            'registration_link' => 'nullable|url',
            'tags' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|in:draft,published',
        ]);

        // Handle host image upload
        $hostImagePath = null;
        if ($request->hasFile('host_image')) {
            $hostImagePath = $request->file('host_image')->store('talks/hosts', 'public');
        }

        // Process tags
        $tags = null;
        if ($request->tags) {
            $tags = array_map('trim', explode(',', $request->tags));
        }

        $talk = Talk::create([
            'title' => $request->title,
            'description' => $request->description,
            'host_name' => $request->host_name,
            'host_title' => $request->host_title,
            'host_company' => $request->host_company,
            'host_bio' => $request->host_bio,
            'host_image' => $hostImagePath,
            'topic' => $request->topic,
            'location' => $request->location,
            'scheduled_at' => $request->scheduled_at,
            'duration_minutes' => $request->duration_minutes,
            'max_attendees' => $request->max_attendees,
            'registration_link' => $request->registration_link,
            'tags' => $tags,
            'is_featured' => $request->has('is_featured'),
            'status' => $request->status,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Talk created successfully!');
    }

    /**
     * Show edit talk form
     */
    public function editTalk(Talk $talk)
    {
        return view('admin.talks-edit', compact('talk'));
    }

    /**
     * Update a talk
     */
    public function updateTalk(Request $request, Talk $talk)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'host_name' => 'required|string|max:255',
            'host_title' => 'nullable|string|max:255',
            'host_company' => 'nullable|string|max:255',
            'host_bio' => 'nullable|string',
            'host_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'topic' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'scheduled_at' => 'required|date',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'max_attendees' => 'nullable|integer|min:1',
            'registration_link' => 'nullable|url',
            'tags' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|in:draft,published,completed,cancelled',
        ]);

        // Handle host image upload
        $hostImagePath = $talk->host_image;
        if ($request->hasFile('host_image')) {
            // Delete old image if exists
            if ($talk->host_image) {
                Storage::disk('public')->delete($talk->host_image);
            }
            $hostImagePath = $request->file('host_image')->store('talks/hosts', 'public');
        }

        // Process tags
        $tags = null;
        if ($request->tags) {
            $tags = array_map('trim', explode(',', $request->tags));
        }

        $talk->update([
            'title' => $request->title,
            'description' => $request->description,
            'host_name' => $request->host_name,
            'host_title' => $request->host_title,
            'host_company' => $request->host_company,
            'host_bio' => $request->host_bio,
            'host_image' => $hostImagePath,
            'topic' => $request->topic,
            'location' => $request->location,
            'scheduled_at' => $request->scheduled_at,
            'duration_minutes' => $request->duration_minutes,
            'max_attendees' => $request->max_attendees,
            'registration_link' => $request->registration_link,
            'tags' => $tags,
            'is_featured' => $request->has('is_featured'),
            'status' => $request->status,
        ]);

        return back()->with('success', 'Talk updated successfully!');
    }

    /**
     * Delete a talk
     */
    public function deleteTalk(Talk $talk)
    {
        // Delete host image if exists
        if ($talk->host_image) {
            Storage::disk('public')->delete($talk->host_image);
        }

        $talk->delete();

        return back()->with('success', 'Talk deleted successfully!');
    }

    /**
     * Show exhibitions management
     */
    public function exhibitions()
    {
        $exhibitions = Exhibition::with('creator')
            ->withCount(['projects', 'approvedProjects', 'pendingProjects'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.exhibitions', compact('exhibitions'));
    }

    /**
     * Store a new exhibition
     */
    public function storeExhibition(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'theme' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'exhibition_date' => 'required|date|after:now',
            'registration_deadline' => 'required|date|before:exhibition_date',
            'max_participants' => 'nullable|integer|min:1',
            'requirements' => 'nullable|string',
            'prizes' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'tags' => 'nullable|string',
            'status' => 'required|in:draft,published,completed,cancelled',
        ]);

        $tags = null;
        if ($request->filled('tags')) {
            $tags = array_map('trim', explode(',', $request->tags));
        }

        Exhibition::create([
            'name' => $request->name,
            'description' => $request->description,
            'theme' => $request->theme,
            'location' => $request->location,
            'exhibition_date' => $request->exhibition_date,
            'registration_deadline' => $request->registration_deadline,
            'max_participants' => $request->max_participants,
            'requirements' => $request->requirements,
            'prizes' => $request->prizes,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'tags' => $tags,
            'is_featured' => $request->has('is_featured'),
            'status' => $request->status,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Exhibition created successfully!');
    }

    /**
     * Show edit exhibition form
     */
    public function editExhibition(Exhibition $exhibition)
    {
        return view('admin.exhibitions-edit', compact('exhibition'));
    }

    /**
     * Update an exhibition
     */
    public function updateExhibition(Request $request, Exhibition $exhibition)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'theme' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'exhibition_date' => 'required|date',
            'registration_deadline' => 'required|date|before:exhibition_date',
            'max_participants' => 'nullable|integer|min:1',
            'requirements' => 'nullable|string',
            'prizes' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'tags' => 'nullable|string',
            'status' => 'required|in:draft,published,completed,cancelled',
        ]);

        $tags = null;
        if ($request->filled('tags')) {
            $tags = array_map('trim', explode(',', $request->tags));
        }

        $exhibition->update([
            'name' => $request->name,
            'description' => $request->description,
            'theme' => $request->theme,
            'location' => $request->location,
            'exhibition_date' => $request->exhibition_date,
            'registration_deadline' => $request->registration_deadline,
            'max_participants' => $request->max_participants,
            'requirements' => $request->requirements,
            'prizes' => $request->prizes,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'tags' => $tags,
            'is_featured' => $request->has('is_featured'),
            'status' => $request->status,
        ]);

        return back()->with('success', 'Exhibition updated successfully!');
    }

    /**
     * Delete an exhibition
     */
    public function deleteExhibition(Exhibition $exhibition)
    {
        $exhibition->delete();
        return back()->with('success', 'Exhibition deleted successfully!');
    }

    /**
     * Show exhibition participants
     */
    public function exhibitionParticipants(Exhibition $exhibition)
    {
        $projects = $exhibition->projects()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.exhibition-participants', compact('exhibition', 'projects'));
    }

    /**
     * Update project status (approve/reject)
     */
    public function updateProjectStatus(Request $request, ExhibitionProject $project)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $project->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        // Send email notification
        try {
            if ($request->status === 'approved') {
                Mail::to($project->participant_email)
                    ->send(new \App\Mail\ExhibitionApplicationApproved($project));
            } else {
                Mail::to($project->participant_email)
                    ->send(new \App\Mail\ExhibitionApplicationRejected($project));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send exhibition status email: ' . $e->getMessage());
        }

        $statusText = $request->status === 'approved' ? 'approved' : 'rejected';
        return back()->with('success', "Project application has been {$statusText} successfully!");
    }
}
