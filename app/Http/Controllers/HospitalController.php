<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Appointment;
use App\Models\User;
use App\Models\CovidTest;
use App\Models\Vaccination;
use App\Models\VaccineType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HospitalController extends Controller
{
    public function dashboard()
    { 
        $hospital = Auth::user()->hospital;
        $totalPatients = $hospital->appointments()->distinct('patient_id')->count();
        $totalAppointments = $hospital->appointments()->count();
        $pendingAppointments = $hospital->appointments()->where('status', 'pending')->count();
        $totalTests = $hospital->covidTests()->count();

        return view('hospitals.dashboard', compact(
            'hospital',
            'totalPatients',
            'totalAppointments',
            'pendingAppointments',
            'totalTests'
        ));
    }

    public function register()
    {
        return view('hospitals.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'phone' => ['required', 'regex:/^\+?[0-9\s\-]{7,15}$/'],
            'terms' => 'required|accepted',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'hospital',
            'address' => $request->address,
            'phone' => $request->phone,
        ]);

        Hospital::create([
            'name' => $request->name,
            'address' => $request->address,
            'location' => $request->city . ', ' . $request->state . ' - ' . $request->pincode,
            'user_id' => $user->id,
            'email' => $request->email,
            'phone' => $request->phone,
            'is_approved' => false,
        ]);

        return redirect()->route('login')->with('success', 'Hospital registration submitted. Please wait for admin approval.');
    }

    public function patients()
    {
        $hospital = Auth::user()->hospital;
        $patients = User::where('role', 'patient')
            ->whereHas('appointments', function($query) use ($hospital) {
                $query->where('hospital_id', $hospital->id);
            })->get();

        return view('hospitals.patients', compact('patients'));
    }

    public function appointments()
    {
        $hospital = Auth::user()->hospital;
        $appointments = $hospital->appointments()->with(['patient', 'vaccineType'])->get();

        return view('hospitals.appointments', compact('appointments'));
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed',
        ]);

        // Disallow any changes once terminal (approved or rejected)
        if (in_array($appointment->status, ['approved', 'rejected'], true) && $request->status !== $appointment->status) {
            return redirect()->back()->withErrors([
                'status' => ucfirst($appointment->status) . ' appointments cannot be changed.'
            ]);
        }

        $appointment->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Appointment status updated successfully.');
    }

    public function covidTests()
    {
        $hospital = Auth::user()->hospital;
        $tests = $hospital->covidTests()->with('patient')->get();

        return view('hospitals.covid_tests', compact('tests'));
    }

    public function updateCovidTest(Request $request, CovidTest $test)
    {
        $request->validate([
            'result' => 'required|in:positive,negative,pending',
            'notes' => 'nullable|string',
        ]);

        $test->update([
            'result' => $request->result,
            'notes' => $request->notes,
            'result_date' => now(),
        ]);

        return redirect()->back()->with('success', 'COVID test result updated successfully.');
    }

    public function vaccinations()
    {
        $hospital = Auth::user()->hospital;
        $vaccinations = $hospital->appointments()
            ->where('type', 'vaccination')
            ->with(['patient', 'vaccineType'])
            ->get();

        return view('hospitals.vaccinations', compact('vaccinations'));
    }

    public function updateVaccinationStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:completed,pending',
            'dose_number' => 'required|integer|min:1',
        ]);

        // Disallow any changes once terminal (approved or rejected)
        if (in_array($appointment->status, ['approved', 'rejected'], true)) {
            return redirect()->back()->withErrors([
                'status' => ucfirst($appointment->status) . ' appointments cannot be changed.'
            ]);
        }

        $appointment->update(['status' => $request->status]);

        if ($request->status === 'completed') {
            Vaccination::create([
                'patient_id' => $appointment->patient_id,
                'hospital_id' => $appointment->hospital_id,
                'vaccine_type_id' => $appointment->vaccine_type_id,
                'vaccine_type' => $appointment->vaccineType->name,
                'vaccination_date' => now(),
                'dose_number' => $request->dose_number,
            ]);
        }

        return redirect()->back()->with('success', 'Vaccination status updated successfully.');
    }
}
