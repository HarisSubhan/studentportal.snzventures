@extends('portal::layouts.app')
@section('title','Admission Form · '.$s->name)
@section('content')

@php
  $stages = [
    1 => 'Personal & Contact Information',
    2 => 'Education & Language Background',
    3 => 'Employment, Motivation & Documents',
  ];
  $appStage = $app->current_stage ?? 0;
  $appCompleted = $app->completed ?? false;
@endphp

{{-- Header --}}
<div class="card overflow-hidden mb-6">
  <div class="px-6 py-5 bg-navy-800 text-white flex flex-wrap items-center gap-4">
    <div class="w-14 h-14 rounded-full bg-brand-green flex items-center justify-center font-bold text-2xl shrink-0">{{ substr($s->name,0,1) }}</div>
    <div class="min-w-0">
      <div class="font-bold text-xl leading-tight truncate">📝 Admission Form</div>
      <div class="text-sm text-navy-100/70 truncate">{{ $s->name }} · {{ $s->email }}</div>
      <div class="text-xs text-navy-100/50 mt-1">Student ID: #{{ $s->id }}</div>
    </div>
    <div class="ml-auto flex items-center gap-2 flex-wrap">
      <a href="{{ route('counselor.student.show',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">← Back to Detail</a>
      <a href="{{ route('counselor.student.edit',$s) }}" class="btn btn-ghost text-xs text-dark border border-white/20">✏️ Edit Student</a>
    </div>
  </div>
</div>

{{-- Stage Progress --}}
<div class="card p-2 mb-6">
  <ol class="grid grid-cols-3 gap-1">
    @foreach($stages as $i => $label)
      <li class="px-3 py-2 rounded-md text-center text-xs sm:text-sm font-semibold {{ $i<=$appStage ? 'bg-brand-green/10 text-brand-greenDark' : 'bg-slate-50 text-slate-500' }}">
        Stage {{ $i }} — {{ $label }}
      </li>
    @endforeach
  </ol>
  <div class="mt-3 px-3 flex items-center justify-between text-sm">
    <span class="text-slate-500 font-medium">Overall Progress</span>
    <span class="font-bold text-navy-800">{{ $appCompleted ? 'Completed' : ($appStage ? 'Stage '.$appStage.'/3' : 'Not Started') }}</span>
  </div>
  <div class="mx-3 mt-1 h-1.5 bg-slate-100 rounded overflow-hidden">
    <div class="h-1.5 bg-brand-green rounded" style="width: {{ $appCompleted ? 100 : ($appStage/3)*100 }}%"></div>
  </div>
</div>

@if(empty($data) && !$appCompleted)
  <div class="card p-10 text-center">
    <div class="text-4xl mb-3">📋</div>
    <h3 class="font-bold text-navy-800 text-lg mb-1">Admission form not started</h3>
    <p class="text-sm text-slate-500 mb-4">The student hasn't filled out any admission form data yet.</p>
    <a href="{{ route('counselor.student.show',$s) }}" class="btn btn-ghost">← Back to Student Detail</a>
  </div>
@else

{{-- Stage 1: Personal & Contact Information --}}
<div class="card overflow-hidden mb-6">
  <div class="px-5 py-3 bg-navy-50 border-b border-navy-100">
    <h3 class="font-bold text-navy-800 flex items-center gap-2">👤 Stage 1 · Personal & Contact Information</h3>
  </div>
  <div class="p-5 grid lg:grid-cols-2 gap-5">
    {{-- Personal Information --}}
    <div>
      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Personal Information</h4>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Given Name</dt><dd class="font-medium text-right">{{ $data['given_name'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Family Name</dt><dd class="font-medium text-right">{{ $data['family_name'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Gender</dt><dd class="font-medium text-right">{{ $data['gender'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Citizenship</dt><dd class="font-medium text-right">{{ $data['citizenship'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Passport Number</dt><dd class="font-medium text-right">{{ $data['passport_no'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Passport Issue Date</dt><dd class="font-medium text-right">{{ isset($data['passport_issue']) ? \Carbon\Carbon::parse($data['passport_issue'])->format('d M Y') : '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Passport Expiry Date</dt><dd class="font-medium text-right">{{ isset($data['passport_expiry']) ? \Carbon\Carbon::parse($data['passport_expiry'])->format('d M Y') : '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Date of Birth</dt><dd class="font-medium text-right">{{ isset($data['dob']) ? \Carbon\Carbon::parse($data['dob'])->format('d M Y') : '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Country of Birth</dt><dd class="font-medium text-right">{{ $data['country_birth'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Place of Birth</dt><dd class="font-medium text-right">{{ $data['place_birth'] ?? '—' }}</dd></div>
      </dl>
    </div>

    {{-- Contact Information --}}
    <div>
      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Contact Information</h4>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Email</dt><dd class="font-medium text-right">{{ $data['email'] ?? $s->email }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Mobile Number</dt><dd class="font-medium text-right">{{ $data['mobile'] ?? $s->phone ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Skype ID</dt><dd class="font-medium text-right">{{ $data['skype'] ?? '—' }}</dd></div>
      </dl>

      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 mt-4">Permanent Address</h4>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Street Address</dt><dd class="font-medium text-right">{{ $data['street'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">City / Region</dt><dd class="font-medium text-right">{{ $data['city'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Postal Code</dt><dd class="font-medium text-right">{{ $data['postal'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Country</dt><dd class="font-medium text-right">{{ $data['country'] ?? '—' }}</dd></div>
      </dl>

      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 mt-4">Emergency Contact</h4>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Full Name</dt><dd class="font-medium text-right">{{ $data['emerg_name'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Phone</dt><dd class="font-medium text-right">{{ $data['emerg_phone'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Relation</dt><dd class="font-medium text-right">{{ $data['emerg_rel'] ?? '—' }}</dd></div>
      </dl>
    </div>
  </div>
</div>

{{-- Stage 2: Education & Language Background --}}
<div class="card overflow-hidden mb-6">
  <div class="px-5 py-3 bg-navy-50 border-b border-navy-100">
    <h3 class="font-bold text-navy-800 flex items-center gap-2">🎓 Stage 2 · Education & Language Background</h3>
  </div>
  <div class="p-5 grid lg:grid-cols-2 gap-5">
    {{-- Education Background --}}
    <div>
      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Education Background</h4>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Highest Education Level</dt><dd class="font-medium text-right">{{ $data['edu_level'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Institution Name</dt><dd class="font-medium text-right">{{ $data['institution'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Program Name</dt><dd class="font-medium text-right">{{ $data['program'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Awarded Qualification / Degree</dt><dd class="font-medium text-right">{{ $data['degree'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Diploma Title</dt><dd class="font-medium text-right">{{ $data['diploma_title'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">CGPA / GPA</dt><dd class="font-medium text-right">{{ $data['cgpa'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Start Date</dt><dd class="font-medium text-right">{{ isset($data['edu_start']) ? \Carbon\Carbon::parse($data['edu_start'])->format('d M Y') : '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Expected Graduation</dt><dd class="font-medium text-right">{{ isset($data['edu_end']) ? \Carbon\Carbon::parse($data['edu_end'])->format('d M Y') : '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Honors / Distinctions</dt><dd class="font-medium text-right">{{ $data['honors'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Country of Institution</dt><dd class="font-medium text-right">{{ $data['edu_country'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Language of Instruction</dt><dd class="font-medium text-right">{{ $data['edu_language'] ?? '—' }}</dd></div>
      </dl>
    </div>

    {{-- Language Proficiency & Study Preferences --}}
    <div>
      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Language Proficiency</h4>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Native Language</dt><dd class="font-medium text-right">{{ $data['native_lang'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Foreign Language 1</dt><dd class="font-medium text-right">{{ $data['lang1'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Proficiency 1</dt><dd class="font-medium text-right">{{ $data['lang1_level'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Years 1</dt><dd class="font-medium text-right">{{ $data['lang1_years'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Foreign Language 2</dt><dd class="font-medium text-right">{{ $data['lang2'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Proficiency 2</dt><dd class="font-medium text-right">{{ $data['lang2_level'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Years 2</dt><dd class="font-medium text-right">{{ $data['lang2_years'] ?? '—' }}</dd></div>
      </dl>

      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 mt-4">Study Preferences</h4>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Preferred Country</dt><dd class="font-medium text-right">{{ $data['preferred_country'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Preferred Universities</dt><dd class="font-medium text-right">{{ $data['preferred_universities'] ?? '—' }}</dd></div>
      </dl>
    </div>
  </div>
</div>

{{-- Stage 3: Employment, Motivation & Other --}}
<div class="card overflow-hidden mb-6">
  <div class="px-5 py-3 bg-navy-50 border-b border-navy-100">
    <h3 class="font-bold text-navy-800 flex items-center gap-2">💼 Stage 3 · Employment, Motivation & Other</h3>
  </div>
  <div class="p-5 grid lg:grid-cols-2 gap-5">
    {{-- Employment History --}}
    <div>
      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Employment History</h4>
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Company Name</dt><dd class="font-medium text-right">{{ $data['company'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Business Sector</dt><dd class="font-medium text-right">{{ $data['sector'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Position Held</dt><dd class="font-medium text-right">{{ $data['position'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Start Date</dt><dd class="font-medium text-right">{{ isset($data['emp_start']) ? \Carbon\Carbon::parse($data['emp_start'])->format('d M Y') : '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">End Date</dt><dd class="font-medium text-right">{{ isset($data['emp_end']) ? \Carbon\Carbon::parse($data['emp_end'])->format('d M Y') : '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Currently Employed</dt><dd class="font-medium text-right">{{ isset($data['currently_employed']) ? ($data['currently_employed'] ? 'Yes' : 'No') : '—' }}</dd></div>
      </dl>

      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 mt-4">Activities & Residence History</h4>
      <dl class="space-y-2 text-sm">
        <div><dt class="text-slate-500 mb-1">Key Activities</dt><dd class="font-medium whitespace-pre-wrap">{{ $data['activities'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Stayed Abroad</dt><dd class="font-medium text-right">{{ isset($data['stayed_abroad']) ? ($data['stayed_abroad'] ? 'Yes' : 'No') : '—' }}</dd></div>
        <div><dt class="text-slate-500 mb-1">Abroad Details</dt><dd class="font-medium whitespace-pre-wrap">{{ $data['abroad_details'] ?? '—' }}</dd></div>
      </dl>
    </div>

    {{-- Motivation Letter & Other --}}
    <div>
      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Motivation Letter</h4>
      <dl class="space-y-3 text-sm">
        <div><dt class="text-slate-500 mb-1">Why this program?</dt><dd class="font-medium whitespace-pre-wrap">{{ $data['mot_why_program'] ?? '—' }}</dd></div>
        <div><dt class="text-slate-500 mb-1">What do you expect to gain?</dt><dd class="font-medium whitespace-pre-wrap">{{ $data['mot_expect'] ?? '—' }}</dd></div>
        <div><dt class="text-slate-500 mb-1">Why are you a suitable candidate?</dt><dd class="font-medium whitespace-pre-wrap">{{ $data['mot_suitable'] ?? '—' }}</dd></div>
        <div><dt class="text-slate-500 mb-1">How will this help your goals?</dt><dd class="font-medium whitespace-pre-wrap">{{ $data['mot_goals'] ?? '—' }}</dd></div>
      </dl>

      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 mt-4">Other Information</h4>
      <dl class="space-y-2 text-sm">
        <div><dt class="text-slate-500 mb-1">Medical Information</dt><dd class="font-medium whitespace-pre-wrap">{{ $data['medical'] ?? '—' }}</dd></div>
        <div><dt class="text-slate-500 mb-1">Additional Requests</dt><dd class="font-medium whitespace-pre-wrap">{{ $data['additional'] ?? '—' }}</dd></div>
        <div class="flex justify-between gap-2"><dt class="text-slate-500">Source</dt><dd class="font-medium text-right">{{ $data['source'] ?? '—' }}</dd></div>
      </dl>
    </div>
  </div>
</div>

{{-- Footer Actions --}}
<div class="flex justify-between gap-2">
  <a href="{{ route('counselor.student.show',$s) }}" class="btn btn-ghost">← Back to Student Detail</a>
  <a href="{{ route('counselor.chat.thread',$s) }}" class="btn btn-green">💬 Chat with Student</a>
</div>

@endif
@endsection