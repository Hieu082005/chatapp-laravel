// resources/js/chat/sidebar.js

export const initSidebar = () => {
    const sidebarIcons = document.querySelectorAll('.sidebar-icon');
    const tabChat = document.getElementById('tab-chat');
    const tabAddressBook = document.getElementById('tab-address-book');
    
    // Element cho menu Cài đặt
    const settingsIcon = document.getElementById('settings-icon');
    const settingsDropdown = document.getElementById('settings-dropdown');

    // 1. XỬ LÝ CHUYỂN TAB (Code cũ của ông)
    sidebarIcons.forEach(icon => {
        icon.addEventListener('click', function() {
            const target = this.getAttribute('data-target');
            
            sidebarIcons.forEach(i => i.classList.remove('bg-black/10', 'border-l-4', 'border-white', 'text-white'));
            this.classList.add('bg-black/10', 'border-l-4', 'border-white', 'text-white');

            if (target === 'messages') {
                tabChat?.classList.remove('hidden');
                tabAddressBook?.classList.add('hidden');
            } else if (target === 'contacts') {
                tabChat?.classList.add('hidden');
                tabAddressBook?.classList.remove('hidden');
            }
            
            // Khi chuyển tab thì nên đóng luôn menu cài đặt nếu đang mở
            settingsDropdown?.classList.add('hidden');
        });
    });

    // 2. XỬ LÝ RIÊNG CHO MENU CÀI ĐẶT
    if (settingsIcon && settingsDropdown) {
        settingsIcon.addEventListener('click', (e) => {
            // Ngăn sự kiện click lan ra document làm đóng menu ngay lập tức
            e.stopPropagation();
            settingsDropdown.classList.toggle('hidden');
        });

        // Click bất kỳ đâu ngoài menu để đóng
        document.addEventListener('click', (e) => {
            if (!settingsDropdown.contains(e.target) && e.target !== settingsIcon) {
                settingsDropdown.classList.add('hidden');
            }
        });
    }
};