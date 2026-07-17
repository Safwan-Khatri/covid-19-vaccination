<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('/symptoms', function () {return view('symptoms');})->name('symptoms');
Route::get('/about', function () {return view('about');})->name('about');
Route::get('/contact', function () {return view('contact');})->name('contact');

Route::get('/covid_home', function () {
    return view('welcome');
})->name('covid_home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin password reset (dev helper)
Route::get('/admin/reset-password', [AuthController::class, 'resetAdminPassword']);

// Admin routes
// Route::get('/covid_admin', function () {
//     if (!auth()->check()) {
//         return redirect()->route('login');
//     }
//     if (auth()->user()->isAdmin()) {
//         return redirect()->route('admin.dashboard');
//     }
//     abort(403, 'Unauthorized'); 
// })->name('admin.access');

Route::middleware(['auth', 'admin'])->prefix('covid_admin')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    })->name('admin.access');

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});


Route::middleware(['auth', 'admin'])->prefix('covid_admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/patients', [AdminController::class, 'patients'])->name('admin.patients');
    Route::get('/hospitals', [AdminController::class, 'hospitals'])->name('admin.hospitals');
    Route::post('/hospitals/{hospital}/approve', [AdminController::class, 'approveHospital'])->name('admin.hospitals.approve');
    Route::post('/hospitals/{hospital}/reject', [AdminController::class, 'rejectHospital'])->name('admin.hospitals.reject');
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('admin.appointments');
    Route::get('/covid-tests', [AdminController::class, 'covidTests'])->name('admin.covid.tests');
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/reports/export', [AdminController::class, 'exportReports'])->name('admin.reports.export');
    Route::get('/vaccine-availability', [AdminController::class, 'vaccineAvailability'])->name('admin.vaccine.availability');
    Route::post('/vaccine-availability/{vaccine}/update', [AdminController::class, 'updateVaccineAvailability'])->name('admin.vaccine.availability.update');
});

// Hospital registration route (public)
Route::get('/hospital/register', [HospitalController::class, 'register'])->name('hospital.register');
Route::post('/hospital/register', [HospitalController::class, 'store'])->name('hospital.store');

// Hospital routes
Route::middleware(['auth', 'hospital'])->prefix('hospital')->group(function () {
    Route::get('/dashboard', [HospitalController::class, 'dashboard'])->name('hospital.dashboard');
    Route::get('/patients', [HospitalController::class, 'patients'])->name('hospital.patients');
    Route::get('/appointments', [HospitalController::class, 'appointments'])->name('hospital.appointments');
    Route::post('/appointments/{appointment}/status', [HospitalController::class, 'updateAppointmentStatus'])->name('hospital.appointments.status');
    Route::get('/covid-tests', [HospitalController::class, 'covidTests'])->name('hospital.covid.tests');
    Route::post('/covid-tests/{test}/update', [HospitalController::class, 'updateCovidTest'])->name('hospital.covid.tests.update');
    Route::get('/vaccinations', [HospitalController::class, 'vaccinations'])->name('hospital.vaccinations');
    Route::post('/vaccinations/{appointment}/status', [HospitalController::class, 'updateVaccinationStatus'])->name('hospital.vaccinations.status');
});

// Patient routes
Route::middleware(['auth', 'patient'])->prefix('patient')->group(function () {
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('patient.dashboard');
    Route::get('/search-hospitals', [PatientController::class, 'searchHospitals'])->name('patient.search.hospitals');
    Route::post('/book-appointment/{hospital}', [PatientController::class, 'bookAppointment'])->name('patient.book.appointment');
    Route::get('/my-appointments', [PatientController::class, 'myAppointments'])->name('patient.appointments');
    Route::get('/results', [PatientController::class, 'viewResults'])->name('patient.results');
    Route::get('/profile', [PatientController::class, 'profile'])->name('patient.profile');
    Route::post('/profile', [PatientController::class, 'updateProfile'])->name('patient.profile.update');
});

// Hospital management routes (for admin)
Route::middleware(['auth', 'admin'])->resource('hospitals', HospitalController::class);

