@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Create Prescription</h1>

    <form action="{{ route('doctor.prescriptions.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="cPatientID" class="block text-gray-700 text-sm font-bold mb-2">Patient:</label>
            <select name="cPatientID" id="cPatientID" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                @foreach($patients as $patient)
                    <option value="{{ $patient->cPatientID }}">{{ $patient->cName }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="dPrescriptionDate" class="block text-gray-700 text-sm font-bold mb-2">Prescription Date:</label>
            <input type="date" name="dPrescriptionDate" id="dPrescriptionDate" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label for="cMedication" class="block text-gray-700 text-sm font-bold mb-2">Medication:</label>
            <input type="text" name="cMedication" id="cMedication" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label for="cDosage" class="block text-gray-700 text-sm font-bold mb-2">Dosage:</label>
            <input type="text" name="cDosage" id="cDosage" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label for="cInstructions" class="block text-gray-700 text-sm font-bold mb-2">Instructions:</label>
            <textarea name="cInstructions" id="cInstructions" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required></textarea>
        </div>

        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Create Prescription</button>
    </form>
</div>
@endsection
