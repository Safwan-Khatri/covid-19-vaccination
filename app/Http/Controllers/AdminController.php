<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hospital;
use App\Models\Appointment;
use App\Models\Vaccination;
use App\Models\CovidTest;
use App\Models\VaccineType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPatients = User::where('role', 'patient')->count();
        $totalHospitals = Hospital::count();
        $totalAppointments = Appointment::count();
        $totalVaccinations = Vaccination::count();
        $totalTests = CovidTest::count();
        $pendingHospitals = Hospital::where('is_approved', false)->count();

        return view('admin.dashboard', compact(
            'totalPatients',
            'totalHospitals',
            'totalAppointments',
            'totalVaccinations',
            'totalTests',
            'pendingHospitals'
        ));
    }

    public function patients()
    {
        $patients = User::where('role', 'patient')->get();
        return view('admin.patients', compact('patients'));
    }

    public function hospitals()
    {
        $hospitals = Hospital::all();
        return view('admin.hospitals', compact('hospitals'));
    }

    public function approveHospital(Hospital $hospital)
    {
        $hospital->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Hospital approved successfully.');
    }

    public function rejectHospital(Hospital $hospital)
    {
        $hospital->delete();
        return redirect()->back()->with('success', 'Hospital rejected and removed successfully.');
    }

    public function appointments()
    {
        $appointments = Appointment::with(['patient', 'hospital'])->get();
        return view('admin.appointments', compact('appointments'));
    }

    public function reports(Request $request)
    {
        $reportType = $request->get('type', 'daily');
        $date = $request->get('date', now()->format('Y-m-d'));

        $query = Appointment::with(['patient', 'hospital']);

        switch ($reportType) {
            case 'daily':
                $query->whereDate('appointment_time', $date);
                break;
            case 'weekly':
                $startOfWeek = now()->startOfWeek();
                $endOfWeek = now()->endOfWeek();
                $query->whereBetween('appointment_time', [$startOfWeek, $endOfWeek]);
                break;
            case 'monthly':
                $query->whereMonth('appointment_time', now()->month)
                    ->whereYear('appointment_time', now()->year);
                break;
        }

        $appointments = $query->get();

        return view('admin.reports', compact('appointments', 'reportType', 'date'));
    }

    public function exportReports(Request $request)
    {
        $reportType = $request->get('type', 'daily');
        $date = $request->get('date', now()->format('Y-m-d'));

        $query = Appointment::with(['patient', 'hospital']);

        switch ($reportType) {
            case 'daily':
                $query->whereDate('appointment_time', $date);
                break;
            case 'weekly':
                $startOfWeek = now()->startOfWeek();
                $endOfWeek = now()->endOfWeek();
                $query->whereBetween('appointment_time', [$startOfWeek, $endOfWeek]);
                break;
            case 'monthly':
                $query->whereMonth('appointment_time', now()->month)
                    ->whereYear('appointment_time', now()->year);
                break;
        }

        $appointments = $query->get();

        // CSV export logic would go here
        // For now, we'll just return a view
        return view('admin.export_reports', compact('appointments', 'reportType', 'date'));
    }

    public function vaccineAvailability()
    {
        $vaccines = VaccineType::all();
        return view('admin.vaccine_availability', compact('vaccines'));
    }

    public function updateVaccineAvailability(Request $request, VaccineType $vaccine)
    {
        $vaccine->update([
            'is_available' => $request->is_available
        ]);
        
        return redirect()->back()->with('success', 'Vaccine availability updated successfully.');
    }

    public function covidTests()
    {
        $tests = CovidTest::with(['patient', 'hospital'])->get();
        return view('admin.covid_tests', compact('tests'));
    }
}
