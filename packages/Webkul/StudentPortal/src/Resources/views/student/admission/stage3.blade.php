@extends('portal::layouts.app')
@section('title','Admission Form · Stage 3')
@section('content')
<x-stages :n="$n" :stages="$stages"/>
<form method="POST" action="{{ url('/student/admission/stage/3') }}" class="card p-6 space-y-6">@csrf
  <section>
    <h3 class="font-bold text-navy-800 mb-3">5 · Employment History</h3>
    <div class="grid sm:grid-cols-2 gap-4">
      <div><label class="fld">Company Name</label><input name="company" value="{{ $data['company']??'' }}" class="input"></div>
      <div><label class="fld">Business Sector</label><input name="sector" value="{{ $data['sector']??'' }}" class="input"></div>
      <div><label class="fld">Position Held</label><input name="position" value="{{ $data['position']??'' }}" class="input"></div>
      <div class="grid grid-cols-2 gap-3">
        <div><label class="fld">Start</label><input type="date" name="emp_start" value="{{ $data['emp_start']??'' }}" class="input"></div>
        <div><label class="fld">End</label><input type="date" name="emp_end" value="{{ $data['emp_end']??'' }}" class="input"></div>
      </div>
      <label class="flex items-center gap-2 text-sm mt-2"><input type="checkbox" name="currently_employed" value="1" @checked(!empty($data['currently_employed']))> Currently employed</label>
    </div>
  </section>

  <section>
    <h3 class="font-bold text-navy-800 mb-3">6 · Activities & Residence History</h3>
    <label class="fld">Key Activities (sports, hobbies, volunteer, etc.)</label>
    <textarea name="activities" rows="2" class="input">{{ $data['activities']??'' }}</textarea>
    <label class="flex items-center gap-2 text-sm mt-3"><input type="checkbox" name="stayed_abroad" value="1" @checked(!empty($data['stayed_abroad']))> Stayed abroad for extended periods</label>
    <label class="fld mt-3">Details (purpose / country / duration)</label>
    <textarea name="abroad_details" rows="2" class="input">{{ $data['abroad_details']??'' }}</textarea>
  </section>

  <section>
    <h3 class="font-bold text-navy-800 mb-3">7 · Motivation Letter</h3>
    <div class="space-y-3">
      <div><label class="fld">Why have you chosen this program?</label><textarea name="mot_why_program" rows="2" class="input">{{ $data['mot_why_program']??'' }}</textarea></div>
      <div><label class="fld">What do you expect to gain from your studies?</label><textarea name="mot_expect" rows="2" class="input">{{ $data['mot_expect']??'' }}</textarea></div>
      <div><label class="fld">Why does your background make you a suitable candidate?</label><textarea name="mot_suitable" rows="2" class="input">{{ $data['mot_suitable']??'' }}</textarea></div>
      <div><label class="fld">How will this program help you achieve your goals?</label><textarea name="mot_goals" rows="2" class="input">{{ $data['mot_goals']??'' }}</textarea></div>
    </div>
  </section>

  <section>
    <h3 class="font-bold text-navy-800 mb-3">8–10 · Other</h3>
    <div class="grid sm:grid-cols-2 gap-4">
      <div><label class="fld">Medical Information (optional)</label><textarea name="medical" rows="2" class="input">{{ $data['medical']??'' }}</textarea></div>
      <div><label class="fld">Additional Requests</label><textarea name="additional" rows="2" class="input">{{ $data['additional']??'' }}</textarea></div>
      <div class="sm:col-span-2"><label class="fld">How did you learn about this opportunity?</label><input name="source" value="{{ $data['source']??'' }}" class="input"></div>
    </div>
  </section>

  <div class="rounded-lg bg-navy-50 border border-navy-100 p-4 text-sm text-navy-700">
    📎 After saving, you'll be taken to the <b>Documents</b> section to upload the required PDFs (passport, NIC, transcripts, IELTS, etc.) and visa documents.
  </div>

  <div class="flex justify-between pt-2 border-t border-slate-100">
    <a href="{{ route('student.admission.stage',['n'=>2]) }}" class="btn btn-ghost">← Back</a>
    <button class="btn btn-green">Save & Go to Documents →</button>
  </div>
</form>
@endsection
