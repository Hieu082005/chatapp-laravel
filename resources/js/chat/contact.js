export const initContactLogic = () => {
    const contactItems = document.querySelectorAll('.contact-item');
    const welcomeScreen = document.getElementById('welcome-screen');
    const chatScreen = document.getElementById('chat-main-content');

    contactItems.forEach(item => {
        item.addEventListener('click', function() {
            welcomeScreen?.classList.add('hidden');
            chatScreen?.classList.remove('hidden');

            const name = this.querySelector('h4')?.innerText;
            const avatar = this.querySelector('img')?.src;
            
            if (document.getElementById('chat-header-name')) 
                document.getElementById('chat-header-name').innerText = name;
            if (document.getElementById('chat-header-avatar')) 
                document.getElementById('chat-header-avatar').src = avatar;

            contactItems.forEach(i => i.classList.remove('bg-blue-50'));
            this.classList.add('bg-blue-50');
        });
    });
};