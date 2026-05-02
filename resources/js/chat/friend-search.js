/**
 * ZAPCHAT - FRIEND SYSTEM ENGINE
 */

// 1. Hàm tạo HTML cho nút bấm (Gắn vào window để các hàm render gọi được)
window.getFriendStatusHtml = function(userId, relationship, isModal = false) {
    const btnClass = isModal 
        ? "w-full py-2.5 rounded-lg font-bold flex items-center justify-center gap-2 transition shadow-lg" 
        : "px-3 py-1 rounded text-[11px] font-bold transition shadow-sm";

    const status = relationship ? relationship.toLowerCase() : 'none';

    switch (status) {
        case 'none':
            return `<button onclick="event.stopPropagation(); handleFriendAction(${userId}, 'send')" class="${btnClass} bg-blue-600 hover:bg-blue-700 text-white">
                        <i class="fa-solid fa-user-plus"></i> Kết bạn
                    </button>`;
        
        case 'pending_sent': // Trường hợp mình là người gửi
            return `<div class="${btnClass} bg-gray-100 text-gray-500 border border-gray-200 cursor-default italic">
                        Đã gửi lời mời
                    </div>`;
        
        case 'pending_received': // Trường hợp mình nhận được lời mời (Tài khoản B sẽ thấy cái này)
            return `<button onclick="event.stopPropagation(); handleFriendAction(${userId}, 'accept')" class="${btnClass} bg-green-600 hover:bg-green-700 text-white">
                        <i class="fa-solid fa-check"></i> Chấp nhận
                    </button>`;
        
        case 'accepted':
            return `<button onclick="event.stopPropagation(); startChatWithUser(${userId})" class="${btnClass} bg-blue-600 hover:bg-blue-700 text-white">
                        <i class="fa-solid fa-comment-dots"></i> Nhắn tin
                    </button>`;
        
        default:
            return `<button onclick="event.stopPropagation(); handleFriendAction(${userId}, 'send')" class="${btnClass} bg-blue-600 hover:bg-blue-700 text-white">
                        <i class="fa-solid fa-user-plus"></i> Kết bạn
                    </button>`;
    }
};

// 2. Hàm mở Modal Profile
window.openOtherUserProfile = function(el) {
    try {
        const data = JSON.parse(el.dataset.user);
        const modal = document.getElementById('user-profile-modal');
        if (!modal) return;

        // Ảnh fallback
        const avatar = data.avatar ? `/storage/${data.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(data.name)}`;
        const cover = data.cover ? `/storage/${data.cover}` : 'https://images.unsplash.com/photo-1501785888041-af3ef285b470';

        // Đổ dữ liệu vào Modal
        document.getElementById('u-display-name').innerText = data.name || 'Người dùng';
        document.getElementById('u-display-email').innerText = data.email || '';
        document.getElementById('u-display-bio').innerText = data.bio || 'Thành viên ZapFriend';
        document.getElementById('u-display-avatar').src = avatar;
        document.getElementById('u-display-cover').src = cover;

        // Nút bấm trong Modal (isModal = true)
        const footerAction = document.getElementById('u-modal-footer-action');
        if (footerAction) {
            footerAction.innerHTML = window.getFriendStatusHtml(data.id, data.relationship, true);
        }

        modal.classList.remove('hidden');
        document.getElementById('search-results-dropdown')?.classList.add('hidden');
    } catch (e) {
        console.error("Lỗi mở Modal:", e);
    }
};

// 3. Xử lý gọi API Kết bạn (Cập nhật trạng thái nút Realtime)
window.handleFriendAction = async function(userId, action) {
    const url = action === 'send' ? '/friends/send-request' : '/friends/accept-request';
    const payload = action === 'send' ? { friend_id: userId } : { sender_id: userId };
    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'X-CSRF-TOKEN': token, 
                'Accept': 'application/json' 
            },
            body: JSON.stringify(payload)
        });
        
        const result = await response.json();

        if (result.status === 'success') {
            // 1. Hiển thị thông báo nhỏ (tùy chọn)
            // alert(result.message);

            // 2. TÌM VÀ XÓA DÒNG LỜI MỜI VỪA ĐỒNG Ý/TỪ CHỐI
            // Giả sử mỗi dòng lời mời của ông có id hoặc class chứa userId
            // Tôi sẽ dùng hàm load lại tab để dữ liệu chuẩn nhất từ Server
            const currentTab = document.querySelector('.active-tab')?.dataset.type;
            
            if (currentTab === 'requests') {
                // Nếu đang ở tab lời mời, load lại danh sách để người đó biến mất
                loadTabContent('requests');
            } else {
                // Nếu đang ở màn hình tìm kiếm, cập nhật lại nút thành "Nhắn tin"
                const container = document.getElementById(`status-container-${userId}`);
                if (container) {
                    container.innerHTML = window.getFriendStatusHtml(userId, 'accepted', false);
                }
            }

            // 3. Cập nhật lại số lượng thông báo (Badge)
            refreshBadgeCount(); 
        }
    } catch (err) {
        console.error("Lỗi:", err);
    }
};

// Hàm bổ trợ để cập nhật lại số lượng lời mời trên Menu trái
async function refreshBadgeCount() {
    try {
        const res = await fetch('/friends/address-book-data');
        const data = await res.json();
        const badge = document.getElementById('request-badge');
        if (badge) {
            if (data.requests.length > 0) {
                badge.innerText = data.requests.length;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    } catch (e) {}
}

// 4. Nhắn tin
window.startChatWithUser = function(userId) {
    document.getElementById('user-profile-modal')?.classList.add('hidden');
    if (typeof startChat === 'function') {
        startChat(userId);
    }
};

// 5. Render Item trong Search
function renderSearchResultItem(user, relationship) {
    const dropdown = document.getElementById('search-results-dropdown');
    const avatar = user.avatar ? '/storage/' + user.avatar : `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}`;
    const userData = JSON.stringify({ ...user, relationship });

    const itemHtml = `
        <div data-user='${userData}' onclick="window.openOtherUserProfile(this)"
            class="flex items-center p-3 hover:bg-blue-50 cursor-pointer transition border-b border-gray-50 last:border-0">
            <img src="${avatar}" class="w-10 h-10 rounded-full object-cover shadow-sm">
            <div class="ml-3 flex-1 overflow-hidden">
                <div class="font-bold text-sm text-gray-800 truncate">${user.name}</div>
                <div class="text-[10px] text-gray-400 truncate">${user.email}</div>
            </div>
            <div id="status-container-${user.id}" class="ml-2">
                ${window.getFriendStatusHtml(user.id, relationship, false)}
            </div>
        </div>
    `;
    dropdown.insertAdjacentHTML('beforeend', itemHtml);
}

// 6. Khởi tạo Search
export const initFriendSearch = () => {
    const searchInput = document.getElementById('search-friend-input');
    const dropdown = document.getElementById('search-results-dropdown');
    if (!searchInput || !dropdown) return;

    let searchTimeout;
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        clearTimeout(searchTimeout);
        if (query.length < 2) { dropdown.classList.add('hidden'); return; }

        searchTimeout = setTimeout(async () => {
            const response = await fetch(`/friends/search?q=${encodeURIComponent(query)}`);
            const result = await response.json();
            dropdown.innerHTML = '';
            if (result.status === 'success' && result.data.length > 0) {
                dropdown.classList.remove('hidden');
                result.data.forEach(item => renderSearchResultItem(item.info, item.relationship));
            } else {
                dropdown.innerHTML = `<div class="p-4 text-center text-gray-400 text-xs italic">Không tìm thấy ai</div>`;
            }
        }, 400);
    });

    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) dropdown.classList.add('hidden');
    });
};