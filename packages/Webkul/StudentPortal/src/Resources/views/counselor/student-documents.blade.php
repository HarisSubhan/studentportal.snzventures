@extends('portal::layouts.app')
@section('title','Documents · '.$s->name)
@section('content')

@php
  $totalDocs = count($admissionDocs) + count($visaDocs);
  $uploadedCount = $uploaded->count();
  $uploadPct = $totalDocs ? round($uploadedCount * 100 / $totalDocs) : 0;
@endphp

{{-- Header --}}
<div class="card overflow-hidden mb-6">
  <div class="px-6 py-5 bg-navy-800 text-white flex flex-wrap items-center gap-4">
    <div class="w-14 h-14 rounded-full bg-brand-green flex items-center justify-center font-bold text-2xl shrink-0">{{ substr($s->name,0,1) }}</div>
    <div class="min-w-0">
      <div class="font-bold text-xl leading-tight truncate">📎 Documents</div>
      <div class="text-sm text-navy-100/70 truncate">{{ $s->name }} · {{ $s->email }}</div>
      <div class="text-xs text-navy-100/50 mt-1">Student ID: #{{ $s->id }}</div>
    </div>
    <div class="ml-auto flex items-center gap-2 flex-wrap">
      <a href="{{ route('counselor.student.show',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">← Back to Detail</a>
      <a href="{{ route('counselor.student.admission',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">📝 Admission Form</a>
    </div>
  </div>

  {{-- Overall Progress Bar --}}
  <div class="px-6 py-4 bg-navy-50 border-t border-navy-100">
    <div class="flex items-center justify-between text-sm mb-1">
      <span class="text-slate-600 font-medium">Overall Document Progress</span>
      <span class="font-bold text-navy-800">{{ $uploadedCount }}/{{ $totalDocs }} ({{ $uploadPct }}%)</span>
    </div>
    <div class="h-2 bg-slate-200 rounded overflow-hidden">
      <div class="h-2 bg-brand-green rounded transition-all" style="width: {{ $uploadPct }}%"></div>
    </div>
  </div>
</div>

@foreach([
  ['Admission Documents (SnZ Form §11)', $admissionDocs, 'admission'],
  ['Visa Documents Checklist', $visaDocs, 'visa'],
] as $group)
  @php [$title, $items, $cat] = $group; $done = collect($items)->filter(fn($l,$slug)=>isset($uploaded[$slug]))->count(); $total=count($items); $pct = $total ? round($done*100/$total) : 0; @endphp
  <div class="card mb-6 overflow-hidden">
    {{-- Section Header --}}
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
      <div>
        <h3 class="font-bold text-navy-800">{{ $title }}</h3>
        <p class="text-xs text-slate-500 mt-0.5">PDF / JPG / PNG · max 8MB</p>
      </div>
      <div class="flex items-center gap-3">
        <div class="text-right">
          <div class="text-xs text-slate-500">Progress</div>
          <div class="font-bold text-navy-800 text-sm">{{ $done }}/{{ $total }}</div>
        </div>
        <div class="w-24 h-2 bg-slate-200 rounded overflow-hidden">
          <div class="h-2 bg-brand-green rounded" style="width: {{ $pct }}%"></div>
        </div>
        <span class="badge {{ $done===$total?'bg-brand-green/10 text-brand-greenDark':'bg-navy-50 text-navy-700' }}">{{ $done===$total ? 'Complete' : 'Incomplete' }}</span>
      </div>
    </div>

    {{-- Document List --}}
    <ul class="divide-y divide-slate-100">
      @foreach($items as $slug => $label)
        @php $doc = $uploaded[$slug] ?? null; @endphp
        <li class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-3">
          <div class="flex items-start gap-3 flex-1 min-w-0">
            <span class="mt-0.5 inline-flex items-center justify-center w-7 h-7 rounded-full {{ $doc?'bg-brand-green text-white':'bg-slate-100 text-slate-400' }} text-xs shrink-0">{{ $doc ? '✓' : '○' }}</span>
            <div class="min-w-0">
              <div class="text-sm font-medium text-navy-800">{{ $label }}</div>
              @if($doc)
                <div class="text-xs text-slate-500 truncate mt-0.5">📄 {{ $doc->original_name }} · Uploaded {{ $doc->created_at->diffForHumans() }}</div>
              @else
                <div class="text-xs text-slate-400 mt-0.5">Not uploaded yet</div>
              @endif
            </div>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            @if($doc)
              <a href="{{ asset('storage/'.$doc->path) }}" target="_blank" class="btn btn-ghost text-xs">👁️ View</a>
              <form method="POST" action="{{ route('counselor.student.documents.destroy',[$s,$doc]) }}" onsubmit="return confirm('Remove this document?')" class="inline">
                @csrf @method('DELETE')
                <button class="btn text-xs bg-red-600 text-white hover:bg-red-700">🗑️ Delete</button>
              </form>
            @endif
            <form method="POST" action="{{ route('counselor.student.documents.upload',$s) }}" enctype="multipart/form-data" class="inline-flex items-center gap-2">
              @csrf
              <input type="hidden" name="slug" value="{{ $slug }}">
              <label class="btn {{ $doc ? 'btn-ghost' : 'btn-green' }} text-xs cursor-pointer">
                {{ $doc ? '🔄 Replace' : '⬆️ Upload' }}
                <input type="file" name="file" required class="hidden" onchange="this.form.submit()" accept=".pdf,.jpg,.jpeg,.png">
              </label>
            </form>
          </div>
        </li>
      @endforeach
    </ul>
  </div>
@endforeach

{{-- Footer Actions --}}
<div class="flex justify-between gap-2">
  <a href="{{ route('counselor.student.show',$s) }}" class="btn btn-ghost">← Back to Student Detail</a>
  <a href="{{ route('counselor.chat.thread',$s) }}" class="btn btn-green">💬 Chat with Student</a>
</div>
@endsection