<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">

        <div class="w-full max-w-md bg-white shadow-lg rounded-xl p-8">

            <!-- Header -->
            <div class="text-center mb-6">
                <div class="text-5xl mb-2">🚲</div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Sistem Penyewaan Sepeda
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Silakan login untuk melanjutkan
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status
                class="mb-4"
                :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus />
                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" value="Password" />
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required />
                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center mt-4">
                    <label class="flex items-center">
                        <input
                            type="checkbox"
                            name="remember"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">
                            Remember me
                        </span>
                    </label>
                </div>

                <!-- Register Redirect -->
                <div class="mt-10 text-center">
                    <span class="text-sm text-gray-600">
                        Belum punya akun?
                    </span>
                    <a href="{{ route('register') }}"
                       class="ml-1 text-sm text-blue-600 font-semibold hover:underline">
                        Daftar sekarang
                    </a>
                </div>

                <!-- Submit Button -->
                <div class="mt-6">
                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        🔐 Login
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <p class="mt-6 text-center text-xs text-gray-400">
                © {{ date('Y') }} Sistem Penyewaan Sepeda
            </p>

        </div>

    </div>
</x-guest-layout>
