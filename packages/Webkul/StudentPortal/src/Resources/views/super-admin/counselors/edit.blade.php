@extends('portal::layouts.app')
@section('title','Edit Counselor')
@section('content')
<div class="max-w-xl">
  <h2 class="text-lg font-semibold text-navy-800 mb-4">Edit Counselor</h2>
  <form method="POST" action="{{ route('super-admin.counselors.update', $counselor) }}" class="card p-5 space-y-4">
    @csrf @method('PUT')
    <div>
      <label class="fld">Name</label>
      <input type="text" name="name" class="input" value="{{ old('name', $counselor->name) }}" required>
    </div>
    <div>
      <label class="fld">Email</label>
      <input type="email" name="email" class="input" value="{{ old('email', $counselor->email) }}" required>
    </div>
    <div>
      <label class="fld">Phone</label>
      <input type="text" name="phone" class="input" value="{{ old('phone', $counselor->phone) }}">
    </div>
    <div class="flex items-center gap-3">
      <button class="btn btn-green">Update Counselor</button>
      <a href="{{ route('super-admin.counselors') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>
</div>
@endsection