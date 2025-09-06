<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\PointageController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\SettingController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil publique
Route::get('/', fn() => view('welcome'))->name('welcome');

// Authentification Responsable RH
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard protégé
Route::get('dashboard', [DashboardController::class, 'index'])
     ->middleware('auth')
     ->name('dashboard');

// Routes protégées par authentification
Route::middleware('auth')->group(function () {
    // Profil utilisateur
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // Gestion des employés
    Route::resource('employees', EmployeController::class);

    // Gestion des absences
    Route::prefix('absences')->name('absences.')->group(function () {
        Route::get('/', [AbsenceController::class, 'index'])->name('index');
        Route::post('/', [AbsenceController::class, 'store'])->name('store');
        Route::put('{id}', [AbsenceController::class, 'update'])->name('update');
        Route::delete('{id}', [AbsenceController::class, 'destroy'])->name('destroy');
        Route::get('employee/{id_user}', [AbsenceController::class, 'employeeHistory'])
             ->name('employee-history');
        Route::get('rapport', [AbsenceController::class, 'rapport'])->name('rapport');
        Route::get('export', [AbsenceController::class, 'export'])->name('export');
        Route::post('detecter', [AbsenceController::class, 'detecterAbsences'])->name('detecter');
    });

    // Gestion des pointages
    Route::prefix('pointages')->name('pointages.')->group(function () {
        Route::get('/', [PointageController::class, 'index'])->name('index');
        Route::get('scanner', [PointageController::class, 'scanner'])->name('scanner');
        Route::get('qr-info', function() { return view('pointages.qr-info'); })->name('qr-info');
        Route::post('checkin', [PointageController::class, 'checkIn'])->name('checkin');
        Route::post('checkout', [PointageController::class, 'checkOut'])->name('checkout');
        Route::post('sync', [PointageController::class, 'syncChecks'])->name('sync');
        Route::get('export', [PointageController::class, 'export'])->name('export');
        Route::get('employee/{employee}', [PointageController::class, 'employeeHistory'])
             ->name('employee-history');


    });

    // Gestion des départements
    Route::resource('departments', DepartementController::class);

    // API pour les départements
    Route::prefix('api')->group(function () {
        Route::get('employees-without-department', [DepartementController::class, 'employesSansDepartement']);
    });

    // Rapports et analyses
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportController::class, 'index'])->name('index');
        Route::get('attendance', [RapportController::class, 'attendance'])->name('attendance');
        Route::get('employee/{employee}', [RapportController::class, 'employee'])->name('employee');
        Route::get('department/{department}', [RapportController::class, 'department'])->name('department');
        Route::get('export/pdf', [RapportController::class, 'exportPdf'])->name('export-pdf');
        Route::get('export/excel', [RapportController::class, 'exportExcel'])->name('export-excel');
    });

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

});

// Routes API pour l'application QR (optionnel)
Route::prefix('api')->group(function () {
    Route::post('qr-scan-notification', [PointageController::class, 'handleQrScanNotification'])
         ->name('api.qr-scan-notification');
});


