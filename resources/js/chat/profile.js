/**
 * PROFILE MODULE - ZAPCHAT
 * Quản lý logic Profile: Đã tách biệt tuyệt đối Avatar và Cover.
 */

export const initProfileModal = () => {

    // ==========================================
    // 🧩 1. KHỞI TẠO CÁC PHẦN TỬ CHUNG
    // ==========================================
    const profileModal = document.getElementById('profile-modal');
    const editProfileModal = document.getElementById('edit-profile-modal');
    const cropModal = document.getElementById('crop-modal');
    const imageToCrop = document.getElementById('image-to-crop');
    const btnConfirmCrop = document.getElementById('confirm-crop');
    const updateForm = document.getElementById('update-profile-form');

    let cropper = null;
    let activeTask = ''; // 'avatar' hoặc 'cover'

    const debug = (msg, data = '') => {
        console.log(`%c[PROFILE SYSTEM] ${msg}`, 'color: #3b82f6; font-weight: bold;', data);
    };

    // ==========================================
    // 🎭 2. ĐIỀU KHIỂN MODAL (MỞ/ĐÓNG)
    // ==========================================
    document.getElementById('open-profile-btn')?.addEventListener('click', (e) => {
        e.preventDefault();
        profileModal?.classList.remove('hidden');
    });

    document.getElementById('open-edit-profile')?.addEventListener('click', () => {
        profileModal?.classList.add('hidden');
        editProfileModal?.classList.remove('hidden');
    });

    const closeAll = () => {
        profileModal?.classList.add('hidden');
        editProfileModal?.classList.add('hidden');
        cropModal?.classList.add('hidden');
        if (cropper) { cropper.destroy(); cropper = null; }
    };

    document.querySelectorAll('#close-profile-modal, #close-edit-modal, #cancel-edit, #close-crop-modal, #cancel-crop')
            .forEach(btn => btn.addEventListener('click', closeAll));

    // ==========================================
    // 👤 3. LUỒNG XỬ LÝ RIÊNG: AVATAR
    // ==========================================
    const inputAvatar = document.getElementById('input-avatar');
    const btnChangeAvatar = document.getElementById('btn-change-avatar');

    btnChangeAvatar?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        activeTask = 'avatar'; 
        debug('Kích hoạt chọn AVATAR');
        inputAvatar.value = ""; // Clear để chọn lại ảnh cũ vẫn trigger change
        inputAvatar.click();
    });

    inputAvatar?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file || activeTask !== 'avatar') return; // Chặn chéo luồng

        const reader = new FileReader();
        reader.onload = (event) => {
            imageToCrop.src = event.target.result;
            cropModal?.classList.remove('hidden');
            if (cropper) cropper.destroy();
            
            cropper = new Cropper(imageToCrop, {
                aspectRatio: 1, // Luôn vuông
                viewMode: 1,
                dragMode: 'move'
            });
        };
        reader.readAsDataURL(file);
    });

    // ==========================================
    // 🖼️ 4. LUỒNG XỬ LÝ RIÊNG: COVER (ẢNH BÌA)
    // ==========================================
    const inputCover = document.getElementById('input-cover');
    const btnChangeCover = document.getElementById('btn-change-cover');

    btnChangeCover?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        activeTask = 'cover';
        debug('Kích hoạt chọn COVER');
        inputCover.value = ""; 
        inputCover.click();
    });

    inputCover?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file || activeTask !== 'cover') return; // Chặn chéo luồng

        const reader = new FileReader();
        reader.onload = (event) => {
            imageToCrop.src = event.target.result;
            cropModal?.classList.remove('hidden');
            if (cropper) cropper.destroy();
            
            cropper = new Cropper(imageToCrop, {
                aspectRatio: 16 / 9, // Luôn ngang
                viewMode: 1,
                dragMode: 'move'
            });
        };
        reader.readAsDataURL(file);
    });

    // ==========================================
    // ✂️ 5. XÁC NHẬN CẮT (ÁP DỤNG CHO CẢ 2)
    // ==========================================
    btnConfirmCrop?.addEventListener('click', () => {
        if (!cropper) return;

        // Kích thước xuất ra tùy theo loại
        const outputSize = activeTask === 'avatar' 
            ? { width: 400, height: 400 } 
            : { width: 1200, height: 675 };

        const canvas = cropper.getCroppedCanvas(outputSize);
        const base64 = canvas.toDataURL('image/jpeg', 0.8);

        // Gán chính xác vào khung Preview dựa trên activeTask
        if (activeTask === 'avatar') {
            const preview = document.getElementById('current-avatar');
            if (preview) preview.src = base64;
            debug('Đã gán Base64 vào khung Avatar');
        } else if (activeTask === 'cover') {
            const preview = document.getElementById('current-cover');
            if (preview) preview.src = base64;
            debug('Đã gán Base64 vào khung Cover');
        }

        cropModal.classList.add('hidden');
        cropper.destroy();
        cropper = null;
    });

    // ==========================================
    // 📤 6. GỬI DỮ LIỆU (SUBMIT FORM)
    // ==========================================
    updateForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(updateForm);

        // Lấy chuỗi base64 hiện tại đang hiển thị trên Modal
        const avatarBase64 = document.getElementById('current-avatar')?.src;
        const coverBase64 = document.getElementById('current-cover')?.src;

        if (avatarBase64?.startsWith('data:image')) formData.append('avatar', avatarBase64);
        if (coverBase64?.startsWith('data:image')) formData.append('cover', coverBase64);

        try {
            const response = await fetch(window.profileUpdateUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': window.csrfToken,
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (response.ok && result.status === 'success') {
                
                // 🔥 ĐOẠN QUAN TRỌNG: Cập nhật giao diện không cần F5
                // Nếu có avatar mới, quét tất cả thẻ img có class 'user-avatar-main' để thay src
                if (avatarBase64?.startsWith('data:image')) {
                    document.querySelectorAll('.user-avatar-main').forEach(img => {
                        img.src = avatarBase64;
                    });
                }

                // Tương tự cho ảnh bìa (Cover)
                if (coverBase64?.startsWith('data:image')) {
                    const mainCover = document.getElementById('main-profile-cover');
                    if (mainCover) mainCover.src = coverBase64;
                }

                // Thông báo thành công
                editProfileModal?.classList.add('hidden');
                Swal.fire({
                    title: 'Thành công',
                    text: 'Đã cập nhật thành công trang cá nhân!',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    didOpen: () => { Swal.getContainer().style.zIndex = "99999"; }
                });

            } else {
                throw new Error(result.message);
            }
        } catch (err) {
            Swal.fire('Lỗi', err.message, 'error');
        }
    });
};