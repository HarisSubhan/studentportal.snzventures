@extends('portal::layouts.app')
@section('title','My Students')
@section('content')

@php
  $totalDocs = count(\Webkul\StudentPortal\Http\Controllers\DocumentController::ADMISSION_DOCS) + count(\Webkul\StudentPortal\Http\Controllers\DocumentController::VISA_DOCS);
@endphp

<div class="flex justify-end mb-5">
  <a href="{{ route('counselor.student.create') }}" class="btn btn-green">➕ Add New Student</a>
</div>

<div class="space-y-6">
  @forelse($students as $s)
    @php
      $appData = $s->application?->data ?? [];
      $docs = $s->documents;
      $docCount = $docs->count();
      $docPct = $totalDocs ? round($docCount * 100 / $totalDocs) : 0;
      $appStage = $s->application?->current_stage ?? 0;
      $appCompleted = $s->application?->completed ?? false;
    @endphp

    <div class="card overflow-hidden">
      {{-- Header --}}
      <div class="px-5 py-4 bg-navy-800 text-white flex flex-wrap items-center gap-3">
        <div class="w-11 h-11 rounded-full bg-brand-green flex items-center justify-center font-bold text-lg shrink-0">{{ substr($s->name,0,1) }}</div>
        <a href="{{ route('counselor.student.show',$s) }}" class="min-w-0 group">
          <div class="font-bold text-lg leading-tight truncate group-hover:text-brand-green transition-colors">{{ $s->name }}</div>
          <div class="text-xs text-navy-100/70 truncate">#{{ $s->id }} · {{ $s->email }}</div>
        </a>
        <div class="ml-auto flex items-center gap-2 flex-wrap">
          <span class="badge {{ $statusColors[$s->status] ?? 'bg-slate-100 text-slate-700' }} capitalize">{{ $statusLabels[$s->status] ?? str_replace('_',' ',$s->status) }}</span>
          <a href="{{ route('counselor.student.show',$s) }}" class="btn btn-green text-xs">Open Detail →</a>
          <a href="{{ route('counselor.student.edit',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">✏️ Edit</a>
          <a href="{{ route('counselor.student.admission',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">📝 Admission</a>
          <a href="{{ route('counselor.student.documents',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">📎 Documents</a>
          <a href="{{ route('counselor.chat.thread',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">💬 Chat</a>
          <form method="POST" action="{{ route('counselor.student.destroy',$s) }}" class="inline" onsubmit="return confirm('Delete this student and all their data? This cannot be undone.')">
            @csrf @method('DELETE')
            <button class="btn text-xs bg-red-600 text-white hover:bg-red-700">🗑️ Delete</button>
          </form>
        </div>
      </div>

      <div class="p-5 grid lg:grid-cols-3 gap-5">
        {{-- Personal & Contact --}}
        <div>
          <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Personal & Contact</h4>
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
        <div>
          <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Education & Preferences</h4>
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
        <div>
          <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Employment & Progress</h4>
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
                @foreach($docs->take(6) as $doc)
                  <span class="badge bg-brand-green/10 text-brand-greenDark text-[10px]">{{ $doc->label }}</span>
                @endforeach
                @if($docCount > 6)<span class="badge bg-slate-100 text-slate-600 text-[10px]">+{{ $docCount - 6 }} more</span>@endif
              </div>
            @endif
          </div>

          <div class="mt-4 pt-4 border-t border-slate-100">
            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tags</h4>
            <div class="flex flex-wrap gap-1">
              @forelse($s->tags as $tag)
                <span class="badge bg-navy-50 text-navy-700">{{ $tag->label }}</span>
              @empty
                <span class="text-sm text-slate-400">No tags</span>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="card p-10 text-center">
      <div class="text-4xl mb-3">🎓</div>
      <h3 class="font-bold text-navy-800 text-lg mb-1">No students assigned yet</h3>
      <p class="text-sm text-slate-500">Students will appear here once an admin assigns them to you.</p>
    </div>
  @endforelse
</div>
@endsection