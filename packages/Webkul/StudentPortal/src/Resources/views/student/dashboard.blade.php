@extends('portal::layouts.app')
@section('title','Dashboard')
@section('content')
@php
  $statusLabels = \Webkul\StudentPortal\Helpers\PipelineHelper::getStageLabels();
  $totalDocs = count(\Webkul\StudentPortal\Http\Controllers\DocumentController::ADMISSION_DOCS) + count(\Webkul\StudentPortal\Http\Controllers\DocumentController::VISA_DOCS);
  $uploadedCount = $docs->count();
  $pct = $totalDocs ? round($uploadedCount * 100 / $totalDocs) : 0;
@endphp

<div class="grid md:grid-cols-3 gap-4 mb-6">
  <div class="card p-5">
    <div class="text-xs text-slate-500 uppercase font-semibold">Admission Stage</div>
    <div class="mt-2 text-2xl font-bold text-navy-800">{{ $app->current_stage }}/3</div>
    <div class="mt-3 h-1.5 bg-slate-100 rounded"><div class="h-1.5 bg-brand-green rounded" style="width: {{ ($app->current_stage/3)*100 }}%"></div></div>
    <a href="{{ route('student.admission') }}" class="text-brand-green text-sm font-semibold mt-3 inline-block">Continue →</a>
  </div>
  <div class="card p-5">
    <div class="text-xs text-slate-500 uppercase font-semibold">Documents Uploaded</div>
    <div class="mt-2 text-2xl font-bold text-navy-800">{{ $uploadedCount }}/{{ $totalDocs }}</div>
    <div class="mt-3 h-1.5 bg-slate-100 rounded"><div class="h-1.5 bg-navy-800 rounded" style="width: {{ $pct }}%"></div></div>
    <a href="{{ route('student.documents') }}" class="text-brand-green text-sm font-semibold mt-3 inline-block">Upload →</a>
  </div>
  <div class="card p-5">
    <div class="text-xs text-slate-500 uppercase font-semibold">Current Status</div>
    <div class="mt-2 text-2xl font-bold text-navy-800 capitalize">{{ $statusLabels[$u->status] ?? str_replace('_',' ',$u->status) }}</div>
    <a href="{{ route('student.lead-status') }}" class="text-brand-green text-sm font-semibold mt-3 inline-block">View pipeline →</a>
  </div>
</div>

<div class="grid md:grid-cols-2 gap-4">
  <div class="card p-5">
    <h3 class="font-bold text-navy-800 mb-3">Your Counselor</h3>
    @if($u->counselor)
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-brand-green/15 text-brand-green flex items-center justify-center font-bold">{{ substr($u->counselor->name,0,1) }}</div>
        <div><div class="font-semibold">{{ $u->counselor->name }}</div><div class="text-xs text-slate-500">{{ $u->counselor->email }}</div></div>
      </div>
      <a href="{{ route('student.chat') }}" class="btn btn-primary mt-4">💬 Open chat</a>
    @else
      <p class="text-sm text-slate-500">A counselor will be assigned by admin shortly.</p>
    @endif
  </div>
  <div class="card p-5">
    <h3 class="font-bold text-navy-800 mb-3">Tags from Counselor</h3>
    @forelse($u->tags as $tag)
      <span class="badge bg-navy-50 text-navy-700 mr-1 mb-1">{{ $tag->label }}</span>
    @empty
      <p class="text-sm text-slate-500">No tags yet.</p>
    @endforelse
  </div>
</div>
@endsection
