document.addEventListener('DOMContentLoaded', () => {
    const toggleButtons = document.querySelectorAll('.toggle-password');

    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const svg = this.querySelector('svg');

            if (input) {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                
                // Toggle màu sắc icon để báo hiệu đang hiển thị
                svg.classList.toggle('text-green-500');
                
                // Focus lại để người dùng tiếp tục nhập
                input.focus();
            }
        });
    });
});