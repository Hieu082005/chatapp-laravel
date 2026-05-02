<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZapFriend - Chat</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ auth()->id() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    @vite(['resources/css/chat.css', 'resources/js/chat-main.js'])
</head>
<body class="antialiased text-gray-800">
    <div class="flex h-screen w-full overflow-hidden bg-white">
        <x-chat.sidebar-left />

        <div id="main-app-content" class="flex flex-1 overflow-hidden">
            <div id="tab-chat" class="flex flex-1 overflow-hidden">
                <x-chat.contact-list />
                <x-chat.chat-content />
            </div>

            <div id="tab-address-book" class="hidden flex flex-1 overflow-hidden">
                <x-chat.address-book />
            </div>
        </div>
    </div>
    <meta name="user-id" content="{{ Auth::id() }}">
    <div id="profile-modal" class="hidden fixed inset-0 z-[10000] flex items-center justify-center bg-black/50 overflow-y-auto py-10">
        <div class="bg-white w-full max-w-[400px] rounded-lg shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                <h3 class="font-bold text-gray-800 text-[16px]">Thông tin tài khoản</h3>
                <button id="close-profile-modal" class="text-gray-500 hover:bg-gray-100 rounded-full w-8 h-8 flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="relative h-[180px]">
                <img id="main-profile-cover" 
                    src="{{ Auth::user()->cover ? asset('storage/' . Auth::user()->cover) : 'https://images.unsplash.com/photo-1501785888041-af3ef285b470' }}" 
                    class="w-full h-full object-cover" alt="Cover">
                
                <div class="absolute -bottom-12 left-0 w-full px-5 flex items-end">
                    <div class="relative group">
                        <div class="w-24 h-24 rounded-full border-[4px] border-white overflow-hidden shadow-md bg-gray-100">
                            <img class="user-avatar-main w-full h-full object-cover" 
                                src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" 
                                alt="Avatar">
                        </div>
                    </div>
                    <div class="mb-2 ml-4">
                        <span class="font-bold text-xl text-gray-800">{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </div>

            <div class="h-14"></div> <div class="px-5 pb-6">
                <div class="border-t border-gray-100 pt-5">
                    <h4 class="font-bold text-gray-800 mb-4 text-[15px]">Thông tin cá nhân</h4>
                    
                    <div class="space-y-4 text-[14.5px]">
                        <div class="flex">
                            <span class="text-gray-500 w-24 flex-shrink-0">Tiểu sử</span>
                            <span class="text-gray-800 italic">{{ Auth::user()->bio ?? '"Chưa có giới thiệu..."' }}</span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-500 w-24 flex-shrink-0">Giới tính</span>
                            <span class="text-gray-800">{{ Auth::user()->gender ?? 'Chưa cập nhật' }}</span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-500 w-24 flex-shrink-0">Ngày sinh</span>
                            <span class="text-gray-800">
                                {{ Auth::user()->birthday ? Auth::user()->birthday->format('d/m/Y') : 'Chưa cập nhật' }}
                            </span>
                        </div>
                        <div class="flex border-b border-gray-50 pb-4">
                            <span class="text-gray-500 w-24 flex-shrink-0">Email</span>
                            <span class="text-gray-800">{{ Auth::user()->email }}</span>
                        </div>
                    </div>

                    <button id="open-edit-profile" class="w-full mt-6 flex items-center justify-center space-x-2 py-2.5 border border-gray-300 rounded-md font-bold text-gray-700 hover:bg-gray-50 transition">
                        <i class="fa-solid fa-pen text-sm"></i>
                        <span>Cập nhật thông tin</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="edit-profile-modal" class="hidden fixed inset-0 z-[10001] flex items-center justify-center bg-black/50">
        <div class="bg-white w-full max-w-[400px] rounded-lg shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                <h3 class="font-bold text-gray-800">Chỉnh sửa hồ sơ</h3>
                <button id="close-edit-modal" class="text-gray-500 hover:bg-gray-100 rounded-full w-8 h-8 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div id="btn-change-cover" class="relative h-[150px] cursor-pointer group bg-gray-200">
                <img id="current-cover" src="{{ Auth::user()->cover ? asset('storage/' . Auth::user()->cover) : 'https://images.unsplash.com/photo-1501785888041-af3ef285b470' }}" 
                    class="w-full h-full object-cover group-hover:opacity-80 transition">
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 bg-black/30 transition">
                    <span class="text-white text-xs font-bold bg-black/50 px-3 py-1 rounded-full">Đổi ảnh bìa</span>
                </div>
                
                <div id="btn-change-avatar" class="absolute -bottom-10 left-4 cursor-pointer group">
                    <div class="w-20 h-20 rounded-full border-4 border-white overflow-hidden shadow-lg bg-white">
                        <img id="current-avatar" src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . Auth::user()->name }}" 
                            class="w-full h-full object-cover">
                    </div>
                    <div class="absolute inset-0 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 bg-black/20 transition">
                        <i class="fa-solid fa-camera text-white"></i>
                    </div>
                </div>
            </div>

            <div class="h-12"></div>

            <form id="update-profile-form" class="p-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Họ và tên</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Giới tính</label>
                        <select name="gender" class="w-full border-gray-300 rounded-md">
                            <option value="Nam" {{ Auth::user()->gender == 'Nam' ? 'selected' : '' }}>Nam</option>
                            <option value="Nữ" {{ Auth::user()->gender == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Ngày sinh</label>
                        <input type="date" name="birthday" value="{{ Auth::user()->birthday ? Auth::user()->birthday->format('Y-m-d') : '' }}" class="w-full border-gray-300 rounded-md">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Tiểu sử (Bio)</label>
                    <textarea name="bio" rows="2" class="w-full border-gray-300 rounded-md" placeholder="Viết gì đó về bạn...">{{ Auth::user()->bio }}</textarea>
                </div>

                <div class="pt-4 flex space-x-3">
                    <button type="button" id="cancel-edit" class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-md font-bold">Hủy</button>
                    <button type="submit" class="flex-1 py-2 bg-blue-600 text-white rounded-md font-bold hover:bg-blue-700 transition">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>

    <input type="file" id="input-avatar" class="hidden" accept="image/*">
    <input type="file" id="input-cover" class="hidden" accept="image/*">

    <div id="crop-modal" class="hidden fixed inset-0 z-[10002] flex items-center justify-center bg-black/80 p-4">
        <div class="bg-white w-full max-w-[500px] rounded-lg overflow-hidden shadow-2xl">
            <div class="px-4 py-3 border-b flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Chỉnh sửa ảnh</h3>
                <button id="close-crop-modal" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <div class="p-4 bg-gray-50">
                <div class="max-h-[400px] overflow-hidden bg-black rounded-lg">
                    <img id="image-to-crop" class="max-w-full block">
                </div>
            </div>
            <div class="px-4 py-3 border-t flex space-x-3 bg-white">
                <button id="cancel-crop" class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-md font-bold">Hủy</button>
                <button id="confirm-crop" class="flex-1 py-2 bg-blue-600 text-white rounded-md font-bold">Xác nhận</button>
            </div>
        </div>
    </div>
    <div id="user-profile-modal" class="hidden fixed inset-0 z-[10001] flex items-center justify-center bg-black/50 overflow-y-auto py-10">
        <div class="bg-white w-full max-w-[400px] rounded-lg shadow-2xl overflow-hidden animate__animated animate__zoomIn animate__faster relative">
            <button onclick="document.getElementById('user-profile-modal').classList.add('hidden')" class="absolute top-3 right-3 z-10 bg-black/20 hover:bg-black/40 text-white w-8 h-8 rounded-full flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="relative h-[160px]">
                <img id="u-display-cover" src="https://images.unsplash.com/photo-1501785888041-af3ef285b470" class="w-full h-full object-cover" alt="Cover">
                <div class="absolute -bottom-12 left-0 w-full px-5 flex items-end">
                    <div class="w-24 h-24 rounded-full border-[4px] border-white overflow-hidden shadow-md bg-gray-100">
                        <img id="u-display-avatar" class="w-full h-full object-cover" src="" alt="Avatar">
                    </div>
                    <div class="mb-2 ml-4">
                        <span id="u-display-name" class="font-bold text-xl text-gray-800"></span>
                    </div>
                </div>
            </div>

            <div class="h-14"></div> <div class="px-6 py-4 space-y-4">
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Giới thiệu</p>
                    <p id="u-display-bio" class="text-sm text-gray-600 mt-1 leading-relaxed"></p>
                </div>
                
                <div class="pt-2 border-t border-gray-50">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Email</p>
                    <p id="u-display-email" class="text-sm text-gray-600 mt-1"></p>
                </div>
            </div>

                <div id="u-modal-footer-action" class="p-6 bg-gray-50 flex space-x-3">
                </div>
        </div>
    </div>

    <script>
        window.profileUpdateUrl = "{{ route('profile.update') }}";
        window.csrfToken = "{{ csrf_token() }}";
    </script>
</body>
</html>