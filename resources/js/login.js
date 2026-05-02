document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eye-icon');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            
            // Thay đổi icon SVG hoặc màu sắc khi toggle
            eyeIcon.classList.toggle('text-blue-500');
            
            // Focus lại vào input sau khi bấm
            passwordInput.focus();
        });
    }
});