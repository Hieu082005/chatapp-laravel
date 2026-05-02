<div id="welcome-screen" class="flex-1 bg-gray-50 flex flex-col items-center justify-center p-6 transition-all duration-300">
    <div class="max-w-[500px] text-center">
        <h2 class="text-2xl font-light text-gray-800 mb-2">Chào mừng đến với <span class="font-bold">ZapFriend PC!</span></h2>
        <p class="text-gray-500 text-[14px] leading-relaxed mb-10">
            Khám phá những tiện ích hỗ trợ làm việc và trò chuyện cùng người thân, bạn bè được tối ưu hoá cho máy tính của bạn.
        </p>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <div class="w-full aspect-video bg-blue-50 rounded-lg mb-6 flex items-center justify-center overflow-hidden">
                <img src="https://zalo-static.zadn.vn/zalo-pc/static/v1/welcome-screens/welcome-2.png" alt="Welcome" class="w-3/4 object-contain">
            </div>
            <h3 class="text-blue-600 font-bold text-lg mb-1">Nhắn tin nhiều hơn, gọi điện miễn phí</h3>
            <p class="text-gray-500 text-sm mb-6">Kết nối mọi lúc mọi nơi với bạn bè và người thân</p>
        </div>
    </div>
</div>

<div id="chat-main-area" class="hidden flex-1 flex flex-col bg-white overflow-hidden">
    {{-- Header --}}
    <div class="h-16 border-b border-gray-200 flex items-center justify-between px-4 bg-white shadow-sm">
        <div class="flex items-center cursor-pointer">
            <img id="chat-header-avatar" class="w-10 h-10 rounded-full object-cover mr-3 border border-gray-100" src="">
            <div>
                <h4 id="chat-header-name" class="font-bold text-gray-800 text-[16px]"></h4>
                <div class="flex items-center space-x-1">
                    <span id="chat-header-status-dot" class="w-2 h-2 rounded-full bg-gray-400"></span>
                    <p id="chat-header-status" class="text-[11px] text-gray-500 font-medium">Đang tải...</p>
                </div>
            </div>
        </div>
        {{-- Chỉ còn icon info, đã bỏ phone/video --}}
        <div class="flex items-center space-x-4 text-gray-500">
            <button id="btn-view-members" class="hidden items-center space-x-1 text-xs text-gray-500 hover:text-blue-500 transition px-2 py-1 rounded hover:bg-gray-100">
                <i class="fa-solid fa-users text-sm"></i>
                <span id="group-member-count"></span>
            </button>
            <i class="fa-solid fa-sidebar cursor-pointer hover:text-blue-500 transition text-lg"></i>
        </div>
    </div>

    {{-- Messages --}}
    <div id="chat-messages-container" class="flex-1 overflow-y-auto bg-[#eef0f1] p-5 custom-scrollbar">
    </div>

    {{-- Input area --}}
    <div class="border-t border-gray-200 bg-white">
        <input type="hidden" id="current-chat-user-id" value="">
        <input type="hidden" id="current-chat-group-id" value="">
        <input type="hidden" id="current-chat-type" value="direct"> {{-- direct | group --}}

        {{-- Preview file trước khi gửi --}}
        <div id="file-preview-bar" class="hidden px-4 pt-3 pb-1">
            <div class="flex items-center space-x-3 bg-blue-50 border border-blue-100 rounded-lg px-3 py-2">
                <div id="file-preview-thumb" class="w-12 h-12 rounded overflow-hidden bg-gray-200 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-file text-gray-400 text-xl"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p id="file-preview-name" class="text-sm font-medium text-gray-700 truncate"></p>
                    <p id="file-preview-size" class="text-xs text-gray-400"></p>
                </div>
                <button id="btn-cancel-file" class="text-gray-400 hover:text-red-500 transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
        </div>

        {{-- Toolbar nút --}}
        <div class="px-4 pt-2 pb-1 flex items-center space-x-3 text-gray-400 border-b border-gray-100">
            <label for="file-upload-input" class="cursor-pointer hover:text-blue-500 transition" title="Gửi ảnh/video">
                <i class="fa-solid fa-image text-lg"></i>
            </label>
            <input type="file" id="file-upload-input" class="hidden" accept="image/*,video/*">

            <label for="file-any-input" class="cursor-pointer hover:text-blue-500 transition" title="Gửi file">
                <i class="fa-solid fa-paperclip text-lg"></i>
            </label>
            <input type="file" id="file-any-input" class="hidden">
        </div>

        {{-- Input + emoji + send --}}
        <div class="px-4 py-3 flex items-center space-x-3">
            <div class="relative flex-1 bg-gray-50 rounded-xl border border-gray-200 flex items-center">
                <input id="message-input" type="text" placeholder="Nhập tin nhắn..."
                       class="flex-1 border-none bg-transparent focus:ring-0 text-[14px] px-4 py-2.5 outline-none">
                {{-- Emoji toggle --}}
                <button id="btn-emoji-toggle" class="px-3 text-gray-400 hover:text-yellow-500 transition" title="Emoji">
                    <i class="fa-regular fa-face-smile text-xl"></i>
                </button>
            </div>
            <button id="btn-send-message"
                    class="bg-blue-600 hover:bg-blue-700 text-white w-10 h-10 rounded-xl flex items-center justify-center transition shadow-sm">
                <i class="fa-solid fa-paper-plane text-sm"></i>
            </button>
        </div>
    </div>

    {{-- Emoji Picker (ẩn mặc định, hiện khi click) --}}
    <div id="emoji-picker-container" class="hidden absolute bottom-[130px] right-[80px] z-[500] shadow-2xl rounded-xl overflow-hidden">
        <emoji-picker id="emoji-picker-element"></emoji-picker>
    </div>
</div>

{{-- ===== LIGHTBOX XEM ẢNH FULL-SIZE ===== --}}
<div id="image-lightbox"
     class="hidden fixed inset-0 z-[99999] flex items-center justify-center bg-black/85 backdrop-blur-sm"
     onclick="closeLightbox(event)">

    {{-- Nút đóng --}}
    <button onclick="document.getElementById('image-lightbox').classList.add('hidden')"
            class="absolute top-4 right-4 text-white/80 hover:text-white w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition z-10">
        <i class="fa-solid fa-xmark text-xl"></i>
    </button>

    {{-- Nút download --}}
    <a id="lightbox-download-btn" href="#" download
       class="absolute top-4 right-16 text-white/80 hover:text-white w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition z-10"
       title="Tải ảnh về">
        <i class="fa-solid fa-download text-lg"></i>
    </a>

    {{-- Ảnh full-size --}}
    <div class="relative max-w-[90vw] max-h-[90vh] flex items-center justify-center" onclick="event.stopPropagation()">
        <img id="lightbox-image"
             src=""
             alt="Xem ảnh"
             class="max-w-[90vw] max-h-[90vh] object-contain rounded-lg shadow-2xl select-none"
             draggable="false">
    </div>
</div>

{{-- Modal tạo nhóm --}}
<div id="create-group-modal" class="hidden fixed inset-0 z-[10005] flex items-center justify-center bg-black/50">
    <div class="bg-white w-full max-w-[420px] rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800 text-[17px]">Tạo nhóm mới</h3>
            <button id="close-create-group-modal" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <div class="p-5 space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1.5">Tên nhóm <span class="text-red-500">*</span></label>
                <input type="text" id="group-name-input" placeholder="Nhập tên nhóm..."
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1.5">Thêm thành viên</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" id="group-member-search" placeholder="Tìm bạn bè..."
                           class="w-full pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-400 outline-none">
                </div>

                {{-- Danh sách bạn bè để chọn --}}
                <div id="group-friend-list" class="mt-2 max-h-[200px] overflow-y-auto space-y-1 custom-scrollbar">
                    @foreach(Auth::user()->friends as $friend)
                    <label class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="checkbox" class="group-member-checkbox w-4 h-4 rounded text-blue-600"
                               value="{{ $friend->id }}" data-name="{{ $friend->name }}">
                        <img src="{{ $friend->avatar ? asset('storage/' . $friend->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($friend->name) }}"
                             class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                        <span class="text-sm text-gray-700">{{ $friend->name }}</span>
                    </label>
                    @endforeach
                </div>

                {{-- Tags thành viên đã chọn --}}
                <div id="selected-members-tags" class="flex flex-wrap gap-1.5 mt-2 min-h-[28px]"></div>
            </div>
        </div>

        <div class="px-5 pb-5 flex space-x-3">
            <button id="cancel-create-group" class="flex-1 py-2.5 border border-gray-300 rounded-lg text-sm font-bold text-gray-600 hover:bg-gray-50 transition">Hủy</button>
            <button id="confirm-create-group" class="flex-1 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition">
                <i class="fa-solid fa-users mr-1.5"></i> Tạo nhóm
            </button>
        </div>
    </div>
</div>

{{-- Modal xem thành viên nhóm --}}
<div id="group-members-modal" class="hidden fixed inset-0 z-[10005] flex items-center justify-center bg-black/50">
    <div class="bg-white w-full max-w-[380px] rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-800 text-[17px]">Thành viên nhóm</h3>
            <button onclick="document.getElementById('group-members-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <div id="group-members-list" class="p-4 max-h-[350px] overflow-y-auto space-y-2 custom-scrollbar">
        </div>
    </div>
</div>