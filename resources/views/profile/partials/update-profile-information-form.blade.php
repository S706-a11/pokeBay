<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PATCH') <!-- Use PATCH for updates -->

    <!-- Name -->
    <div class="mb-6">
        <label for="name" class="block mb-2 text-sm font-semibold text-yellow-400">Name</label>
        <input type="text" id="name" name="name" value="{{ auth()->user()->name }}"
            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 placeholder-gray-400"
            placeholder="Name" required />
    </div>

    <!-- Email -->
    <div class="mb-6">
        <label for="email" class="block mb-2 text-sm font-semibold text-yellow-400">Email</label>
        <input type="email" id="email" name="email" value="{{ auth()->user()->email }}"
            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-3 placeholder-gray-400"
            placeholder="Email" required />
    </div>

    <!-- Bio -->
    <div class="mb-6">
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
</form>