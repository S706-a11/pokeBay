@extends('layouts.app')

@section('title', 'Profile - PokéBay')

@section('content')

    <body class="bg-gradient-to-b from-gray-900 to-gray-800 text-gray-200 min-h-screen">
        @if (session('status'))
            <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
                {{ session('status') }}
            </div>
        @endif

        <div class="container mx-auto p-6">
            <div
                class="bg-gradient-to-r from-gray-800 to-gray-900 p-8 rounded-xl shadow-2xl border border-yellow-500/20 max-w-3xl mx-auto">
                <h2
                    class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-200 text-center mb-8">
                    My Profile
                </h2>

                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Profile Image -->
                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                        class="w-40 h-40 object-cover rounded-full border-4 border-yellow-400 shadow-lg">

                    <!-- User Info -->
                    <div class="flex flex-col w-4/6 gap-6">
                        <!-- Name -->
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-yellow-400">Name</label>
                            <p class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg p-3">
                                {{ auth()->user()->name }}
                            </p>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-yellow-400">Email</label>
                            <p class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg p-3">
                                {{ auth()->user()->email }}
                            </p>
                        </div>

                        <!-- Bio -->
                        <div>
                            <label class="block mb-2 text-sm font-semibold text-yellow-400">Bio</label>
                            <p class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg p-3">
                                {{ auth()->user()->bio ?? 'No bio provided.' }}
                            </p>
                        </div>

                        <!-- Member Since -->
                        <p class="text-green-400 text-sm font-semibold">
                            Member since: {{ auth()->user()->created_at->diffForHumans() }}
                        </p>

                        <!-- Edit Button -->
                        <div class="text-center mt-4">
                            <a href="{{ route('profile.edit') }}"
                                class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 font-bold py-3 px-8 rounded-lg shadow-md hover:from-yellow-500 hover:to-yellow-700 transition-transform transform hover:scale-105">
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
@endsection