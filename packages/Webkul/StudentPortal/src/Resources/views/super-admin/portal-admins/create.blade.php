@extends('portal::layouts.app')
@section('title','Create Portal Admin')
@section('content')
<div class="max-w-xl">
  <h2 class="text-lg font-semibold text-navy-800 mb-4">Create Portal Admin</h2>
  <form method="POST" action="{{ route('super-admin.portal-admins.store') }}" class="card p-5 space-y-4">
    @csrf
    <div>
      <label class="fld">Name</label>
      <input type="text" name="name" class="input" value="{{ old('name') }}" required>
    </div>
    <div>
      <label class="fld">Email</label>
      <input type="email" name="email" class="input" value="{{ old('email') }}" required>
    </div>
    <div>
      <label class="fld">Phone</label>
      <input type="text" name="phone" class="input" value="{{ old('phone') }}">
    </div>
    <div>
      <label class="fld">Password</label>
      <input type="password" name="password" class="input" required minlength="6">
    </div>
    <div>
      <label class="fld">Confirm Password</label>
      <input type="password" name="password_confirmation" class="input" required minlength="6">
    </div>
    <div class="flex items-center gap-3">
      <button class="btn btn-green">Create Portal Admin</button>
      <a href="{{ route('super-admin.portal-admins') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection