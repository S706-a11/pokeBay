@extends('layouts.app')

@section('title', 'Register - PokéBay')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-lg">
            <!-- Register Card -->
            <div class="bg-gradient-to-br from-gray-800/80 to-gray-700/80 backdrop-blur-lg rounded-2xl p-8 shadow-2xl border border-gray-700/50">
                <!-- Header with Logo -->
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 relative">
                        <div class="absolute inset-0 bg-blue-500 rounded-full overflow-hidden">
                            <div class="absolute bottom-0 w-full h-1/2 bg-white"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-8 h-8 bg-white rounded-full border-4 border-blue-900"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-200 text-center mb-6">
                    Join PokéBay Today!
                </h1>
                
                <!-- Registration Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf
                    
                    <!-- Name Input -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                                class="w-full pl-10 pr-3 py-3 border-2 border-gray-700 rounded-xl bg-gray-800/70 backdrop-blur-sm text-white focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/30 transition-all shadow-xl"
                                placeholder="Ash Ketchum">
                        </div>
                        @error('name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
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
                    
                    <!-- Confirm Password Input -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                class="w-full pl-10 pr-3 py-3 border-2 border-gray-700 rounded-xl bg-gray-800/70 backdrop-blur-sm text-white focus:outline-none focus:border-yellow-400 focus:ring-2 focus:ring-yellow-400/30 transition-all shadow-xl"
                                placeholder="••••••••">
                        </div>
                    </div>
                    
                    <!-- Registration Button -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-5 py-3 text-lg font-bold rounded-xl shadow-xl 
                        transition-all duration-300 transform hover:scale-105 border border-blue-400/50 group overflow-hidden relative mt-8">
                        <span class="relative z-10 flex items-center justify-center">
                            Register
                        </span>
                        <span class="absolute inset-0 bg-gradient-to-r from-blue-400 to-purple-500 opacity-0 group-hover:opacity-20 transition-opacity duration-300"></span>
                    </button>
                </form>
                
                <!-- Login Link -->
                <div class="mt-6 text-center">
                    <p class="text-gray-400">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-yellow-400 hover:text-yellow-300 font-medium transition-colors">
                            Login here
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection