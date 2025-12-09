@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Your Prescriptions</h1>

    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Prescription ID</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Patient Name</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Medication</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Dosage</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Date</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse($prescriptions as $prescription)
                <tr>
                    <td class="text-left py-3 px-4">{{ $prescription->cPrescriptionID }}</td>
                    <td class="text-left py-3 px-4">{{ $prescription->patient->cName ?? 'N/A' }}</td>
                    <td class="text-left py-3 px-4">{{ $prescription->cMedication }}</td>
                    <td class="text-left py-3 px-4">{{ $prescription->cDosage }}</td>
                    <td class="text-left py-3 px-4">{{ $prescription->dPrescriptionDate }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">You have no prescriptions.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
