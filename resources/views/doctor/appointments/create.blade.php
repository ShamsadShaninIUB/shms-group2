@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-4">Create Appointment</h1>

    <form action="{{ route('doctor.appointments.store') }}" method="POST">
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
            <label for="dAppointmentDateTime" class="block text-gray-700 text-sm font-bold mb-2">Appointment Date & Time:</label>
            <input type="datetime-local" name="dAppointmentDateTime" id="dAppointmentDateTime" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label for="cPurpose" class="block text-gray-700 text-sm font-bold mb-2">Purpose:</label>
            <textarea name="cPurpose" id="cPurpose" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required></textarea>
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Create Appointment</button>
    </form>
</div>
@endsection
