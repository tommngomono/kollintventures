@extends('layouts.dashboard')

@section('title', 'Company Details - ' . $company->name)

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                {{ $company->name }}
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Company Details & Document Management
            </p>
        </div>
        <a href="{{ route('admin.companies') }}" style="background: #6c757d; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 500;">
            ← Back to Companies
        </a>
    </div>

    <!-- Company Overview -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; margin-bottom: 25px;">
        <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">Company Overview</h2>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <div>
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 10px;">Description</h3>
                    <p style="color: var(--light-gray); line-height: 1.6;">{{ $company->description }}</p>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Industry</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $company->industry }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Stage</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ ucfirst($company->stage) }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Status</div>
                        <span style="background: {{ $company->status === 'active' ? '#d4edda' : '#f8d7da' }}; 
                                     color: {{ $company->status === 'active' ? '#155724' : '#721c24' }}; 
                                     padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                            {{ ucfirst($company->status) }}
                        </span>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Founded</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $company->created_at->format('M Y') }}</div>
                    </div>
                </div>
            </div>
            
            <div>
                <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
                    <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Founder</h4>
                    <div style="margin-bottom: 10px;">
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Name</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $company->founder->name }}</div>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Email</div>
                        <div style="color: var(--primary-orange); font-size: 14px;">
                            <a href="mailto:{{ $company->founder->email }}" style="text-decoration: none; color: inherit;">
                                {{ $company->founder->email }}
                            </a>
                        </div>
                    </div>
                    @if($company->founder->phone)
                    <div>
                        <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Phone</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $company->founder->phone }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Share Structure & Valuation -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; margin-bottom: 25px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">Share Structure & Valuation</h2>
            <button onclick="showValuationModal()" style="background: var(--primary-orange); color: white; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer;">
                📊 Update Valuation
            </button>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px;">
            <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; text-align: center;">
                <div style="font-size: 24px; font-weight: 700; color: var(--primary-orange); margin-bottom: 5px;">
                    {{ number_format($company->total_shares) }}
                </div>
                <div style="color: var(--light-gray); font-size: 14px;">Total Shares</div>
            </div>
            
            <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; text-align: center;">
                <div style="font-size: 24px; font-weight: 700; color: #28a745; margin-bottom: 5px;">
                    {{ number_format($company->shares_available) }}
                </div>
                <div style="color: var(--light-gray); font-size: 14px;">Available Shares</div>
            </div>
            
            <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; text-align: center;">
                <div style="font-size: 24px; font-weight: 700; color: #dc3545; margin-bottom: 5px;">
                    {{ number_format($company->sold_shares) }}
                </div>
                <div style="color: var(--light-gray); font-size: 14px;">Sold Shares</div>
            </div>
            
            <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; text-align: center;">
                <div style="font-size: 24px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                    {{ $company->formatted_share_price }}
                </div>
                <div style="color: var(--light-gray); font-size: 14px;">Price per Share</div>
            </div>
        </div>

        <div style="background: var(--bg-light); border-radius: 8px; padding: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Current Valuation</div>
                    <div style="color: var(--dark-gray); font-weight: 600; font-size: 16px;">{{ $company->formatted_current_valuation }}</div>
                </div>
                <div>
                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Remaining Equity Available</div>
                    <div style="color: var(--primary-orange); font-weight: 600; font-size: 16px;">{{ number_format($company->remaining_equity_percentage, 2) }}%</div>
                </div>
                @if($company->last_valuation_update)
                <div>
                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Last Updated</div>
                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $company->last_valuation_update->format('M j, Y') }}</div>
                </div>
                @endif
                @if($company->lastValuationBy)
                <div>
                    <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 3px;">Updated By</div>
                    <div style="color: var(--dark-gray); font-weight: 500;">{{ $company->lastValuationBy->name }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Documents Section -->
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; margin-bottom: 25px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">Company Documents</h2>
            <span style="background: var(--bg-light); color: var(--dark-gray); padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                {{ $company->documents->count() }} Documents
            </span>
        </div>

        @if($company->documents->count() > 0)
            <div style="display: grid; gap: 15px;">
                @foreach($company->documents as $document)
                <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                        <div style="flex: 1;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                {{ $document->name }}
                            </h4>
                            <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 8px;">
                                {{ ucfirst($document->file_type) }} • {{ $document->formatted_file_size }} • 
                                Uploaded {{ $document->created_at->format('M j, Y') }}
                            </div>
                            @if($document->description)
                            <p style="color: var(--light-gray); font-size: 13px; line-height: 1.4;">{{ $document->description }}</p>
                            @endif
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <!-- Status Badge -->
                            @if($document->requires_action)
                                @if($document->isFullySigned())
                                    <span style="background: #d4edda; color: #155724; padding: 6px 12px; border-radius: 16px; font-size: 11px; font-weight: 600;">
                                        ✅ Completed
                                    </span>
                                @else
                                    <span style="background: #fff3cd; color: #856404; padding: 6px 12px; border-radius: 16px; font-size: 11px; font-weight: 600;">
                                        📋 {{ ucfirst(str_replace('_', ' ', $document->status)) }}
                                    </span>
                                @endif
                            @else
                                <span style="background: #e2e3e5; color: #6c757d; padding: 6px 12px; border-radius: 16px; font-size: 11px; font-weight: 600;">
                                    📄 Info
                                </span>
                            @endif
                            
                            <!-- Actions -->
                            <a href="{{ $document->current_version_url }}" target="_blank" style="background: var(--primary-orange); color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 500;">
                                📥 Download
                            </a>
                        </div>
                    </div>

                    @if($document->requires_action)
                    <!-- Document Progress -->
                    <div style="background: var(--bg-light); border-radius: 6px; padding: 15px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <h5 style="font-size: 14px; font-weight: 600; color: var(--dark-gray);">Signing Progress</h5>
                            @if($document->last_uploaded_by)
                            <div style="font-size: 11px; color: var(--light-gray);">
                                Last updated by <strong>{{ $document->lastUploadedBy->name }}</strong>
                            </div>
                            @endif
                        </div>
                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px;">
                            <!-- Entrepreneur -->
                            <div style="display: flex; align-items: center; padding: 8px; background: white; border-radius: 4px;">
                                <div style="width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 8px; font-size: 10px;
                                    {{ $document->entrepreneur_signed_at ? 'background: #d4edda; color: #155724;' : 'background: #f8d7da; color: #721c24;' }}">
                                    {{ $document->entrepreneur_signed_at ? '✓' : '○' }}
                                </div>
                                <span style="font-size: 11px; color: var(--dark-gray);">Entrepreneur</span>
                            </div>

                            @if($document->specific_investor_id)
                            <!-- Investor -->
                            <div style="display: flex; align-items: center; padding: 8px; background: white; border-radius: 4px;">
                                <div style="width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 8px; font-size: 10px;
                                    {{ $document->investor_signed_at ? 'background: #d4edda; color: #155724;' : 'background: #fff3cd; color: #856404;' }}">
                                    {{ $document->investor_signed_at ? '✓' : '○' }}
                                </div>
                                <span style="font-size: 11px; color: var(--dark-gray);">Investor</span>
                            </div>
                            @endif

                            <!-- Admin -->
                            <div style="display: flex; align-items: center; padding: 8px; background: white; border-radius: 4px;">
                                <div style="width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 8px; font-size: 10px;
                                    {{ $document->admin_signed_at ? 'background: #d4edda; color: #155724;' : 'background: #e2e3e5; color: #6c757d;' }}">
                                    {{ $document->admin_signed_at ? '✓' : '○' }}
                                </div>
                                <span style="font-size: 11px; color: var(--dark-gray);">Admin</span>
                            </div>
                        </div>

                        @if($document->last_upload_description)
                        <div style="margin-top: 10px; padding: 8px; background: white; border-radius: 4px;">
                            <div style="font-size: 10px; color: var(--light-gray); margin-bottom: 2px;">Latest Update:</div>
                            <div style="font-size: 11px; color: var(--dark-gray); font-style: italic;">"{{ $document->last_upload_description }}"</div>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 40px 20px;">
                <div style="width: 60px; height: 60px; background: var(--bg-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; color: var(--light-gray); font-size: 24px;">
                    📄
                </div>
                <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                    No Documents Uploaded
                </h3>
                <p style="color: var(--light-gray); font-size: 14px;">
                    This company hasn't uploaded any documents yet.
                </p>
            </div>
        @endif
    </div>

    <!-- Investments Section -->
    @if($company->investments->count() > 0)
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; margin-bottom: 25px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">Investments Received</h2>
            <span style="background: var(--bg-light); color: var(--dark-gray); padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                ${{ number_format($company->investments->sum('amount')) }} Total
            </span>
        </div>

        <div style="display: grid; gap: 15px;">
            @foreach($company->investments as $investment)
            <div style="border: 1px solid var(--border-gray); border-radius: 8px; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                            {{ $investment->investor->name }}
                        </h4>
                        <div style="color: var(--light-gray); font-size: 12px;">
                            {{ $investment->investor->email }} • Invested {{ $investment->created_at->format('M j, Y') }}
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div style="font-size: 20px; font-weight: 700; color: var(--primary-orange);">
                            ${{ number_format($investment->amount) }}
                        </div>
                        <div style="font-size: 11px; color: var(--light-gray);">
                            {{ ucfirst($investment->investment_type) }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Company Team Members -->
    @if($company->teamApplications->count() > 0)
    <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">👥 Company Team</h2>
            <div style="display: flex; gap: 10px; align-items: center;">
                <span style="background: #d4edda; color: #155724; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                    {{ $company->teamApplications->where('status', 'accepted')->count() }} Active
                </span>
                @if($company->teamApplications->where('status', 'pending')->count() > 0)
                <span style="background: #fff3cd; color: #856404; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                    {{ $company->teamApplications->where('status', 'pending')->count() }} Pending
                </span>
                @endif
            </div>
        </div>

        <!-- Active Team Members -->
        @php $activeMembers = $company->teamApplications->where('status', 'accepted'); @endphp
        @if($activeMembers->count() > 0)
        <div style="margin-bottom: 25px;">
            <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Active Members</h3>
            <div style="display: grid; gap: 15px;">
                @foreach($activeMembers as $application)
                <div style="border: 1px solid #c3e6cb; background: #f8fff9; border-radius: 8px; padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div style="flex: 1;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                {{ $application->user->name }}
                            </h4>
                            <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 8px;">
                                {{ $application->user->email }} • Joined {{ $application->updated_at->format('M j, Y') }}
                            </div>
                            @if($application->motivation)
                            <p style="color: var(--light-gray); font-size: 13px; line-height: 1.4; margin-top: 8px;">
                                <strong>Role/Contribution:</strong> {{ $application->motivation }}
                            </p>
                            @endif
                        </div>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <span style="background: #d4edda; color: #155724; padding: 6px 12px; border-radius: 16px; font-size: 11px; font-weight: 600;">
                                ✓ Active
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Pending Applications -->
        @php $pendingApplications = $company->teamApplications->where('status', 'pending'); @endphp
        @if($pendingApplications->count() > 0)
        <div>
            <h3 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Pending Applications</h3>
            <div style="display: grid; gap: 15px;">
                @foreach($pendingApplications as $application)
                <div style="border: 1px solid #ffc107; background: #fffef5; border-radius: 8px; padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                        <div style="flex: 1;">
                            <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 5px;">
                                {{ $application->user->name }}
                            </h4>
                            <div style="color: var(--light-gray); font-size: 12px; margin-bottom: 8px;">
                                {{ $application->user->email }} • Applied {{ $application->created_at->format('M j, Y') }}
                            </div>
                            <p style="color: var(--light-gray); font-size: 13px; line-height: 1.4;">
                                {{ $application->motivation }}
                            </p>
                        </div>
                        <span style="background: #fff3cd; color: #856404; padding: 6px 12px; border-radius: 16px; font-size: 11px; font-weight: 600;">
                            ⏳ Pending
                        </span>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 10px; padding-top: 15px; border-top: 1px solid #ffc107;">
                        <form method="POST" action="{{ route('admin.team-applications.status', $application->id) }}" style="flex: 1;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="accepted">
                            <button type="submit" style="width: 100%; background: #28a745; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                ✓ Accept to Team
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.team-applications.status', $application->id) }}" style="flex: 1;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" style="width: 100%; background: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                ✗ Reject
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Rejected Applications (collapsible) -->
        @php $rejectedApplications = $company->teamApplications->where('status', 'rejected'); @endphp
        @if($rejectedApplications->count() > 0)
        <details style="margin-top: 20px;">
            <summary style="cursor: pointer; font-size: 14px; color: var(--light-gray); padding: 10px 0;">
                View {{ $rejectedApplications->count() }} rejected application(s)
            </summary>
            <div style="display: grid; gap: 10px; margin-top: 10px;">
                @foreach($rejectedApplications as $application)
                <div style="border: 1px solid #f5c6cb; background: #fff5f5; border-radius: 8px; padding: 15px; opacity: 0.7;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h4 style="font-size: 14px; font-weight: 600; color: var(--dark-gray);">
                                {{ $application->user->name }}
                            </h4>
                            <div style="color: var(--light-gray); font-size: 11px;">
                                {{ $application->user->email }}
                            </div>
                        </div>
                        <span style="background: #f8d7da; color: #721c24; padding: 4px 10px; border-radius: 12px; font-size: 10px; font-weight: 600;">
                            Rejected
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </details>
        @endif
    </div>
    @endif
</div>

<!-- Valuation Update Modal -->
<div id="valuationModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; border-radius: 12px; padding: 30px; width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto;">
        <h3 style="margin-bottom: 20px; color: var(--dark-gray);">📊 Update Company Valuation</h3>
        
        <form method="POST" action="{{ route('admin.companies.update-valuation', $company->id) }}" enctype="multipart/form-data">
            @csrf
            
            <div style="background: var(--bg-light); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                <h4 style="font-size: 16px; font-weight: 600; color: var(--dark-gray); margin-bottom: 15px;">Current Share Structure</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px;">
                    <div>
                        <div style="color: var(--light-gray); margin-bottom: 3px;">Total Shares</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ number_format($company->total_shares) }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); margin-bottom: 3px;">Available Shares</div>
                        <div style="color: var(--primary-orange); font-weight: 600;">{{ number_format($company->shares_available) }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); margin-bottom: 3px;">Current Share Price</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $company->formatted_share_price }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); margin-bottom: 3px;">Current Valuation</div>
                        <div style="color: var(--dark-gray); font-weight: 500;">{{ $company->formatted_current_valuation }}</div>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    New Company Valuation (KSh) *
                </label>
                <input type="number" name="valuation_amount" min="1000" step="1000" 
                       style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                       placeholder="e.g., 5000000" value="{{ $company->current_valuation }}" required>
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    Total company valuation in Kenyan Shillings
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Supporting Document *
                </label>
                <input type="file" name="supporting_document" accept=".pdf,.doc,.docx" 
                       style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;" required>
                <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                    Upload valuation report, financial statements, or other supporting documents (PDF, DOC, DOCX - Max 10MB)
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                    Valuation Notes
                </label>
                <textarea name="valuation_notes" rows="4" 
                          style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;"
                          placeholder="Explain the basis for this valuation, methodology used, key assumptions, etc..."></textarea>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeValuationModal()" style="background: #6c757d; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    📊 Update Valuation
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showValuationModal() {
    document.getElementById('valuationModal').style.display = 'block';
}

function closeValuationModal() {
    document.getElementById('valuationModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('valuationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeValuationModal();
    }
});
</script>
@endsection
