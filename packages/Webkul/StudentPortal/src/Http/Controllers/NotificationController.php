<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $r)
    {
        $user = Auth::guard('portal')->user();
        $items = $user->notifications2()->latest()->get();

        return view('portal::student.notifications', compact('items'));
    }
}
