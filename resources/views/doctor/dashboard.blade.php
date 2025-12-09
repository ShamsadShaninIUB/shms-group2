@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Doctor's Dashboard</h1>
        <div>
            <a href="{{ route('doctor.appointments.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create Appointment</a>
            <a href="{{ route('doctor.prescriptions.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded ml-4">Create Prescription</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-lg font-semibold mb-2">Today's Appointments</h2>
            <p class="text-3xl font-bold">{{ $appointments->where('dAppointmentDateTime', '>=', today())->where('dAppointmentDateTime', '<', today()->addDay())->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-lg font-semibold mb-2">Total Appointments</h2>
            <p class="text-3xl font-bold">{{ $appointments->count() }}</p>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="text-xl font-bold mb-4">Upcoming Appointments</h2>
        <div class="overflow-x-auto bg-white rounded-lg shadow-md">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Patient</th>
                        <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Date & Time</th>
                        <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Purpose</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @forelse($appointments->where('dAppointmentDateTime', '>=', today())->sortBy('dAppointmentDateTime')->take(5) as $appointment)
                    <tr>
                        <td class="text-left py-3 px-4">{{ $appointment->patient->cName ?? 'N/A' }}</td>
                        <td class="text-left py-3 px-4">{{ $appointment->dAppointmentDateTime }}</td>
                        <td class="text-left py-3 px-4">{{ $appointment->cPurpose }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4">No upcoming appointments.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
