@extends('portal::layouts.app')
@section('title','Admission Form · Stage 2')
@section('content')
<x-stages :n="$n" :stages="$stages"/>
<form method="POST" action="{{ url('/student/admission/stage/2') }}" class="card p-6 space-y-6">@csrf
  <section>
    <h3 class="font-bold text-navy-800 mb-3">3 · Education Background</h3>
    <div class="grid sm:grid-cols-2 gap-4">
      <div><label class="fld">Highest Level of Education *</label><input name="edu_level" required value="{{ $data['edu_level']??'' }}" class="input"></div>
      <div><label class="fld">Institution Name *</label><input name="institution" required value="{{ $data['institution']??'' }}" class="input"></div>
      <div><label class="fld">Program Name</label><input name="program" value="{{ $data['program']??'' }}" class="input"></div>
      <div><label class="fld">Awarded Qualification / Degree</label><input name="degree" value="{{ $data['degree']??'' }}" class="input"></div>
      <div><label class="fld">Diploma Title</label><input name="diploma_title" value="{{ $data['diploma_title']??'' }}" class="input"></div>
      <div><label class="fld">CGPA / GPA</label><input name="cgpa" value="{{ $data['cgpa']??'' }}" class="input"></div>
      <div><label class="fld">Start Date</label><input type="date" name="edu_start" value="{{ $data['edu_start']??'' }}" class="input"></div>
      <div><label class="fld">Expected Graduation</label><input type="date" name="edu_end" value="{{ $data['edu_end']??'' }}" class="input"></div>
      <div><label class="fld">Honors / Distinctions</label><input name="honors" value="{{ $data['honors']??'' }}" class="input"></div>
      <div><label class="fld">Country of Institution</label><input name="edu_country" value="{{ $data['edu_country']??'' }}" class="input"></div>
      <div class="sm:col-span-2"><label class="fld">Language of Instruction</label><input name="edu_language" value="{{ $data['edu_language']??'' }}" class="input"></div>
    </div>
  </section>

  <section>
    <h3 class="font-bold text-navy-800 mb-3">4 · Language Proficiency</h3>
    <div class="grid sm:grid-cols-3 gap-4">
      <div><label class="fld">Native Language</label><input name="native_lang" value="{{ $data['native_lang']??'' }}" class="input"></div>
    </div>
    <div class="grid sm:grid-cols-3 gap-4 mt-3">
      <div><label class="fld">Foreign Language 1</label><input name="lang1" value="{{ $data['lang1']??'' }}" class="input"></div>
      <div><label class="fld">Proficiency</label><input name="lang1_level" value="{{ $data['lang1_level']??'' }}" class="input" placeholder="A1/B2/C1…"></div>
      <div><label class="fld">Years</label><input name="lang1_years" value="{{ $data['lang1_years']??'' }}" class="input"></div>
    </div>
    <div class="grid sm:grid-cols-3 gap-4 mt-3">
      <div><label class="fld">Foreign Language 2</label><input name="lang2" value="{{ $data['lang2']??'' }}" class="input"></div>
      <div><label class="fld">Proficiency</label><input name="lang2_level" value="{{ $data['lang2_level']??'' }}" class="input"></div>
      <div><label class="fld">Years</label><input name="lang2_years" value="{{ $data['lang2_years']??'' }}" class="input"></div>
    </div>
  </section>

  <section>
    <h3 class="font-bold text-navy-800 mb-3">Study Preferences</h3>
    <div class="grid sm:grid-cols-2 gap-4">
      <div><label class="fld">Preferred Country *</label><input name="preferred_country" required value="{{ $data['preferred_country']??'' }}" class="input"></div>
      <div><label class="fld">Preferred Universities</label><input name="preferred_universities" value="{{ $data['preferred_universities']??'' }}" class="input" placeholder="comma separated"></div>
    </div>
  </section>

  <div class="flex justify-between pt-2 border-t border-slate-100">
    <a href="{{ route('student.admission.stage',['n'=>1]) }}" class="btn btn-ghost">← Back</a>
    <button class="btn btn-green">Save & Continue →</button>
  </div>
</form>
@endsection
