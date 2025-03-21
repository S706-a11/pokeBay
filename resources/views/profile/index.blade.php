@extends('layouts.app')

@section('title', 'Profile - PokéBay')

@section('content')
    <div class="min-h-screen bg-gradient-to-b from-gray-900 to-gray-800 text-gray-200 py-12 px-4 sm:px-6 lg:px-8">
        
        @if (session('status'))
            <div class="max-w-3xl mx-auto mb-6">
                <div class="flex items-center justify-between bg-green-500 text-white p-4 rounded-lg shadow-md animate-fade-in">
                    <span>{{ session('status') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-200">&times;</button>
                </div>
            </div>
        @endif

        <div class="max-w-4xl mx-auto bg-gradient-to-r from-gray-800 to-gray-900 rounded-2xl shadow-2xl border border-yellow-400/20 overflow-hidden animate-fade-in-up">
            <div class="px-8 py-12 sm:px-12 sm:py-16">
                <h2 class="text-center text-4xl font-extrabold text-yellow-400 mb-12 tracking-wide">
                    My Profile
                </h2>

                <div class="flex flex-col md:flex-row items-center md:items-start gap-10">
                    <!-- Profile Image -->
                    <div class="relative group">
                        <img 
                            src="{{ auth()->user()->avatar ? asset('storage/avatars/' . auth()->user()->avatar) : auth()->user()->profile_photo_url }}" 
                            alt="{{ auth()->user()->name }}" 
                            class="w-40 h-40 md:w-48 md:h-48 object-cover rounded-full border-4 border-yellow-400 shadow-xl transition-all duration-300 group-hover:scale-105"
                        >
                        <div class="absolute bottom-0 right-0 bg-yellow-400 text-gray-900 text-xs font-bold px-2 py-1 rounded-full shadow-md">
                            Lv.99
                        </div>
                    </div>

                    <!-- User Info -->
                    <div class="flex-1 w-full space-y-6">
                        <!-- Name -->
                        <div>
                            <label class="block mb-1 text-sm font-semibold text-yellow-400 uppercase tracking-wide">Name</label>
                            <p class="bg-gray-700 border border-gray-600 text-white text-base rounded-lg p-4 shadow-inner">
                                {{ auth()->user()->name }}
                            </p>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block mb-1 text-sm font-semibold text-yellow-400 uppercase tracking-wide">Email</label>
                            <p class="bg-gray-700 border border-gray-600 text-white text-base rounded-lg p-4 shadow-inner">
                                {{ auth()->user()->email }}
                            </p>
                        </div>

                        <!-- Bio -->
                        <div>
                            <label class="block mb-1 text-sm font-semibold text-yellow-400 uppercase tracking-wide">Bio</label>
                            <p class="bg-gray-700 border border-gray-600 text-white text-base rounded-lg p-4 shadow-inner min-h-[80px]">
                                {{ auth()->user()->bio ?? 'No bio provided.' }}
                            </p>
                        </div>

                        <!-- Member Since -->
                        <div class="text-sm text-green-400 font-medium">
                            <i class="fas fa-calendar-alt mr-1"></i> Member since {{ auth()->user()->created_at->format('F Y') }}
                        </div>

                        <!-- Edit Profile Button -->
                        <div class="pt-6 text-center">
                            <a href="{{ route('profile.edit') }}"
                                class="inline-flex items-center justify-center bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 font-bold py-3 px-8 rounded-lg shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-transform duration-300">
                                <i class="fas fa-user-edit mr-2"></i> Edit Profile
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <style>
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.6s ease-out;
        }

        @keyframes fade-in {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .animate-fade-in {
            animation: fade-in 0.5s ease-in;
        }
    </style>
@endsection
