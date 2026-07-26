@extends('portal::layouts.app')
@section('title','Admission Form · Stage 1')
@section('content')
<x-stages :n="$n" :stages="$stages"/>
<form method="POST" action="{{ url('/student/admission/stage/1') }}" class="card p-6 space-y-6">@csrf
  <section>
    <h3 class="font-bold text-navy-800 mb-3">1 · Personal Information</h3>
    <div class="grid sm:grid-cols-2 gap-4">
      <div><label class="fld">Given Name *</label><input name="given_name" required value="{{ old('given_name',$data['given_name']??'') }}" class="input"></div>
      <div><label class="fld">Family Name *</label><input name="family_name" required value="{{ old('family_name',$data['family_name']??'') }}" class="input"></div>
      <div>
        <label class="fld">Gender</label>
        <select name="gender" class="input">
          @foreach(['','Male','Female','Other'] as $g)
            <option value="{{ $g }}" @selected(($data['gender']??'')===$g)>{{ $g ?: '—' }}</option>
          @endforeach
        </select>
      </div>
      <div><label class="fld">Citizenship</label><input name="citizenship" value="{{ $data['citizenship']??'' }}" class="input"></div>
      <div><label class="fld">Passport Number</label><input name="passport_no" value="{{ $data['passport_no']??'' }}" class="input"></div>
      <div class="grid grid-cols-2 gap-3">
        <div><label class="fld">Issue Date</label><input type="date" name="passport_issue" value="{{ $data['passport_issue']??'' }}" class="input"></div>
        <div><label class="fld">Expiry Date</label><input type="date" name="passport_expiry" value="{{ $data['passport_expiry']??'' }}" class="input"></div>
      </div>
      <div><label class="fld">Date of Birth</label><input type="date" name="dob" value="{{ $data['dob']??'' }}" class="input"></div>
      <div><label class="fld">Country of Birth</label><input name="country_birth" value="{{ $data['country_birth']??'' }}" class="input"></div>
      <div><label class="fld">Place of Birth</label><input name="place_birth" value="{{ $data['place_birth']??'' }}" class="input"></div>
    </div>
  </section>

  <section>
    <h3 class="font-bold text-navy-800 mb-3">2 · Contact Information</h3>
    <div class="grid sm:grid-cols-2 gap-4">
      <div><label class="fld">Email</label><input type="email" name="email" value="{{ $data['email']??auth('portal')->user()->email }}" class="input"></div>
      <div><label class="fld">Mobile Number</label><input name="mobile" value="{{ $data['mobile']??auth('portal')->user()->phone }}" class="input"></div>
      <div><label class="fld">Skype ID</label><input name="skype" value="{{ $data['skype']??'' }}" class="input"></div>
    </div>
    <h4 class="font-semibold text-slate-700 mt-5 mb-2">Permanent Address</h4>
    <div class="grid sm:grid-cols-2 gap-4">
      <div class="sm:col-span-2"><label class="fld">Street Address</label><input name="street" value="{{ $data['street']??'' }}" class="input"></div>
      <div><label class="fld">City / Region</label><input name="city" value="{{ $data['city']??'' }}" class="input"></div>
      <div><label class="fld">Postal Code</label><input name="postal" value="{{ $data['postal']??'' }}" class="input"></div>
      <div><label class="fld">Country</label><input name="country" value="{{ $data['country']??'' }}" class="input"></div>
    </div>
    <h4 class="font-semibold text-slate-700 mt-5 mb-2">Emergency Contact</h4>
    <div class="grid sm:grid-cols-3 gap-4">
      <div><label class="fld">Full Name</label><input name="emerg_name" value="{{ $data['emerg_name']??'' }}" class="input"></div>
      <div><label class="fld">Phone</label><input name="emerg_phone" value="{{ $data['emerg_phone']??'' }}" class="input"></div>
      <div><label class="fld">Relation</label><input name="emerg_rel" value="{{ $data['emerg_rel']??'' }}" class="input"></div>
    </div>
  </section>

  <div class="flex justify-end pt-2 border-t border-slate-100">
    <button class="btn btn-green">Save & Continue →</button>
  </div>
</form>
@endsection
