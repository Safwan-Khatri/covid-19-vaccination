<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hospital;
use App\Models\Appointment;
use App\Models\Vaccination;
use App\Models\CovidTest;
use App\Models\VaccineType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function dashboard()
    {
        $patient = Auth::user();
        $appointments = $patient->appointments()->with(['hospital', 'vaccineType'])->get();
        $vaccinations = $patient->vaccinations()->with(['hospital', 'vaccineType'])->get();
        $covidTests = $patient->covidTests()->with('hospital')->get();

        return view('patients.dashboard', compact('patient', 'appointments', 'vaccinations', 'covidTests'));
    }

    public function searchHospitals(Request $request)
    {
        $hospitals = Hospital::where('is_approved', true);

        if ($request->has('location')) {
            $hospitals->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->has('name')) {
            $hospitals->where('name', 'like', '%' . $request->name . '%');
        }

        $hospitals = $hospitals->get();

        return view('patients.search_hospitals', compact('hospitals'));
    }

    public function bookAppointment(Request $request, Hospital $hospital)
    {
        $request->validate([
            'appointment_time' => 'required|date|after:now',
            'type' => 'required|in:vaccination,test',
            'vaccine_type_id' => 'nullable|exists:vaccine_types,id',
            'notes' => 'nullable|string',
        ]);

        $patient = Auth::user();

        // Check age restriction for vaccination
        if ($request->type === 'vaccination' && !$patient->canGetVaccination()) {
            return back()->withErrors([
                'type' => 'You must be at least 18 years old to get vaccinated. Your current age is ' . ($patient->getAge() ?? 'unknown') . ' years.'
            ]);
        }

        Appointment::create([
            'patient_id' => Auth::id(),
            'hospital_id' => $hospital->id,
            'appointment_time' => $request->appointment_time,
            'type' => $request->type,
            'vaccine_type_id' => $request->vaccine_type_id,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->route('patient.dashboard')
            ->with('success', 'Appointment requested successfully.');
    }

    public function myAppointments()
    {
        $appointments = Auth::user()->appointments()->with('hospital')->get();
        return view('patients.appointments', compact('appointments'));
    }

    public function viewResults()
    {
        $patient = Auth::user();
        $vaccinations = $patient->vaccinations()->with(['hospital', 'vaccineType'])->get();
        $covidTests = $patient->covidTests()->with('hospital')->get();
        
        return view('patients.results', compact('vaccinations', 'covidTests'));
    }

    public function profile()
    {
        $patient = Auth::user();
        return view('patients.profile', compact('patient'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'address' => 'required|string|max:500',
            'phone' => ['required', 'regex:/^\+?[0-9\s\-]{7,15}$/'],
            'date_of_birth' => 'required|date|before:today',
        ]);

        Auth::user()->update($request->all());

        return redirect()->route('patient.profile')
            ->with('success', 'Profile updated successfully.');
    }
}
