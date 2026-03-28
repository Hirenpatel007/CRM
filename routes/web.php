<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| Public / Guest Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');

    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');

    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset');
});

// Logout (accessible when authenticated)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |----------------------------------------------------------------------
    | Dashboard
    |----------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
    Route::get('/dashboard/search', [DashboardController::class, 'search'])->name('dashboard.search');

    /*
    |----------------------------------------------------------------------
    | Contacts
    |----------------------------------------------------------------------
    */
    Route::resource('contacts', ContactController::class);
    Route::prefix('contacts')->name('contacts.')->group(function () {
        Route::post('/bulk-action', [ContactController::class, 'bulkAction'])->name('bulk-action');
        Route::get('/data/export', [ContactController::class, 'export'])->name('export');
        Route::get('/data/import', [ContactController::class, 'importForm'])->name('import.form');
        Route::post('/data/import', [ContactController::class, 'import'])->name('import');
        Route::patch('/{contact}/quick-update', [ContactController::class, 'quickUpdate'])->name('quick-update');
    });

    /*
    |----------------------------------------------------------------------
    | Companies
    |----------------------------------------------------------------------
    */
    Route::resource('companies', CompanyController::class);
    Route::prefix('companies')->name('companies.')->group(function () {
        Route::post('/bulk-action', [CompanyController::class, 'bulkAction'])->name('bulk-action');
        Route::get('/data/export', [CompanyController::class, 'export'])->name('export');
        Route::patch('/{company}/quick-update', [CompanyController::class, 'quickUpdate'])->name('quick-update');
        Route::get('/{company}/contacts', [CompanyController::class, 'getContacts'])->name('get-contacts');
    });

    /*
    |----------------------------------------------------------------------
    | Leads
    |----------------------------------------------------------------------
    */
    Route::resource('leads', LeadController::class);
    Route::prefix('leads')->name('leads.')->group(function () {
        Route::post('/bulk-action', [LeadController::class, 'bulkAction'])->name('bulk-action');
        Route::get('/data/export', [LeadController::class, 'export'])->name('export');
        Route::patch('/{lead}/update-status', [LeadController::class, 'updateStatus'])->name('update-status');
        Route::post('/{lead}/convert', [LeadController::class, 'convert'])->name('convert');
    });

    /*
    |----------------------------------------------------------------------
    | Deals
    |----------------------------------------------------------------------
    */
    Route::resource('deals', DealController::class);
    Route::prefix('deals')->name('deals.')->group(function () {
        Route::post('/bulk-action', [DealController::class, 'bulkAction'])->name('bulk-action');
        Route::get('/data/export', [DealController::class, 'export'])->name('export');
        Route::patch('/{deal}/update-stage', [DealController::class, 'updateStage'])->name('update-stage');
        Route::post('/{deal}/mark-won', [DealController::class, 'markWon'])->name('mark-won');
        Route::post('/{deal}/mark-lost', [DealController::class, 'markLost'])->name('mark-lost');
        Route::post('/{deal}/reopen', [DealController::class, 'reopen'])->name('reopen');
    });

    /*
    |----------------------------------------------------------------------
    | Tasks
    |----------------------------------------------------------------------
    */
    Route::resource('tasks', TaskController::class);
    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::post('/bulk-action', [TaskController::class, 'bulkAction'])->name('bulk-action');
        Route::patch('/{task}/toggle-complete', [TaskController::class, 'toggleComplete'])->name('toggle-complete');
        Route::patch('/{task}/update-status', [TaskController::class, 'updateStatus'])->name('update-status');
        Route::get('/data/calendar-events', [TaskController::class, 'calendarEvents'])->name('calendar-events');
    });

    /*
    |----------------------------------------------------------------------
    | Notes
    |----------------------------------------------------------------------
    */
    Route::resource('notes', NoteController::class)->except(['create', 'edit']);
    Route::patch('/notes/{note}/toggle-pin', [NoteController::class, 'togglePin'])->name('notes.toggle-pin');

    /*
    |----------------------------------------------------------------------
    | Activities
    |----------------------------------------------------------------------
    */
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('/activities/feed', [ActivityController::class, 'feed'])->name('activities.feed');
    Route::get('/activities/timeline', [ActivityController::class, 'timeline'])->name('activities.timeline');

    /*
    |----------------------------------------------------------------------
    | Reports
    |----------------------------------------------------------------------
    */
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/sales-overview', [ReportController::class, 'salesOverview'])->name('sales-overview');
        Route::get('/pipeline', [ReportController::class, 'pipeline'])->name('pipeline');
        Route::get('/leads', [ReportController::class, 'leads'])->name('leads');
        Route::get('/activities', [ReportController::class, 'activities'])->name('activities');
    });

    /*
    |----------------------------------------------------------------------
    | Settings
    |----------------------------------------------------------------------
    */
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::post('/update', [SettingController::class, 'update'])->name('update');

        // Profile
        Route::get('/profile', [SettingController::class, 'profile'])->name('profile');
        Route::put('/profile', [SettingController::class, 'updateProfile'])->name('profile.update');
        Route::put('/change-password', [SettingController::class, 'changePassword'])->name('change-password');

        // Tags
        Route::post('/tags', [SettingController::class, 'storeTag'])->name('tags.store');
        Route::put('/tags/{tag}', [SettingController::class, 'updateTag'])->name('tags.update');
        Route::delete('/tags/{tag}', [SettingController::class, 'destroyTag'])->name('tags.destroy');

        // Email Templates
        Route::post('/email-templates', [SettingController::class, 'storeEmailTemplate'])->name('email-templates.store');
        Route::put('/email-templates/{emailTemplate}', [SettingController::class, 'updateEmailTemplate'])->name('email-templates.update');
        Route::delete('/email-templates/{emailTemplate}', [SettingController::class, 'destroyEmailTemplate'])->name('email-templates.destroy');

        // User Management (Admin Only)
        Route::middleware('admin')->group(function () {
            Route::get('/users', [SettingController::class, 'users'])->name('users');
            Route::put('/users/{user}', [SettingController::class, 'updateUser'])->name('users.update');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    if (auth()->check()) {
        return redirect()->route('dashboard')->with('error', 'Page not found.');
    }
    return redirect()->route('login');
});