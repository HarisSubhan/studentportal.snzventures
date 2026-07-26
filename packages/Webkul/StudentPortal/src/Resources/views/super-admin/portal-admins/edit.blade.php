@extends('portal::layouts.app')
@section('title','Edit Portal Admin')
@section('content')
<div class="max-w-xl">
  <h2 class="text-lg font-semibold text-navy-800 mb-4">Edit Portal Admin</h2>
  <form method="POST" action="{{ route('super-admin.portal-admins.update', $portalAdmin) }}" class="card p-5 space-y-4">
    @csrf @method('PUT')
    <div>
      <label class="fld">Name</label>
      <input type="text" name="name" class="input" value="{{ old('name', $portalAdmin->name) }}" required>
    </div>
    <div>
      <label class="fld">Email</label>
      <input type="email" name="email" class="input" value="{{ old('email', $portalAdmin->email) }}" required>
    </div>
    <div>
      <label class="fld">Phone</label>
      <input type="text" name="phone" class="input" value="{{ old('phone', $portalAdmin->phone) }}">
    </div>
    <div class="flex items-center gap-3">
      <button class="btn btn-green">Update Portal Admin</button>
      <a href="{{ route('super-admin.portal-admins') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection