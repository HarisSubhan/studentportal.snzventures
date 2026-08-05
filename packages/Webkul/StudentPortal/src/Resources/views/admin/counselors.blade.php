@extends('portal::layouts.app')
@section('title','Counselors')
@section('content')
<div class="card overflow-hidden">
  <div class="px-5 py-4 border-b border-slate-200 flex justify-between items-center">
    <h2 class="text-lg font-semibold text-navy-800">All Counselors</h2>
    <a href="{{ route('portal-admin.counselors.create') }}" class="btn btn-green">+ Add Counselor</a>
  </div>
  <table class="w-full text-sm">
    <thead class="bg-navy-50 text-navy-800 text-left">
      <tr>
        <th class="px-4 py-3">Name</th>
        <th class="px-4 py-3">Email</th>
        <th class="px-4 py-3">Status</th>
        <th class="px-4 py-3">Assigned Students</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      @forelse($counselors as $c)
        <tr>
          <td class="px-4 py-3 font-medium">{{ $c->name }}</td>
          <td class="px-4 py-3 text-slate-500">{{ $c->email }}</td>
          <td class="px-4 py-3">
            <span class="badge {{ $c->status === 'active' ? 'bg-green-50 text-green-700' : 'bg-gray-50 text-gray-700' }} capitalize">
              {{ $c->status ?? 'active' }}
            </span>
          </td>
          <td class="px-4 py-3">
            <span class="text-navy-700 font-semibold">{{ $c->students()->count() }}</span>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="px-4 py-8 text-center text-slate-500">No counselors found.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection