@extends('portal::layouts.app')
@section('title','Portal Admins')
@section('content')
<div class="flex items-center justify-between mb-4">
  <h2 class="text-lg font-semibold text-navy-800">Portal Admins</h2>
  <a href="{{ route('super-admin.portal-admins.create') }}" class="btn btn-green">+ New Portal Admin</a>
</div>

<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-slate-50 text-slate-600">
      <tr>
        <th class="text-left px-4 py-3">Name</th>
        <th class="text-left px-4 py-3">Email</th>
        <th class="text-left px-4 py-3">Phone</th>
        <th class="text-left px-4 py-3">Status</th>
        <th class="text-right px-4 py-3">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      @forelse($admins as $a)
        <tr>
          <td class="px-4 py-3 font-medium text-navy-800">{{ $a->name }}</td>
          <td class="px-4 py-3">{{ $a->email }}</td>
          <td class="px-4 py-3">{{ $a->phone ?? '—' }}</td>
          <td class="px-4 py-3">
            <span class="badge {{ ($a->status ?? 'active') === 'active' ? 'bg-brand-green/10 text-brand-greenDark' : 'bg-red-50 text-red-700' }}">
              {{ $a->status ?? 'active' }}
            </span>
          </td>
          <td class="px-4 py-3 text-right space-x-2">
            <a href="{{ route('super-admin.portal-admins.edit', $a) }}" class="text-navy-700 hover:underline">Edit</a>
            <form action="{{ route('super-admin.portal-admins.toggle-status', $a) }}" method="POST" class="inline">
              @csrf @method('POST')
              <button class="text-amber-700 hover:underline">{{ ($a->status ?? 'active') === 'active' ? 'Disable' : 'Enable' }}</button>
            </form>
            <form action="{{ route('super-admin.portal-admins.destroy', $a) }}" method="POST" class="inline" onsubmit="return confirm('Delete this admin?')">
              @csrf @method('DELETE')
              <button class="text-red-700 hover:underline">Delete</button>
            </form>
            <button onclick="document.getElementById('reset-pw-admin-{{ $a->id }}').classList.toggle('hidden')" class="text-slate-700 hover:underline">Reset Password</button>
            <form id="reset-pw-admin-{{ $a->id }}" action="{{ route('super-admin.portal-admins.reset-password', $a) }}" method="POST" class="hidden mt-2">
              @csrf
              <div class="flex items-center gap-2">
                <input type="password" name="password" class="input" placeholder="New password" required minlength="6">
                <input type="password" name="password_confirmation" class="input" placeholder="Confirm" required minlength="6">
                <button class="btn btn-primary">Save</button>
              </div>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No portal admins found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection