@extends('portal::layouts.app')
@section('title','Add New Student')
@section('content')

<div class="max-w-2xl mx-auto">
  <div class="card overflow-hidden">
    <div class="px-6 py-4 bg-navy-800 text-white">
      <h2 class="font-bold text-lg">➕ Add New Student</h2>
      <p class="text-sm text-navy-100/70">Create a new student account and assign them to you.</p>
    </div>

    <form method="POST" action="{{ route('counselor.student.store') }}" class="p-6 space-y-5">@csrf
      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="fld">Full Name *</label>
          <input name="name" required class="input" placeholder="e.g. John Doe" value="{{ old('name') }}">
        </div>
        <div>
          <label class="fld">Email *</label>
          <input type="email" name="email" required class="input" placeholder="e.g. john@example.com" value="{{ old('email') }}">
        </div>
        <div>
          <label class="fld">Phone</label>
          <input name="phone" class="input" placeholder="e.g. +92 300 0000000" value="{{ old('phone') }}">
        </div>
        <div>
          <label class="fld">Password *</label>
          <input type="password" name="password" required minlength="6" class="input" placeholder="Min 6 characters">
        </div>
        <div class="sm:col-span-2">
          <label class="fld">Status</label>
          <select name="status" class="input">
            @foreach($statusLabels as $val => $label)
              <option value="{{ $val }}" @selected(old('status')===$val)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
        <a href="{{ route('counselor.students') }}" class="btn btn-ghost">Cancel</a>
        <button class="btn btn-green">Create Student</button>
      </div>
    </form>
  </div>
</div>
@endsection