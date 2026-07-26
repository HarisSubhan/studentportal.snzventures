@extends('portal::layouts.app')
@section('title','Documents')
@section('content')
@foreach([
  ['Admission Documents (SnZ Form §11)', $admissionDocs, 'admission'],
  ['Visa Documents Checklist', $visaDocs, 'visa'],
] as $group)
  @php [$title, $items, $cat] = $group; $done = collect($items)->filter(fn($l,$slug)=>isset($uploaded[$slug]))->count(); $total=count($items); @endphp
  <div class="card mb-5">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h3 class="font-bold text-navy-800">{{ $title }}</h3>
        <p class="text-xs text-slate-500 mt-0.5">PDF / JPG / PNG · max 8MB</p>
      </div>
      <span class="badge {{ $done===$total?'bg-brand-green/10 text-brand-greenDark':'bg-navy-50 text-navy-700' }}">{{ $done }}/{{ $total }} uploaded</span>
    </div>
    <ul class="divide-y divide-slate-100">
      @foreach($items as $slug => $label)
        @php $doc = $uploaded[$slug] ?? null; @endphp
        <li class="px-5 py-3 flex flex-col sm:flex-row sm:items-center gap-3">
          <div class="flex items-start gap-3 flex-1 min-w-0">
            <span class="mt-0.5 inline-flex items-center justify-center w-6 h-6 rounded-full {{ $doc?'bg-brand-green text-white':'bg-slate-100 text-slate-400' }} text-xs">{{ $doc ? '✓' : '○' }}</span>
            <div class="min-w-0">
              <div class="text-sm font-medium text-navy-800">{{ $label }}</div>
              @if($doc)<div class="text-xs text-slate-500 truncate">📄 {{ $doc->original_name }} · {{ $doc->created_at->diffForHumans() }}</div>@endif
            </div>
          </div>
          <div class="flex items-center gap-2">
            @if($doc)
              <a href="{{ asset('storage/'.$doc->path) }}" target="_blank" class="btn btn-ghost text-xs">View</a>
              <form method="POST" action="{{ route('student.documents.destroy', $doc) }}" onsubmit="return confirm('Remove this document?')">
                @csrf @method('DELETE')
                <button class="text-xs text-red-600 hover:underline">Remove</button>
              </form>
            @endif
            <form method="POST" action="{{ route('student.documents.upload') }}" enctype="multipart/form-data" class="flex items-center gap-2">
              @csrf
              <input type="hidden" name="slug" value="{{ $slug }}">
              <input type="file" name="file" required class="text-xs" onchange="this.form.submit()">
            </form>
          </div>
        </li>
      @endforeach
    </ul>
  </div>
@endforeach
@endsection
