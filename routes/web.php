<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EntrepreneurController;
use App\Http\Controllers\InvestorController;
use App\Http\Controllers\SkilledPersonnelController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AidiaTalkController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SuperAdminInvestmentController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/programs', [HomeController::class, 'programs'])->name('programs');
Route::get('/portfolio', [HomeController::class, 'portfolio'])->name('portfolio');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// Authentication Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Email Verification Routes
Route::get('/verify-email', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
Route::get('/verify-email/{token}', [AuthController::class, 'verifyEmail'])->name('verify.email');
Route::post('/resend-verification', [AuthController::class, 'resendVerification'])->name('verification.resend');

// Company Routes (Public)
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');

// Aidia Talks Routes (Public)
Route::get('/aidia-talks', [AidiaTalkController::class, 'index'])->name('aidia-talks.index');
Route::get('/aidia-talks/{talk}', [AidiaTalkController::class, 'show'])->name('aidia-talks.show');

// Exhibition Routes (Public)
Route::get('/exhibitions', [ExhibitionController::class, 'index'])->name('exhibitions.index');
Route::get('/exhibitions/{exhibition}', [ExhibitionController::class, 'show'])->name('exhibitions.show');
Route::get('/exhibitions/{exhibition}/projects', [ExhibitionController::class, 'projects'])->name('exhibitions.projects');
Route::post('/exhibitions/{exhibition}/apply', [ExhibitionController::class, 'apply'])->name('exhibitions.apply');

// Resources Routes (Public)
Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/resources/{resource}', [ResourceController::class, 'show'])->name('resources.show');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    Route::middleware(['role:entrepreneur'])->prefix('entrepreneur')->name('entrepreneur.')->group(function () {
        Route::get('/dashboard', [EntrepreneurController::class, 'dashboard'])->name('dashboard');
        Route::get('/application', [EntrepreneurController::class, 'application'])->name('application');
        Route::post('/application', [EntrepreneurController::class, 'submitApplication'])->name('application.submit');
        Route::get('/application/edit', [EntrepreneurController::class, 'editApplication'])->name('application.edit');
        Route::get('/applications', [EntrepreneurController::class, 'applications'])->name('applications');
        Route::get('/team-applications', [EntrepreneurController::class, 'teamApplications'])->name('team-applications');
        Route::put('/team-applications/{teamApplication}/status', [EntrepreneurController::class, 'updateTeamApplicationStatus'])->name('team-applications.status');
        Route::get('/company', [EntrepreneurController::class, 'company'])->name('company');
        Route::put('/company/revenue', [EntrepreneurController::class, 'updateRevenue'])->name('company.revenue');
        Route::post('/company/documents', [EntrepreneurController::class, 'uploadDocuments'])->name('company.documents');
        Route::get('/documents', [EntrepreneurController::class, 'documents'])->name('documents');
        Route::post('/documents/{document}/upload', [EntrepreneurController::class, 'uploadDocumentVersion'])->name('documents.upload');
        Route::get('/investments', [EntrepreneurController::class, 'investments'])->name('investments');
        Route::get('/profile', [EntrepreneurController::class, 'profile'])->name('profile');
    });
    // Investor Routes
    Route::middleware(['role:investor'])->prefix('investor')->name('investor.')->group(function () {
        Route::get('/dashboard', [InvestorController::class, 'dashboard'])->name('dashboard');
        Route::get('/opportunities', [InvestorController::class, 'opportunities'])->name('opportunities');
        Route::get('/portfolio', [InvestorController::class, 'portfolio'])->name('portfolio');
        Route::get('/profile', [InvestorController::class, 'profile'])->name('profile');
        Route::put('/profile', [InvestorController::class, 'updateProfile'])->name('profile.update');
        Route::post('/companies/{company:id}/interest', [InvestorController::class, 'expressInterest'])->name('companies.interest');
        Route::post('/interest/{company:id}', [InvestorController::class, 'expressInterest'])->name('interest');
        Route::get('/companies/{company:id}/details', [InvestorController::class, 'companyDetails'])->name('companies.details');
        
        // Document viewing routes (read-only)
        Route::get('/documents', [InvestorController::class, 'documents'])->name('documents');
        Route::post('/documents/upload', [InvestorController::class, 'uploadDocument'])->name('documents.upload');
        
        // Programs routes
        Route::get('/programs', [InvestorController::class, 'programs'])->name('programs');
        Route::post('/programs/support-talks', [InvestorController::class, 'supportTalks'])->name('programs.support-talks');
        
        // General investment deposit routes
        Route::post('/deposit', [InvestorController::class, 'makeDeposit'])->name('deposit');
        Route::get('/deposits', [InvestorController::class, 'deposits'])->name('deposits');
    });
    
    // Skilled Personnel Routes
    Route::middleware(['role:skilled_personnel'])->prefix('skilled-personnel')->name('skilled-personnel.')->group(function () {
        Route::get('/dashboard', [SkilledPersonnelController::class, 'dashboard'])->name('dashboard');
        Route::get('/skills', [SkilledPersonnelController::class, 'skills'])->name('skills');
        Route::post('/skills', [SkilledPersonnelController::class, 'addSkill'])->name('skills.add');
        Route::delete('/skills/{skill}', [SkilledPersonnelController::class, 'removeSkill'])->name('skills.remove');
        Route::get('/opportunities', [SkilledPersonnelController::class, 'opportunities'])->name('opportunities');
        Route::post('/apply/{company:id}', [SkilledPersonnelController::class, 'applyToProject'])->name('apply');
        Route::get('/applications', [SkilledPersonnelController::class, 'applications'])->name('applications');
        Route::get('/profile', [SkilledPersonnelController::class, 'profile'])->name('profile');
    });
    
    Route::middleware(['role:admin,super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
        Route::post('/users/{user}/toggle-status', [SuperAdminController::class, 'toggleUserStatus'])->name('users.toggle-status');
        Route::delete('/users/{user}', [SuperAdminController::class, 'deleteUser'])->name('users.delete');
        
        // Investment Management Routes
        Route::prefix('investments')->name('investments.')->group(function () {
            Route::get('/', [SuperAdminInvestmentController::class, 'index'])->name('index');
            Route::get('/{investment}/allocate', [SuperAdminInvestmentController::class, 'showAllocation'])->name('allocate');
            Route::post('/{investment}/allocate', [SuperAdminInvestmentController::class, 'allocateInvestment'])->name('allocate.store');
            Route::get('/share-prices', [SuperAdminInvestmentController::class, 'sharePrices'])->name('share-prices');
            Route::post('/companies/{company}/share-price', [SuperAdminInvestmentController::class, 'updateSharePrice'])->name('update-share-price');
            Route::get('/donations', [SuperAdminInvestmentController::class, 'donations'])->name('donations');
            Route::get('/analytics', [SuperAdminInvestmentController::class, 'analytics'])->name('analytics');
        });
    });
    
    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/communications', [AdminController::class, 'communications'])->name('communications');
        Route::get('/applications', [AdminController::class, 'applications'])->name('applications');
        Route::get('/applications/{application}', [AdminController::class, 'showApplicationDetails'])->name('applications.show');
        Route::put('/applications/{application}', [AdminController::class, 'updateApplicationDetails'])->name('applications.update');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/companies', [AdminController::class, 'companies'])->name('companies');
        Route::get('/companies/{company}', [AdminController::class, 'companyDetails'])->name('companies.details');
        Route::put('/companies/{company}/status', [AdminController::class, 'updateCompanyStatus'])->name('companies.status');
        Route::post('/companies/{company}/update-valuation', [AdminController::class, 'updateCompanyValuation'])->name('companies.update-valuation');
        Route::put('/companies/{company}/update-basic', [AdminController::class, 'updateCompanyBasic'])->name('companies.update-basic');
        Route::post('/companies/{company}/update-shares', [AdminController::class, 'updateCompanyShares'])->name('companies.update-shares');
        
        // Document management routes
        Route::get('/documents', [AdminController::class, 'documents'])->name('documents');
        Route::post('/documents/{document}/sign', [AdminController::class, 'signDocument'])->name('documents.sign');
        Route::post('/documents/{document}/upload', [AdminController::class, 'uploadDocumentVersion'])->name('documents.upload');
        Route::post('/documents/{document}/feedback', [AdminController::class, 'sendDocumentFeedback'])->name('documents.feedback');
        
        // Team applications now handled in company details
        Route::put('/team-applications/{teamApplication}/status', [AdminController::class, 'updateTeamApplicationStatus'])->name('team-applications.status');
        
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings/password', [AdminController::class, 'updatePassword'])->name('settings.password');
        
        // Talks management routes
        Route::get('/talks', [AdminController::class, 'talks'])->name('talks');
        Route::post('/talks', [AdminController::class, 'storeTalk'])->name('talks.store');
        Route::get('/talks/{talk}/edit', [AdminController::class, 'editTalk'])->name('talks.edit');
        Route::put('/talks/{talk}', [AdminController::class, 'updateTalk'])->name('talks.update');
        Route::delete('/talks/{talk}', [AdminController::class, 'deleteTalk'])->name('talks.delete');
        
        // Exhibition management routes
        Route::get('/exhibitions', [AdminController::class, 'exhibitions'])->name('exhibitions');
        Route::post('/exhibitions', [AdminController::class, 'storeExhibition'])->name('exhibitions.store');
        Route::get('/exhibitions/{exhibition}/edit', [AdminController::class, 'editExhibition'])->name('exhibitions.edit');
        Route::put('/exhibitions/{exhibition}', [AdminController::class, 'updateExhibition'])->name('exhibitions.update');
        Route::delete('/exhibitions/{exhibition}', [AdminController::class, 'deleteExhibition'])->name('exhibitions.delete');
        Route::get('/exhibitions/{exhibition}/participants', [AdminController::class, 'exhibitionParticipants'])->name('exhibitions.participants');
        Route::put('/exhibitions/projects/{project}/status', [AdminController::class, 'updateProjectStatus'])->name('exhibitions.projects.status');
    });
    // Talk Registration (All authenticated users)
    Route::post('/aidia-talks/{talk}/register', [AidiaTalkController::class, 'register'])->name('aidia-talks.register');
    Route::delete('/aidia-talks/{talk}/unregister', [AidiaTalkController::class, 'unregister'])->name('aidia-talks.unregister');
});
