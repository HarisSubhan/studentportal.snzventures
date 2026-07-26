@extends('portal::layouts.app')
@section('title','Notifications')
@section('content')
<div class="card divide-y divide-slate-100">
  @forelse($items as $n)
    <div class="p-4">
      <div class="font-semibold text-navy-800">{{ $n->title }}</div>
      <div class="text-sm text-slate-600">{{ $n->body }}</div>
      <div class="text-xs text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</div>
    </div>
  @empty
    <div class="p-6 text-sm text-slate-500">No notifications.</div>
  @endforelse
</div>
@endsection
