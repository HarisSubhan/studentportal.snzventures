@extends('portal::layouts.app')
@section('title','Settings')
@section('content')
<div class="grid lg:grid-cols-2 gap-5">
  <div class="card p-6">
    <h3 class="font-bold text-navy-800 mb-4">Profile</h3>
    <form method="POST" action="{{ route('settings.profile') }}" class="space-y-3">@csrf
      <div><label class="fld">Full Name</label><input name="name" class="input" value="{{ old('name',auth('portal')->user()->name) }}"></div>
      <div><label class="fld">Email</label><input name="email" type="email" class="input" value="{{ old('email',auth('portal')->user()->email) }}"></div>
      <div><label class="fld">Phone Number</label><input name="phone" class="input" value="{{ old('phone',auth('portal')->user()->phone) }}"></div>
      <button class="btn btn-green">Save changes</button>
    </form>
  </div>
  <div class="card p-6">
    <h3 class="font-bold text-navy-800 mb-4">Change Password</h3>
    <form method="POST" action="{{ route('settings.password') }}" class="space-y-3">@csrf
      <div><label class="fld">Current Password</label><input name="current" type="password" class="input" required></div>
      <div><label class="fld">New Password</label><input name="password" type="password" class="input" required></div>
      <div><label class="fld">Confirm New Password</label><input name="password_confirmation" type="password" class="input" required></div>
      <button class="btn btn-primary">Update password</button>
    </form>
  </div>
</div>
@endsection
