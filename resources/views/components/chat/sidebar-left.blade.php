<div class="w-[64px] bg-[#0091ff] flex flex-col items-center py-5 flex-shrink-0">
    <div class="w-12 h-12 rounded-full border-2 border-white/30 overflow-hidden cursor-pointer mb-6 hover:opacity-90">
        <img id="sidebar-avatar" 
            class="user-avatar-main w-full h-full object-cover" 
            src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name) }}" 
            alt="User">
    </div>

    <div class="flex flex-col space-y-2 w-full">
        <div class="sidebar-icon bg-black/10 p-4 cursor-pointer flex justify-center text-white border-l-4 border-white" data-target="messages">
            <i class="fa-solid fa-message text-xl"></i>
        </div>
        <div class="sidebar-icon p-4 cursor-pointer flex justify-center text-white/70 hover:bg-white/10 transition" data-target="contacts">
            <i class="fa-regular fa-address-book text-xl"></i>
        </div>
        <div class="p-4 cursor-pointer flex justify-center text-white/70 hover:bg-white/10 transition dev-feature" 
            data-feature-name="Tính năng Giao việc">
            <i class="fa-solid fa-check-to-slot text-xl"></i>
        </div>
    </div>

    <div class="mt-auto flex flex-col items-center space-y-6 pb-6 text-white/70">
        <i class="fa-solid fa-cloud cursor-pointer hover:text-white text-lg dev-feature" 
            data-feature-name="Cloud của tôi"></i>
        <i class="fa-solid fa-briefcase cursor-pointer hover:text-white text-lg dev-feature"
            data-feature-name="Tính năng doanh nghiệp"></i>
        
        <div class="relative px-4 w-full flex justify-center">
            <i id="settings-icon" class="fa-solid fa-gear cursor-pointer hover:text-white text-lg transition"></i>
            
            <div id="settings-dropdown" class="hidden absolute bottom-0 left-[55px] w-64 bg-white rounded-lg shadow-2xl border border-gray-200 py-2 z-[9999] text-gray-800">
                <div class="flex flex-col">
                    <div id="open-profile-btn" class="px-4 py-2.5 hover:bg-gray-100 cursor-pointer flex items-center transition">
                        <i class="fa-regular fa-user w-8 text-[17px] text-gray-600"></i>
                        <span class="text-[14.5px]">Thông tin tài khoản</span>
                    </div>
                    <div class="px-4 py-2.5 hover:bg-gray-100 cursor-pointer flex items-center transition dev-feature" data-feature-name="Cài đặt hệ thống">
                        <i class="fa-solid fa-gear w-8 text-[17px] text-gray-600"></i>
                        <span class="text-[14.5px]">Cài đặt</span>
                    </div>
                    <hr class="my-1 border-gray-100">
                    
                    <div class="px-4 py-2.5 hover:bg-gray-100 cursor-pointer flex items-center justify-between transition dev-feature" data-feature-name="Quản lý dữ liệu">
                        <div class="flex items-center">
                            <i class="fa-solid fa-database w-8 text-[17px] text-gray-600"></i>
                            <span class="text-[14.5px]">Dữ liệu</span>
                        </div>
                        <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                    </div>
                    <hr class="my-1 border-gray-100">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>

                    <div onclick="document.getElementById('logout-form').submit();" 
                        class="px-4 py-2.5 hover:bg-gray-100 cursor-pointer flex items-center transition text-red-500 font-medium group">
                        <div class="w-8 flex justify-start">
                            <i class="fa-solid fa-right-from-bracket text-lg transition-transform group-hover:translate-x-1"></i>
                        </div>
                        <span class="text-[14.5px]">Đăng xuất</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>