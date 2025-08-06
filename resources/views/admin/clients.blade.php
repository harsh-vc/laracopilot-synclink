@extends('layouts.admin')

@section('title', 'Client Management - Invoice Portal Pro')
@section('page-title', 'Client Management')
@section('page-description', 'Manage your clients with 3D interactive cards')

@section('content')
<!-- Header Actions -->
<div class="flex items-center justify-between mb-8">
    <div class="flex items-center space-x-4">
        <button class="glass dark:glass-dark px-4 py-2 rounded-lg text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-colors duration-300">
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
            </svg>
            Filter
        </button>
        <button class="glass dark:glass-dark px-4 py-2 rounded-lg text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-colors duration-300">
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            Search
        </button>
    </div>
    
    <button class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
        + Add New Client
    </button>
</div>

<!-- 3D Client Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @foreach($data['clients'] as $index => $client)
    <div class="floating-card glass dark:glass-dark rounded-3xl p-6 hover:bg-white/10 dark:hover:bg-black/10 transition-all duration-500 group" style="animation-delay: {{ $index * 0.1 }}s;" data-client-id="{{ $client['id'] }}">
        <!-- Client Header -->
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                {{ substr($client['name'], 0, 1) }}
            </div>
            <div class="flex space-x-2">
                <button class="p-2 hover:bg-blue-500/20 rounded-lg text-blue-600 dark:text-blue-400 transition-colors duration-200" onclick="editClient({{ $client['id'] }})">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </button>
                <button class="p-2 hover:bg-red-500/20 rounded-lg text-red-600 dark:text-red-400 transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Client Name -->
        <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">
            {{ $client['name'] }}
        </h3>

        <!-- Email -->
        <div class="flex items-center space-x-2 mb-3">
            <svg class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.83 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span class="text-slate-600 dark:text-slate-400 text-sm">{{ $client['email'] }}</span>
        </div>

        <!-- Tags -->
        <div class="flex flex-wrap gap-2 mb-4">
            <!-- Country Tag -->
            <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 rounded-full text-xs font-medium">
                🌍 {{ $client['country'] }}
            </span>
            
            <!-- Currency Tag -->
            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 rounded-full text-xs font-medium">
                💰 {{ $client['currency'] }}
            </span>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-200/50 dark:border-slate-700/50">
            <div class="text-center">
                <p class="text-2xl font-bold text-slate-800 dark:text-white">{{ $client['total_invoices'] }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400">Invoices</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $client['total_amount'] }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400">Total</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="flex space-x-2 mt-4">
            <button class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white py-2 rounded-lg text-sm font-medium transition-all duration-300 transform hover:-translate-y-1">
                Create Invoice
            </button>
            <button class="flex-1 glass dark:glass-dark text-slate-700 dark:text-slate-300 py-2 rounded-lg text-sm font-medium hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                View Details
            </button>
        </div>
    </div>
    @endforeach
</div>

<!-- Client Edit Drawer -->
<div id="clientDrawer" class="fixed inset-y-0 right-0 w-96 bg-white dark:bg-slate-800 shadow-2xl transform translate-x-full transition-transform duration-300 z-50 overflow-y-auto">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-slate-800 dark:text-white">Edit Client</h2>
            <button onclick="closeClientDrawer()" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Client Name</label>
                <input type="text" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email Address</label>
                <input type="email" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Country</label>
                <select class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option>United States</option>
                    <option>United Kingdom</option>
                    <option>Canada</option>
                    <option>Australia</option>
                    <option>Germany</option>
                    <option>Japan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Currency</label>
                <select class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option>USD</option>
                    <option>GBP</option>
                    <option>CAD</option>
                    <option>AUD</option>
                    <option>EUR</option>
                    <option>JPY</option>
                </select>
            </div>

            <div class="flex space-x-3 pt-6">
                <button type="submit" class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white py-3 rounded-lg font-semibold transition-all duration-300">
                    Save Changes
                </button>
                <button type="button" onclick="closeClientDrawer()" class="flex-1 glass dark:glass-dark text-slate-700 dark:text-slate-300 py-3 rounded-lg font-semibold hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Drawer Backdrop -->
<div id="drawerBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 opacity-0 invisible transition-all duration-300"></div>

<script>
function editClient(clientId) {
    // Show drawer
    document.getElementById('clientDrawer').classList.remove('translate-x-full');
    document.getElementById('drawerBackdrop').classList.remove('opacity-0', 'invisible');
    
    // Add body overflow hidden
    document.body.style.overflow = 'hidden';
}

function closeClientDrawer() {
    // Hide drawer
    document.getElementById('clientDrawer').classList.add('translate-x-full');
    document.getElementById('drawerBackdrop').classList.add('opacity-0', 'invisible');
    
    // Remove body overflow hidden
    document.body.style.overflow = '';
}

// Close drawer on backdrop click
document.getElementById('drawerBackdrop').addEventListener('click', closeClientDrawer);

$(document).ready(function() {
    // Add hover effects to client cards
    $('.floating-card').hover(
        function() {
            $(this).addClass('scale-105 shadow-2xl');
        },
        function() {
            $(this).removeClass('scale-105 shadow-2xl');
        }
    );
});
</script>
@endsection