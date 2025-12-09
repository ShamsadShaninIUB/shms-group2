@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
        <p class="mt-2 text-gray-600">Welcome {{ auth()->user()->name }}! Manage hospital operations and analytics.</p>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Patients</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $totalPatients }}</dd>
                            <dd class="text-sm text-green-600">
                                <i class="fas fa-arrow-up"></i> {{ round($patientGrowth) }}% from last month
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <i class="fas fa-user-md text-white text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Doctors</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $activeDoctors }}</dd>
                            <dd class="text-sm text-green-600">
                                <i class="fas fa-check"></i> All available
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                        <i class="fas fa-dollar-sign text-white text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Revenue</dt>
                            <dd class="text-lg font-medium text-gray-900">₹{{ number_format($totalRevenue, 2) }}</dd>
                            <dd class="text-sm text-green-600">
                                <i class="fas fa-arrow-up"></i> {{ round($revenueGrowth) }}% from last month
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                        <i class="fas fa-calendar-check text-white text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Today's Appointments</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $todayAppointments }}</dd>
                            <dd class="text-sm text-orange-600">
                                <i class="fas fa-clock"></i> {{ $pendingAppointments }} pending
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Revenue Chart -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Revenue Overview (Last 7 Days)</h3>
                </div>
                <div class="h-64">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Patient Demographics -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Patient Demographics</h3>
                </div>
                <div class="h-64">
                    <canvas id="demographicsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <!-- Department Performance -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Department Performance</h3>
                <div class="space-y-4">
                    @foreach($departmentStats as $dept)
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-sm font-medium text-gray-700">{{ $dept->name }}</span>
                            <span class="text-sm text-gray-500">{{ $dept->appointments_count }} appointments</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $dept->performance }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Recent Activities</h3>
                <div class="space-y-4">
                    @forelse($recentActivities as $activity)
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-{{ $activity->icon }} text-blue-600 text-xs"></i>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-900">{{ $activity->description }}</p>
                            <p class="text-xs text-gray-500">{{ $activity->time }}</p>
                        </div>
                    </div>
                    @empty
                        <p class="text-sm text-gray-500">No recent activities.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8 bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center justify-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-users-cog text-blue-600 text-2xl mb-2"></i>
                    <span class="text-sm font-medium text-gray-900">User Management</span>
                </a>
                <a href="{{ route('admin.reports') }}" class="flex flex-col items-center justify-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-chart-line text-green-600 text-2xl mb-2"></i>
                    <span class="text-sm font-medium text-gray-900">Reports</span>
                </a>
                <a href="#" class="flex flex-col items-center justify-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-cog text-purple-600 text-2xl mb-2"></i>
                    <span class="text-sm font-medium text-gray-900">Settings</span>
                </a>
                <a href="#" class="flex flex-col items-center justify-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-database text-yellow-600 text-2xl mb-2"></i>
                    <span class="text-sm font-medium text-gray-900">Backup</span>
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: @json($revenueChartData['labels']),
        datasets: [{
            label: 'Revenue',
            data: @json($revenueChartData['data']),
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₹' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Demographics Chart
const demographicsCtx = document.getElementById('demographicsChart').getContext('2d');
new Chart(demographicsCtx, {
    type: 'doughnut',
    data: {
        labels: @json($demographicsChartData['labels']),
        datasets: [{
            data: @json($demographicsChartData['data']),
            backgroundColor: [
                'rgb(59, 130, 246)', // Male
                'rgb(236, 72, 153)', // Female
                'rgb(156, 163, 175)'  // Other
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endsection
