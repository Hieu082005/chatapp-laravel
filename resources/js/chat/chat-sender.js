/**
 * Lightbox — mở ảnh full-size
 */
window.openLightbox = (src, filename = 'anh') => {
    const lb  = document.getElementById('image-lightbox');
    const img = document.getElementById('lightbox-image');
    const dl  = document.getElementById('lightbox-download-btn');
    if (!lb || !img) return;

    img.src = src;
    if (dl) { dl.href = src; dl.download = filename; }
    lb.classList.remove('hidden');

    // Đóng bằng phím Escape
    document.addEventListener('keydown', _lbEscHandler);
};

window.closeLightbox = (e) => {
    // Chỉ đóng khi click vào overlay (không phải ảnh)
    if (e && e.target !== document.getElementById('image-lightbox')) return;
    document.getElementById('image-lightbox')?.classList.add('hidden');
    document.removeEventListener('keydown', _lbEscHandler);
};

function _lbEscHandler(e) {
    if (e.key === 'Escape') {
        document.getElementById('image-lightbox')?.classList.add('hidden');
        document.removeEventListener('keydown', _lbEscHandler);
    }
}

/**
 * Render một tin nhắn lên UI (1-1 hoặc nhóm)
 * @param {Object} msg - Dữ liệu tin nhắn
 * @param {boolean} isMine - Tin nhắn của mình hay không
 * @param {boolean} isGroup - Có phải tin nhắn nhóm không (để hiển thị tên người gửi)
 */
export const appendMessageToUI = (msg, isMine, isGroup = false) => {
    const chatContainer = document.getElementById('chat-messages-container');
    if (!chatContainer) return;

    const emptyState = document.getElementById('empty-chat-state');
    if (emptyState) emptyState.remove();

    if (chatContainer.innerText.includes('Đang tải tin nhắn...')) {
        chatContainer.innerHTML = '';
    }

    const time = new Date(msg.created_at || new Date()).toLocaleTimeString([], {
        hour: '2-digit', minute: '2-digit'
    });

    let contentHtml = '';
    const fileUrl = msg.file_url || (msg.file_path ? `/storage/${msg.file_path}` : null);

    if (msg.type === 'image' && fileUrl) {
        contentHtml = `
            <div class="cursor-zoom-in group/img relative inline-block"
                 onclick="openLightbox('${fileUrl}', '${(msg.file_name || 'anh').replace(/'/g, "\\'")}')">
                <img src="${fileUrl}" alt="${msg.file_name || 'Hình ảnh'}"
                     class="w-[220px] h-[180px] rounded-xl object-cover hover:brightness-95 transition-all duration-200 block"
                     onerror="this.parentElement.innerHTML='<div class=\'w-[220px] h-[120px] rounded-xl bg-gray-200 flex items-center justify-center text-gray-400 text-xs\'>Không tải được ảnh</div>'">
                <div class="absolute inset-0 rounded-xl bg-black/0 group-hover/img:bg-black/10 transition-all duration-200 flex items-center justify-center">
                    <i class="fa-solid fa-magnifying-glass-plus text-white opacity-0 group-hover/img:opacity-100 text-xl drop-shadow transition-all duration-200"></i>
                </div>
            </div>`;
    } else if (msg.type === 'video' && fileUrl) {
        contentHtml = `
            <video controls class="max-w-full max-h-[280px] rounded-xl">
                <source src="${fileUrl}">
                Trình duyệt không hỗ trợ video.
            </video>`;
    } else if (msg.type === 'file' && fileUrl) {
        const sizeText = msg.file_size ? formatFileSize(msg.file_size) : '';
        contentHtml = `
            <a href="${fileUrl}" download="${msg.file_name || 'file'}" target="_blank"
               class="flex items-center space-x-2 ${isMine ? 'text-blue-100' : 'text-blue-600'} hover:underline">
                <i class="fa-solid fa-file text-xl"></i>
                <div>
                    <p class="text-sm font-medium">${msg.file_name || 'File đính kèm'}</p>
                    ${sizeText ? `<p class="text-xs opacity-70">${sizeText}</p>` : ''}
                </div>
            </a>`;
    } else {
        contentHtml = `<p class="text-[14px] leading-snug break-words">${escapeHtml(msg.content || '')}</p>`;
    }

    // Hiển thị tên người gửi trong nhóm (nếu không phải tin của mình)
    const senderNameHtml = (isGroup && !isMine && msg.sender)
        ? `<p class="text-[11px] font-semibold text-blue-500 mb-0.5">${escapeHtml(msg.sender.name)}</p>`
        : '';

    // Avatar nhỏ cho tin nhắn nhóm (không phải của mình)
    let avatarHtml = '';
    if (isGroup && !isMine && msg.sender) {
        const avatarSrc = msg.sender.avatar || `https://ui-avatars.com/api/?name=${encodeURIComponent(msg.sender.name)}`;
        avatarHtml = `<img src="${avatarSrc}" class="w-7 h-7 rounded-full object-cover flex-shrink-0 mr-2 self-end">`;
    }

    const msgHtml = `
        <div class="flex ${isMine ? 'justify-end' : 'justify-start'} mb-3 w-full animate-fade-in">
            ${!isMine ? avatarHtml : ''}
            <div class="max-w-[72%]">
                ${senderNameHtml}
                <div class="px-3 py-2 rounded-2xl shadow-sm ${
                    isMine
                        ? 'bg-blue-600 text-white rounded-tr-none'
                        : 'bg-white text-gray-800 border border-gray-100 rounded-tl-none'
                } ${(msg.type === 'image' || msg.type === 'video') ? 'p-1' : ''}">
                    ${contentHtml}
                    <p class="text-[10px] mt-1 opacity-70 text-right ${isMine ? 'text-blue-100' : 'text-gray-400'}">
                        ${time}
                    </p>
                </div>
            </div>
        </div>`;

    chatContainer.insertAdjacentHTML('beforeend', msgHtml);
    chatContainer.scrollTop = chatContainer.scrollHeight;
};

// --- UTILITY ---
function escapeHtml(text) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
}

function formatFileSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}

// --- ÂM THANH ---
const playNotificationSound = () => {
    const audio = new Audio('/sounds/notification.mp3');
    audio.play().catch(() => {});
};

// --- CẬP NHẬT SIDEBAR ---
const updateSidebarLatestMessage = (msg) => {
    const currentUserId = document.querySelector('meta[name="user-id"]')?.content;
    const activeChatId  = document.getElementById('current-chat-user-id')?.value;

    const friendId = (String(msg.sender_id) === String(currentUserId))
        ? msg.receiver_id
        : msg.sender_id;

    const friendItem = document.querySelector(`.friend-item[data-id="${friendId}"]`);
    if (!friendItem) return;

    const messagePreview = friendItem.querySelector('.sidebar-last-msg');
    if (messagePreview) {
        const isMine = String(msg.sender_id) === String(currentUserId);
        const prefix  = isMine ? '<span class="text-gray-400">Bạn: </span>' : '';
        let preview = msg.content || '';
        if (msg.type === 'image') preview = '📷 Hình ảnh';
        if (msg.type === 'video') preview = '🎥 Video';
        if (msg.type === 'file')  preview = '📎 File đính kèm';
        messagePreview.innerHTML = `${prefix}${preview}`;
    }

    const timePreview = friendItem.querySelector('.sidebar-time');
    if (timePreview) timePreview.innerText = 'Vừa xong';

    if (String(msg.sender_id) !== String(currentUserId)
        && String(msg.sender_id) !== String(activeChatId)) {

        const badge = friendItem.querySelector('.unread-badge');
        if (badge) {
            let count = parseInt(badge.innerText) || 0;
            badge.innerText = count + 1;
            badge.classList.remove('hidden');
        }
        friendItem.querySelector('h4')?.classList.add('font-bold');
    }

    const container = friendItem.parentElement;
    container.prepend(friendItem);
};

// --- CẬP NHẬT SIDEBAR NHÓM ---
const updateGroupSidebarLatestMessage = (msg) => {
    const groupItem = document.querySelector(`.group-item[data-id="${msg.group_id}"]`);
    if (!groupItem) return;

    const messagePreview = groupItem.querySelector('.sidebar-last-msg');
    if (messagePreview) {
        const senderName = msg.sender?.name || 'Ai đó';
        let preview = msg.content || '';
        if (msg.type === 'image') preview = '📷 Hình ảnh';
        if (msg.type === 'video') preview = '🎥 Video';
        messagePreview.innerHTML = `<span class="text-gray-400">${senderName}: </span>${preview}`;
    }

    const timePreview = groupItem.querySelector('.sidebar-time');
    if (timePreview) timePreview.innerText = 'Vừa xong';

    const container = groupItem.parentElement;
    container.prepend(groupItem);
};

const markAsRead = (userId) => {
    fetch(`/messages/mark-read/${userId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    }).catch(err => console.error('Lỗi mark read:', err));
};

// --- BẮT ĐẦU CHAT 1-1 ---
window.startChat = async (userId) => {
    const welcomeScreen    = document.getElementById('welcome-screen');
    const chatMainArea     = document.getElementById('chat-main-area');
    const chatContainer    = document.getElementById('chat-messages-container');
    const receiverInput    = document.getElementById('current-chat-user-id');
    const groupInput       = document.getElementById('current-chat-group-id');
    const chatTypeInput    = document.getElementById('current-chat-type');
    const currentUserId    = document.querySelector('meta[name="user-id"]')?.content;
    const btnViewMembers   = document.getElementById('btn-view-members');

    if (!chatContainer || !receiverInput) return;

    if (welcomeScreen) welcomeScreen.classList.add('hidden');
    if (chatMainArea)  chatMainArea.classList.remove('hidden');

    // Reset type
    chatTypeInput.value = 'direct';
    receiverInput.value = userId;
    groupInput.value    = '';
    if (btnViewMembers) btnViewMembers.classList.add('hidden');

    const friendItem = document.querySelector(`.friend-item[data-id="${userId}"]`);
    if (friendItem) {
        document.getElementById('chat-header-name').innerText = friendItem.querySelector('h4').innerText;
        document.getElementById('chat-header-avatar').src     = friendItem.querySelector('img').src;

        const badge = friendItem.querySelector('.unread-badge');
        if (badge) { badge.innerText = '0'; badge.classList.add('hidden'); }
        friendItem.querySelector('h4')?.classList.remove('font-bold', 'text-black');

        const isOnline  = friendItem.getAttribute('data-online') === 'true';
        const lastSeen  = friendItem.getAttribute('data-last-seen');
        const statusText = document.getElementById('chat-header-status');
        const statusDot  = document.getElementById('chat-header-status-dot');

        if (isOnline) {
            statusText.innerText  = 'Đang hoạt động';
            statusText.className  = 'text-[11px] text-green-500 font-medium';
            statusDot.className   = 'w-2 h-2 rounded-full bg-green-500';
        } else {
            statusText.innerText  = lastSeen || 'Ngoại tuyến';
            statusText.className  = 'text-[11px] text-gray-500 font-medium';
            statusDot.className   = 'w-2 h-2 rounded-full bg-gray-400';
        }
    }

    markAsRead(userId);
    chatContainer.innerHTML = '<div class="flex items-center justify-center h-full text-gray-400 italic text-sm">Đang tải tin nhắn...</div>';

    try {
        const response = await fetch(`/messages/${userId}`);
        const result   = await response.json();
        if (result.status === 'success') {
            chatContainer.innerHTML = '';
            if (result.data.length === 0) {
                chatContainer.innerHTML = '<div id="empty-chat-state" class="text-center mt-10 text-gray-400">Chưa có tin nhắn nào.</div>';
            } else {
                result.data.forEach(msg => appendMessageToUI(msg, String(msg.sender_id) === String(currentUserId)));
            }
        }
    } catch (error) { console.error('Lỗi tải tin nhắn:', error); }
};

// --- BẮT ĐẦU CHAT NHÓM ---
window.startGroupChat = async (groupId, groupName, groupAvatar) => {
    const welcomeScreen  = document.getElementById('welcome-screen');
    const chatMainArea   = document.getElementById('chat-main-area');
    const chatContainer  = document.getElementById('chat-messages-container');
    const receiverInput  = document.getElementById('current-chat-user-id');
    const groupInput     = document.getElementById('current-chat-group-id');
    const chatTypeInput  = document.getElementById('current-chat-type');
    const btnViewMembers = document.getElementById('btn-view-members');
    const memberCount    = document.getElementById('group-member-count');
    const currentUserId  = document.querySelector('meta[name="user-id"]')?.content;

    if (!chatContainer) return;

    if (welcomeScreen) welcomeScreen.classList.add('hidden');
    if (chatMainArea)  chatMainArea.classList.remove('hidden');

    chatTypeInput.value = 'group';
    groupInput.value    = groupId;
    receiverInput.value = '';

    // Cập nhật header
    document.getElementById('chat-header-name').innerText = groupName;
    const avatarEl = document.getElementById('chat-header-avatar');
    avatarEl.src = groupAvatar || `https://ui-avatars.com/api/?name=${encodeURIComponent(groupName)}&background=4F8EF7&color=fff`;

    const statusText = document.getElementById('chat-header-status');
    const statusDot  = document.getElementById('chat-header-status-dot');
    statusText.innerText = 'Nhóm';
    statusText.className = 'text-[11px] text-blue-500 font-medium';
    statusDot.className  = 'w-2 h-2 rounded-full bg-blue-400';

    // Hiện nút xem thành viên
    if (btnViewMembers) {
        btnViewMembers.classList.remove('hidden');
        btnViewMembers.classList.add('flex');
        btnViewMembers.setAttribute('data-group-id', groupId);
    }

    chatContainer.innerHTML = '<div class="flex items-center justify-center h-full text-gray-400 italic text-sm">Đang tải tin nhắn...</div>';

    try {
        const res    = await fetch(`/groups/${groupId}/messages`);
        const result = await res.json();
        if (result.status === 'success') {
            chatContainer.innerHTML = '';
            if (result.data.length === 0) {
                chatContainer.innerHTML = '<div id="empty-chat-state" class="text-center mt-10 text-gray-400">Chưa có tin nhắn nào.</div>';
            } else {
                result.data.forEach(msg => appendMessageToUI(msg, String(msg.sender_id) === String(currentUserId), true));
            }
        }
    } catch (e) { console.error('Lỗi tải tin nhắn nhóm:', e); }
};

// === INIT CHÍNH ===
export const initChatSender = () => {
    const messageInput  = document.getElementById('message-input');
    const btnSend       = document.getElementById('btn-send-message');
    const receiverInput = document.getElementById('current-chat-user-id');
    const groupInput    = document.getElementById('current-chat-group-id');
    const chatTypeInput = document.getElementById('current-chat-type');
    const currentUserId = document.querySelector('meta[name="user-id"]')?.content;

    if (!messageInput || !btnSend) return;

    // ===== REAL-TIME =====
    if (window.Echo) {
        // Presence: online status
        window.Echo.join('online')
            .here((users) => users.forEach(u => updateStatusUI(u.id, true)))
            .joining((u) => updateStatusUI(u.id, true))
            .leaving((u) => updateStatusUI(u.id, false));

        // Private: tin nhắn 1-1
        window.Echo.private(`chat.${currentUserId}`)
            .listen('.MessageSent', (e) => {
                const msg = e.message;
                updateSidebarLatestMessage(msg);

                const activeId = document.getElementById('current-chat-user-id')?.value;
                if (String(msg.sender_id) === String(activeId)) {
                    appendMessageToUI(msg, false, false);
                    markAsRead(msg.sender_id);
                } else {
                    playNotificationSound();
                }
            });
    }

    // Lắng nghe realtime nhóm
    window._groupEchoChannels = window._groupEchoChannels || {};

    window.subscribeGroupChannel = (groupId) => {
        if (window._groupEchoChannels[groupId] || !window.Echo) return;
        window._groupEchoChannels[groupId] = window.Echo.private(`group.${groupId}`)
            .listen('.GroupMessageSent', (e) => {
                const msg = e.message;

                // Luôn cập nhật sidebar
                updateGroupSidebarLatestMessage(msg);

                // Bỏ qua render nếu là tin của chính mình
                // (handleSend đã append rồi, không cần append lại từ Pusher)
                if (String(msg.sender_id) === String(currentUserId)) return;

                const activeGroupId  = document.getElementById('current-chat-group-id')?.value;
                const activeChatType = document.getElementById('current-chat-type')?.value;

                if (activeChatType === 'group' && String(activeGroupId) === String(msg.group_id)) {
                    appendMessageToUI(msg, false, true);
                } else {
                    playNotificationSound();
                }
            });
    };

    // ===== ONLINE STATUS =====
    function updateStatusUI(userId, isOnline) {
        const friendItem = document.querySelector(`.friend-item[data-id="${userId}"]`);
        if (!friendItem) return;
        friendItem.setAttribute('data-online', isOnline ? 'true' : 'false');
        if (!isOnline) friendItem.setAttribute('data-last-seen', 'Vừa mới truy cập');
        const dot = friendItem.querySelector('.online-dot');
        if (dot) isOnline ? dot.classList.remove('hidden') : dot.classList.add('hidden');

        const activeChatId = document.getElementById('current-chat-user-id')?.value;
        if (String(activeChatId) === String(userId)) {
            const statusText = document.getElementById('chat-header-status');
            const statusDot  = document.getElementById('chat-header-status-dot');
            if (isOnline) {
                statusText.innerText = 'Đang hoạt động';
                statusText.className = 'text-[11px] text-green-500 font-medium';
                statusDot.className  = 'w-2 h-2 rounded-full bg-green-500';
            } else {
                statusText.innerText = 'Vừa mới truy cập';
                statusText.className = 'text-[11px] text-gray-500 font-medium';
                statusDot.className  = 'w-2 h-2 rounded-full bg-gray-400';
            }
        }
    }

    // ===== GỬI TIN NHẮN TEXT =====
    const handleSend = async () => {
        const content = messageInput.value.trim();

        // Luôn đọc trực tiếp từ DOM để tránh lỗi closure/null
        const chatType   = document.getElementById('current-chat-type')?.value || 'direct';
        const receiverId = document.getElementById('current-chat-user-id')?.value || '';
        const groupId    = document.getElementById('current-chat-group-id')?.value || '';

        if (!content) return;
        if (chatType === 'direct' && !receiverId) return;
        if (chatType === 'group'  && !groupId)    return;

        messageInput.disabled = true;
        try {
            let url, body;
            if (chatType === 'group') {
                url  = `/groups/${groupId}/messages/send`;
                body = JSON.stringify({ content });
            } else {
                url  = '/messages/send';
                body = JSON.stringify({ receiver_id: receiverId, content });
            }

            const response = await fetch(url, {
                method : 'POST',
                headers: {
                    'Content-Type' : 'application/json',
                    'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').content,
                    'Accept'       : 'application/json',
                },
                body,
            });

            if (!response.ok) {
                const errText = await response.text();
                console.error(`[Send] HTTP ${response.status}:`, errText);
                return;
            }

            const result = await response.json();
            if (result.status === 'success') {
                messageInput.value = '';
                appendMessageToUI(result.data, true, chatType === 'group');
                if (chatType === 'direct') updateSidebarLatestMessage(result.data);
                else updateGroupSidebarLatestMessage(result.data);
            } else {
                console.error('[Send] Server error:', result);
            }
        } catch (error) {
            console.error('[Send] Fetch error:', error);
        } finally {
            messageInput.disabled = false;
            messageInput.focus();
        }
    };

    btnSend.onclick = handleSend;
    messageInput.onkeydown = (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            handleSend();
        }
    };

    // ===== UPLOAD FILE =====
    const setupFileUpload = (inputEl, acceptAll = false) => {
        if (!inputEl) return;
        inputEl.addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            // Đọc trực tiếp từ DOM
            const chatType   = document.getElementById('current-chat-type')?.value || 'direct';
            const receiverId = document.getElementById('current-chat-user-id')?.value || '';
            const groupId    = document.getElementById('current-chat-group-id')?.value || '';

            if (chatType === 'direct' && !receiverId) {
                alert('Vui lòng chọn người nhận trước!'); return;
            }
            if (chatType === 'group' && !groupId) {
                alert('Vui lòng chọn nhóm trước!'); return;
            }

            showFilePreview(file);
            await uploadAndSend(file, chatType, receiverId, groupId);
            clearFilePreview();
            inputEl.value = '';
        });
    };

    setupFileUpload(document.getElementById('file-upload-input'));
    setupFileUpload(document.getElementById('file-any-input'), true);

    // Nút hủy file preview
    document.getElementById('btn-cancel-file')?.addEventListener('click', () => {
        clearFilePreview();
        document.getElementById('file-upload-input').value = '';
        document.getElementById('file-any-input').value    = '';
    });

    async function uploadAndSend(file, chatType, receiverId, groupId) {
        const formData = new FormData();
        formData.append('file', file);

        let url;
        if (chatType === 'group') {
            url = `/groups/${groupId}/messages/send-file`;
        } else {
            formData.append('receiver_id', receiverId);
            url = '/messages/send-file';
        }

        try {
            const response = await fetch(url, {
                method : 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body   : formData,
            });
            const result = await response.json();
            if (result.status === 'success') {
                appendMessageToUI(result.data, true, chatType === 'group');
                if (chatType === 'direct') updateSidebarLatestMessage(result.data);
                else updateGroupSidebarLatestMessage(result.data);
            }
        } catch (err) { console.error('Lỗi upload file:', err); }
    }

    function showFilePreview(file) {
        const bar      = document.getElementById('file-preview-bar');
        const thumb    = document.getElementById('file-preview-thumb');
        const nameEl   = document.getElementById('file-preview-name');
        const sizeEl   = document.getElementById('file-preview-size');
        if (!bar) return;

        nameEl.textContent = file.name;
        sizeEl.textContent = formatFileSize(file.size);

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                thumb.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
            };
            reader.readAsDataURL(file);
        } else if (file.type.startsWith('video/')) {
            thumb.innerHTML = '<i class="fa-solid fa-video text-gray-400 text-xl"></i>';
        } else {
            thumb.innerHTML = '<i class="fa-solid fa-file text-gray-400 text-xl"></i>';
        }

        bar.classList.remove('hidden');
    }

    function clearFilePreview() {
        const bar = document.getElementById('file-preview-bar');
        if (bar) bar.classList.add('hidden');
    }

    // ===== EMOJI PICKER =====
    import('emoji-picker-element').then(() => {
        const toggleBtn    = document.getElementById('btn-emoji-toggle');
        const pickerContainer = document.getElementById('emoji-picker-container');
        const pickerEl     = document.getElementById('emoji-picker-element');

        if (!toggleBtn || !pickerContainer || !pickerEl) return;

        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            pickerContainer.classList.toggle('hidden');
        });

        pickerEl.addEventListener('emoji-click', (event) => {
            const emoji = event.detail.unicode;
            const input = document.getElementById('message-input');
            if (!input) return;

            const start = input.selectionStart;
            const end   = input.selectionEnd;
            const val   = input.value;
            input.value = val.slice(0, start) + emoji + val.slice(end);
            input.selectionStart = input.selectionEnd = start + emoji.length;
            input.focus();
            pickerContainer.classList.add('hidden');
        });

        // Đóng khi click ra ngoài
        document.addEventListener('click', (e) => {
            if (!pickerContainer.contains(e.target) && e.target !== toggleBtn) {
                pickerContainer.classList.add('hidden');
            }
        });
    });
};