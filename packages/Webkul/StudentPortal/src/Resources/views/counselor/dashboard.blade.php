@extends('portal::layouts.app')
@section('title','Dashboard')
@section('content')
@php
  $followUpStatus = array_search('follow-up', array_keys($statusLabels)) !== false ? 'follow_up' : null;
  $prospectStatus = array_search('prospect', array_keys($statusLabels)) !== false ? 'prospect' : null;
@endphp
<div class="grid sm:grid-cols-3 gap-4 mb-5">
  <div class="card p-5"><div class="text-xs text-slate-500 uppercase font-semibold">My Students</div><div class="text-2xl font-bold text-navy-800 mt-1">{{ $students->count() }}</div></div>
  @if($followUpStatus)
  <div class="card p-5"><div class="text-xs text-slate-500 uppercase font-semibold">{{ $statusLabels[$followUpStatus] ?? 'Follow Up' }}</div><div class="text-2xl font-bold text-navy-800 mt-1">{{ $students->where('status',$followUpStatus)->count() }}</div></div>
  @endif
  @if($prospectStatus)
  <div class="card p-5"><div class="text-xs text-slate-500 uppercase font-semibold">{{ $statusLabels[$prospectStatus] ?? 'Prospect' }}</div><div class="text-2xl font-bold text-navy-800 mt-1">{{ $students->where('status',$prospectStatus)->count() }}</div></div>
  @endif
</div>
<div class="card p-5"><h3 class="font-bold text-navy-800 mb-3">Recent Students</h3>
  <ul class="divide-y divide-slate-100">
    @foreach($students as $s)
      <li class="py-3 flex items-center justify-between">
        <div><div class="font-semibold">{{ $s->name }}</div><div class="text-xs text-slate-500">{{ $s->email }}</div></div>
        <div class="flex items-center gap-2">
          <span class="badge {{ $statusColors[$s->status] ?? 'bg-slate-100 text-slate-700' }} capitalize">{{ $statusLabels[$s->status] ?? str_replace('_',' ',$s->status) }}</span>
          <a href="{{ route('counselor.student.show',$s) }}" class="btn btn-ghost text-xs">Open</a>
        </div>
      </li>
    @endforeach
  </ul>
</div>
@endsection
