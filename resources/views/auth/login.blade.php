@extends('layouts.app')

@section('title', 'Login - PokéBay')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <!-- Login Card -->
            <div class="bg-gradient-to-br from-gray-800/80 to-gray-700/80 backdrop-blur-lg rounded-2xl p-8 shadow-2xl border border-gray-700/50">
                <!-- Pokéball Logo -->
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 relative">
                        <div class="absolute inset-0 bg-red-500 rounded-full overflow-hidden">
                            <div class="absolute bottom-0 w-full h-1/2 bg-white"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-8 h-8 bg-white rounded-full border-4 border-red-900"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-200 text-center mb-6">
                    Welcome Back!
                </h1>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full pl-10 pr-3 py-3 border-2 border-gray-700 rounded-xl bg-gray-800/70 backdrop-blur-sm text-white focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/30 transition-all shadow-xl"
                                placeholder="trainer@pokebay.com">
                        </div>
                        @error('email')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input id="password" type="password" name="password" required
                                class="w-full pl-10 pr-3 py-3 border-2 border-gray-700 rounded-xl bg-gray-800/70 backdrop-blur-sm text-white focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/30 transition-all shadow-xl"
                                placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Remember Me Checkbox -->
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-4 h-4 text-yellow-400 bg-gray-700 border-gray-600 rounded focus:ring-yellow-400/50">
                        <label for="remember_me" class="ml-2 text-sm text-gray-300">Remember me</label>
                    </div>
                    
                    <!-- Login Button -->
                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-yellow-400 to-yellow-600 hover:from-yellow-500 hover:to-yellow-700 text-gray-900 px-5 py-3 text-lg font-bold rounded-xl shadow-xl 
                        transition-all duration-300 transform hover:scale-105 border border-yellow-300/50 group overflow-hidden relative">
                        <span class="relative z-10 flex items-center justify-center">
                            Login
                        </span>
                        <span class="absolute inset-0 bg-gradient-to-r from-yellow-300 to-yellow-500 opacity-0 group-hover:opacity-20 transition-opacity duration-300"></span>
                    </button>
                    
                    <!-- Forgot Password Link -->
                    <div class="text-center">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-gray-400 hover:text-yellow-400 transition-colors">
                                Forgot your password?
                            </a>
                        @endif
                    </div>
                </form>
                
                <!-- Registration Link -->
                <div class="mt-6 text-center">
                    <p class="text-gray-400">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="text-yellow-400 hover:text-yellow-300 font-medium transition-colors">
                            Sign up
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection