<div class="flex flex-1 h-full overflow-hidden bg-white">
    <div class="w-[340px] flex-shrink-0 border-r border-gray-200 flex flex-col bg-white">
        <div class="p-4">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[12px]"></i>
                <input type="text" id="contact-search" placeholder="Tìm kiếm bạn bè..." 
                    class="w-full pl-9 pr-3 py-2 bg-gray-100 border-none rounded-md text-[13px] focus:ring-1 focus:ring-blue-400 outline-none">
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto custom-scrollbar">
            <div class="contact-type-item flex items-center px-4 py-3 cursor-pointer transition active-tab bg-blue-50 text-blue-600" data-type="friends">
                <div class="w-8 h-8 flex items-center justify-center mr-3">
                    <i class="fa-solid fa-user-group text-[18px]"></i>
                </div>
                <span class="text-[14px] font-medium">Danh sách bạn bè</span>
            </div>
            
            <div class="contact-type-item flex items-center px-4 py-3 hover:bg-gray-100 cursor-pointer text-gray-700 transition" data-type="groups">
                <div class="w-8 h-8 flex items-center justify-center mr-3 text-orange-500">
                    <i class="fa-solid fa-users text-[18px]"></i>
                </div>
                <span class="text-[14px]">Danh sách nhóm</span>
            </div>
            
            <div class="contact-type-item flex items-center px-4 py-3 hover:bg-gray-100 cursor-pointer text-gray-700 transition border-b border-gray-100 relative" data-type="requests">
                <div class="w-8 h-8 flex items-center justify-center mr-3 text-blue-500">
                    <i class="fa-solid fa-user-plus text-[18px]"></i>
                </div>
                <span class="text-[14px]">Lời mời kết bạn</span>
                <span id="request-badge" class="hidden absolute right-4 top-1/2 -translate-y-1/2 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full font-bold">0</span>
            </div>
        </div>
    </div>

    <div id="address-book-content" class="flex-1 flex flex-col bg-gray-50/50">
        <div class="h-[64px] bg-white border-b border-gray-200 flex items-center px-5 flex-shrink-0 justify-between shadow-sm">
            <div class="flex items-center">
                <i id="header-icon" class="fa-solid fa-user-group mr-3 text-gray-500"></i>
                <h3 id="header-title" class="font-semibold text-[16px]">Danh sách bạn bè</h3>
            </div>
        </div>

        <div id="contact-list-render" class="flex-1 overflow-y-auto p-4 custom-scrollbar">
            <div class="max-w-4xl mx-auto space-y-4">
                <div class="flex items-center justify-center h-40 text-gray-400 italic">
                    Đang tải danh sách...
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * ZAPCHAT - ADDRESS BOOK SYSTEM
 */
document.addEventListener('DOMContentLoaded', function() {
    // 1. Mặc định load Tab Bạn bè
    loadTabContent('friends');

    // 2. Bắt sự kiện Click chuyển Tab
    document.querySelectorAll('.contact-type-item').forEach(item => {
        item.addEventListener('click', function() {
            // Xử lý UI Active
            document.querySelectorAll('.contact-type-item').forEach(el => {
                el.classList.remove('bg-blue-50', 'text-blue-600', 'active-tab');
                el.classList.add('text-gray-700');
            });
            this.classList.remove('text-gray-700');
            this.classList.add('bg-blue-50', 'text-blue-600', 'active-tab');

            // Load Data
            const type = this.getAttribute('data-type');
            loadTabContent(type);
        });
    });
});

/**
 * Hàm gọi API và đổ dữ liệu
 */
async function loadTabContent(type) {
    const renderArea = document.querySelector('#contact-list-render .max-w-4xl');
    const headerTitle = document.getElementById('header-title');
    const headerIcon = document.getElementById('header-icon');

    try {
        const response = await fetch('/friends/address-book-data');
        const data = await response.json();

        renderArea.innerHTML = ''; // Clear loading

        if (type === 'friends') {
            headerTitle.innerText = "Danh sách bạn bè";
            headerIcon.className = "fa-solid fa-user-group mr-3 text-gray-500";
            renderFriendsList(data.friends, renderArea);
        } 
        else if (type === 'requests') {
            headerTitle.innerText = "Lời mời kết bạn";
            headerIcon.className = "fa-solid fa-user-plus mr-3 text-gray-500";
            renderRequestsList(data.requests, renderArea);
            // Cập nhật badge ở menu trái
            updateRequestBadge(data.requests.length);
        }
        else if (type === 'groups') {
            headerTitle.innerText = "Danh sách nhóm";
            headerIcon.className = "fa-solid fa-users mr-3 text-gray-500";
            renderArea.innerHTML = `<div class="text-center py-20 text-gray-400 italic">Tính năng nhóm đang được phát triển...</div>`;
        }
    } catch (error) {
        renderArea.innerHTML = `<div class="text-center py-20 text-red-500">Lỗi kết nối dữ liệu.</div>`;
    }
}

/**
 * Render Danh sách bạn bè (Zalo Style)
 */
function renderFriendsList(friends, container) {
    if (friends.length === 0) {
        container.innerHTML = `<div class="text-center py-20 text-gray-400">Bạn chưa có bạn bè nào.</div>`;
        return;
    }

    // Header lọc
    let html = `
        <p class="text-[13px] font-bold text-gray-600 mb-3">Bạn bè (${friends.length})</p>
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
    `;

    // Sắp xếp theo tên A-Z và nhóm theo chữ cái đầu
    const sorted = friends.sort((a, b) => a.name.localeCompare(b.name));
    let lastChar = '';

    sorted.forEach(user => {
        const firstChar = user.name.charAt(0).toUpperCase();
        if (firstChar !== lastChar) {
            html += `<div class="px-4 py-1.5 text-[12px] font-bold text-gray-400 bg-gray-50/50 border-b border-gray-100">${firstChar}</div>`;
            lastChar = firstChar;
        }

        const avatar = user.avatar ? `/storage/${user.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=random`;

        html += `
            <div class="friend-item flex items-center px-4 py-3 hover:bg-gray-50 cursor-pointer transition group border-b border-gray-50 last:border-none">
                <img src="${avatar}" class="w-10 h-10 rounded-full object-cover shadow-sm">
                <div class="ml-4 flex-1">
                    <span class="text-[14px] font-medium text-gray-800">${user.name}</span>
                </div>
                <div class="flex items-center space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button class="p-2 hover:bg-gray-200 rounded-full text-gray-500" title="Nhắn tin" onclick="startChatWithUser(${user.id})">
                        <i class="fa-solid fa-message text-[14px]"></i>
                    </button>
                    <button class="p-2 hover:bg-gray-200 rounded-full text-gray-500">
                        <i class="fa-solid fa-ellipsis text-[14px]"></i>
                    </button>
                </div>
            </div>
        `;
    });

    html += `</div>`;
    container.innerHTML = html;
}

/**
 * Render Danh sách lời mời kết bạn
 */
function renderRequestsList(requests, container) {
    if (requests.length === 0) {
        container.innerHTML = `<div class="text-center py-20 text-gray-400">Không có lời mời nào đang chờ.</div>`;
        return;
    }

    container.innerHTML = `<p class="text-[13px] font-bold text-gray-600 mb-3">Lời mời kết bạn (${requests.length})</p>`;

    requests.forEach(req => {
        const user = req.user;
        const avatar = user.avatar ? `/storage/${user.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=random`;

        container.innerHTML += `
            <div class="bg-white border border-gray-200 rounded-lg p-4 flex items-center justify-between mb-3 shadow-sm">
                <div class="flex items-center">
                    <img src="${avatar}" class="w-12 h-12 rounded-full border shadow-sm">
                    <div class="ml-4">
                        <div class="font-bold text-gray-800">${user.name}</div>
                        <div class="text-xs text-gray-500">${user.email}</div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button onclick="handleFriendAction(${user.id}, 'accept')" class="px-4 py-1.5 bg-blue-600 text-white rounded text-xs font-bold hover:bg-blue-700 transition">Đồng ý</button>
                    <button onclick="handleFriendAction(${user.id}, 'deny')" class="px-4 py-1.5 bg-gray-100 text-gray-600 rounded text-xs font-bold hover:bg-gray-200 transition">Từ chối</button>
                </div>
            </div>
        `;
    });
}

function updateRequestBadge(count) {
    const badge = document.getElementById('request-badge');
    if (count > 0) {
        badge.innerText = count;
        badge.classList.remove('hidden');
    } else {
        badge.classList.add('hidden');
    }
}
</script>

<style>
/* Style riêng cho Tab đang chọn */
.active-tab {
    border-left: 3px solid #2563eb;
}
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e5e7eb;
    border-radius: 10px;
}
</style>