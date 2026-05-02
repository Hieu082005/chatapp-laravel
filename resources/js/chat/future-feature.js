// resources/js/chat/future-feature.js

export const showFutureMessage = (featureName = 'Tính năng này') => {
    Swal.fire({
        title: 'Đang phát triển!',
        text: `${featureName} sẽ sớm ra mắt trong các phiên bản tiếp theo.`,
        icon: 'info',
        confirmButtonText: 'Đã hiểu',
        confirmButtonColor: '#0068ff', // Màu xanh Zalo
        showClass: {
            popup: 'animate__animated animate__fadeInUp animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutDown animate__faster'
        }
    });
};

export const initFutureFeatures = () => {
    // Tìm tất cả các phần tử có class 'dev-feature'
    const features = document.querySelectorAll('.dev-feature');
    
    features.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const name = this.getAttribute('data-feature-name') || 'Tính năng này';
            showFutureMessage(name);
        });
    });
};