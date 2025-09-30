<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    /**
     * Display a listing of companies
     */
    public function index()
    {
        $companies = Company::where('is_public', true)
                           ->where('status', 'active')
                           ->with('founder')
                           ->latest()
                           ->paginate(12);

        return view('pages.companies', compact('companies'));
    }

    /**
     * Display the specified company
     */
    public function show(Company $company)
    {
        // Only show public companies
        if (!$company->is_public || $company->status !== 'active') {
            abort(404);
        }

        $company->load('founder');
        
        return view('pages.company-detail', compact('company'));
    }
}
