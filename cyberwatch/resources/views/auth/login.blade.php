<x-app-layout>
    <div class="flex flex-col justify-center items-center min-h-full py-12">
        <div class="w-full sm:max-w-md">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <h2 class="text-xl font-bold text-center mb-4 text-white">Connexion</h2>
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="block text-sm text-gray-300">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="block text-sm text-gray-300">Mot de passe</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                        @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-3 flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700">
                        <label for="remember_me" class="ml-2 text-sm text-gray-300">Se souvenir de moi</label>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition">Se connecter</button>
                </form>
                <div class="mt-4 text-center">
                    <a href="{{ route('register') }}" class="text-sm text-blue-500 hover:underline">Pas encore de compte ? Inscrivez-vous</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>