<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FindingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\IssuesController;
use App\Http\Controllers\CoordinatorController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\FactoryController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CharController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('welcomeslider');
});





// Route::middleware([
//     'auth:sanctum',
//     config('jetstream.auth_session'),
//     'verified',
// ])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');
// });


//Admin
Route::middleware(['auth:sanctum','verified',])->group(function () {

    Route::get('/home', [AdminController::class, 'index'])->name("home");

    Route::get('/add-finding/{id}', [FindingController::class, 'index'])->name("add_finding");
    Route::post('/add-finding/{id}', [FindingController::class, 'store'])->name("add_findingStore");

    Route::get('/all-audits', [FindingController::class, 'show_finding'])->name("AllAudits");

    Route::post('/sub_categories/{id}', [SubCategoryController::class, 'sub_categories']);
    Route::get('/add-factory', [CoordinatorController::class, 'index'])->name("factory");
   
    Route::get('/add-newAudit', [CoordinatorController::class, 'index2'])->name("AddNewAudit");
    
    Route::post('/add-factory', [CoordinatorController::class, 'factory_store'])->name("FactoryStore");
    Route::post('/add-newAudit', [CoordinatorController::class, 'finding_store'])->name("FindingStore");
    Route::post('/logout', [AdminController::class, 'logout'])->name("logout");
    Route::get('/add-client', [ClientController::class, 'index'])->name("client");
    Route::post('/add-client', [ClientController::class, 'client_store'])->name("ClientStore");
    Route::get('/add-auditor', [AdminController::class, 'index_add_auditor'])->name("auditor");
    Route::post('/add-auditor', [AdminController::class, 'store_auditor'])->name("StoreAuditor");
    Route::get('/all-auditors', [AdminController::class, 'All_Auditors'])->name("SelectAuditor");

    Route::get('/update-auditor/{id}', [AdminController::class, 'GetUpdateAuditor'])->name("UpdateAuditor");
    Route::post('/update-auditor/{id}', [AdminController::class, 'PostUpdateAuditor'])->name("UpdateAuditorStore");


    // Routes Chars
    Route::get('/analysis-auditor', [CharController::class, 'CharAuditor'])->name("AnalysisAuditor");
    Route::get('/analysis-clusters', [CharController::class, 'CharClusters'])->name("AnalysisClusters");
    Route::get('/analysis-APSCA', [CharController::class, 'CharAPSCA'])->name("AnalysisAPSCA");
    Route::get('/analysis-lead-auditor', [CharController::class, 'CharLeadAuditor'])->name("AnalysisLeadAuditor");

    // Routes Ajax
    Route::post('/get-factory/{id}', [FactoryController::class, 'get_factory']);
    Route::post('/get-audit-scope/{id}/{id_auditor}', [CoordinatorController::class, 'get_audit_scope']);
    Route::post('/get-audit-scope-char/{id}', [CharController::class, 'get_audit_scope_char']);
    Route::post('/get-sub-categories/{id}', [CharController::class, 'get_sub_categories']);
    Route::post('/get-country/{id_country}', [CountryController::class, 'get_country']);
    Route::post('/get-auditor/{id}', [CoordinatorController::class, 'get_auditor']);
    Route::post('/get_countries/{id}', [CountryController::class, 'get_countries']);
    Route::post('/get_cities/{id}', [CityController::class, 'get_cities']);

    Route::post('/get_categories/{id}', [CategoryController::class, 'get_countries']);


    // char Ajax
    Route::post('/get-audits/{id_auditor}/{start_date}/{end_date}/{cluster}/{country}/{city}/{audit_scope}/{audit_protocol}/{categories}/{sub_categories}', [CharController::class, 'getCharAuditor']);
    Route::post('/get-cluster/{start_date}/{end_date}', [CharController::class, 'getCharClusters']);
    Route::get('/get-APSCA/{start_date}/{end_date}', [CharController::class, 'getCharAPSCA']);
    Route::post('/get-lead-auditor/{start_date}/{end_date}/{lead}', [CharController::class, 'getCharLeadAuditor']);
    Route::get('/issues-find', [FindingController::class, 'issues_find']);
    Route::post('/search-issues/{id}', [FindingController::class, 'search_issues'])->name("search_issues");
    Route::post('/confirm-issues/{id}/{id_categories}/{id_sub_category}', [FindingController::class, 'confirm_issues']);
    
    //Imports
    Route::get('/import-factory', [ImportController::class, 'GetImportFactory'])->name("import_factory");
    Route::post('/import-factory', [ImportController::class, 'PostImportFactory'])->name("ImportFactoryStore");
    Route::get('/import-audit', [ImportController::class, 'GetImportAudit'])->name("import_audit");
    Route::post('/import-audit', [ImportController::class, 'PostImportAudit'])->name("ImportAuditStore");
    // Route::get('/dashboard', function () {
    //             return view('home');
    //         })->name('dashboard');

    // Route::get('admin', function () {
    //     return view('home');
    // });
});