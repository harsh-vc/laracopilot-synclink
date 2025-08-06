@extends('layouts.admin')

@section('title', 'Request Tracker - Invoice Portal Pro')
@section('page-title', 'Request Tracker')
@section('page-description', 'Track all invoice requests with advanced filtering')

@section('content')
<!-- Filter Bar -->
<div class="glass dark:glass-dark rounded-2xl p-6 mb-8">
    <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="flex flex-wrap gap-4">
            <div class="relative">
                <input type="text" placeholder="Search invoices..." class="pl-10 pr-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            
            <select class="px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">All Status</option>
                <option value="paid">Paid</option>
                <option value="pending">Pending</option>
                <option value="overdue">Overdue</option>
            </select>
            
            <select class="px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">All Clients</option>
                <option value="techcorp">TechCorp Inc</option>
                <option value="design">Design Studio</option>
                <option value="startup">StartupXYZ</option>
            </select>
        </div>
        
        <div class="flex items-center space-x-2">
            <button id="cardViewBtn" class="view-toggle active px-4 py-2 rounded-lg transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
            </button>
            <button id="tableViewBtn" class="view-toggle px-4 py-2 rounded-lg transition-colors duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<!-- Card View -->
<div id="cardView" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($data['invoices'] as $index => $invoice)
    <div class="floating-card glass dark:glass-dark rounded-2xl p-6 hover:bg-white/10 dark:hover:bg-black/10 transition-all duration-500 cursor-pointer" 
         style="animation-delay: {{ $index * 0.1 }}s;" 
         onclick="showInvoiceDetail('{{ $invoice['id'] }}')">
        
        <!-- Invoice Header -->
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-slate-800 dark:text-white">{{ $invoice['id'] }}</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400">{{ $invoice['client'] }}</p>
            </div>
            <div class="text-right">
                <p class="text-lg font-bold text-slate-800 dark:text-white">{{ $invoice['amount'] }}</p>
                <span class="px-2 py-1 rounded-full text-xs font-medium
                    @if($invoice['status'] == 'paid') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                    @elseif($invoice['status'] == 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                    @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                    {{ ucfirst($invoice['status']) }}
                </span>
            </div>
        </div>

        <!-- Invoice Details -->
        <div class="space-y-2 mb-4">
            <p class="text-sm text-slate-600 dark:text-slate-400">
                <span class="font-medium">Subject:</span> {{ $invoice['subject'] }}
            </p>
            <p class="text-sm text-slate-600 dark:text-slate-400">
                <span class="font-medium">Created:</span> {{ $invoice['date'] }}
            </p>
            <p class="text-sm text-slate-600 dark:text-slate-400">
                <span class="font-medium">Due:</span> {{ $invoice['due_date'] }}
            </p>
        </div>

        <!-- Actions -->
        <div class="flex space-x-2">
            @if($invoice['status'] != 'paid')
            <button onclick="event.stopPropagation(); markAsPaid('{{ $invoice['id'] }}')" class="flex-1 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white py-2 rounded-lg text-sm font-medium transition-all duration-300">
                Mark Paid
            </button>
            @endif
            <button onclick="event.stopPropagation(); resendInvoice('{{ $invoice['id'] }}')" class="flex-1 glass dark:glass-dark text-slate-700 dark:text-slate-300 py-2 rounded-lg text-sm font-medium hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                Resend
            </button>
        </div>
    </div>
    @endforeach
</div>

<!-- Table View -->
<div id="tableView" class="hidden">
    <div class="floating-card glass dark:glass-dark rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 dark:bg-slate-800/50">
                    <tr>
                        <th class="text-left py-4 px-6 font-medium text-slate-600 dark:text-slate-400">Invoice ID</th>
                        <th class="text-left py-4 px-6 font-medium text-slate-600 dark:text-slate-400">Client</th>
                        <th class="text-left py-4 px-6 font-medium text-slate-600 dark:text-slate-400">Subject</th>
                        <th class="text-left py-4 px-6 font-medium text-slate-600 dark:text-slate-400">Amount</th>
                        <th class="text-left py-4 px-6 font-medium text-slate-600 dark:text-slate-400">Status</th>
                        <th class="text-left py-4 px-6 font-medium text-slate-600 dark:text-slate-400">Due Date</th>
                        <th class="text-left py-4 px-6 font-medium text-slate-600 dark:text-slate-400">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['invoices'] as $invoice)
                    <tr class="border-b border-slate-200/50 dark:border-slate-700/50 hover:bg-white/5 dark:hover:bg-black/5 transition-colors duration-200 cursor-pointer" onclick="showInvoiceDetail('{{ $invoice['id'] }}')">
                        <td class="py-4 px-6 text-slate-800 dark:text-white font-medium">{{ $invoice['id'] }}</td>
                        <td class="py-4 px-6 text-slate-700 dark:text-slate-300">{{ $invoice['client'] }}</td>
                        <td class="py-4 px-6 text-slate-700 dark:text-slate-300">{{ $invoice['subject'] }}</td>
                        <td class="py-4 px-6 text-slate-800 dark:text-white font-semibold">{{ $invoice['amount'] }}</td>
                        <td class="py-4 px-6">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($invoice['status'] == 'paid') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                @elseif($invoice['status'] == 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                                @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                                {{ ucfirst($invoice['status']) }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-slate-600 dark:text-slate-400">{{ $invoice['due_date'] }}</td>
                        <td class="py-4 px-6">
                            <div class="flex space-x-2">
                                @if($invoice['status'] != 'paid')
                                <button onclick="event.stopPropagation(); markAsPaid('{{ $invoice['id'] }}')" class="p-2 hover:bg-green-500/20 rounded text-green-600 dark:text-green-400 transition-colors duration-200" title="Mark as Paid">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                                @endif
                                <button onclick="event.stopPropagation(); resendInvoice('{{ $invoice['id'] }}')" class="p-2 hover:bg-blue-500/20 rounded text-blue-600 dark:text-blue-400 transition-colors duration-200" title="Resend">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.83 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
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
</div>

<!-- Invoice Detail Slide-out Panel -->
<div id="invoiceDetailPanel" class="fixed inset-y-0 right-0 w-96 bg-white dark:bg-slate-800 shadow-2xl transform translate-x-full transition-transform duration-300 z-50 overflow-y-auto">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-slate-800 dark:text-white">Invoice Details</h2>
            <button onclick="closeInvoiceDetail()" class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5 text-slate-600 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div id="invoiceDetailContent">
            <!-- Invoice details will be loaded here -->
        </div>
    </div>
</div>

<!-- Panel Backdrop -->
<div id="panelBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 opacity-0 invisible transition-all duration-300"></div>

<style>
.view-toggle.active {
    @apply bg-blue-500 text-white;
}

.view-toggle {
    @apply bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-400;
}
</style>

<script>
$(document).ready(function() {
    // View toggle functionality
    $('#cardViewBtn').click(function() {
        $(this).addClass('active');
        $('#tableViewBtn').removeClass('active');
        $('#cardView').show();
        $('#tableView').hide();
    });

    $('#tableViewBtn').click(function() {
        $(this).addClass('active');
        $('#cardViewBtn').removeClass('active');
        $('#cardView').hide();
        $('#tableView').show();
    });
});

function showInvoiceDetail(invoiceId) {
    // Mock invoice detail data
    const invoiceDetail = {
        'INV-2024-001': {
            id: 'INV-2024-001',
            client: 'TechCorp Inc',
            subject: 'Web Development Services',
            amount: '$5,420',
            status: 'paid',
            date: '2024-01-15',
            due_date: '2024-02-15',
            items: [
                { description: 'Frontend Development', quantity: 40, rate: 85, total: 3400 },
                { description: 'Backend API Development', quantity: 20, rate: 95, total: 1900 },
                { description: 'Testing & QA', quantity: 4, rate: 75, total: 300 }
            ]
        }
        // Add more mock data as needed
    };

    const invoice = invoiceDetail[invoiceId] || invoiceDetail['INV-2024-001'];
    
    const detailHtml = `
        <div class="space-y-6">
            <!-- Invoice Header -->
            <div class="glass dark:glass-dark rounded-xl p-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">${invoice.id}</h3>
                    <span class="px-3 py-1 rounded-full text-sm font-medium
                        ${invoice.status === 'paid' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' :
                          invoice.status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' :
                          'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'}">
                        ${invoice.status.charAt(0).toUpperCase() + invoice.status.slice(1)}
                    </span>
                </div>
                <div class="space-y-2 text-sm">
                    <p class="text-slate-600 dark:text-slate-400"><span class="font-medium">Client:</span> ${invoice.client}</p>
                    <p class="text-slate-600 dark:text-slate-400"><span class="font-medium">Subject:</span> ${invoice.subject}</p>
                    <p class="text-slate-600 dark:text-slate-400"><span class="font-medium">Created:</span> ${invoice.date}</p>
                    <p class="text-slate-600 dark:text-slate-400"><span class="font-medium">Due Date:</span> ${invoice.due_date}</p>
                </div>
            </div>

            <!-- Line Items -->
            <div class="glass dark:glass-dark rounded-xl p-4">
                <h4 class="font-semibold text-slate-800 dark:text-white mb-4">Line Items</h4>
                <div class="space-y-3">
                    ${invoice.items.map(item => `
                        <div class="flex justify-between items-center py-2 border-b border-slate-200/50 dark:border-slate-700/50 last:border-b-0">
                            <div class="flex-1">
                                <p class="font-medium text-slate-800 dark:text-white">${item.description}</p>
                                <p class="text-sm text-slate-500 dark:text-slate-400">${item.quantity} × $${item.rate}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-slate-800 dark:text-white">$${item.total}</p>
                            </div>
                        </div>
                    `).join('')}
                </div>
                <div class="border-t border-slate-200 dark:border-slate-700 pt-3 mt-3">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-semibold text-slate-800 dark:text-white">Total:</span>
                        <span class="text-lg font-bold text-blue-600 dark:text-blue-400">${invoice.amount}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="space-y-3">
                ${invoice.status !== 'paid' ? `
                <button onclick="markAsPaid('${invoice.id}')" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Mark as Paid
                </button>
                ` : ''}
                <button onclick="resendInvoice('${invoice.id}')" class="w-full glass dark:glass-dark text-slate-700 dark:text-slate-300 py-3 rounded-xl font-semibold hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                    Resend Invoice
                </button>
                <button class="w-full glass dark:glass-dark text-slate-700 dark:text-slate-300 py-3 rounded-xl font-semibold hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                    Download PDF
                </button>
            </div>
        </div>
    `;

    $('#invoiceDetailContent').html(detailHtml);
    $('#invoiceDetailPanel').removeClass('translate-x-full');
    $('#panelBackdrop').removeClass('opacity-0 invisible');
    document.body.style.overflow = 'hidden';
}

function closeInvoiceDetail() {
    $('#invoiceDetailPanel').addClass('translate-x-full');
    $('#panelBackdrop').addClass('opacity-0 invisible');
    document.body.style.overflow = '';
}

function markAsPaid(invoiceId) {
    // Mock mark as paid functionality
    alert(`Invoice ${invoiceId} marked as paid!`);
    // In real implementation, this would make an API call
    closeInvoiceDetail();
    location.reload(); // Refresh to show updated status
}

function resendInvoice(invoiceId) {
    // Mock resend functionality
    alert(`Invoice ${invoiceId} resent successfully!`);
    // In real implementation, this would make an API call
}

// Close panel on backdrop click
$('#panelBackdrop').click(closeInvoiceDetail);
</script>
@endsection