@extends('layouts.admin')

@section('title', 'Dashboard - Invoice Portal Pro')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your invoice management system')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @foreach($data['stats'] as $index => $stat)
    <div class="floating-card glass dark:glass-dark rounded-2xl p-6 hover:bg-white/10 dark:hover:bg-black/10 transition-all duration-500" style="animation-delay: {{ $index * 0.1 }}s;">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-400">{{ $stat['label'] }}</p>
                <p class="text-3xl font-bold text-slate-800 dark:text-white">{{ $stat['value'] }}</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-r from-{{ $stat['color'] }}-500 to-{{ $stat['color'] }}-600 rounded-xl flex items-center justify-center">
                @if($stat['color'] == 'blue')
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                @elseif($stat['color'] == 'green')
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                </svg>
                @elseif($stat['color'] == 'orange')
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                @else
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                @endif
            </div>
        </div>
        <div class="flex items-center text-sm">
            <span class="text-{{ $stat['trend'] == 'up' ? 'green' : 'red' }}-500 font-medium">{{ $stat['change'] }}</span>
            <span class="text-slate-500 dark:text-slate-400 ml-2">from last month</span>
        </div>
    </div>
    @endforeach
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Invoice Status Chart -->
    <div class="floating-card glass dark:glass-dark rounded-2xl p-6">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-4">Invoice Status Distribution</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 400px; height: 300px; min-width: 400px;">
                <canvas id="statusChart" width="400" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Revenue Trend -->
    <div class="floating-card glass dark:glass-dark rounded-2xl p-6">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-4">Revenue Trend</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 400px; height: 300px; min-width: 400px;">
                <canvas id="revenueChart" width="400" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Invoices -->
<div class="floating-card glass dark:glass-dark rounded-2xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Recent Invoices</h3>
        <a href="{{ route('admin.invoice.create') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
            + New Invoice
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-200/50 dark:border-slate-700/50">
                    <th class="text-left py-3 px-4 font-medium text-slate-600 dark:text-slate-400">Invoice ID</th>
                    <th class="text-left py-3 px-4 font-medium text-slate-600 dark:text-slate-400">Client</th>
                    <th class="text-left py-3 px-4 font-medium text-slate-600 dark:text-slate-400">Amount</th>
                    <th class="text-left py-3 px-4 font-medium text-slate-600 dark:text-slate-400">Status</th>
                    <th class="text-left py-3 px-4 font-medium text-slate-600 dark:text-slate-400">Date</th>
                    <th class="text-left py-3 px-4 font-medium text-slate-600 dark:text-slate-400">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['recent_invoices'] as $invoice)
                <tr class="border-b border-slate-200/30 dark:border-slate-700/30 hover:bg-white/5 dark:hover:bg-black/5 transition-colors duration-200">
                    <td class="py-3 px-4 text-slate-800 dark:text-white font-medium">{{ $invoice['id'] }}</td>
                    <td class="py-3 px-4 text-slate-700 dark:text-slate-300">{{ $invoice['client'] }}</td>
                    <td class="py-3 px-4 text-slate-800 dark:text-white font-semibold">{{ $invoice['amount'] }}</td>
                    <td class="py-3 px-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($invoice['status'] == 'paid') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                            @elseif($invoice['status'] == 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                            @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                            {{ ucfirst($invoice['status']) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-slate-600 dark:text-slate-400">{{ $invoice['date'] }}</td>
                    <td class="py-3 px-4">
                        <div class="flex space-x-2">
                            <button class="p-1 hover:bg-blue-500/20 rounded text-blue-600 dark:text-blue-400 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                            <button class="p-1 hover:bg-green-500/20 rounded text-green-600 dark:text-green-400 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Paid', 'Pending', 'Overdue'],
            datasets: [{
                data: [{{ $data['chart_data']['paid'] }}, {{ $data['chart_data']['pending'] }}, {{ $data['chart_data']['overdue'] }}],
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
                ],
                borderWidth: 0,
                cutout: '60%'
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#64748b',
                        padding: 20
                    }
                }
            }
        }
    });

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Revenue',
                data: [12000, 19000, 15000, 25000, 22000, 30000],
                borderColor: 'rgba(59, 130, 246, 0.8)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(148, 163, 184, 0.1)'
                    },
                    ticks: {
                        color: '#64748b'
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(148, 163, 184, 0.1)'
                    },
                    ticks: {
                        color: '#64748b',
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
});
</script>
@endsection