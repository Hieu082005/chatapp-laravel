import axios from 'axios';
window.axios = axios;
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.Pusher = Pusher;

// Cấu hình Echo khớp với Backend
// resources/js/bootstrap.js
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: false,
    disableStats: true,
    enabledTransports: ['ws', 'wss'],
    // BẮT BUỘC THÊM ĐOẠN NÀY ĐỂ HIỆN REQUEST AUTH
    authEndpoint: '/broadcasting/auth', 
    auth: {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
        }
    }
});

import './echo';
