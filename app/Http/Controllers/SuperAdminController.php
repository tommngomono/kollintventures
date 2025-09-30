<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\Investment;
use App\Models\Communication;
use App\Models\TeamApplication;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProjectCommunication;
use App\Mail\FundingNotification;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user() || !auth()->user()->isSuperAdmin()) {
                abort(403, 'Access denied. Super Admin privileges required.');
            }
            return $next($request);
        });
    }

    /**
     * Show super admin dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_projects' => Company::count(),
            'exhibition_projects' => Company::where('is_exhibition_project', true)->count(),
            'total_investments' => Investment::sum('amount'),
            'active_investors' => User::where('role', 'investor')->where('is_active', true)->count(),
            'pending_applications' => Application::where('status', 'pending')->count(),
            'team_applications' => TeamApplication::where('status', 'pending')->count(),
        ];

        $recentProjects = Company::with('founder')
            ->latest()
            ->take(5)
            ->get();

        $recentInvestments = Investment::with(['investor', 'company'])
            ->latest()
            ->take(5)
            ->get();

        $pendingApplications = Application::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('super-admin.dashboard', compact(
            'stats',
            'recentProjects',
            'recentInvestments',
            'pendingApplications'
        ));
    }

    /**
     * Show all projects with management capabilities
     */
    public function projects(Request $request)
    {
        $query = Company::with(['founder', 'investments']);

        // Filters
        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('exhibition')) {
            $query->where('is_exhibition_project', $request->exhibition === 'yes');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('founder', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(15);

        $stages = ['ideation', 'implementation', 'scaling', 'funded'];
        $statuses = ['active', 'inactive', 'suspended'];

        return view('super-admin.projects', compact('projects', 'stages', 'statuses'));
    }

    /**
     * Update project stage and details
     */
    public function updateProject(Request $request, Company $company)
    {
        $request->validate([
            'stage' => 'required|in:ideation,implementation,scaling,funded',
            'status' => 'required|in:active,inactive,suspended',
            'is_exhibition_project' => 'boolean',
            'exhibition_year' => 'nullable|integer|min:2020|max:2030',
            'funding_goal' => 'nullable|numeric|min:0',
            'funding_raised' => 'nullable|numeric|min:0',
            'exhibition_date' => 'nullable|date',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $company->update($request->only([
            'stage',
            'status',
            'is_exhibition_project',
            'exhibition_year',
            'funding_goal',
            'funding_raised',
            'exhibition_date'
        ]));

        // Log the update
        Communication::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $company->founder_id,
            'company_id' => $company->id,
            'type' => 'project_update',
            'subject' => 'Project Status Updated',
            'message' => "Your project '{$company->name}' has been updated:\n" .
                        "Stage: " . ucfirst($company->stage) . "\n" .
                        "Status: " . ucfirst($company->status) . "\n" .
                        ($request->admin_notes ? "Notes: {$request->admin_notes}" : ''),
            'sent_at' => now(),
        ]);

        return back()->with('success', 'Project updated successfully.');
    }

    /**
     * Show communications management
     */
    public function communications()
    {
        $communications = Communication::with(['sender', 'recipient', 'company'])
            ->latest()
            ->paginate(20);

        $entrepreneurs = User::where('role', 'entrepreneur')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $projects = Company::where('is_public', true)
            ->orderBy('name')
            ->get();

        return view('super-admin.communications', compact(
            'communications',
            'entrepreneurs',
            'projects'
        ));
    }

    /**
     * Send communication to individual or groups
     */
    public function sendCommunication(Request $request)
    {
        $request->validate([
            'communication_mode' => 'required|in:individual,group',
            'recipient_id' => 'required_if:communication_mode,individual|exists:users,id',
            'target_groups' => 'required_if:communication_mode,group|array',
            'target_groups.*' => 'in:all,entrepreneur,investor,speaker',
            'company_id' => 'nullable|exists:companies,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
            'type' => 'required|in:project_update,general,announcement',
            'send_email' => 'boolean',
        ]);

        if ($request->communication_mode === 'individual') {
            // Send to individual user
            $communication = Communication::create([
                'sender_id' => Auth::id(),
                'recipient_id' => $request->recipient_id,
                'company_id' => $request->company_id,
                'type' => $request->type,
                'subject' => $request->subject,
                'message' => $request->message,
                'is_broadcast' => false,
                'recipients_count' => 1,
                'sent_at' => now(),
            ]);

            // Send email if requested
            if ($request->send_email) {
                $recipient = User::find($request->recipient_id);
                Mail::to($recipient->email)->send(new ProjectCommunication($communication));
            }

            return back()->with('success', 'Communication sent successfully to ' . $communication->recipient->name);
        } else {
            // Send to groups
            $targetGroups = $request->target_groups;
            
            // Get recipients based on target groups
            $recipientsQuery = User::where('is_active', true);
            
            if (in_array('all', $targetGroups)) {
                // Send to all active users
                $recipients = $recipientsQuery->get();
            } else {
                // Send to specific roles
                $recipients = $recipientsQuery->whereIn('role', $targetGroups)->get();
            }

            if ($recipients->count() === 0) {
                return back()->with('error', 'No recipients found for the selected groups.');
            }

            // Create broadcast communication
            $communication = Communication::create([
                'sender_id' => Auth::id(),
                'recipient_id' => null,
                'company_id' => $request->company_id,
                'type' => $request->type,
                'subject' => $request->subject,
                'message' => $request->message,
                'is_broadcast' => true,
                'target_groups' => $targetGroups,
                'recipients_count' => $recipients->count(),
                'sent_at' => now(),
            ]);

            // Send emails if requested
            if ($request->send_email) {
                foreach ($recipients as $recipient) {
                    Mail::to($recipient->email)->send(new ProjectCommunication($communication));
                }
            }

            $groupNames = in_array('all', $targetGroups) ? 'all users' : implode(', ', $targetGroups);
            return back()->with('success', "Communication sent successfully to {$recipients->count()} recipients in: {$groupNames}");
        }
    }

    /**
     * Show team applications management
     */
    public function teamApplications()
    {
        $applications = TeamApplication::with(['user', 'company', 'reviewer'])
            ->latest()
            ->paginate(20);

        return view('super-admin.team-applications', compact('applications'));
    }

    /**
     * Review team application
     */
    public function reviewTeamApplication(Request $request, TeamApplication $application)
    {
        $request->validate([
            'action' => 'required|in:accept,reject',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        if ($request->action === 'accept') {
            $application->accept(Auth::id(), $request->admin_notes);
        } else {
            $application->reject(Auth::id(), $request->admin_notes);
        }

        // Send notification to applicant
        Communication::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $application->user_id,
            'company_id' => $application->company_id,
            'type' => 'general',
            'subject' => 'Team Application ' . ucfirst($request->action) . 'ed',
            'message' => "Your application to join {$application->company->name} has been {$request->action}ed." .
                        ($request->admin_notes ? "\n\nNotes: {$request->admin_notes}" : ''),
            'sent_at' => now(),
        ]);

        return back()->with('success', "Application {$request->action}ed successfully.");
    }

    /**
     * Show all users management
     */
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        $roles = ['entrepreneur', 'investor', 'speaker', 'admin', 'super_admin'];

        return view('super-admin.users', compact('users', 'roles'));
    }

    /**
     * Update user status or role
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:entrepreneur,investor,speaker,admin,super_admin',
            'is_active' => 'required|boolean',
        ]);

        $user->update($request->only(['role', 'is_active']));

        return back()->with('success', 'User updated successfully.');
    }

    /**
     * Show investment analytics
     */
    public function investments()
    {
        $totalInvestments = Investment::sum('amount');
        $investmentsByMonth = Investment::selectRaw('MONTH(investment_date) as month, SUM(amount) as total')
            ->whereYear('investment_date', date('Y'))
            ->groupBy('month')
            ->pluck('total', 'month');

        $topInvestors = Investment::selectRaw('investor_id, SUM(amount) as total_invested')
            ->with('investor')
            ->groupBy('investor_id')
            ->orderBy('total_invested', 'desc')
            ->take(10)
            ->get();

        $recentInvestments = Investment::with(['investor', 'company'])
            ->latest()
            ->take(20)
            ->get();

        return view('super-admin.investments', compact(
            'totalInvestments',
            'investmentsByMonth',
            'topInvestors',
            'recentInvestments'
        ));
    }

    /**
     * Show super admin settings
     */
    public function settings()
    {
        return view('super-admin.settings');
    }

    /**
     * Update super admin password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}
