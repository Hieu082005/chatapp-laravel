<x-guest-layout>
    @vite(['resources/css/login.css', 'resources/js/login.js'])

    <div class="flex items-center justify-center min-h-[70vh]">
        <div class="w-full max-w-md p-8 bg-white dark:bg-gray-800 shadow-2xl rounded-2xl border border-gray-100 dark:border-gray-700">
            
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white">{{ __('Chào mừng') }}</h2>
                <p class="text-gray-500 dark:text-gray-400 mt-2">{{ __('Đăng nhập để tiếp tục với ZapFriend') }}</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="login-field">
                    <x-input-label for="email" :value="__('Email')" class="font-semibold" />
                    <x-text-input id="email" 
                        class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-xl px-4 py-3" 
                        type="email" name="email" :value="old('email')" 
                        required autofocus autocomplete="username" 
                        placeholder="your-email@example.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="login-field">
                    <x-input-label for="password" :value="__('Mật khẩu')" class="font-semibold" />
                    <div class="relative">
                        <x-text-input id="password" 
                            class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-xl px-4 py-3"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />
                        
                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-blue-500">
                            <svg class="h-5 w-5" fill="none" id="eye-icon" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Ghi nhớ') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-blue-600 hover:text-blue-500 font-medium" href="{{ route('password.request') }}">
                            {{ __('Quên mật khẩu?') }}
                        </a>
                    @endif
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all active:scale-95">
                        {{ __('ĐĂNG NHẬP') }}
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 text-center">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Chưa có tài khoản?') }}
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-500 font-bold ml-1">{{ __('Đăng ký ngay') }}</a>
                </p>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/login.js') }}"></script>
</x-guest-layout>