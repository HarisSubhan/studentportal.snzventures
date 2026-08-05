@extends('portal::layouts.app')
@section('title','Student · '.$s->name)
@section('content')

@php
  $appData = $s->application?->data ?? [];
  $docs = $s->documents;
  $docCount = $docs->count();
  $totalDocs = count(\Webkul\StudentPortal\Http\Controllers\DocumentController::ADMISSION_DOCS) + count(\Webkul\StudentPortal\Http\Controllers\DocumentController::VISA_DOCS);
  $docPct = $totalDocs ? round($docCount * 100 / $totalDocs) : 0;
  $appStage = $s->application?->current_stage ?? 0;
  $appCompleted = $s->application?->completed ?? false;
@endphp

{{-- Header --}}
<div class="card overflow-hidden mb-6">
  <div class="px-6 py-5 bg-navy-800 text-white flex flex-wrap items-center gap-4">
    <div class="w-14 h-14 rounded-full bg-brand-green flex items-center justify-center font-bold text-2xl shrink-0">{{ substr($s->name,0,1) }}</div>
    <div class="min-w-0">
      <div class="font-bold text-xl leading-tight truncate">{{ $s->name }}</div>
      <div class="text-sm text-navy-100/70 truncate">{{ $s->email }}</div>
      <div class="text-xs text-navy-100/50 mt-1">Student ID: #{{ $s->id }} · Registered {{ $s->created_at?->format('d M Y') }}</div>
    </div>
    <div class="ml-auto flex items-center gap-2 flex-wrap">
      <span class="badge {{ $statusColors[$s->status] ?? 'bg-slate-100 text-slate-700' }} capitalize text-sm px-3 py-1">{{ $statusLabels[$s->status] ?? str_replace('_',' ',$s->status) }}</span>
      <a href="{{ route('counselor.student.edit',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">✏️ Edit</a>
      <a href="{{ route('counselor.student.admission',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">📝 Admission Form</a>
      <a href="{{ route('counselor.student.documents',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">📎 Documents</a>
      <a href="{{ route('counselor.chat.thread',$s) }}" class="btn btn-green text-xs">💬 Chat</a>
      <form method="POST" action="{{ route('counselor.student.destroy',$s) }}" class="inline" onsubmit="return confirm('Delete this student and all their data? This cannot be undone.')">
        @csrf @method('DELETE')
        <button class="btn text-xs bg-red-600 text-white hover:bg-red-700">🗑️ Delete</button>
      </form>
    </div>
  </div>
</div>

<div class="grid lg:grid-cols-3 gap-5">
  {{-- Personal & Contact --}}
  <div class="card p-5">
    <h3 class="font-bold text-navy-800 mb-3 flex items-center gap-2">👤 Personal & Contact</h3>
    <dl class="space-y-2 text-sm">
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Phone</dt><dd class="font-medium text-right">{{ $s->phone ?: '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Given Name</dt><dd class="font-medium text-right">{{ $appData['given_name'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Family Name</dt><dd class="font-medium text-right">{{ $appData['family_name'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Gender</dt><dd class="font-medium text-right">{{ $appData['gender'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Date of Birth</dt><dd class="font-medium text-right">{{ isset($appData['dob']) ? \Carbon\Carbon::parse($appData['dob'])->format('d M Y') : '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Citizenship</dt><dd class="font-medium text-right">{{ $appData['citizenship'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Passport No</dt><dd class="font-medium text-right">{{ $appData['passport_no'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Passport Expiry</dt><dd class="font-medium text-right">{{ isset($appData['passport_expiry']) ? \Carbon\Carbon::parse($appData['passport_expiry'])->format('d M Y') : '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Country of Birth</dt><dd class="font-medium text-right">{{ $appData['country_birth'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Place of Birth</dt><dd class="font-medium text-right">{{ $appData['place_birth'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Address</dt><dd class="font-medium text-right">{{ trim(($appData['street'] ?? '').', '.($appData['city'] ?? '').', '.($appData['country'] ?? ''), ', ') ?: '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Skype</dt><dd class="font-medium text-right">{{ $appData['skype'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Emergency Contact</dt><dd class="font-medium text-right">{{ $appData['emerg_name'] ?? '—' }} {{ !empty($appData['emerg_phone']) ? '· '.$appData['emerg_phone'] : '' }}</dd></div>
    </dl>
  </div>

  {{-- Education & Preferences --}}
  <div class="card p-5">
    <h3 class="font-bold text-navy-800 mb-3 flex items-center gap-2">🎓 Education & Preferences</h3>
    <dl class="space-y-2 text-sm">
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Education Level</dt><dd class="font-medium text-right">{{ $appData['edu_level'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Institution</dt><dd class="font-medium text-right">{{ $appData['institution'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Program</dt><dd class="font-medium text-right">{{ $appData['program'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Degree</dt><dd class="font-medium text-right">{{ $appData['degree'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">CGPA</dt><dd class="font-medium text-right">{{ $appData['cgpa'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Education Country</dt><dd class="font-medium text-right">{{ $appData['edu_country'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Native Language</dt><dd class="font-medium text-right">{{ $appData['native_lang'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Language 1</dt><dd class="font-medium text-right">{{ $appData['lang1'] ?? '—' }} {{ !empty($appData['lang1_level']) ? '· '.$appData['lang1_level'] : '' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Language 2</dt><dd class="font-medium text-right">{{ $appData['lang2'] ?? '—' }} {{ !empty($appData['lang2_level']) ? '· '.$appData['lang2_level'] : '' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Preferred Country</dt><dd class="font-medium text-right">{{ $appData['preferred_country'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Preferred Universities</dt><dd class="font-medium text-right">{{ $appData['preferred_universities'] ?? '—' }}</dd></div>
    </dl>
  </div>

  {{-- Employment, Progress & Tags --}}
  <div class="card p-5">
    <h3 class="font-bold text-navy-800 mb-3 flex items-center gap-2">💼 Employment & Progress</h3>
    <dl class="space-y-2 text-sm">
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Company</dt><dd class="font-medium text-right">{{ $appData['company'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Position</dt><dd class="font-medium text-right">{{ $appData['position'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Sector</dt><dd class="font-medium text-right">{{ $appData['sector'] ?? '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Currently Employed</dt><dd class="font-medium text-right">{{ isset($appData['currently_employed']) ? ($appData['currently_employed'] ? 'Yes' : 'No') : '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Stayed Abroad</dt><dd class="font-medium text-right">{{ isset($appData['stayed_abroad']) ? ($appData['stayed_abroad'] ? 'Yes' : 'No') : '—' }}</dd></div>
      <div class="flex justify-between gap-2"><dt class="text-slate-500">Source</dt><dd class="font-medium text-right">{{ $appData['source'] ?? '—' }}</dd></div>
    </dl>

    <div class="mt-4 pt-4 border-t border-slate-100">
      <div class="flex items-center justify-between text-sm mb-1">
        <span class="text-slate-500 font-medium">Admission Form</span>
        <span class="font-bold text-navy-800">{{ $appCompleted ? 'Completed' : ($appStage ? 'Stage '.$appStage.'/3' : 'Not Started') }}</span>
      </div>
      <div class="h-1.5 bg-slate-100 rounded overflow-hidden">
        <div class="h-1.5 bg-brand-green rounded" style="width: {{ $appCompleted ? 100 : ($appStage/3)*100 }}%"></div>
      </div>
      <a href="{{ route('counselor.student.admission',$s) }}" class="text-brand-green text-sm font-semibold mt-2 inline-block">View Admission Form →</a>
    </div>

    <div class="mt-4 pt-4 border-t border-slate-100">
      <div class="flex items-center justify-between text-sm mb-1">
        <span class="text-slate-500 font-medium">Documents</span>
        <span class="font-bold text-navy-800">{{ $docCount }}/{{ $totalDocs }}</span>
      </div>
      <div class="h-1.5 bg-slate-100 rounded overflow-hidden">
        <div class="h-1.5 bg-navy-800 rounded" style="width: {{ $docPct }}%"></div>
      </div>
      @if($docCount > 0)
        <div class="mt-2 flex flex-wrap gap-1">
          @foreach($docs->take(8) as $doc)
            <span class="badge bg-brand-green/10 text-brand-greenDark text-[10px]">{{ $doc->label }}</span>
          @endforeach
          @if($docCount > 8)<span class="badge bg-slate-100 text-slate-600 text-[10px]">+{{ $docCount - 8 }} more</span>@endif
        </div>
      @endif
      <a href="{{ route('counselor.student.documents',$s) }}" class="text-brand-green text-sm font-semibold mt-2 inline-block">View Documents →</a>
    </div>
  </div>
</div>

{{-- Status Update & Tags --}}
<div class="grid lg:grid-cols-2 gap-5 mt-5">
  <div class="card p-5">
    <h3 class="font-bold text-navy-800 mb-3">📊 Update Status</h3>
    <form method="POST" action="{{ route('counselor.student.status',$s) }}" class="flex items-end gap-2">@csrf
      <div class="flex-1">
        <label class="fld">Status</label>
        <select name="status" class="input">
          @foreach($statusLabels as $val => $label)
            <option value="{{ $val }}" @selected($s->status===$val)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>

  <div class="card p-5">
    <h3 class="font-bold text-navy-800 mb-3">🏷️ Tags</h3>
    <div class="flex flex-wrap gap-1 mb-3">
      @forelse($tags as $tag)
        <span class="badge bg-navy-50 text-navy-700 inline-flex items-center gap-1">
          {{ $tag->label }}
          <form method="POST" action="{{ route('counselor.student.tag.delete',[$s,$tag]) }}" class="inline" onsubmit="return confirm('Remove this tag?')">
            @csrf @method('DELETE')
            <button class="text-red-500 hover:text-red-700 text-xs font-bold">×</button>
          </form>
        </span>
      @empty
        <span class="text-sm text-slate-500">No tags yet.</span>
      @endforelse
    </div>
    <form method="POST" action="{{ route('counselor.student.tag',$s) }}" class="flex gap-2">@csrf
      <input name="label" required class="input" placeholder="Add tag…">
      <button class="btn btn-primary">Add</button>
    </form>
  </div>
</div>
@endsection