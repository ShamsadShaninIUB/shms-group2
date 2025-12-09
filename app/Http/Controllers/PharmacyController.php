<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:pharmacy');
    }

    public function dashboard()
    {
        $prescriptions = Prescription::where('cStatus', 'Active')
            ->orderBy('dIssueDate', 'desc')
            ->take(20)
            ->get();

        return view('pharmacy.dashboard', compact('prescriptions'));
    }

    public function prescriptions()
    {
        $prescriptions = Prescription::orderBy('dIssueDate', 'desc')
            ->get();

        return view('pharmacy.prescriptions', compact('prescriptions'));
    }

    public function prescriptionDetail($cPrescriptionID)
    {
        $prescription = Prescription::findOrFail($cPrescriptionID);
        $patient = $prescription->patient;
        $doctor = $prescription->doctor;

        return view('pharmacy.prescription-detail', compact('prescription', 'patient', 'doctor'));
    }

    public function markAsDispensed($cPrescriptionID)
    {
        $prescription = Prescription::findOrFail($cPrescriptionID);
        $prescription->cStatus = 'Dispensed';
        $prescription->save();

        return redirect()->route('pharmacy.prescriptions')
            ->with('success', 'Prescription marked as dispensed!');
    }

    public function markAsCollected($cPrescriptionID)
    {
        $prescription = Prescription::findOrFail($cPrescriptionID);
        $prescription->cStatus = 'Collected';
        $prescription->save();

        return redirect()->route('pharmacy.prescriptions')
            ->with('success', 'Prescription marked as collected!');
    }

    public function createPrescription(Request $request)
    {
        $request->validate([
            'cPatientID' => 'required|exists:tblpatient,cPatientID',
            'cDoctorID' => 'required|exists:tbldoctor,cDoctorID',
            'cMedicineDetails' => 'required|string|max:255',
            'cInstructions' => 'nullable|string|max:255',
        ]);

        $prescription = new Prescription();
        $prescription->cPrescriptionID = 'RX-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $prescription->cPatientID = $request->cPatientID;
        $prescription->cDoctorID = $request->cDoctorID;
        $prescription->dIssueDate = now();
        $prescription->cMedicineDetails = $request->cMedicineDetails;
        $prescription->cInstructions = $request->cInstructions;
        $prescription->cStatus = 'Active';
        $prescription->save();

        return redirect()->route('pharmacy.prescriptions')
            ->with('success', 'Prescription created successfully!');
    }
}