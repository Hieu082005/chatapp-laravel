<?php

use App\Providers\AppServiceProvider;
use App\Providers\BroadcastServiceProvider; // Thêm dòng này

return [
    AppServiceProvider::class,
    BroadcastServiceProvider::class, // Đăng ký trạm phát sóng tại đây
];