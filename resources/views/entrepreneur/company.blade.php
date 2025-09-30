@extends('layouts.dashboard')

@section('title', 'Company Management')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--dark-gray); margin-bottom: 5px;">
                {{ $company->name }}
            </h1>
            <p style="color: var(--light-gray); font-size: 16px;">
                Manage your company information, revenue, and documents
            </p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Main Content -->
        <div>
            <!-- Company Overview -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 25px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Company Overview
                </h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px;">
                    <div>
                        <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Industry</div>
                        <div style="font-weight: 500; color: var(--dark-gray);">{{ $company->industry }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Stage</div>
                        <div style="font-weight: 500; color: var(--dark-gray);">{{ ucfirst($company->stage) }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Founded</div>
                        <div style="font-weight: 500; color: var(--dark-gray);">{{ $company->founded_date ? $company->founded_date->format('M Y') : 'Recently' }}</div>
                    </div>
                    <div>
                        <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Location</div>
                        <div style="font-weight: 500; color: var(--dark-gray);">{{ $company->location ?? 'Not specified' }}</div>
                    </div>
                </div>
                <div>
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 10px;">Description</div>
                    <p style="color: var(--dark-gray); line-height: 1.6;">{{ $company->description }}</p>
                </div>
            </div>

            <!-- Revenue Management -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px; margin-bottom: 25px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Revenue Information
                </h2>
                
                <form method="POST" action="{{ route('entrepreneur.company.revenue') }}">
                    @csrf
                    @method('PUT')
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                                Monthly Revenue ($)
                            </label>
                            <input type="number" name="monthly_revenue" min="0" step="0.01" 
                                   style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                                   placeholder="Enter monthly revenue" value="{{ old('monthly_revenue', $company->monthly_revenue) }}">
                        </div>

                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                                Annual Revenue ($)
                            </label>
                            <input type="number" name="annual_revenue" min="0" step="0.01" 
                                   style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                                   placeholder="Enter annual revenue" value="{{ old('annual_revenue', $company->annual_revenue) }}">
                        </div>

                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                                Growth Rate (%)
                            </label>
                            <input type="number" name="revenue_growth_rate" min="-100" max="1000" step="0.1" 
                                   style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;"
                                   placeholder="e.g., 15.5" value="{{ old('revenue_growth_rate', $company->revenue_growth_rate) }}">
                        </div>
                    </div>

                    <button type="submit" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                        Update Revenue Information
                    </button>
                </form>

                @if($company->revenue_updated_at)
                <div style="margin-top: 15px; color: var(--light-gray); font-size: 12px;">
                    Last updated: {{ $company->revenue_updated_at->format('M j, Y g:i A') }}
                </div>
                @endif
            </div>

            <!-- Document Upload -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 30px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Document Management
                </h2>
                
                <form method="POST" action="{{ route('entrepreneur.company.documents') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                                Document Type
                            </label>
                            <select name="document_type" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;" required>
                                <option value="">Select document type</option>
                                <option value="financial">Financial Documents</option>
                                <option value="legal">Legal Documents</option>
                                <option value="business">Business Documents</option>
                            </select>
                        </div>

                        <div>
                            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                                Document Name
                            </label>
                            <input type="text" name="document_name" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;" placeholder="Enter document name" required>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Description (Optional)
                        </label>
                        <textarea name="description" rows="3" style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px; resize: vertical;" placeholder="Describe the document purpose..."></textarea>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: flex; align-items: center; margin-bottom: 15px;">
                            <input type="checkbox" name="requires_action" value="1" id="requiresAction" style="margin-right: 8px;">
                            <span style="font-weight: 600; color: var(--dark-gray);">This document requires action from Kollint Ventures</span>
                        </label>
                        
                        <div id="actionFields" style="display: none; background: var(--bg-light); padding: 15px; border-radius: 8px;">
                            <p style="color: var(--light-gray); font-size: 14px; line-height: 1.6;">
                                When checked, this document will be sent to Kollint Ventures for processing, verification, or approval. Our team will handle all necessary documentation and investor coordination.
                            </p>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--dark-gray);">
                            Upload Document
                        </label>
                        <input type="file" name="document" accept=".pdf,.doc,.docx,.xls,.xlsx" 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 8px; font-size: 14px;" required>
                        <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                            Supported formats: PDF, DOC, DOCX, XLS, XLSX (Max 10MB per file)
                        </div>
                    </div>

                    <button type="submit" style="background: var(--primary-orange); color: white; border: none; padding: 12px 24px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#d16a4a'" onmouseout="this.style.background='var(--primary-orange)'">
                        Upload Document
                    </button>
                </form>

                <script>
                document.getElementById('requiresAction').addEventListener('change', function() {
                    const actionFields = document.getElementById('actionFields');
                    if (this.checked) {
                        actionFields.style.display = 'block';
                    } else {
                        actionFields.style.display = 'none';
                    }
                });
                </script>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <!-- Funding Information -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; margin-bottom: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Funding Status
                </h3>
                
                <div style="margin-bottom: 15px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Funding Goal</div>
                    <div style="font-size: 20px; font-weight: 600; color: var(--dark-gray);">
                        ${{ number_format($company->funding_goal ?? 0, 0) }}
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Raised So Far</div>
                    <div style="font-size: 20px; font-weight: 600; color: var(--primary-orange);">
                        ${{ number_format($company->funding_raised ?? 0, 0) }}
                    </div>
                </div>

                @if($company->funding_goal > 0)
                <div style="margin-bottom: 15px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Progress</div>
                    <div style="background: var(--bg-light); border-radius: 10px; height: 8px; margin-bottom: 5px;">
                        <div style="background: var(--primary-orange); height: 100%; border-radius: 10px; width: {{ min(100, (($company->funding_raised ?? 0) / $company->funding_goal) * 100) }}%;"></div>
                    </div>
                    <div style="font-size: 14px; color: var(--dark-gray);">
                        {{ number_format((($company->funding_raised ?? 0) / $company->funding_goal) * 100, 1) }}% Complete
                    </div>
                </div>
                @endif

                @if($company->investment_percentage)
                <div style="margin-bottom: 15px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Equity Available</div>
                    <div style="font-size: 16px; font-weight: 600; color: var(--dark-gray);">
                        {{ number_format($company->investment_percentage, 1) }}%
                    </div>
                </div>
                @endif
            </div>

            <!-- Quick Stats -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px; margin-bottom: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Quick Stats
                </h3>
                
                <div style="margin-bottom: 15px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Total Investors</div>
                    <div style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">
                        {{ $company->investments->count() }}
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Team Applications</div>
                    <div style="font-size: 18px; font-weight: 600; color: var(--dark-gray);">
                        {{ $company->teamApplications->count() }}
                    </div>
                </div>

                <div>
                    <div style="color: var(--light-gray); font-size: 14px; margin-bottom: 5px;">Website</div>
                    @if($company->website_url)
                        <a href="{{ $company->website_url }}" target="_blank" style="color: var(--primary-orange); text-decoration: none; font-size: 14px;">
                            Visit Website →
                        </a>
                    @else
                        <div style="color: var(--light-gray); font-size: 14px;">Not provided</div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 12px; padding: 25px;">
                <h3 style="font-size: 18px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px;">
                    Quick Actions
                </h3>
                
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="{{ route('entrepreneur.investments') }}" style="background: var(--bg-light); color: var(--dark-gray); padding: 12px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500; text-align: center; transition: background 0.2s;" onmouseover="this.style.background='#e9ecef'" onmouseout="this.style.background='var(--bg-light)'">
                        View Investments
                    </a>
                    <a href="{{ route('entrepreneur.team-applications') }}" style="background: var(--bg-light); color: var(--dark-gray); padding: 12px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500; text-align: center; transition: background 0.2s;" onmouseover="this.style.background='#e9ecef'" onmouseout="this.style.background='var(--bg-light)'">
                        Manage Team
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
