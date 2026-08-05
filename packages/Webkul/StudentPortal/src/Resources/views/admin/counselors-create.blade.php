@extends('portal::layouts.app')
@section('title','Add Counselor')
@section('content')
<div class="max-w-2xl">
  <div class="card p-6">
    <h2 class="text-lg font-semibold text-navy-800 mb-4">Add New Counselor</h2>

    <form method="POST" action="{{ route('portal-admin.counselors.store') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm font-medium text-navy-700 mb-1">Full Name</label>
        <input type="text" name="name" required class="input" placeholder="Enter counselor name">
      </div>

      <div>
        <label class="block text-sm font-medium text-navy-700 mb-1">Email</label>
        <input type="email" name="email" required class="input" placeholder="counselor@example.com">
      </div>

      <div>
        <label class="block text-sm font-medium text-navy-700 mb-1">Phone</label>
        <input type="text" name="phone" class="input" placeholder="+1234567890">
      </div>

      <div>
        <label class="block text-sm font-medium text-navy-700 mb-1">Password</label>
        <input type="password" name="password" required minlength="6" class="input" placeholder="Min 6 characters">
      </div>

      <div>
        <label class="block text-sm font-medium text-navy-700 mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation" required minlength="6" class="input" placeholder="Confirm password">
      </div>

      <div class="flex gap-3 pt-2">
        <button type="submit" class="btn btn-green">Create Counselor</button>
        <a href="{{ route('portal-admin.counselors') }}" class="btn btn-ghost">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection