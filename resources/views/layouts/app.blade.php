<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Smart Healthcare Management System')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans">
<div class="min-h-screen bg-gray-100">
@php
    $role = auth()->user()->role;
    $dashboardRoute = route($role . '.dashboard');

    // Define classes for active and inactive navigation links
    $activeClasses = 'border-blue-600 text-gray-900';
    $inactiveClasses = 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700';
    $baseClasses = 'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium';

    // Define classes for mobile navigation
    $mobileActiveClasses = 'bg-blue-50 border-blue-600 text-blue-700';
    $mobileInactiveClasses = 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800';
    $mobileBaseClasses = 'block pl-3 pr-4 py-2 border-l-4 text-base font-medium';
@endphp

    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo -->
                    <a href="{{ $dashboardRoute }}" class="flex-shrink-0 flex items-center">
                        <i class="fas fa-hospital text-blue-600 text-2xl mr-2"></i>
                        <span class="text-xl font-bold text-gray-900">SmartHealth</span>
                    </a>
                    
                    <!-- Desktop Navigation -->
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        @auth
                            <a href="{{ $dashboardRoute }}" class="{{ request()->routeIs($role . '.dashboard') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                <i class="fas fa-home mr-2"></i>Dashboard
                            </a>

                            @if($role === 'admin')
                                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-users mr-2"></i>Users
                                </a>
                                <a href="{{ route('admin.doctors.index') }}" class="{{ request()->routeIs('admin.doctors.*') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-user-md mr-2"></i>Doctors
                                </a>
                                <a href="{{ route('admin.patients.index') }}" class="{{ request()->routeIs('admin.patients.*') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-user-injured mr-2"></i>Patients
                                </a>
                                <a href="{{ route('admin.appointments.index') }}" class="{{ request()->routeIs('admin.appointments.*') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-calendar-check mr-2"></i>Appointments
                                </a>
                                <a href="{{ route('admin.billing.index') }}" class="{{ request()->routeIs('admin.billing.*') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-file-invoice-dollar mr-2"></i>Billing
                                </a>
                                <a href="{{ route('admin.analytics') }}" class="{{ request()->routeIs('admin.analytics') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-chart-line mr-2"></i>Analytics
                                </a>
                                <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-file-alt mr-2"></i>Reports
                                </a>
                            @elseif($role === 'doctor')
                                <a href="{{ route('doctor.appointments') }}" class="{{ request()->routeIs('doctor.appointments*') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-calendar-alt mr-2"></i>Appointments
                                </a>
                                <a href="{{ route('doctor.prescriptions') }}" class="{{ request()->routeIs('doctor.prescriptions*') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-prescription mr-2"></i>Prescriptions
                                </a>
                            @elseif($role === 'patient')
                                <a href="{{ route('patient.book-appointment') }}" class="{{ request()->routeIs('patient.book-appointment') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-calendar-plus mr-2"></i>Book Appointment
                                </a>
                                <a href="{{ route('patient.medical-history') }}" class="{{ request()->routeIs('patient.medical-history') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-file-medical mr-2"></i>Medical History
                                </a>
                                <a href="{{ route('patient.prescriptions') }}" class="{{ request()->routeIs('patient.prescriptions') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-pills mr-2"></i>Prescriptions
                                </a>
                                <a href="{{ route('patient.billing') }}" class="{{ request()->routeIs('patient.billing') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-file-invoice mr-2"></i>Billing
                                </a>
                                <a href="{{ route('patient.symptom-checker') }}" class="{{ request()->routeIs('patient.symptom-checker') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-stethoscope mr-2"></i>Symptom Checker
                                </a>
                           @elseif($role === 'lab')
                                <a href="{{ route('lab.tests') }}" class="{{ request()->routeIs('lab.tests') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-flask mr-2"></i>Lab Tests
                                </a>
                            @elseif($role === 'pharmacy')
                                <a href="{{ route('pharmacy.prescriptions') }}" class="{{ request()->routeIs('pharmacy.prescriptions') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-pills mr-2"></i>Prescriptions
                                </a>
                            @elseif($role === 'reception')
                                <a href="{{ route('reception.appointments') }}" class="{{ request()->routeIs('reception.appointments') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-calendar-alt mr-2"></i>Appointments
                                </a>
                                <a href="{{ route('reception.patients') }}" class="{{ request()->routeIs('reception.patients') ? $activeClasses : $inactiveClasses }} {{ $baseClasses }}">
                                    <i class="fas fa-users mr-2"></i>Patients
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
                
                @auth
                <!-- Right side navigation -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <!-- Notifications -->
                    <button class="relative p-2 text-gray-500 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500" onclick="toggleNotifications()">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute top-1 right-1 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                    </button>
                    
                    <!-- User menu -->
                    <div class="ml-3 relative" x-data="{ open: false }">
                        <div>
                            <button @click="open = !open" class="flex text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <span class="sr-only">Open user menu</span>
                                <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=3B82F6&color=white" alt="{{ auth()->user()->name }}">
                            </button>
                        </div>
                        
                        <div x-show="open" @click.away="open = false" x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-2 w-4"></i>Profile
                            </a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-cog mr-2 w-4"></i>Settings
                            </a>
                            <div class="border-t border-gray-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2 w-4"></i>Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Mobile menu button -->
                    <div class="flex items-center sm:hidden">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500">
                            <span class="sr-only">Open main menu</span>
                            <i class="fas fa-bars text-xl" x-show="!mobileMenuOpen"></i>
                            <i class="fas fa-times text-xl" x-show="mobileMenuOpen"></i>
                        </button>
                    </div>
                </div>
                @endauth
            </div>
        </div>
        
        <!-- Mobile navigation -->
        <div class="sm:hidden" x-show="mobileMenuOpen" x-cloak>
            <div class="pt-2 pb-3 space-y-1">
                @auth
                    <a href="{{ $dashboardRoute }}" class="{{ request()->routeIs($role . '.dashboard') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                        <i class="fas fa-home mr-3 w-5"></i>Dashboard
                    </a>

                    @if($role === 'admin')
                        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-users mr-3 w-5"></i>Users
                        </a>
                        <a href="{{ route('admin.doctors.index') }}" class="{{ request()->routeIs('admin.doctors.*') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-user-md mr-3 w-5"></i>Doctors
                        </a>
                        <a href="{{ route('admin.patients.index') }}" class="{{ request()->routeIs('admin.patients.*') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-user-injured mr-3 w-5"></i>Patients
                        </a>
                        <a href="{{ route('admin.appointments.index') }}" class="{{ request()->routeIs('admin.appointments.*') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-calendar-check mr-3 w-5"></i>Appointments
                        </a>
                        <a href="{{ route('admin.billing.index') }}" class="{{ request()->routeIs('admin.billing.*') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-file-invoice-dollar mr-3 w-5"></i>Billing
                        </a>
                        <a href="{{ route('admin.analytics') }}" class="{{ request()->routeIs('admin.analytics') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-chart-line mr-3 w-5"></i>Analytics
                        </a>
                        <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-file-alt mr-3 w-5"></i>Reports
                        </a>
                    @elseif($role === 'doctor')
                        <a href="{{ route('doctor.appointments') }}" class="{{ request()->routeIs('doctor.appointments*') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-calendar-alt mr-3 w-5"></i>Appointments
                        </a>
                        <a href="{{ route('doctor.prescriptions') }}" class="{{ request()->routeIs('doctor.prescriptions*') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-prescription mr-3 w-5"></i>Prescriptions
                        </a>
                    @elseif($role === 'patient')
                        <a href="{{ route('patient.book-appointment') }}" class="{{ request()->routeIs('patient.book-appointment') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-calendar-plus mr-3 w-5"></i>Book Appointment
                        </a>
                        <a href="{{ route('patient.medical-history') }}" class="{{ request()->routeIs('patient.medical-history') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-file-medical mr-3 w-5"></i>Medical History
                        </a>
                         <a href="{{ route('patient.prescriptions') }}" class="{{ request()->routeIs('patient.prescriptions') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-pills mr-3 w-5"></i>Prescriptions
                        </a>
                        <a href="{{ route('patient.billing') }}" class="{{ request()->routeIs('patient.billing') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-file-invoice mr-3 w-5"></i>Billing
                        </a>
                        <a href="{{ route('patient.symptom-checker') }}" class="{{ request()->routeIs('patient.symptom-checker') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-stethoscope mr-3 w-5"></i>Symptom Checker
                        </a>
                    @elseif($role === 'lab')
                        <a href="{{ route('lab.tests') }}" class="{{ request()->routeIs('lab.tests') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-flask mr-3 w-5"></i>Lab Tests
                        </a>
                    @elseif($role === 'pharmacy')
                        <a href="{{ route('pharmacy.prescriptions') }}" class="{{ request()->routeIs('pharmacy.prescriptions') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-pills mr-3 w-5"></i>Prescriptions
                        </a>
                    @elseif($role === 'reception')
                        <a href="{{ route('reception.appointments') }}" class="{{ request()->routeIs('reception.appointments') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-calendar-alt mr-3 w-5"></i>Appointments
                        </a>
                        <a href="{{ route('reception.patients') }}" class="{{ request()->routeIs('reception.patients') ? $mobileActiveClasses : $mobileInactiveClasses }} {{ $mobileBaseClasses }}">
                            <i class="fas fa-users mr-3 w-5"></i>Patients
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>
    
    <!-- Page Heading -->
    @hasSection('header')
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                @yield('header')
            </div>
        </header>
    @endif

    <!-- Notifications Panel -->
    <div id="notificationsPanel" class="hidden fixed inset-y-0 right-0 max-w-sm w-full bg-white shadow-xl z-50 transform"
         x-data="{ show: false }" x-show="show" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full">
        <div class="flex items-center justify-between p-4 border-b">
            <h3 class="text-lg font-medium text-gray-900">Notifications</h3>
            <button @click="show = false" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-4 space-y-4">
            <!-- Sample Notifications -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                    <div>
                        <p class="text-sm font-medium text-blue-900">System Update</p>
                        <p class="text-sm text-blue-700 mt-1">New features have been added to the system.</p>
                        <p class="text-xs text-blue-600 mt-2">2 hours ago</p>
                    </div>
                </div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-check-circle text-green-600 mt-1 mr-3"></i>
                    <div>
                        <p class="text-sm font-medium text-green-900">Appointment Completed</p>
                        <p class="text-sm text-green-700 mt-1">Patient appointment has been completed successfully.</p>
                        <p class="text-xs text-green-600 mt-2">5 hours ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Page Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex justify-center md:justify-start space-x-6">
                    <a href="#" class="text-gray-400 hover:text-gray-500"><i class="fab fa-facebook text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-gray-500"><i class="fab fa-twitter text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-gray-500"><i class="fab fa-linkedin text-xl"></i></a>
                    <a href="#" class="text-gray-400 hover:text-gray-500"><i class="fab fa-instagram text-xl"></i></a>
                </div>
                <div class="mt-8 md:mt-0 md:order-1">
                    <p class="text-center text-sm text-gray-500">
                        &copy; {{ date('Y') }} Smart Healthcare Management System. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>
    
    @stack('scripts')
    
    <script>
    function toggleNotifications() {
        const panel = document.getElementById('notificationsPanel');
        const alpineData = panel.__x;
        alpineData.data.show = !alpineData.data.show;
    }
    
    // Close notifications panel when clicking outside
    document.addEventListener('click', function(event) {
        const panel = document.getElementById('notificationsPanel');
        const button = event.target.closest('button[onclick="toggleNotifications()"]');
        
        if (panel && !panel.contains(event.target) && !button) {
            panel.__x.data.show = false;
        }
    });
    </script>
</div>
</body>
</html>
