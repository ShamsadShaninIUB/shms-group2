@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Your Appointments</h1>

    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="min-w-full bg-white">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Appointment ID</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Patient Name</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Date & Time</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Purpose</th>
                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Status</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse($appointments as $appointment)
                <tr>
                    <td class="text-left py-3 px-4">{{ $appointment->cAppointmentID }}</td>
                    <td class="text-left py-3 px-4">{{ $appointment->patient->cName ?? 'N/A' }}</td>
                    <td class="text-left py-3 px-4">{{ $appointment->dAppointmentDateTime }}</td>
                    <td class="text-left py-3 px-4">{{ $appointment->cPurpose }}</td>
                    <td class="text-left py-3 px-4">{{ $appointment->cStatus }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">You have no appointments.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
