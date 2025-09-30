<?php

namespace App\Http\Controllers;

use App\Models\Investment;
use App\Models\InvestmentAllocation;
use App\Models\Company;
use App\Models\CompanySharePrice;
use App\Models\ProgramDonation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class SuperAdminInvestmentController extends Controller
{
    /**
     * Show investment management dashboard
     */
    public function index()
    {
        $pendingDeposits = Investment::where('type', 'general_deposit')
            ->where('status', 'pending')
            ->with(['investor', 'allocations.company'])
            ->orderBy('investment_date', 'desc')
            ->paginate(10);

        $allocatedDeposits = Investment::where('type', 'general_deposit')
            ->where('status', 'allocated')
            ->with(['investor', 'allocations.company'])
            ->orderBy('investment_date', 'desc')
            ->paginate(10);

        $totalPendingAmount = Investment::where('type', 'general_deposit')
            ->where('status', 'pending')
            ->sum('amount');

        $totalAllocatedAmount = Investment::where('type', 'general_deposit')
            ->where('status', 'allocated')
            ->sum('amount');

        return view('super-admin.investments.index', compact(
            'pendingDeposits',
            'allocatedDeposits',
            'totalPendingAmount',
            'totalAllocatedAmount'
        ));
    }

    /**
     * Show allocation form for a specific deposit
     */
    public function showAllocation(Investment $investment)
    {
        if (!$investment->isGeneralDeposit()) {
            return redirect()->route('super-admin.investments.index')
                ->with('error', 'This investment is not a general deposit.');
        }

        $companies = Company::where('status', 'active')
            ->where('is_public', true)
            ->with('sharePrices')
            ->get();

        $existingAllocations = $investment->allocations()->with('company')->get();
        $remainingAmount = $investment->getRemainingAmount();

        return view('super-admin.investments.allocate', compact(
            'investment',
            'companies',
            'existingAllocations',
            'remainingAmount'
        ));
    }

    /**
     * Process investment allocation
     */
    public function allocateInvestment(Request $request, Investment $investment)
    {
        $request->validate([
            'allocations' => 'required|array|min:1',
            'allocations.*.company_id' => 'required|exists:companies,id',
            'allocations.*.amount' => 'required|numeric|min:100',
            'allocations.*.shares' => 'required|integer|min:1',
            'allocations.*.share_price' => 'required|numeric|min:0.01',
            'allocation_notes' => 'nullable|string|max:1000',
        ]);

        $totalAllocationAmount = collect($request->allocations)->sum('amount');
        $remainingAmount = $investment->getRemainingAmount();

        if ($totalAllocationAmount > $remainingAmount) {
            return back()->with('error', 'Total allocation amount exceeds remaining investment amount.');
        }

        DB::transaction(function () use ($request, $investment) {
            foreach ($request->allocations as $allocation) {
                // Create allocation record
                InvestmentAllocation::create([
                    'investment_id' => $investment->id,
                    'company_id' => $allocation['company_id'],
                    'allocated_amount' => $allocation['amount'],
                    'shares_allocated' => $allocation['shares'],
                    'share_price_at_allocation' => $allocation['share_price'],
                    'allocated_at' => now(),
                    'allocated_by' => Auth::id(),
                    'allocation_notes' => $request->allocation_notes,
                ]);

                // Update company share price if needed
                $company = Company::find($allocation['company_id']);
                $currentPrice = $company->getCurrentSharePrice();
                
                if (!$currentPrice || $currentPrice->share_price != $allocation['share_price']) {
                    CompanySharePrice::create([
                        'company_id' => $allocation['company_id'],
                        'share_price' => $allocation['share_price'],
                        'effective_date' => now()->toDateString(),
                        'notes' => 'Updated during investment allocation',
                        'updated_by' => Auth::id(),
                    ]);
                }
            }

            // Update investment status if fully allocated
            if ($investment->getRemainingAmount() <= 0) {
                $investment->update(['status' => 'allocated']);
            }
        });

        // Send notification email to investor
        try {
            Mail::to($investment->investor->email)->send(
                new \App\Mail\InvestmentAllocatedNotification([
                    'investment' => $investment->load('allocations.company'),
                    'investor' => $investment->investor,
                ])
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send allocation notification: ' . $e->getMessage());
        }

        return redirect()->route('super-admin.investments.index')
            ->with('success', 'Investment allocated successfully! Investor has been notified.');
    }

    /**
     * Show company share price management
     */
    public function sharePrices()
    {
        $companies = Company::where('status', 'active')
            ->with(['sharePrices' => function($query) {
                $query->orderBy('effective_date', 'desc')->limit(5);
            }])
            ->paginate(15);

        return view('super-admin.investments.share-prices', compact('companies'));
    }

    /**
     * Update company share price
     */
    public function updateSharePrice(Request $request, Company $company)
    {
        $request->validate([
            'share_price' => 'required|numeric|min:0.01',
            'effective_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        CompanySharePrice::create([
            'company_id' => $company->id,
            'share_price' => $request->share_price,
            'effective_date' => $request->effective_date,
            'notes' => $request->notes,
            'updated_by' => Auth::id(),
        ]);

        return back()->with('success', 'Share price updated successfully.');
    }

    /**
     * Show donations dashboard
     */
    public function donations()
    {
        $donations = ProgramDonation::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $donationStats = [
            'total_aidia_talks' => ProgramDonation::where('program_type', 'aidia_talks')->sum('amount'),
            'total_general' => ProgramDonation::where('program_type', 'general_program')->sum('amount'),
            'total_all' => ProgramDonation::sum('amount'),
            'count_donors' => ProgramDonation::distinct('user_id')->count(),
        ];

        return view('super-admin.investments.donations', compact('donations', 'donationStats'));
    }

    /**
     * Investment analytics
     */
    public function analytics()
    {
        $totalInvestments = Investment::where('type', 'general_deposit')->sum('amount');
        $totalAllocated = InvestmentAllocation::sum('allocated_amount');
        $totalCurrentValue = InvestmentAllocation::with('company')->get()->sum(function($allocation) {
            return $allocation->getCurrentValue();
        });

        $growthPercentage = $totalAllocated > 0 ? (($totalCurrentValue - $totalAllocated) / $totalAllocated) * 100 : 0;

        $companyPerformance = Company::whereHas('investmentAllocations')
            ->with(['investmentAllocations', 'sharePrices'])
            ->get()
            ->map(function($company) {
                $allocations = $company->investmentAllocations;
                $totalAllocated = $allocations->sum('allocated_amount');
                $currentValue = $allocations->sum(function($allocation) {
                    return $allocation->getCurrentValue();
                });
                $growth = $totalAllocated > 0 ? (($currentValue - $totalAllocated) / $totalAllocated) * 100 : 0;

                return [
                    'company' => $company,
                    'total_allocated' => $totalAllocated,
                    'current_value' => $currentValue,
                    'growth_percentage' => $growth,
                    'total_shares' => $allocations->sum('shares_allocated'),
                ];
            })
            ->sortByDesc('growth_percentage');

        return view('super-admin.investments.analytics', compact(
            'totalInvestments',
            'totalAllocated',
            'totalCurrentValue',
            'growthPercentage',
            'companyPerformance'
        ));
    }
}
