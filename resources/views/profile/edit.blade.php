@extends('layouts.app')

@section('title', 'Edit Profile - PokéBay')

@section('content')

    <body class="bg-gradient-to-b from-gray-900 to-gray-800 text-gray-200 min-h-screen">
        @if (session('status'))
            <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH') <!-- Use PATCH for updates -->

            <div class="container mx-auto p-6">
                <div
                    class="bg-gradient-to-r from-gray-800 to-gray-900 p-8 rounded-xl shadow-2xl border border-yellow-500/20 max-w-3xl mx-auto">
                    <h2
                        class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-200 text-center mb-8">
                        Edit Profile
                    </h2>

                    <div class="flex flex-col md:flex-row gap-8">
                        <!-- Profile Image -->
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                            class="w-40 h-40 object-cover rounded-full border-4 border-yellow-400 shadow-lg">

                        <!-- User Info -->
                        <div class="flex flex-col w-4/6 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block mb-2 text-sm font-semibold text-yellow-400">Name</label>
                                <input type="text" id="name" name="name" value="{{ auth()->user()->name }}"
                                    class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 placeholder-gray-400"
                                    placeholder="Name" required />
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block mb-2 text-sm font-semibold text-yellow-400">Email</label>
                                <input type="email" id="email" name="email" value="{{ auth()->user()->email }}"
                                    class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 placeholder-gray-400"
                                    placeholder="Email" required />
                            </div>

                            <!-- Bio -->
                            <div>
                                <label for="bio" class="block mb-2 text-sm font-semibold text-yellow-400">Bio</label>
                                <textarea id="bio" name="bio"
                                    class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 placeholder-gray-400"
                                    placeholder="Tell us about yourself..." rows="4">{{ auth()->user()->bio }}</textarea>
                            </div>

                            <!-- Save Button -->
                            <div class="text-center mt-4">
                                <button type="submit"
                                    class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 font-bold py-3 px-8 rounded-lg shadow-md hover:from-yellow-500 hover:to-yellow-700 transition-transform transform hover:scale-105">
                                    Save Changes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </body>
@endsection