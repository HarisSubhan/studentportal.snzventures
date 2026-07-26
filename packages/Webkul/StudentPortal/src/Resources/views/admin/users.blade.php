@extends('portal::layouts.app')
@section('title','Users')
@section('content')
<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-navy-50 text-navy-800 text-left"><tr>
      <th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Counselor</th>
    </tr></thead>
    <tbody class="divide-y divide-slate-100">
    @foreach($users as $u)
      <tr>
        <td class="px-4 py-3 font-medium">{{ $u->name }}</td>
        <td class="px-4 py-3 text-slate-500">{{ $u->email }}</td>
        <td class="px-4 py-3"><span class="badge bg-navy-50 text-navy-700 capitalize">{{ $u->role }}</span></td>
        <td class="px-4 py-3">
          @if($u->role==='student')
            <form method="POST" action="{{ route('portal-admin.users.assign',$u) }}" class="flex gap-2">@csrf
              <select name="counselor_id" class="input">
                <option value="">— unassigned —</option>
                @foreach($counselors as $c)
                  <option value="{{ $c->id }}" @selected($u->counselor_id==$c->id)>{{ $c->name }}</option>
                @endforeach
              </select>
              <button class="btn btn-primary">Save</button>
            </form>
          @else — @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
