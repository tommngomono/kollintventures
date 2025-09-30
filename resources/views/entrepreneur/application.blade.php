@extends('layouts.dashboard')

@section('page-title', 'Application')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div style="max-width: 800px; margin: 0 auto 40px;">
        <h1 style="font-size: 32px; font-weight: 700; color: var(--dark-gray); margin-bottom: 15px;">
            Share Your Vision
        </h1>
        <p style="color: var(--light-gray); font-size: 16px; line-height: 1.6;">
            Tell us about your idea and how you plan to make an impact. We believe in promising ideas 
            and entrepreneurs willing to put in the work.
        </p>
    </div>

    <div style="max-width: 800px; margin: 0 auto;">
        <form method="POST" action="{{ $application && $application->status === 'draft' ? route('entrepreneur.application.update') : route('entrepreneur.application.submit') }}" enctype="multipart/form-data" style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 40px;">
            @csrf
            @if($application && $application->status === 'draft')
                @method('PUT')
            @endif

            <!-- Company Information -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--border-gray);">
                    Company Information
                </h2>

                <div style="margin-bottom: 25px;">
                    <label for="company_name" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Company Name *
                    </label>
                    <input 
                        type="text" 
                        id="company_name" 
                        name="company_name" 
                        value="{{ old('company_name', $application->company_name ?? '') }}" 
                        required
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                        placeholder="What's your company called?"
                    >
                    @error('company_name')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <label for="industry" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Industry *
                        </label>
                        <select 
                            id="industry" 
                            name="industry" 
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                        >
                            <option value="">Select industry</option>
                            <option value="Fintech" {{ old('industry', $application->industry ?? '') == 'Fintech' ? 'selected' : '' }}>Fintech</option>
                            <option value="Healthtech" {{ old('industry', $application->industry ?? '') == 'Healthtech' ? 'selected' : '' }}>Healthtech</option>
                            <option value="Agritech" {{ old('industry', $application->industry ?? '') == 'Agritech' ? 'selected' : '' }}>Agritech</option>
                            <option value="Edtech" {{ old('industry', $application->industry ?? '') == 'Edtech' ? 'selected' : '' }}>Edtech</option>
                            <option value="E-commerce" {{ old('industry', $application->industry ?? '') == 'E-commerce' ? 'selected' : '' }}>E-commerce</option>
                            <option value="Logistics" {{ old('industry', $application->industry ?? '') == 'Logistics' ? 'selected' : '' }}>Logistics</option>
                            <option value="Energy" {{ old('industry', $application->industry ?? '') == 'Energy' ? 'selected' : '' }}>Energy</option>
                            <option value="Manufacturing" {{ old('industry', $application->industry ?? '') == 'Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                            <option value="Other" {{ old('industry', $application->industry ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('industry')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="stage" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Current Stage *
                        </label>
                        <select 
                            id="stage" 
                            name="stage" 
                            required
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                        >
                            <option value="">Select stage</option>
                            <option value="idea" {{ old('stage', $application->stage ?? '') == 'idea' ? 'selected' : '' }}>Idea Stage</option>
                            <option value="prototype" {{ old('stage', $application->stage ?? '') == 'prototype' ? 'selected' : '' }}>Prototype</option>
                            <option value="mvp" {{ old('stage', $application->stage ?? '') == 'mvp' ? 'selected' : '' }}>MVP</option>
                            <option value="revenue" {{ old('stage', $application->stage ?? '') == 'revenue' ? 'selected' : '' }}>Generating Revenue</option>
                        </select>
                        @error('stage')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Your Idea -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--border-gray);">
                    Your Idea
                </h2>

                <div style="margin-bottom: 25px;">
                    <label for="idea_description" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Describe Your Idea *
                    </label>
                    <textarea 
                        id="idea_description" 
                        name="idea_description" 
                        required
                        rows="5"
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;"
                        placeholder="What is your business idea? What product or service are you building?"
                    >{{ old('idea_description', $application->idea_description ?? '') }}</textarea>
                    @error('idea_description')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 25px;">
                    <label for="problem_solving" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        What Problem Are You Solving? *
                    </label>
                    <textarea 
                        id="problem_solving" 
                        name="problem_solving" 
                        required
                        rows="4"
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;"
                        placeholder="What specific problem does your idea solve? Why is this important?"
                    >{{ old('problem_solving', $application->problem_solving ?? '') }}</textarea>
                    @error('problem_solving')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 25px;">
                    <label for="target_market" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Target Market *
                    </label>
                    <textarea 
                        id="target_market" 
                        name="target_market" 
                        required
                        rows="3"
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;"
                        placeholder="Who are your customers? What market are you targeting?"
                    >{{ old('target_market', $application->target_market ?? '') }}</textarea>
                    @error('target_market')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 25px;">
                    <label for="competitive_advantage" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Competitive Advantage
                    </label>
                    <textarea 
                        id="competitive_advantage" 
                        name="competitive_advantage" 
                        rows="3"
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;"
                        placeholder="What makes your solution unique? How do you differentiate from competitors?"
                    >{{ old('competitive_advantage', $application->competitive_advantage ?? '') }}</textarea>
                    @error('competitive_advantage')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Business Model & Funding -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--border-gray);">
                    Business Model & Funding
                </h2>

                <div style="margin-bottom: 25px;">
                    <label for="business_model" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Business Model
                    </label>
                    <textarea 
                        id="business_model" 
                        name="business_model" 
                        rows="3"
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;"
                        placeholder="How will you make money? What's your revenue model?"
                    >{{ old('business_model', $application->business_model ?? '') }}</textarea>
                    @error('business_model')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <label for="funding_needed" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Funding Needed (USD)
                        </label>
                        <input 
                            type="number" 
                            id="funding_needed" 
                            name="funding_needed" 
                            value="{{ old('funding_needed', $application->funding_needed ?? '') }}" 
                            min="0"
                            max="1000000"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                            placeholder="50000"
                        >
                        @error('funding_needed')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="funding_usage" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            How Will You Use the Funding?
                        </label>
                        <textarea 
                            id="funding_usage" 
                            name="funding_usage" 
                            rows="3"
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;"
                            placeholder="Product development, marketing, team expansion, etc."
                        >{{ old('funding_usage', $application->funding_usage ?? '') }}</textarea>
                        @error('funding_usage')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Traction & Links -->
            <div style="margin-bottom: 40px;">
                <h2 style="font-size: 24px; font-weight: 600; color: var(--dark-gray); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--border-gray);">
                    Traction & Links
                </h2>

                <div style="margin-bottom: 25px;">
                    <label for="traction" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Current Traction
                    </label>
                    <textarea 
                        id="traction" 
                        name="traction" 
                        rows="3"
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px; resize: vertical;"
                        placeholder="Users, revenue, partnerships, pilot customers, etc."
                    >{{ old('traction', $application->traction ?? '') }}</textarea>
                    @error('traction')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label for="website_url" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Website URL
                        </label>
                        <input 
                            type="url" 
                            id="website_url" 
                            name="website_url" 
                            value="{{ old('website_url', $application->website_url ?? '') }}" 
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                            placeholder="https://yourcompany.com"
                        >
                        @error('website_url')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="demo_url" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                            Demo/Prototype URL
                        </label>
                        <input 
                            type="url" 
                            id="demo_url" 
                            name="demo_url" 
                            value="{{ old('demo_url', $application->demo_url ?? '') }}" 
                            style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                            placeholder="https://demo.yourcompany.com"
                        >
                        @error('demo_url')
                            <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Supporting Documents Section -->
            <div style="background: white; border: 1px solid var(--border-gray); border-radius: 8px; padding: 30px; margin-bottom: 30px;">
                <h2 style="font-size: 20px; font-weight: 600; color: var(--dark-gray); margin-bottom: 8px;">
                    📎 Supporting Documents (Optional)
                </h2>
                <p style="color: var(--light-gray); font-size: 14px; margin-bottom: 20px;">
                    Upload any relevant documents such as business plans, pitch decks, financial projections, or prototypes.
                </p>

                <div style="margin-bottom: 20px;">
                    <label for="application_documents" style="display: block; font-weight: 500; margin-bottom: 8px; color: var(--dark-gray);">
                        Application Documents
                    </label>
                    <input 
                        type="file" 
                        id="application_documents" 
                        name="application_documents[]" 
                        multiple
                        accept=".pdf,.doc,.docx"
                        style="width: 100%; padding: 12px; border: 1px solid var(--border-gray); border-radius: 4px; font-size: 14px;"
                    >
                    <div style="color: var(--light-gray); font-size: 12px; margin-top: 5px;">
                        You can upload multiple files. Accepted formats: PDF, DOC, DOCX (Max 10MB per file)
                    </div>
                    @error('application_documents.*')
                        <div style="color: #e74c3c; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div style="text-align: center; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                <button 
                    type="submit" 
                    class="btn btn-primary" 
                    style="padding: 15px 40px; font-size: 16px; font-weight: 600;"
                >
                    {{ $application && $application->status === 'draft' ? 'Update Application' : 'Submit Application' }}
                </button>
                
                <p style="color: var(--light-gray); font-size: 14px; margin-top: 15px;">
                    By submitting this application, you agree to our terms and conditions. 
                    We typically review applications within 2-3 business days.
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
