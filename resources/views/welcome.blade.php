@extends('layouts.app')

@section('title', 'Invoice Portal Pro - Immersive 3D Invoice Management')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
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

    <!-- Hero Content -->
    <div class="relative z-10 text-center text-white max-w-6xl mx-auto px-4">
        <div class="floating-card">
            <h1 class="text-6xl md:text-8xl font-black mb-6 leading-tight">
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-white via-blue-200 to-purple-200">
                    {{ $data['hero']['title'] }}
                </span>
            </h1>
            <p class="text-xl md:text-2xl mb-4 text-blue-100 font-medium">
                {{ $data['hero']['subtitle'] }}
            </p>
            <p class="text-lg mb-12 text-blue-200/80 max-w-3xl mx-auto leading-relaxed">
                {{ $data['hero']['description'] }}
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <button class="group relative bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-12 py-4 rounded-2xl font-bold text-lg transition-all duration-500 shadow-2xl hover:shadow-blue-500/25 transform hover:-translate-y-2 hover:scale-105">
                    <span class="relative z-10">{{ $data['hero']['cta_primary'] }}</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-purple-500 rounded-2xl blur opacity-0 group-hover:opacity-75 transition-opacity duration-500"></div>
                </button>
                
                <button class="glass dark:glass-dark text-white px-12 py-4 rounded-2xl font-semibold text-lg hover:bg-white/20 dark:hover:bg-black/30 transition-all duration-500 backdrop-blur-md border border-white/30">
                    {{ $data['hero']['cta_secondary'] }}
                </button>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white/60 animate-bounce">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-32 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-20">
            <h2 class="text-5xl md:text-6xl font-black text-slate-800 dark:text-white mb-6">
                Immersive <span class="gradient-text">Features</span>
            </h2>
            <p class="text-xl text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
                Experience invoice management like never before with our cutting-edge 3D interface and advanced automation features.
            </p>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($data['features'] as $index => $feature)
            <div class="floating-card glass dark:glass-dark rounded-3xl p-8 hover:bg-white/20 dark:hover:bg-black/20 transition-all duration-500 group" style="animation-delay: {{ $index * 0.2 }}s;">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    @if($feature['icon'] == 'cube-transparent')
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                    @elseif($feature['icon'] == 'lightning-bolt')
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    @elseif($feature['icon'] == 'chart-bar')
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    @elseif($feature['icon'] == 'mail')
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.83 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    @elseif($feature['icon'] == 'cog')
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    @else
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    @endif
                </div>
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-4">{{ $feature['title'] }}</h3>
                <p class="text-slate-600 dark:text-slate-400 leading-relaxed">{{ $feature['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-32 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 relative overflow-hidden">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-5xl md:text-6xl font-black text-white mb-6">
                Trusted by <span class="text-blue-200">Thousands</span>
            </h2>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                Join the growing community of professionals who have revolutionized their invoice management.
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($data['stats'] as $index => $stat)
            <div class="text-center floating-card" style="animation-delay: {{ $index * 0.2 }}s;">
                <div class="text-4xl md:text-6xl font-black text-white mb-2">{{ $stat['value'] }}</div>
                <div class="text-blue-200 font-medium">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-32 relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <div class="floating-card glass dark:glass-dark rounded-3xl p-12">
            <h2 class="text-4xl md:text-6xl font-black text-slate-800 dark:text-white mb-6">
                Ready to Transform Your <span class="gradient-text">Invoice Management?</span>
            </h2>
            <p class="text-xl text-slate-600 dark:text-slate-400 mb-12 max-w-2xl mx-auto leading-relaxed">
                Experience the future of invoicing with our immersive 3D interface and powerful automation features.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="{{ route('admin.login') }}" class="group relative bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-12 py-4 rounded-2xl font-bold text-lg transition-all duration-500 shadow-2xl hover:shadow-blue-500/25 transform hover:-translate-y-2 hover:scale-105">
                    <span class="relative z-10">Start Your Journey</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-purple-500 rounded-2xl blur opacity-0 group-hover:opacity-75 transition-opacity duration-500"></div>
                </a>
                
                <button class="glass dark:glass-dark text-slate-800 dark:text-white px-12 py-4 rounded-2xl font-semibold text-lg hover:bg-white/20 dark:hover:bg-black/30 transition-all duration-500 backdrop-blur-md border border-slate-300/30 dark:border-white/30">
                    Watch Demo
                </button>
            </div>
        </div>
    </div>
</section>
@endsection