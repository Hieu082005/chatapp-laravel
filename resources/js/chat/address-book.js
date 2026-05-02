export const initAddressBook = () => {
    const contactTypeItems = document.querySelectorAll('.contact-type-item');

    contactTypeItems.forEach(item => {
        item.addEventListener('click', function() {
            contactTypeItems.forEach(i => {
                i.classList.remove('bg-blue-50', 'text-blue-600', 'font-medium');
                i.classList.add('text-gray-700');
            });
            this.classList.add('bg-blue-50', 'text-blue-600', 'font-medium');
        });
    });
};