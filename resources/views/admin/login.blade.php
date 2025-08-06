@extends('layouts.app')

@section('title', 'Admin Login - Invoice Portal Pro')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-purple-900 to-indigo-900 dark:from-black dark:via-slate-900 dark:to-blue-900">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="4"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-20 w-32 h-32 bg-blue-500/20 rounded-full blur-xl animate-float"></div>
        <div class="absolute top-40 right-32 w-24 h-24 bg-purple-500/20 rounded-full blur-xl animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-32 left-32 w-40 h-40 bg-indigo-500/20 rounded-full blur-xl animate-float" style="animation-delay: 4s;"></div>
    </div>

    <!-- Login Card -->
    <div class="relative z-10 w-full max-w-md">
        <div class="floating-card glass dark:glass-dark rounded-3xl p-8 shadow-2xl backdrop-blur-2xl border border-white/20">
            <!-- Logo Section -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 transform hover:rotate-12 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">Admin Portal</h1>
                <p class="text-blue-200">Invoice Management System</p>
            </div>

            <!-- Login Form -->
            <form action="/admin/login" method="POST" class="space-y-6">
                @csrf
                
                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-blue-100 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-md transition-all duration-300"
                           placeholder="Enter your email">
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-blue-100 mb-2">Password</label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-md transition-all duration-300"
                           placeholder="Enter your password">
                </div>

                <!-- PIN Field (Optional) -->
                <div>
                    <label for="pin" class="block text-sm font-medium text-blue-100 mb-2">PIN (Optional)</label>
                    <input type="text" id="pin" name="pin" maxlength="4" 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-md transition-all duration-300"
                           placeholder="Enter 4-digit PIN">
                </div>

                <!-- Error Messages -->
                @if($errors->any())
                    <div class="bg-red-500/20 border border-red-500/30 rounded-xl p-4">
                        <div class="text-red-200 text-sm">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Login Button -->
                <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <span class="flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Sign In
                    </span>
                </button>
            </form>

            <!-- Demo Credentials -->
            <div class="mt-8 p-4 bg-white/5 rounded-xl border border-white/10">
                <h3 class="text-sm font-semibold text-blue-100 mb-3">Demo Credentials:</h3>
                <div class="space-y-2 text-xs text-blue-200">
                    <div class="flex justify-between">
                        <span>Admin:</span>
                        <span>admin@invoiceportal.com | admin123 | PIN: 1234</span>
                    </div>
                    <div class="flex justify-between">
                        <span>User:</span>
                        <span>user@invoiceportal.com | user123 | PIN: 5678</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Demo:</span>
                        <span>demo@invoiceportal.com | demo123 | PIN: 9999</span>
                    </div>
                </div>
            </div>

            <!-- Back to Website -->
            <div class="mt-6 text-center">
                <a href="/" class="text-blue-200 hover:text-white text-sm transition-colors duration-300">
                    ← Back to Website
                </a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Auto-fill demo credentials on click
    $('.demo-credentials div').click(function() {
        const text = $(this).text();
        if (text.includes('admin@')) {
            $('#email').val('admin@invoiceportal.com');
            $('#password').val('admin123');
            $('#pin').val('1234');
        } else if (text.includes('user@')) {
            $('#email').val('user@invoiceportal.com');
            $('#password').val('user123');
            $('#pin').val('5678');
        } else if (text.includes('demo@')) {
            $('#email').val('demo@invoiceportal.com');
            $('#password').val('demo123');
            $('#pin').val('9999');
        }
    });

    // Animated entry
    $('.floating-card').css('opacity', '0').css('transform', 'translateY(50px)');
    setTimeout(function() {
        $('.floating-card').animate({opacity: 1}, 800).css('transform', 'translateY(0)');
    }, 300);
});
</script>
@endsection