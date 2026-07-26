@extends('portal::layouts.app')
@section('title','Counselor Chat')
@section('content')
@if(!$counselor)
  <div class="card p-6 text-sm text-slate-500">No counselor assigned yet. Please wait until admin assigns one.</div>
@else
  <div class="card flex flex-col h-[70vh]">
    <div class="px-5 py-3 border-b border-slate-100 flex items-center gap-3">
      <div class="w-9 h-9 rounded-full bg-brand-green/15 text-brand-green flex items-center justify-center font-bold">{{ substr($counselor->name,0,1) }}</div>
      <div><div class="font-semibold text-navy-800">{{ $counselor->name }}</div><div class="text-xs text-slate-500">Counselor</div></div>
    </div>
    <div class="flex-1 overflow-y-auto p-5 space-y-3 bg-slate-50">
      @forelse($messages as $m)
        @php $me = $m->from_id === auth()->id(); @endphp
        <div class="flex {{ $me?'justify-end':'justify-start' }}">
          <div class="max-w-sm px-3 py-2 rounded-2xl text-sm {{ $me?'bg-navy-800 text-white':'bg-white border border-slate-200 text-slate-800' }}">{{ $m->body }}</div>
        </div>
      @empty
        <p class="text-center text-sm text-slate-400">Say hi to your counselor 👋</p>
      @endforelse
    </div>
    <form method="POST" action="{{ route('student.chat.send') }}" class="p-3 border-t border-slate-100 flex gap-2">@csrf
      <input name="body" required class="input flex-1" placeholder="Type a message…">
      <button class="btn btn-green">Send</button>
    </form>
  </div>
@endif
@endsection
