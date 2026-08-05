@extends('portal::layouts.app')
@section('title','Edit Student · '.$s->name)
@section('content')

<div class="max-w-2xl mx-auto">
  <div class="card overflow-hidden">
    <div class="px-6 py-4 bg-navy-800 text-white flex items-center gap-3">
      <div class="w-10 h-10 rounded-full bg-brand-green flex items-center justify-center font-bold text-lg shrink-0">{{ substr($s->name,0,1) }}</div>
      <div>
        <h2 class="font-bold text-lg">✏️ Edit Student</h2>
        <p class="text-sm text-navy-100/70">{{ $s->email }}</p>
      </div>
    </div>

    <form method="POST" action="{{ route('counselor.student.update',$s) }}" class="p-6 space-y-5">@csrf @method('PUT')
      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="fld">Full Name *</label>
          <input name="name" required class="input" placeholder="e.g. John Doe" value="{{ old('name',$s->name) }}">
        </div>
        <div>
          <label class="fld">Email *</label>
          <input type="email" name="email" required class="input" placeholder="e.g. john@example.com" value="{{ old('email',$s->email) }}">
        </div>
        <div>
          <label class="fld">Phone</label>
          <input name="phone" class="input" placeholder="e.g. +92 300 0000000" value="{{ old('phone',$s->phone) }}">
        </div>
        <div>
          <label class="fld">New Password (optional)</label>
          <input type="password" name="password" minlength="6" class="input" placeholder="Leave blank to keep current">
        </div>
        <div class="sm:col-span-2">
          <label class="fld">Status</label>
          <select name="status" class="input">
            @foreach($statusLabels as $val => $label)
              <option value="{{ $val }}" @selected(old('status',$s->status)===$val)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
        <a href="{{ route('counselor.student.show',$s) }}" class="btn btn-ghost">Cancel</a>
        <button class="btn btn-green">Save Changes</button>
      </div>
    </form>
  </div>
</div>
@endsection
