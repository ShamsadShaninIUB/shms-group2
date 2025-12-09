@extends('layouts.app')

@section('title', 'Patient History')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Patient History</h1>
        <p class="mt-2 text-gray-600">View complete medical history for {{ $patient->cName }}</p>
    </div>

    <!-- Patient Info Card -->
    <div class="bg-white overflow-hidden shadow rounded-lg mb-8">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <img class="h-16 w-16 rounded-full" src="https://ui-avatars.com/api/?name={{ $patient->cName }}&background=10B981&color=white" alt="{{ $patient->cName }}">
                    <div class="ml-4">
                        <h2 class="text-xl font-bold text-gray-900">{{ $patient->cName }}</h2>
                        <p class="text-sm text-gray-500">Patient ID: {{ $patient->cPatientID }}</p>
                        <div class="flex items-center mt-2 space-x-4">
                            <span class="text-sm text-gray-600"><i class="fas fa-birthday-cake mr-1"></i>Age: {{ $patient->nAge ?? 'N/A' }}</span>
                            <span class="text-sm text-gray-600"><i class="fas fa-venus-mars mr-1"></i>{{ $patient->cGender ?? 'N/A' }}</span>
                            <span class="text-sm text-gray-600"><i class="fas fa-phone mr-1"></i>{{ $patient->cContactNumber }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                        <i class="fas fa-edit mr-2"></i>Edit Profile
                    </button>
                    <button class="px-4 py-2 bg-green-600 text-white rounded-md text-sm font-medium hover:bg-green-700">
                        <i class="fas fa-file-medical mr-2"></i>New Record
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Medical Records Tabs -->
    <div class="bg-white shadow rounded-lg">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                <button class="tab-button border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="medical-records">
                    Medical Records
                </button>
                <button class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="prescriptions">
                    Prescriptions
                </button>
                <button class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="lab-tests">
                    Lab Tests
                </button>
                <button class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="appointments">
                    Appointments
                </button>
                <button class="tab-button border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm" data-tab="billing">
                    Billing
                </button>
            </nav>
        </div>

        <!-- Medical Records Tab -->
        <div id="medical-records" class="tab-content p-6">
            <div class="space-y-6">
                @foreach($medicalRecords as $record)
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Record #{{ $record->cRecordID }}</h3>
                            <p class="text-sm text-gray-500">Created on {{ $record->dRecordDate }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $record->cFollowUpRequired ? 'Follow-up Required' : 'Completed' }}
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Diagnosis</h4>
                            <p class="text-sm text-gray-900 bg-gray-50 p-3 rounded">{{ $record->cDiagnosisDetails }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Treatment Notes</h4>
                            <p class="text-sm text-gray-900 bg-gray-50 p-3 rounded">{{ $record->cTreatmentNotes }}</p>
                        </div>
                    </div>
                    
                    @if($record->cSymptoms)
                    <div class="mt-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-2">Symptoms</h4>
                        <p class="text-sm text-gray-900">{{ $record->cSymptoms }}</p>
                    </div>
                    @endif
                    
                    <div class="mt-4 flex space-x-2">
                        <button class="text-xs bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                            <i class="fas fa-eye mr-1"></i>View Full
                        </button>
                        <button class="text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                            <i class="fas fa-print mr-1"></i>Print
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Prescriptions Tab -->
        <div id="prescriptions" class="tab-content p-6 hidden">
            <div class="space-y-4">
                @foreach($patientPrescriptions as $prescription)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <span class="text-sm font-medium text-gray-900">{{ $prescription->cPrescriptionID }}</span>
                                <span class="ml-2 text-sm text-gray-500">{{ $prescription->dIssueDate }}</span>
                            </div>
                            <p class="text-sm text-gray-900">{{ $prescription->cMedicineDetails }}</p>
                        </div>
                        <div class="ml-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $prescription->cStatus === 'Active' ? 'bg-green-100 text-green-800' : 
                                   'bg-gray-100 text-gray-800' }}">
                                {{ $prescription->cStatus }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Lab Tests Tab -->
        <div id="lab-tests" class="tab-content p-6 hidden">
            <div class="space-y-4">
                @foreach($patientLabTests as $test)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <span class="text-sm font-medium text-gray-900">{{ $test->cTestID }}</span>
                                <span class="ml-2 text-sm text-gray-500">{{ $test->dTestDate }}</span>
                            </div>
                            <p class="text-sm text-gray-900">{{ $test->cTestType }}</p>
                            @if($test->cResultSummary)
                            <p class="text-sm text-gray-700 mt-2"><strong>Results:</strong> {{ $test->cResultSummary }}</p>
                            @endif
                        </div>
                        <div class="ml-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $test->cStatus === 'Completed' ? 'bg-green-100 text-green-800' : 
                                   'bg-yellow-100 text-yellow-800' }}">
                                {{ $test->cStatus }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Appointments Tab -->
        <div id="appointments" class="tab-content p-6 hidden">
            <div class="space-y-4">
                @foreach($patientAppointments as $appointment)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <span class="text-sm font-medium text-gray-900">{{ $appointment->cAppointmentID }}</span>
                                <span class="ml-2 text-sm text-gray-500">{{ $appointment->dDate }} {{ $appointment->dTime }}</span>
                            </div>
                            <p class="text-sm text-gray-900">{{ $appointment->cPurpose }}</p>
                        </div>
                        <div class="ml-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $appointment->cStatus === 'Completed' ? 'bg-green-100 text-green-800' : 
                                   $appointment->cStatus === 'Scheduled' ? 'bg-blue-100 text-blue-800' :
                                   'bg-red-100 text-red-800' }}">
                                {{ $appointment->cStatus }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Billing Tab -->
        <div id="billing" class="tab-content p-6 hidden">
            <div class="space-y-4">
                @foreach($patientBillings as $billing)
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <span class="text-sm font-medium text-gray-900">{{ $billing->cInvoiceID }}</span>
                                <span class="ml-2 text-sm text-gray-500">{{ $billing->dIssueDate }}</span>
                            </div>
                            <p class="text-sm text-gray-900">Amount: ৳{{ number_format($billing->nTotalAmount, 2) }}</p>
                        </div>
                        <div class="ml-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $billing->cPaymentStatus === 'Paid' ? 'bg-green-100 text-green-800' : 
                                   'bg-red-100 text-red-800' }}">
                                {{ $billing->cPaymentStatus }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
// Tab functionality
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetTab = button.getAttribute('data-tab');
            
            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => {
                btn.classList.remove('border-blue-500', 'text-blue-600');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });
            
            // Add active class to clicked button and corresponding content
            button.classList.remove('border-transparent', 'text-gray-500');
            button.classList.add('border-blue-500', 'text-blue-600');
            document.getElementById(targetTab).classList.remove('hidden');
        });
    });
});
</script>
@endsection