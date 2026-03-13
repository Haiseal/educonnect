<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * Các route được phép bỏ qua CSRF protection.
     * Chỉ thêm route thật sự cần thiết, ví dụ webhook.
     */
    protected $except = [
        // 'stripe/webhook',
    ];
}