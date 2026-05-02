/**
 * group-chat.js
 * Xử lý UI tạo nhóm, load danh sách nhóm, hiển thị thành viên
 */

const CSRF = () => document.querySelector('meta[name="csrf-token"]').content;

// ===== LOAD DANH SÁCH NHÓM =====
export const loadGroups = async () => {
    const container = document.getElementById('groups-list-container');
    if (!container) return;

    try {
        const res    = await fetch('/groups');
        const result = await res.json();

        if (result.status !== 'success' || result.data.length === 0) {
            container.innerHTML = `
                <div class="flex flex-col items-center justify-center h-40 opacity-60 text-center px-6">
                    <i class="fa-solid fa-users text-gray-300 text-3xl mb-2"></i>
                    <p class="text-sm text-gray-400">Chưa có nhóm nào.<br>Hãy tạo nhóm để bắt đầu!</p>
                </div>`;
            return;
        }

        container.innerHTML = result.data.map(group => renderGroupItem(group)).join('');

        // Subscribe real-time channel cho mỗi nhóm
        result.data.forEach(group => {
            if (window.subscribeGroupChannel) {
                window.subscribeGroupChannel(group.id);
            }
        });

    } catch (e) {
        console.error('Lỗi load nhóm:', e);
        container.innerHTML = '<div class="text-center text-red-400 text-sm p-4">Lỗi tải danh sách nhóm.</div>';
    }
};

function renderGroupItem(group) {
    const avatar = group.avatar
        ? `<img src="${group.avatar}" class="w-12 h-12 rounded-full object-cover border border-gray-100">`
        : `<div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center flex-shrink-0">
               <i class="fa-solid fa-users text-white text-sm"></i>
           </div>`;

    let lastMsgHtml = '<span class="italic text-gray-400 text-[11px]">Chưa có tin nhắn...</span>';
    if (group.latest_message) {
        const lm = group.latest_message;
        let preview = lm.content || '';
        if (lm.type === 'image') preview = '📷 Hình ảnh';
        if (lm.type === 'video') preview = '🎥 Video';
        lastMsgHtml = `<span class="text-gray-400">${escapeHtml(lm.sender_name || '')}: </span>${escapeHtml(preview)}`;
    }

    const groupNameEscaped   = escapeHtml(group.name);
    const avatarSrc = group.avatar || '';

    return `
        <div class="group-item flex items-center px-4 py-3 hover:bg-gray-100 cursor-pointer transition-colors group"
             data-id="${group.id}"
             onclick="startGroupChat(${group.id}, '${groupNameEscaped.replace(/'/g, "\\'")}', '${avatarSrc}')">
            <div class="relative flex-shrink-0">
                ${avatar}
            </div>
            <div class="ml-3 flex-1 overflow-hidden">
                <div class="flex justify-between items-baseline">
                    <h4 class="font-semibold text-sm truncate">${groupNameEscaped}</h4>
                    <span class="text-[10px] text-gray-400 sidebar-time">${group.latest_message ? 'Vừa xong' : ''}</span>
                </div>
                <p class="text-xs text-gray-500 truncate group-hover:text-gray-700 sidebar-last-msg">
                    ${lastMsgHtml}
                </p>
            </div>
            <span class="text-[10px] text-gray-400 ml-2">${group.member_count} TV</span>
        </div>`;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(String(text)));
    return div.innerHTML;
}

// ===== TẠO NHÓM =====
export const initGroupCreate = () => {
    const btnOpen    = document.getElementById('btn-open-create-group');
    const btnBottom  = document.getElementById('btn-create-group-bottom');
    const modal      = document.getElementById('create-group-modal');
    const btnClose   = document.getElementById('close-create-group-modal');
    const btnCancel  = document.getElementById('cancel-create-group');
    const btnConfirm = document.getElementById('confirm-create-group');
    const nameInput  = document.getElementById('group-name-input');
    const searchInput = document.getElementById('group-member-search');

    if (!modal) return;

    const openModal = () => modal.classList.remove('hidden');
    const closeModal = () => {
        modal.classList.add('hidden');
        nameInput.value = '';
        // Uncheck tất cả
        document.querySelectorAll('.group-member-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('selected-members-tags').innerHTML = '';
    };

    btnOpen?.addEventListener('click', openModal);
    btnBottom?.addEventListener('click', openModal);
    btnClose?.addEventListener('click', closeModal);
    btnCancel?.addEventListener('click', closeModal);

    // Checkbox thành viên → hiển thị tags
    document.getElementById('group-friend-list')?.addEventListener('change', (e) => {
        if (!e.target.classList.contains('group-member-checkbox')) return;
        renderSelectedTags();
    });

    // Tìm kiếm bạn trong modal
    searchInput?.addEventListener('input', () => {
        const keyword = searchInput.value.toLowerCase();
        document.querySelectorAll('#group-friend-list label').forEach(label => {
            const name = label.getAttribute('data-name') ||
                         label.querySelector('span')?.textContent.toLowerCase() || '';
            label.classList.toggle('hidden', !name.toLowerCase().includes(keyword));
        });
    });

    // Confirm tạo nhóm
    btnConfirm?.addEventListener('click', async () => {
        const name = nameInput.value.trim();
        if (!name) {
            nameInput.focus();
            nameInput.classList.add('border-red-400');
            return;
        }
        nameInput.classList.remove('border-red-400');

        const memberIds = Array.from(document.querySelectorAll('.group-member-checkbox:checked'))
                               .map(cb => parseInt(cb.value));

        btnConfirm.disabled = true;
        btnConfirm.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Đang tạo...';

        try {
            const res = await fetch('/groups', {
                method : 'POST',
                headers: {
                    'Content-Type' : 'application/json',
                    'X-CSRF-TOKEN' : CSRF(),
                    'Accept'       : 'application/json',
                },
                body: JSON.stringify({ name, member_ids: memberIds }),
            });
            const result = await res.json();

            if (result.status === 'success') {
                closeModal();

                // Thêm vào danh sách nhóm ở sidebar
                const container = document.getElementById('groups-list-container');
                if (container) {
                    const emptyEl = container.querySelector('.flex.flex-col');
                    if (emptyEl) emptyEl.remove();
                    container.insertAdjacentHTML('afterbegin', renderGroupItem(result.data));
                }

                // Subscribe real-time channel mới
                if (window.subscribeGroupChannel) {
                    window.subscribeGroupChannel(result.data.id);
                }

                // Tự động mở cuộc chat nhóm vừa tạo
                startGroupChat(result.data.id, result.data.name, result.data.avatar);

                // Chuyển sang tab nhóm
                document.getElementById('tab-btn-groups')?.click();
            } else {
                alert('Lỗi tạo nhóm. Vui lòng thử lại!');
            }
        } catch (err) {
            console.error('Lỗi tạo nhóm:', err);
            alert('Có lỗi xảy ra!');
        } finally {
            btnConfirm.disabled = false;
            btnConfirm.innerHTML = '<i class="fa-solid fa-users mr-1.5"></i> Tạo nhóm';
        }
    });
};

function renderSelectedTags() {
    const tagsContainer = document.getElementById('selected-members-tags');
    if (!tagsContainer) return;
    const checked = document.querySelectorAll('.group-member-checkbox:checked');
    tagsContainer.innerHTML = Array.from(checked).map(cb => `
        <span class="flex items-center space-x-1 bg-blue-100 text-blue-700 text-xs font-medium px-2 py-1 rounded-full">
            <span>${escapeHtml(cb.getAttribute('data-name') || cb.value)}</span>
            <button type="button" onclick="this.closest('span').remove(); document.querySelector('.group-member-checkbox[value=\\'${cb.value}\\']').checked = false;"
                    class="text-blue-400 hover:text-blue-600 ml-0.5">✕</button>
        </span>
    `).join('');
}

// ===== XEM THÀNH VIÊN NHÓM =====
export const initGroupMembersView = () => {
    const btnView = document.getElementById('btn-view-members');
    const modal   = document.getElementById('group-members-modal');
    const list    = document.getElementById('group-members-list');

    btnView?.addEventListener('click', async () => {
        const groupId = btnView.getAttribute('data-group-id');
        if (!groupId || !modal || !list) return;

        modal.classList.remove('hidden');
        list.innerHTML = '<div class="text-center py-4"><i class="fa-solid fa-spinner fa-spin text-gray-400 text-xl"></i></div>';

        try {
            const res    = await fetch(`/groups/${groupId}/members`);
            const result = await res.json();

            if (result.status === 'success') {
                list.innerHTML = result.data.map(member => `
                    <div class="flex items-center space-x-3 px-2 py-2 rounded-lg hover:bg-gray-50">
                        <img src="${member.avatar ? `/storage/${member.avatar}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(member.name)}`}"
                             class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                        <div>
                            <p class="text-sm font-semibold text-gray-700">${escapeHtml(member.name)}</p>
                            <p class="text-xs text-gray-400">${member.pivot?.role === 'admin' ? '👑 Quản trị viên' : 'Thành viên'}</p>
                        </div>
                    </div>
                `).join('');
            }
        } catch (e) {
            list.innerHTML = '<p class="text-center text-red-400 text-sm">Lỗi tải thành viên.</p>';
        }
    });
};

// ===== TABS BẠN BÈ / NHÓM =====
export const initContactTabs = () => {
    const tabFriends     = document.getElementById('tab-btn-friends');
    const tabGroups      = document.getElementById('tab-btn-groups');
    const friendsPanel   = document.getElementById('friends-list-panel');
    const groupsPanel    = document.getElementById('groups-list-panel');

    if (!tabFriends || !tabGroups) return;

    const setActive = (activeBtn, inactiveBtn, showEl, hideEl) => {
        activeBtn.classList.add('text-blue-600', 'border-blue-600');
        activeBtn.classList.remove('text-gray-500', 'border-transparent');
        inactiveBtn.classList.add('text-gray-500', 'border-transparent');
        inactiveBtn.classList.remove('text-blue-600', 'border-blue-600');
        showEl?.classList.remove('hidden');
        hideEl?.classList.add('hidden');
    };

    tabFriends.addEventListener('click', () => {
        setActive(tabFriends, tabGroups, friendsPanel, groupsPanel);
    });

    tabGroups.addEventListener('click', () => {
        setActive(tabGroups, tabFriends, groupsPanel, friendsPanel);
        loadGroups();
    });
};
