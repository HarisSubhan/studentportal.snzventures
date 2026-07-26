@extends('portal::layouts.app')
@section('title','Lead Status')
@section('content')
<div class="card p-6">
  <h3 class="font-bold text-navy-800 mb-1">Application Pipeline</h3>
  <p class="text-sm text-slate-500 mb-6">Track your journey from registration to enrollment.</p>
  @php $keys = array_keys($stages); $idx = array_search($u->status, $keys); $idx = $idx === false ? 0 : $idx; @endphp
  <ol class="relative border-l-2 border-slate-200 ml-3 space-y-6">
    @foreach($stages as $key => $label)
      @php $done = $loop->index <= $idx; @endphp
      <li class="ml-6">
        <span class="absolute -left-3 flex items-center justify-center w-6 h-6 rounded-full {{ $done ? 'bg-brand-green text-white':'bg-slate-200 text-slate-500' }} text-xs font-bold">{{ $loop->iteration }}</span>
        <div class="flex items-center gap-2">
          <span class="font-semibold {{ $done?'text-navy-800':'text-slate-500' }}">{{ $label }}</span>
          @if($u->status === $key)<span class="badge bg-brand-green/10 text-brand-greenDark">Current</span>@endif
        </div>
      </li>
    @endforeach
  </ol>
</div>
@endsection
