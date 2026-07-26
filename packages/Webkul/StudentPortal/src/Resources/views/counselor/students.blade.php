@extends('portal::layouts.app')
@section('title','My Students')
@section('content')
<div class="card overflow-hidden">
  <table class="w-full text-sm">
    <thead class="bg-navy-50 text-navy-800 text-left"><tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Status</th><th></th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @foreach($students as $s)
      <tr>
        <td class="px-4 py-3 font-medium">{{ $s->name }}</td>
        <td class="px-4 py-3 text-slate-500">{{ $s->email }}</td>
        <td class="px-4 py-3"><span class="badge bg-brand-green/10 text-brand-greenDark capitalize">{{ str_replace('_',' ',$s->status) }}</span></td>
        <td class="px-4 py-3 text-right"><a href="{{ route('counselor.student.show',$s) }}" class="text-brand-green font-semibold">Open →</a></td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
