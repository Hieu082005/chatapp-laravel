<div class="w-[340px] flex-shrink-0 border-r border-gray-200 flex flex-col bg-white relative">
    <div class="p-4 space-y-4">
        <div class="flex items-center space-x-2 relative">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" id="search-friend-input" placeholder="Tìm kiếm bạn bè qua email..."
                    class="w-full pl-9 pr-3 py-1.5 bg-gray-100 border-none rounded-md text-sm focus:ring-1 focus:ring-blue-400"
                    autocomplete="off">

                <div id="search-results-dropdown" class="hidden absolute left-0 right-0 top-full mt-2 bg-white shadow-[0_4px_20px_rgba(0,0,0,0.15)] border border-gray-100 rounded-lg z-[99] max-h-[350px] overflow-y-auto">
                </div>
            </div>
            <button id="btn-open-add-friend" class="p-2 hover:bg-gray-100 rounded text-gray-600" onclick="document.getElementById('search-friend-input').focus()">
                <i class="fa-solid fa-user-plus text-sm"></i>
            </button>
            {{-- Nút tạo nhóm mới --}}
            <button id="btn-open-create-group" class="p-2 hover:bg-gray-100 rounded text-gray-600" title="Tạo nhóm mới">
                <i class="fa-solid fa-users text-sm"></i>
            </button>
        </div>

        {{-- Tabs: Bạn bè | Nhóm --}}
        <div class="flex items-center text-sm font-semibold border-b border-gray-100 pb-0">
            <button id="tab-btn-friends"
                class="contact-tab-btn flex-1 pb-2 text-blue-600 border-b-2 border-blue-600 transition">
                Bạn bè
            </button>
            <button id="tab-btn-groups"
                class="contact-tab-btn flex-1 pb-2 text-gray-500 border-b-2 border-transparent hover:text-blue-500 transition">
                Nhóm
            </button>
        </div>
    </div>

    {{-- Danh sách bạn bè --}}
    <div id="friends-list-panel" class="flex-1 overflow-y-auto custom-scrollbar">
        @forelse (Auth::user()->friends as $friend)
            <div class="contact-item friend-item flex items-center px-4 py-3 hover:bg-gray-100 cursor-pointer transition-colors group"
                data-id="{{ $friend->id }}"
                data-online="{{ $friend->is_online ? 'true' : 'false' }}"
                data-last-seen="{{ $friend->last_seen ?? '' }}"
                onclick="startChat({{ $friend->id }})">

                <div class="relative flex-shrink-0">
                    <img src="{{ $friend->avatar ? asset('storage/' . $friend->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($friend->name) }}"
                        class="w-12 h-12 rounded-full border border-gray-100 object-cover">
                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full online-dot {{ $friend->is_online ? '' : 'hidden' }}"></div>
                </div>

                <div class="ml-3 flex-1 overflow-hidden">
                    <div class="flex justify-between items-baseline">
                        <h4 class="font-semibold text-sm truncate">{{ $friend->name }}</h4>
                        <span class="text-[10px] text-gray-400 sidebar-time">
                            @if($friend->latestMessage)
                                {{ $friend->latestMessage->created_at->diffForHumans() }}
                            @endif
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 truncate group-hover:text-gray-700 sidebar-last-msg">
                        @if($friend->latestMessage)
                            @if($friend->latestMessage->sender_id == auth()->id())
                                <span class="text-gray-400">Bạn: </span>
                            @endif
                            @if($friend->latestMessage->type === 'image')
                                <i class="fa-solid fa-image mr-1"></i>[Hình ảnh]
                            @elseif($friend->latestMessage->type === 'video')
                                <i class="fa-solid fa-video mr-1"></i>[Video]
                            @else
                                {{ $friend->latestMessage->content }}
                            @endif
                        @else
                            <span class="italic text-gray-400 text-[11px]">Chưa có tin nhắn...</span>
                        @endif
                    </p>
                </div>

                <span class="unread-badge hidden ml-2 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">0</span>
            </div>
            @empty
            <div class="flex flex-col items-center justify-center h-full px-6 text-center space-y-3 opacity-60">
                <img src="https://cdn-icons-png.flaticon.com/512/2583/2583151.png" class="w-16 h-16 grayscale">
                <p class="text-sm text-gray-500">Chưa có bạn bè nào. <br> Hãy kết bạn để bắt đầu trò chuyện!</p>
                <button onclick="document.getElementById('search-friend-input').focus()"
                        class="text-xs text-blue-600 font-bold hover:underline">
                    Tìm kiếm bạn bè ngay
                </button>
            </div>
        @endforelse
    </div>

    {{-- Danh sách nhóm (ẩn mặc định) --}}
    <div id="groups-list-panel" class="hidden flex-1 overflow-y-auto custom-scrollbar">
        <div id="groups-list-container">
            <div class="flex flex-col items-center justify-center h-40 opacity-60">
                <i class="fa-solid fa-spinner fa-spin text-gray-400 text-2xl mb-2"></i>
                <p class="text-sm text-gray-400">Đang tải nhóm...</p>
            </div>
        </div>
        <div class="p-4 border-t border-gray-100">
            <button id="btn-create-group-bottom" class="w-full flex items-center justify-center space-x-2 py-2.5 border-2 border-dashed border-blue-300 text-blue-500 rounded-xl hover:bg-blue-50 transition text-sm font-semibold">
                <i class="fa-solid fa-plus"></i>
                <span>Tạo nhóm mới</span>
            </button>
        </div>
    </div>
</div>