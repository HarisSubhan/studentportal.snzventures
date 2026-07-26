@extends('portal::layouts.app')
@section('title','Chat · '.$student->name)
@section('content')
<div class="card flex flex-col h-[70vh]">
  <div class="px-5 py-3 border-b border-slate-100"><div class="font-semibold text-navy-800">{{ $student->name }}</div><div class="text-xs text-slate-500">Student</div></div>
  <div class="flex-1 overflow-y-auto p-5 space-y-3 bg-slate-50">
    @forelse($messages as $m)
      @php $me = $m->from_id === auth()->id(); @endphp
      <div class="flex {{ $me?'justify-end':'justify-start' }}">
        <div class="max-w-sm px-3 py-2 rounded-2xl text-sm {{ $me?'bg-navy-800 text-white':'bg-white border border-slate-200' }}">{{ $m->body }}</div>
      </div>
    @empty
      <p class="text-center text-sm text-slate-400">No messages yet.</p>
    @endforelse
  </div>
  <form method="POST" action="{{ route('counselor.chat.send',$student) }}" class="p-3 border-t border-slate-100 flex gap-2">@csrf
    <input name="body" required class="input flex-1" placeholder="Reply…">
    <button class="btn btn-green">Send</button>
  </form>
</div>
@endsection
