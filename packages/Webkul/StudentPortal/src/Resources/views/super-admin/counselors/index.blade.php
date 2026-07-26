@extends('portal::layouts.app')
@section('title','Counselors')
@section('content')
<div class="flex items-center justify-between mb-4">
  <h2 class="text-lg font-semibold text-navy-800">Counselors</h2>
  <a href="{{ route('super-admin.counselors.create') }}" class="btn btn-green">+ New Counselor</a>
</div>

<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-slate-50 text-slate-600">
      <tr>
        <th class="text-left px-4 py-3">Name</th>
        <th class="text-left px-4 py-3">Email</th>
        <th class="text-left px-4 py-3">Phone</th>
        <th class="text-left px-4 py-3">Status</th>
        <th class="text-left px-4 py-3">Assigned To</th>
        <th class="text-right px-4 py-3">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      @forelse($counselors as $c)
        <tr>
          <td class="px-4 py-3 font-medium text-navy-800">{{ $c->name }}</td>
          <td class="px-4 py-3">{{ $c->email }}</td>
          <td class="px-4 py-3">{{ $c->phone ?? '—' }}</td>
          <td class="px-4 py-3">
            <span class="badge {{ ($c->status ?? 'active') === 'active' ? 'bg-brand-green/10 text-brand-greenDark' : 'bg-red-50 text-red-700' }}">
              {{ $c->status ?? 'active' }}
            </span>
          </td>
          <td class="px-4 py-3">
            @php
              $assigned = $c->portal_admin_id ? ($portalAdmins->firstWhere('id', $c->portal_admin_id)?->name ?? '—') : '—';
            @endphp
            {{ $assigned }}
          </td>
          <td class="px-4 py-3 text-right space-x-2">
            <a href="{{ route('super-admin.counselors.edit', $c) }}" class="text-navy-700 hover:underline">Edit</a>
            <form action="{{ route('super-admin.counselors.toggle-status', $c) }}" method="POST" class="inline">
              @csrf @method('POST')
              <button class="text-amber-700 hover:underline">{{ ($c->status ?? 'active') === 'active' ? 'Disable' : 'Enable' }}</button>
            </form>
            <form action="{{ route('super-admin.counselors.destroy', $c) }}" method="POST" class="inline" onsubmit="return confirm('Delete this counselor?')">
              @csrf @method('DELETE')
              <button class="text-red-700 hover:underline">Delete</button>
            </form>
            <button onclick="document.getElementById('reset-pw-counselor-{{ $c->id }}').classList.toggle('hidden')" class="text-slate-700 hover:underline">Reset Password</button>
            <form id="reset-pw-counselor-{{ $c->id }}" action="{{ route('super-admin.counselors.reset-password', $c) }}" method="POST" class="hidden mt-2">
              @csrf
              <div class="flex items-center gap-2">
                <input type="password" name="password" class="input" placeholder="New password" required minlength="6">
                <input type="password" name="password_confirmation" class="input" placeholder="Confirm" required minlength="6">
                <button class="btn btn-primary">Save</button>
              </div>
            </form>
            <button onclick="document.getElementById('assign-counselor-{{ $c->id }}').classList.toggle('hidden')" class="text-navy-700 hover:underline">Assign</button>
            <form id="assign-counselor-{{ $c->id }}" action="{{ route('super-admin.counselors.assign', $c) }}" method="POST" class="hidden mt-2">
              @csrf
              <div class="flex items-center gap-2">
                <select name="portal_admin_id" class="input">
                  <option value="">— Unassigned —</option>
                  @foreach($portalAdmins as $a)
                    <option value="{{ $a->id }}" {{ (old('portal_admin_id', $c->portal_admin_id) == $a->id) ? 'selected' : '' }}>{{ $a->name }}</option>
                  @endforeach
                </select>
                <button class="btn btn-primary">Save</button>
              </div>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">No counselors found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection