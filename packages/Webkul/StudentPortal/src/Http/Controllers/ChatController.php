<?php

namespace Webkul\StudentPortal\Http\Controllers;

use Webkul\StudentPortal\Models\Message;
use Webkul\StudentPortal\Models\PortalUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $r)
    {
        $student = Auth::guard('portal')->user();
        $counselor = $student->counselor;
        $messages = $counselor
            ? Message::where(function ($q) use ($student, $counselor) {
                $q->where('from_id', $student->id)->where('to_id', $counselor->id);
            })->orWhere(function ($q) use ($student, $counselor) {
                $q->where('from_id', $counselor->id)->where('to_id', $student->id);
            })->orderBy('id')->get()
            : collect();
        return view('portal::student.chat', compact('counselor', 'messages'));
    }

    public function send(Request $r)
    {
        $r->validate(['body' => 'required|string|max:2000']);
        $student = Auth::guard('portal')->user();
        abort_unless($student->counselor_id, 400, 'No counselor assigned yet.');
        Message::create([
            'from_id' => $student->id,
            'to_id'   => $student->counselor_id,
            'body'    => $r->input('body'),
        ]);
        return back();
    }

    public function thread(Request $r, PortalUser $user)
    {
        $me = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $me->id, 403);
        $messages = Message::where(function ($q) use ($me, $user) {
            $q->where('from_id', $me->id)->where('to_id', $user->id);
        })->orWhere(function ($q) use ($me, $user) {
            $q->where('from_id', $user->id)->where('to_id', $me->id);
        })->orderBy('id')->get();
        return view('portal::counselor.chat', ['student' => $user, 'messages' => $messages]);
    }

    public function sendToStudent(Request $r, PortalUser $user)
    {
        $me = Auth::guard('portal')->user();
        abort_unless($user->counselor_id === $me->id, 403);
        $r->validate(['body' => 'required|string|max:2000']);
        Message::create([
            'from_id' => $me->id,
            'to_id'   => $user->id,
            'body'    => $r->input('body'),
        ]);
        return back();
    }
}
