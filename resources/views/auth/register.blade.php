<x-guest-layout>
    @vite(['resources/css/register.css', 'resources/js/register.js'])

    <div class="flex items-center justify-center min-h-[80vh] py-10">
        <div class="w-full max-w-md p-8 bg-white dark:bg-gray-800 shadow-2xl rounded-2xl border border-gray-100 dark:border-gray-700">
            
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white">{{ __('Tạo tài khoản') }}</h2>
                <p class="text-gray-500 dark:text-gray-400 mt-2">{{ __('Gia nhập cộng đồng ZapFriend ngay hôm nay') }}</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div class="register-field">
                    <x-input-label for="name" :value="__('Họ và tên')" class="font-semibold" />
                    <x-text-input id="name" 
                        class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 focus:ring-green-500 focus:border-green-500 rounded-xl px-4 py-3" 
                        type="text" name="name" :value="old('name')" 
                        required autofocus autocomplete="name" 
                        placeholder="Nguyễn Văn A" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="register-field">
                    <x-input-label for="email" :value="__('Email')" class="font-semibold" />
                    <x-text-input id="email" 
                        class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 focus:ring-green-500 focus:border-green-500 rounded-xl px-4 py-3" 
                        type="email" name="email" :value="old('email')" 
                        required autocomplete="username" 
                        placeholder="email@example.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="register-field">
                    <x-input-label for="password" :value="__('Mật khẩu')" class="font-semibold" />
                    <div class="relative">
                        <x-text-input id="password" 
                            class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 focus:ring-green-500 focus:border-green-500 rounded-xl px-4 py-3"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            placeholder="Tối thiểu 8 ký tự" />
                        <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-green-500" data-target="password">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="register-field">
                    <x-input-label for="password_confirmation" :value="__('Xác nhận mật khẩu')" class="font-semibold" />
                    <div class="relative">
                        <x-text-input id="password_confirmation" 
                            class="block mt-1 w-full bg-gray-50 dark:bg-gray-900 border-gray-300 focus:ring-green-500 focus:border-green-500 rounded-xl px-4 py-3"
                            type="password"
                            name="password_confirmation" 
                            required autocomplete="new-password"
                            placeholder="Nhập lại mật khẩu" />
                        <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-green-500" data-target="password_confirmation">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
                <div class="register-field">
                    <x-input-label for="gender" :value="__('Giới tính')" class="font-semibold text-gray-700" />
                    <select id="gender" name="gender" 
                        class="block mt-1 w-full bg-gray-50 border-gray-300 rounded-xl px-4 py-3 text-gray-900 transition-all">
                        <option value="" disabled selected>{{ __('Chọn giới tính') }}</option>
                        <option value="Nam">{{ __('Nam') }}</option>
                        <option value="Nữ">{{ __('Nữ') }}</option>
                        <option value="Khác">{{ __('Khác') }}</option>
                    </select>
                    <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                </div>

                <div class="register-field">
                    <x-input-label for="birthday" :value="__('Ngày sinh')" class="font-semibold text-gray-700" />
                    <x-text-input id="birthday" 
                        class="block mt-1 w-full bg-gray-50 border-gray-300 rounded-xl px-4 py-3 text-gray-900" 
                        type="date" name="birthday" :value="old('birthday')" 
                        required />
                    <x-input-error :messages="$errors->get('birthday')" class="mt-2" />
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all active:scale-95">
                        {{ __('ĐĂNG KÝ TÀI KHOẢN') }}
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 text-center">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Đã có tài khoản?') }}
                    <a href="{{ route('login') }}" class="text-green-600 hover:text-green-500 font-bold ml-1">{{ __('Đăng nhập') }}</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>