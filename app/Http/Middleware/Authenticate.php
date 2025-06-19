<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{



protected function redirectTo(Request $request): ?string
{
    if (!$request->expectsJson()) {
        if ($request->is('admin/*')) {
            return route('admin.login'); // Redirect to login page if not authenticated
        }
        if ($request->is('intern/*')) {
            return route('intern.login.view'); // หรือชื่อ route ที่คุณตั้งไว้
        }

        if ($request->is('hr/*')) {
            return route('hr.login.view');
        }
    }
    return null;
}


}
