@extends('layouts.admin')

@section('title', 'Create Invoice - Invoice Portal Pro')
@section('page-title', 'Create Invoice')
@section('page-description', 'Create a new invoice with dynamic form elements')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="floating-card glass dark:glass-dark rounded-3xl p-8">
        <form class="space-y-8">
            <!-- Client Selection -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Select Client</label>
                    <div class="relative">
                        <input type="text" id="clientSearch" placeholder="Search clients..." class="w-full px-4 py-3 pr-10 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <svg class="w-5 h-5 text-slate-400 absolute right-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    
                    <!-- Client Suggestions -->
                    <div id="clientSuggestions" class="absolute z-10 w-full mt-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg shadow-lg hidden">
                        @foreach($data['clients'] as $client)
                        <div class="client-suggestion px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700 cursor-pointer border-b border-slate-100 dark:border-slate-600 last:border-b-0" 
                             data-client-id="{{ $client['id'] }}" 
                             data-client-name="{{ $client['name'] }}" 
                             data-client-email="{{ $client['email'] }}" 
                             data-client-currency="{{ $client['currency'] }}">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white text-sm font-bold">
                                    {{ substr($client['name'], 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-slate-800 dark:text-white">{{ $client['name'] }}</p>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $client['email'] }}</p>
                                </div>
                                <div class="ml-auto">
                                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 rounded-full text-xs">
                                        {{ $client['currency'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Invoice Subject</label>
                    <input type="text" placeholder="e.g., Web Development Services" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <!-- Selected Client Display -->
            <div id="selectedClient" class="hidden glass dark:glass-dark rounded-xl p-4">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold">
                        A
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-slate-800 dark:text-white" id="selectedClientName">Client Name</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400" id="selectedClientEmail">client@email.com</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 rounded-full text-sm font-medium" id="selectedClientCurrency">USD</span>
                        <button type="button" onclick="clearSelectedClient()" class="p-2 hover:bg-red-500/20 rounded-lg text-red-600 dark:text-red-400 transition-colors duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Line Items -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Line Items</h3>
                    <button type="button" onclick="addLineItem()" class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-4 py-2 rounded-lg font-medium transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        + Add Item
                    </button>
                </div>

                <div id="lineItems" class="space-y-4">
                    <!-- Default Line Item -->
                    <div class="line-item glass dark:glass-dark rounded-xl p-4">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                            <div class="md:col-span-5">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Description</label>
                                <input type="text" placeholder="Service or product description" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Quantity</label>
                                <input type="number" value="1" min="1" class="quantity-input w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Rate</label>
                                <input type="number" step="0.01" placeholder="0.00" class="rate-input w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Total</label>
                                <div class="total-display px-3 py-2 bg-slate-100 dark:bg-slate-600 rounded-lg text-slate-800 dark:text-white font-semibold">$0.00</div>
                            </div>
                            <div class="md:col-span-1">
                                <button type="button" onclick="removeLineItem(this)" class="w-full p-2 hover:bg-red-500/20 rounded-lg text-red-600 dark:text-red-400 transition-colors duration-200">
                                    <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tax and Due Date -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tax</label>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="taxToggle" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-blue-600"></div>
                            <span class="ml-3 text-sm font-medium text-slate-700 dark:text-slate-300">Apply Tax</span>
                        </label>
                    </div>
                    <select id="taxRate" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent opacity-50" disabled>
                        @foreach($data['tax_rates'] as $tax)
                        <option value="{{ $tax['rate'] }}">{{ $tax['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Due Date</label>
                    <input type="date" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Additional Notes</label>
                <textarea rows="4" placeholder="Add any additional notes or terms..." class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
            </div>

            <!-- Email Options -->
            <div class="glass dark:glass-dark rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Email Options</h3>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="emailToggle" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-blue-600"></div>
                        <span class="ml-3 text-sm font-medium text-slate-700 dark:text-slate-300">Send Email</span>
                    </label>
                </div>

                <div id="emailOptions">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Recipients</label>
                        <div class="flex flex-wrap gap-2 p-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 min-h-[2.5rem]" id="recipientChips">
                            <!-- Recipient chips will be added here -->
                        </div>
                        <input type="email" id="recipientInput" placeholder="Add recipient email..." class="w-full mt-2 px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email Subject</label>
                        <input type="text" value="New Invoice - " placeholder="Email subject line" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- Invoice Summary -->
            <div class="glass dark:glass-dark rounded-xl p-6">
                <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-4">Invoice Summary</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-slate-600 dark:text-slate-400">Subtotal:</span>
                        <span class="font-semibold text-slate-800 dark:text-white" id="subtotalAmount">$0.00</span>
                    </div>
                    <div class="flex justify-between" id="taxRow" style="display: none;">
                        <span class="text-slate-600 dark:text-slate-400">Tax:</span>
                        <span class="font-semibold text-slate-800 dark:text-white" id="taxAmount">$0.00</span>
                    </div>
                    <div class="border-t border-slate-200 dark:border-slate-700 pt-2">
                        <div class="flex justify-between">
                            <span class="text-lg font-semibold text-slate-800 dark:text-white">Total:</span>
                            <span class="text-lg font-bold text-blue-600 dark:text-blue-400" id="totalAmount">$0.00</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <button type="submit" class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white py-4 rounded-xl font-semibold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <span class="flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Create & Send Invoice
                    </span>
                </button>
                <button type="button" class="flex-1 glass dark:glass-dark text-slate-700 dark:text-slate-300 py-4 rounded-xl font-semibold text-lg hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                    Save as Draft
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let selectedClient = null;

$(document).ready(function() {
    // Client search functionality
    $('#clientSearch').on('input', function() {
        const query = $(this).val().toLowerCase();
        if (query.length > 0) {
            $('#clientSuggestions').removeClass('hidden');
            $('.client-suggestion').each(function() {
                const name = $(this).data('client-name').toLowerCase();
                const email = $(this).data('client-email').toLowerCase();
                if (name.includes(query) || email.includes(query)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        } else {
            $('#clientSuggestions').addClass('hidden');
        }
    });

    // Client selection
    $('.client-suggestion').click(function() {
        selectedClient = {
            id: $(this).data('client-id'),
            name: $(this).data('client-name'),
            email: $(this).data('client-email'),
            currency: $(this).data('client-currency')
        };
        
        $('#clientSearch').val(selectedClient.name);
        $('#clientSuggestions').addClass('hidden');
        
        // Show selected client
        $('#selectedClient').removeClass('hidden');
        $('#selectedClientName').text(selectedClient.name);
        $('#selectedClientEmail').text(selectedClient.email);
        $('#selectedClientCurrency').text(selectedClient.currency);
        $('#selectedClient .w-12 h-12').first().text(selectedClient.name.charAt(0));
    });

    // Tax toggle
    $('#taxToggle').change(function() {
        if ($(this).is(':checked')) {
            $('#taxRate').prop('disabled', false).removeClass('opacity-50');
            $('#taxRow').show();
        } else {
            $('#taxRate').prop('disabled', true).addClass('opacity-50');
            $('#taxRow').hide();
        }
        calculateTotal();
    });

    // Email toggle
    $('#emailToggle').change(function() {
        if ($(this).is(':checked')) {
            $('#emailOptions').show();
        } else {
            $('#emailOptions').hide();
        }
    });

    // Recipient input
    $('#recipientInput').keypress(function(e) {
        if (e.which === 13 || e.which === 44) { // Enter or comma
            e.preventDefault();
            addRecipient();
        }
    });

    // Line item calculations
    $(document).on('input', '.quantity-input, .rate-input', function() {
        updateLineItemTotal($(this).closest('.line-item'));
        calculateTotal();
    });

    // Tax rate change
    $('#taxRate').change(calculateTotal);

    // Initial calculation
    calculateTotal();
});

function clearSelectedClient() {
    selectedClient = null;
    $('#clientSearch').val('');
    $('#selectedClient').addClass('hidden');
}

function addLineItem() {
    const lineItemHtml = `
        <div class="line-item glass dark:glass-dark rounded-xl p-4">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-5">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Description</label>
                    <input type="text" placeholder="Service or product description" class="w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Quantity</label>
                    <input type="number" value="1" min="1" class="quantity-input w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Rate</label>
                    <input type="number" step="0.01" placeholder="0.00" class="rate-input w-full px-3 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Total</label>
                    <div class="total-display px-3 py-2 bg-slate-100 dark:bg-slate-600 rounded-lg text-slate-800 dark:text-white font-semibold">$0.00</div>
                </div>
                <div class="md:col-span-1">
                    <button type="button" onclick="removeLineItem(this)" class="w-full p-2 hover:bg-red-500/20 rounded-lg text-red-600 dark:text-red-400 transition-colors duration-200">
                        <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    $('#lineItems').append(lineItemHtml);
}

function removeLineItem(button) {
    $(button).closest('.line-item').remove();
    calculateTotal();
}

function updateLineItemTotal(lineItem) {
    const quantity = parseFloat(lineItem.find('.quantity-input').val()) || 0;
    const rate = parseFloat(lineItem.find('.rate-input').val()) || 0;
    const total = quantity * rate;
    
    lineItem.find('.total-display').text('$' + total.toFixed(2));
}

function calculateTotal() {
    let subtotal = 0;
    
    $('.line-item').each(function() {
        const quantity = parseFloat($(this).find('.quantity-input').val()) || 0;
        const rate = parseFloat($(this).find('.rate-input').val()) || 0;
        subtotal += quantity * rate;
    });
    
    $('#subtotalAmount').text('$' + subtotal.toFixed(2));
    
    let tax = 0;
    if ($('#taxToggle').is(':checked')) {
        const taxRate = parseFloat($('#taxRate').val()) || 0;
        tax = subtotal * (taxRate / 100);
        $('#taxAmount').text('$' + tax.toFixed(2));
    }
    
    const total = subtotal + tax;
    $('#totalAmount').text('$' + total.toFixed(2));
}

function addRecipient() {
    const email = $('#recipientInput').val().trim();
    if (email && email.includes('@')) {
        const chipHtml = `
            <div class="recipient-chip flex items-center space-x-2 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400 px-3 py-1 rounded-full text-sm">
                <span>${email}</span>
                <button type="button" onclick="removeRecipient(this)" class="hover:text-red-600 dark:hover:text-red-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;
        $('#recipientChips').append(chipHtml);
        $('#recipientInput').val('');
    }
}

function removeRecipient(button) {
    $(button).closest('.recipient-chip').remove();
}

// Hide suggestions when clicking outside
$(document).click(function(e) {
    if (!$(e.target).closest('#clientSearch, #clientSuggestions').length) {
        $('#clientSuggestions').addClass('hidden');
    }
});
</script>
@endsection