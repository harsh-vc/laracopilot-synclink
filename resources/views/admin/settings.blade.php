@extends('layouts.admin')

@section('title', 'Settings - Invoice Portal Pro')
@section('page-title', 'Settings')
@section('page-description', 'Configure your invoice portal settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- SMTP Configuration -->
    <div class="floating-card glass dark:glass-dark rounded-3xl p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">SMTP Configuration</h2>
            <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                <span class="text-sm text-slate-600 dark:text-slate-400">Connected</span>
            </div>
        </div>

        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">SMTP Host</label>
                    <input type="text" value="{{ $data['smtp_settings']['host'] }}" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Port</label>
                    <input type="text" value="{{ $data['smtp_settings']['port'] }}" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Username</label>
                <input type="text" value="{{ $data['smtp_settings']['username'] }}" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Password</label>
                <input type="password" placeholder="••••••••" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Encryption</label>
                <select class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="tls" {{ $data['smtp_settings']['encryption'] == 'tls' ? 'selected' : '' }}>TLS</option>
                    <option value="ssl">SSL</option>
                    <option value="none">None</option>
                </select>
            </div>

            <div class="flex space-x-4">
                <button type="button" onclick="testConnection()" class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Test Connection
                </button>
                <button type="submit" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Save SMTP Settings
                </button>
            </div>
        </form>
    </div>

    <!-- Default Settings -->
    <div class="floating-card glass dark:glass-dark rounded-3xl p-8">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-6">Default Settings</h2>

        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Default Tax Rate (%)</label>
                    <input type="number" value="{{ $data['default_settings']['tax_rate'] }}" min="0" max="100" step="0.01" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Default Currency</label>
                    <select class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="USD" {{ $data['default_settings']['currency'] == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                        <option value="EUR">EUR - Euro</option>
                        <option value="GBP">GBP - British Pound</option>
                        <option value="CAD">CAD - Canadian Dollar</option>
                        <option value="AUD">AUD - Australian Dollar</option>
                        <option value="JPY">JPY - Japanese Yen</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Payment Due Days</label>
                    <input type="number" value="{{ $data['default_settings']['due_days'] }}" min="1" max="365" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Invoice Number Format</label>
                    <select class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="INV-YYYY-###">INV-YYYY-### (INV-2024-001)</option>
                        <option value="######">###### (000001)</option>
                        <option value="YYYY-MM-###">YYYY-MM-### (2024-01-001)</option>
                        <option value="INV######">INV###### (INV000001)</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Save Default Settings
            </button>
        </form>
    </div>

    <!-- Theme Settings -->
    <div class="floating-card glass dark:glass-dark rounded-3xl p-8">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-6">Appearance</h2>

        <div class="space-y-6">
            <!-- Theme Toggle -->
            <div class="flex items-center justify-between p-4 border border-slate-200 dark:border-slate-700 rounded-xl">
                <div>
                    <h3 class="font-semibold text-slate-800 dark:text-white">Dark Mode</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Switch between light and dark themes</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="themeToggle" class="sr-only peer" {{ $data['default_settings']['theme'] == 'dark' ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <!-- Color Scheme -->
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-4">Accent Color</label>
                <div class="grid grid-cols-6 gap-3">
                    <div class="color-option w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl cursor-pointer ring-2 ring-blue-500 ring-offset-2 ring-offset-white dark:ring-offset-slate-800" data-color="blue-purple"></div>
                    <div class="color-option w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl cursor-pointer hover:ring-2 hover:ring-green-500 hover:ring-offset-2 hover:ring-offset-white dark:hover:ring-offset-slate-800 transition-all" data-color="green-emerald"></div>
                    <div class="color-option w-12 h-12 bg-gradient-to-r from-orange-500 to-red-600 rounded-xl cursor-pointer hover:ring-2 hover:ring-orange-500 hover:ring-offset-2 hover:ring-offset-white dark:hover:ring-offset-slate-800 transition-all" data-color="orange-red"></div>
                    <div class="color-option w-12 h-12 bg-gradient-to-r from-pink-500 to-rose-600 rounded-xl cursor-pointer hover:ring-2 hover:ring-pink-500 hover:ring-offset-2 hover:ring-offset-white dark:hover:ring-offset-slate-800 transition-all" data-color="pink-rose"></div>
                    <div class="color-option w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl cursor-pointer hover:ring-2 hover:ring-indigo-500 hover:ring-offset-2 hover:ring-offset-white dark:hover:ring-offset-slate-800 transition-all" data-color="indigo-purple"></div>
                    <div class="color-option w-12 h-12 bg-gradient-to-r from-teal-500 to-cyan-600 rounded-xl cursor-pointer hover:ring-2 hover:ring-teal-500 hover:ring-offset-2 hover:ring-offset-white dark:hover:ring-offset-slate-800 transition-all" data-color="teal-cyan"></div>
                </div>
            </div>

            <button type="submit" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Save Appearance Settings
            </button>
        </div>
    </div>

    <!-- Email Configuration -->
    <div class="floating-card glass dark:glass-dark rounded-3xl p-8">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-6">Email Configuration</h2>

        <form class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">From Name</label>
                <input type="text" value="Invoice Portal Pro" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">From Email</label>
                <input type="email" value="admin@invoiceportal.com" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Reply To Email</label>
                <input type="email" value="noreply@invoiceportal.com" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Email Signature</label>
                <textarea rows="4" placeholder="Best regards,&#10;Your Company Name&#10;contact@company.com" class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">Best regards,
Invoice Portal Pro
admin@invoiceportal.com
+1 (555) 123-4567</textarea>
            </div>

            <!-- Email Notifications -->
            <div class="space-y-4">
                <h3 class="font-semibold text-slate-800 dark:text-white">Email Notifications</h3>
                
                <label class="flex items-center space-x-3">
                    <input type="checkbox" checked class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 focus:ring-2">
                    <span class="text-slate-700 dark:text-slate-300">Send confirmation when invoice is created</span>
                </label>
                
                <label class="flex items-center space-x-3">
                    <input type="checkbox" checked class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 focus:ring-2">
                    <span class="text-slate-700 dark:text-slate-300">Send notification when payment is received</span>
                </label>
                
                <label class="flex items-center space-x-3">
                    <input type="checkbox" class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 focus:ring-2">
                    <span class="text-slate-700 dark:text-slate-300">Send overdue reminders automatically</span>
                </label>
                
                <label class="flex items-center space-x-3">
                    <input type="checkbox" class="rounded border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 focus:ring-2">
                    <span class="text-slate-700 dark:text-slate-300">Send weekly summary reports</span>
                </label>
            </div>

            <button type="submit" class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Save Email Settings
            </button>
        </form>
    </div>

    <!-- Backup & Export -->
    <div class="floating-card glass dark:glass-dark rounded-3xl p-8">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-6">Backup & Export</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <h3 class="font-semibold text-slate-800 dark:text-white">Data Export</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400">Export your data in various formats</p>
                
                <div class="space-y-2">
                    <button class="w-full text-left px-4 py-3 glass dark:glass-dark rounded-lg hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-700 dark:text-slate-300">Export Invoices (CSV)</span>
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </button>
                    
                    <button class="w-full text-left px-4 py-3 glass dark:glass-dark rounded-lg hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-700 dark:text-slate-300">Export Clients (JSON)</span>
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </button>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-semibold text-slate-800 dark:text-white">System Backup</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400">Create a full system backup</p>
                
                <div class="space-y-2">
                    <div class="px-4 py-3 glass dark:glass-dark rounded-lg">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Last Backup</span>
                            <span class="text-sm text-slate-500 dark:text-slate-400">2 days ago</span>
                        </div>
                        <div class="text-xs text-slate-500 dark:text-slate-500">backup_2024-01-15.zip (2.4 MB)</div>
                    </div>
                    
                    <button onclick="createBackup()" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white py-3 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        Create New Backup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Theme toggle functionality
    $('#themeToggle').change(function() {
        const isDark = $(this).is(':checked');
        if (isDark) {
            $('html').addClass('dark');
            localStorage.setItem('darkMode', 'true');
        } else {
            $('html').removeClass('dark');
            localStorage.setItem('darkMode', 'false');
        }
    });

    // Color scheme selection
    $('.color-option').click(function() {
        $('.color-option').removeClass('ring-2 ring-offset-2');
        $(this).addClass('ring-2 ring-offset-2');
        
        const colorScheme = $(this).data('color');
        // In a real implementation, this would update the CSS variables
        console.log('Selected color scheme:', colorScheme);
    });
});

function testConnection() {
    const button = event.target;
    const originalText = button.innerHTML;
    
    button.innerHTML = `
        <svg class="w-4 h-4 mr-2 animate-spin inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Testing...
    `;
    button.disabled = true;
    
    // Simulate connection test
    setTimeout(() => {
        button.innerHTML = `
            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Connection Successful!
        `;
        button.classList.remove('from-green-500', 'to-emerald-600');
        button.classList.add('from-green-600', 'to-green-700');
        
        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;
            button.classList.remove('from-green-600', 'to-green-700');
            button.classList.add('from-green-500', 'to-emerald-600');
        }, 2000);
    }, 2000);
}

function createBackup() {
    const button = event.target;
    const originalText = button.innerHTML;
    
    button.innerHTML = `
        <svg class="w-4 h-4 mr-2 animate-spin inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Creating Backup...
    `;
    button.disabled = true;
    
    // Simulate backup creation
    setTimeout(() => {
        button.innerHTML = `
            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Backup Created!
        `;
        
        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;
            alert('Backup created successfully!\nFile: backup_2024-01-17.zip (2.6 MB)');
        }, 2000);
    }, 3000);
}
</script>
@endsection