<?php
namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Investment;
use App\Models\InvestorInterest;
use App\Models\Document;
use App\Models\User;
use App\Models\Talk;
use App\Models\ProgramDonation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvestorController extends Controller
{
    /**
     * Show investor dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Investment totals
        $totalInvested = $user->investments()->sum('amount');
        $activeInvestments = $user->investments()->where('status', 'completed')->count();
        
        // Calculate current portfolio value using allocation-based calculations
        $investments = $user->investments()->where('status', ['completed', 'allocated'])->get();
        $currentValue = 0;
        foreach ($investments as $investment) {
            if ($investment->isGeneralDeposit() && $investment->allocations->isNotEmpty()) {
                $currentValue += $investment->getCurrentValueFromAllocations();
            } else {
                // Fallback calculation for non-allocated investments
                $monthsSinceInvestment = $investment->investment_date->diffInMonths(now());
                $growth = 1 + (0.10 * ($monthsSinceInvestment / 12)); // 10% annual growth
                $currentValue += $investment->amount * $growth;
            }
        }
        
        $growthPercentage = $totalInvested > 0 ? (($currentValue - $totalInvested) / $totalInvested) * 100 : 0;
        $profitLoss = $currentValue - $totalInvested;
        
        // Dividends (mock data - would come from actual dividend distributions)
        $totalDividends = 0; // This would be calculated from actual dividend records
        
        $recentOpportunities = Company::where('is_public', true)
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->with('founder')
            ->get();

        $myInvestments = $user->investments()
            ->latest()
            ->take(5)
            ->get();

        return view('investor.dashboard', compact(
            'totalInvested',
            'currentValue',
            'growthPercentage',
            'profitLoss',
            'totalDividends',
            'activeInvestments',
            'recentOpportunities',
            'myInvestments'
        ));
    }
    /**
     * Show investment opportunities
     */
    public function opportunities(Request $request)
    {
        $companies = Company::where('is_public', true)
            ->where('status', 'active')
            ->with(['founder', 'application', 'documents'])
            ->latest()
            ->paginate(12);

        // Get unique industries for filter
        $industries = Company::where('is_public', true)
            ->where('status', 'active')
            ->distinct()
            ->pluck('industry')
            ->filter()
            ->sort()
            ->values();

        return view('investor.opportunities', compact('companies', 'industries'));
    }

    /**
     * Show investor portfolio
     */
    public function portfolio()
    {
        $user = Auth::user();
        
        // Get all investments (both company-specific and general deposits)
        $allInvestments = $user->investments()
            ->orderBy('investment_date', 'desc')
            ->get();

        // Separate company investments from general deposits
        $companyInvestments = $allInvestments->where('company_id', '!=', null);
        $generalDeposits = $allInvestments->where('type', 'general_deposit');

        // Calculate current values for each investment
        $investmentsWithValues = $allInvestments->map(function($investment) {
            // For general deposits, use allocation-based calculations if available
            if ($investment->isGeneralDeposit() && $investment->allocations->isNotEmpty()) {
                $currentValue = $investment->getCurrentValueFromAllocations();
                $growthPercentage = $investment->getGrowthPercentageFromAllocations();
            } else {
                // Fallback to simple growth calculation for non-allocated investments
                $monthsSinceInvestment = $investment->investment_date->diffInMonths(now());
                $growth = 1 + (0.10 * ($monthsSinceInvestment / 12)); // 10% annual growth
                $currentValue = $investment->amount * $growth;
                $growthPercentage = (($currentValue - $investment->amount) / $investment->amount) * 100;
            }
            
            return [
                'id' => $investment->id,
                'amount' => $investment->amount,
                'current_value' => $currentValue,
                'growth_percentage' => $growthPercentage,
                'profit_loss' => $currentValue - $investment->amount,
                'investment_date' => $investment->investment_date,
                'status' => $investment->status,
                'type' => $investment->type ?? 'equity',
                'company_id' => $investment->company_id,
                'company_name' => $investment->company ? $investment->company->name : null,
                'is_allocated' => $investment->isGeneralDeposit() && $investment->allocations->isNotEmpty(),
                'allocations_count' => $investment->allocations->count(),
            ];
        });

        $totalInvested = $allInvestments->sum('amount');
        $totalCurrentValue = $investmentsWithValues->sum('current_value');
        $totalGrowth = $totalInvested > 0 ? (($totalCurrentValue - $totalInvested) / $totalInvested) * 100 : 0;

        // Separate totals
        $totalCompanyInvestments = $companyInvestments->sum('amount');
        $totalGeneralDeposits = $generalDeposits->sum('amount');

        return view('investor.portfolio', compact(
            'investmentsWithValues', 
            'totalInvested', 
            'totalCurrentValue', 
            'totalGrowth',
            'totalCompanyInvestments',
            'totalGeneralDeposits'
        ));
    }

    /**
     * Express interest in a company
     */
    public function expressInterest(Request $request, Company $company)
    {
        $user = Auth::user();

        // Check if already interested
        $existingInterest = InvestorInterest::where('investor_id', $user->id)
            ->where('company_id', $company->id)
            ->first();

        if ($existingInterest) {
            return back()->with('info', 'You have already expressed interest in this company.');
        }

        InvestorInterest::create([
            'investor_id' => $user->id,
            'company_id' => $company->id,
            'status' => 'interested',
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Interest expressed successfully! The company will be notified.');
    }

    /**
     * Show investor profile
     */
    public function profile()
    {
        $user = auth()->user();
        return view('investor.profile', compact('user'));
    }

    /**
     * Update investor profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'investment_focus' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:1000',
        ]);

        auth()->user()->update($request->only([
            'name', 'email', 'phone', 'company', 'investment_focus', 'bio'
        ]));

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Show investment programs
     */
    public function programs()
    {
        // Get published Aidia Talks
        $upcomingTalks = Talk::where('status', 'published')
            ->orderBy('scheduled_at', 'desc')
            ->take(5)
            ->get();

        $programs = [
            [
                'id' => 'kollint-program',
                'name' => 'Kollint Accelerator Program',
                'description' => 'Support the main accelerator program that helps African entrepreneurs build and scale their startups.',
                'target_amount' => 500000,
                'raised_amount' => 125000,
                'min_investment' => 1000,
                'benefits' => [
                    'Access to deal flow from accelerated companies',
                    'Quarterly program updates and metrics',
                    'Networking events with entrepreneurs and mentors',
                    'Tax benefits for supporting African entrepreneurship'
                ]
            ],
            [
                'id' => 'aidia-talks',
                'name' => 'Aidia Talks Program',
                'description' => 'Fund our educational speaker series that brings industry experts to inspire and educate African students and entrepreneurs.',
                'target_amount' => 50000,
                'raised_amount' => 18500,
                'min_investment' => 250,
                'benefits' => [
                    'Recognition as program sponsor',
                    'Access to exclusive speaker content',
                    'Networking with industry experts',
                    'Impact reports on student engagement'
                ]
            ],
            [
                'id' => 'mentorship-program',
                'name' => 'Mentorship & Resources Program',
                'description' => 'Support our mentorship network and resource development to provide ongoing guidance to entrepreneurs.',
                'target_amount' => 100000,
                'raised_amount' => 32000,
                'min_investment' => 500,
                'benefits' => [
                    'Opportunity to become a mentor',
                    'Access to program resources and materials',
                    'Direct impact on entrepreneur success rates',
                    'Annual mentor appreciation events'
                ]
            ]
        ];

        return view('investor.programs', compact('programs', 'upcomingTalks'));
    }

    /**
     * Process program investment
     */
    public function investInProgram(Request $request)
    {
        $request->validate([
            'program_id' => 'required|in:kollint-program,aidia-talks,mentorship-program',
            'amount' => 'required|numeric|min:100',
            'message' => 'nullable|string|max:500'
        ]);

        try {
            Investment::create([
                'investor_id' => auth()->id(),
                'program_type' => $request->program_id,
                'amount' => $request->amount,
                'message' => $request->message,
                'status' => 'pending',
                'investment_type' => 'program'
            ]);

            return back()->with('success', 'Thank you for your investment! We will contact you shortly to complete the process.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Show detailed company information for investment decision
     */
    public function companyDetails(Company $company)
    {
        $company->load([
            'founder', 
            'application', 
            'investments', 
            'teamApplications.user',
            'documents' => function($query) {
                $investorId = auth()->id();
                $query->where(function($q) use ($investorId) {
                    $q->whereNull('specific_investor_id')
                      ->orWhere('specific_investor_id', $investorId);
                })->orderBy('file_type')->orderBy('created_at', 'desc');
            }
        ]);
        
        // Check if investor has expressed interest
        $hasInterest = InvestorInterest::where('investor_id', auth()->id())
            ->where('company_id', $company->id)
            ->exists();
            
        // Load company with investments and valuations
        $company->load(['investments.investor', 'valuations' => function($query) {
            $query->latest('effective_date');
        }]);

        // Get current user's investments in this company
        $totalInvestments = $company->investments->where('investor_id', auth()->id());
        $totalInvested = $totalInvestments->sum('amount');
        
        // Since we're not tracking individual shares anymore, we'll calculate based on investment amount
        // This is a simplified calculation - in reality, shares would be managed by Kollint Ventures
        $totalShares = 0;
        $totalEquity = 0;
        
        if ($totalInvested > 0 && $company->current_valuation > 0) {
            // Simplified equity calculation based on investment amount vs company valuation
            $totalEquity = ($totalInvested / $company->current_valuation) * 100;
            // Mock shares calculation (assuming $1 per share for simplicity)
            $totalShares = $totalInvested;
        }

        return view('investor.company-details', compact(
            'company', 
            'hasInterest', 
            'totalInvestments', 
            'totalInvested', 
            'totalShares', 
            'totalEquity'
        ));
    }

    /**
     * Process investment in a company
     */
    public function investInCompany(Request $request, Company $company)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        
        // Create investment record (simplified - no share tracking)
        $investment = Investment::create([
            'investor_id' => $user->id,
            'company_id' => $company->id,
            'amount' => $request->amount,
            'type' => 'equity',
            'investment_notes' => $request->notes,
            'investment_date' => now(),
            'status' => 'pending', // Super admin will approve
        ]);
        
        // Send email notifications
        try {
            // Email to entrepreneur
            $entrepreneurEmailData = [
                'investor' => $user,
                'company' => $company,
                'investment' => $investment,
                'type' => 'new_investment'
            ];
            
            Mail::to($company->founder->email)->send(
                new \App\Mail\InvestmentNotification($entrepreneurEmailData)
            );

            // Email to super admin for approval
            $superAdmin = User::where('role', 'super_admin')->first();
            if ($superAdmin) {
                Mail::to($superAdmin->email)->send(
                    new \App\Mail\InvestmentNotification([
                        'investor' => $user,
                        'company' => $company,
                        'investment' => $investment,
                        'type' => 'investment_pending_approval'
                    ])
                );
            }

        } catch (\Exception $e) {
            \Log::error('Failed to send investment notification emails: ' . $e->getMessage());
        }
            
        return redirect()->route('investor.portfolio')
            ->with('success', 'Investment of KSh ' . number_format($request->amount) . ' submitted successfully! Kollint Ventures will process your investment and handle all documentation.');
    }

    /**
     * Show documents (read-only for investors)
     */
    public function documents()
    {
        $user = auth()->user();
        
        // Get all documents for companies the investor has invested in (read-only)
        $documents = Document::whereHas('company.investments', function($query) use ($user) {
                $query->where('investor_id', $user->id);
            })
            ->with(['company.founder', 'uploadedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('investor.documents', compact('documents'));
    }

    /**
     * Upload document requiring super admin action
     */
    public function uploadDocument(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'document' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'description' => 'nullable|string|max:1000',
        ]);

        $user = auth()->user();
        
        // Store the file
        $file = $request->file('document');
        $filename = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents/investor_uploads', $filename, 'public');
        
        // Create document record
        $document = Document::create([
            'title' => $request->title,
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'uploaded_by' => $user->id,
            'description' => $request->description,
            'requires_action' => true,
            'status' => 'pending',
        ]);

        // Send notification to super admin
        try {
            $superAdmin = User::where('role', 'super_admin')->first();
            if ($superAdmin) {
                Mail::to($superAdmin->email)->send(
                    new \App\Mail\DocumentActionRequired([
                        'document' => $document,
                        'uploader' => $user,
                        'type' => 'investor_upload'
                    ])
                );
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send document notification: ' . $e->getMessage());
        }

        return redirect()->route('investor.documents')
            ->with('success', 'Document uploaded successfully! Kollint Ventures has been notified and will review your submission.');
    }


    /**
     * Support Aidia Talks with donation
     */
    public function supportTalks(Request $request)
    {
        $request->validate([
            'amount' => 'required_without:custom_amount',
            'custom_amount' => 'required_if:amount,custom|nullable|numeric|min:100',
            'message' => 'nullable|string|max:500',
        ]);

        // Determine the actual amount
        $amount = $request->amount === 'custom' ? $request->custom_amount : $request->amount;

        // Record the donation
        ProgramDonation::create([
            'user_id' => auth()->id(),
            'program_type' => 'aidia_talks',
            'amount' => $amount,
            'message' => $request->message,
            'status' => 'completed', // In real implementation, this would be 'pending' until payment is confirmed
            'donated_at' => now(),
        ]);

        // Here you would integrate with payment gateway
        // For now, we'll just record the support as completed
        
        return redirect()->route('investor.programs')
            ->with('success', 'Thank you for supporting Aidia Talks! Your contribution of KSh ' . number_format($amount) . ' will help us bring more expert speakers to our community.');
    }

    /**
     * Make a general investment deposit
     */
    public function makeDeposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        
        // Create a general investment record (no specific company)
        $investment = Investment::create([
            'investor_id' => $user->id,
            'company_id' => null, // General deposit - no specific company
            'amount' => $request->amount,
            'type' => 'general_deposit',
            'status' => 'pending',
            'investment_date' => now(),
            'notes' => $request->notes,
        ]);

        // Send notification to super admin
        try {
            $superAdmin = User::where('role', 'super_admin')->first();
            if ($superAdmin) {
                Mail::to($superAdmin->email)->send(
                    new \App\Mail\GeneralDepositNotification([
                        'investment' => $investment,
                        'investor' => $user,
                    ])
                );
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send deposit notification: ' . $e->getMessage());
        }

        return redirect()->route('investor.portfolio')
            ->with('success', 'Deposit of KSh ' . number_format($request->amount) . ' submitted successfully! Kollint Ventures will manage this investment on your behalf.');
    }

    /**
     * Show investor deposits
     */
    public function deposits()
    {
        $user = auth()->user();
        
        $deposits = $user->investments()
            ->where('type', 'general_deposit')
            ->orderBy('investment_date', 'desc')
            ->paginate(10);

        $totalDeposited = $user->investments()
            ->where('type', 'general_deposit')
            ->sum('amount');

        return view('investor.deposits', compact('deposits', 'totalDeposited'));
    }

}
