<x-guest-layout>
    @vite(['resources/css/forgot-password.css', 'resources/js/forgot-password.js'])

    <div class="flex items-center justify-center min-h-[60vh]">
        <div class="w-full max-w-md p-8 bg-white dark:bg-gray-800 shadow-2xl rounded-2xl border border-gray-100 dark:border-gray-700">
            
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-amber-100 dark:bg-amber-900/30 rounded-full mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">{{ __('Quên mật khẩu?') }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-3 px-4">
                    {{ __('Đừng lo lắng! Chỉ cần nhập email, chúng tôi sẽ gửi liên kết để bạn thiết lập lại mật khẩu mới.') }}
                </p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <div class="forgot-password-field">
                    <x-input-label for="email" :value="__('Địa chỉ Email')" class="font-semibold" />
                    <x-text-input id="email" 
                        class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 focus:ring-amber-500 focus:border-amber-500 rounded-xl px-4 py-3" 
                        type="email" name="email" :value="old('email')" 
                        required autofocus 
                        placeholder="your-email@example.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-amber-600 hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 transition-all active:scale-95">
                        {{ __('GỬI LIÊN KẾT ĐẶT LẠI') }}
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-amber-600 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    {{ __('Quay lại đăng nhập') }}
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>