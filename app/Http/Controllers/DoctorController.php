<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\Patient;
use Carbon\Carbon;

class DoctorController extends Controller
{
    /**
     * Display the doctor's dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $doctor = Auth::user()->doctor;
        $appointments = Appointment::where('cDoctorID', $doctor->cDoctorID)->get();

        return view('doctor.dashboard', [
            'doctor' => $doctor,
            'appointments' => $appointments,
        ]);
    }

    /**
     * Display a listing of the doctor's appointments.
     *
     * @return \Illuminate\View\View
     */
    public function appointments()
    {
        $doctor = Auth::user()->doctor;
        $appointments = Appointment::where('cDoctorID', $doctor->cDoctorID)->with('patient')->get();

        return view('doctor.appointments', compact('appointments'));
    }

    /**
     * Show the form for creating a new appointment.
     *
     * @return \Illuminate\View\View
     */
    public function createAppointment()
    {
        $patients = Patient::all();
        return view('doctor.appointments.create', compact('patients'));
    }

    /**
     * Store a newly created appointment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeAppointment(Request $request)
    {
        $request->validate([
            'cPatientID' => 'required|exists:tblpatient,cPatientID',
            'dAppointmentDateTime' => 'required|date',
            'cPurpose' => 'required|string|max:255',
        ]);

        $doctor = Auth::user()->doctor;

        Appointment::create([
            'cAppointmentID' => 'APT' . str_pad(Appointment::count() + 1, 6, '0', STR_PAD_LEFT),
            'cPatientID' => $request->cPatientID,
            'cDoctorID' => $doctor->cDoctorID,
            'dAppointmentDateTime' => $request->dAppointmentDateTime,
            'cPurpose' => $request->cPurpose,
            'cStatus' => 'Scheduled',
        ]);

        return redirect()->route('doctor.dashboard')->with('success', 'Appointment created successfully.');
    }

    /**
     * Display a listing of the doctor's prescriptions.
     *
     * @return \Illuminate\View\View
     */
    public function prescriptions()
    {
        $doctor = Auth::user()->doctor;
        $prescriptions = Prescription::where('cDoctorID', $doctor->cDoctorID)->with('patient')->get();

        return view('doctor.prescriptions', compact('prescriptions'));
    }

    /**
     * Show the form for creating a new prescription.
     *
     * @return \Illuminate\View\View
     */
    public function createPrescription()
    {
        $patients = Patient::all();
        return view('doctor.prescriptions.create', compact('patients'));
    }

    /**
     * Store a newly created prescription in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storePrescription(Request $request)
    {
        $request->validate([
            'cPatientID' => 'required|exists:tblpatient,cPatientID',
            'cMedication' => 'required|string|max:255',
            'cDosage' => 'required|string|max:255',
            'cInstructions' => 'required|string',
            'dPrescriptionDate' => 'required|date',
        ]);

        $doctor = Auth::user()->doctor;

        Prescription::create([
            'cPrescriptionID' => 'PRES' . str_pad(Prescription::count() + 1, 6, '0', STR_PAD_LEFT),
            'cPatientID' => $request->cPatientID,
            'cDoctorID' => $doctor->cDoctorID,
            'cMedication' => $request->cMedication,
            'cDosage' => $request->cDosage,
            'cInstructions' => $request->cInstructions,
            'dPrescriptionDate' => $request->dPrescriptionDate,
        ]);

        return redirect()->route('doctor.prescriptions')->with('success', 'Prescription created successfully.');
    }
}
