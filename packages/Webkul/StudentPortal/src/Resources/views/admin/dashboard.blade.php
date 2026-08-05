@extends('portal::layouts.app')
@section('title','Dashboard')
@section('content')
<div class="grid sm:grid-cols-2 gap-4">
  <div class="card p-5"><div class="text-xs text-slate-500 uppercase font-semibold">Students</div><div class="text-3xl font-bold text-navy-800 mt-1">{{ $studentsCount }}</div></div>
  <div class="card p-5"><div class="text-xs text-slate-500 uppercase font-semibold">Counselors</div><div class="text-3xl font-bold text-navy-800 mt-1">{{ $counselorCount }}</div></div>

</div>
<a href="{{ route('portal-admin.users') }}" class="btn btn-primary mt-5">Manage Users →</a>
<a href="{{ route('portal-admin.counselors') }}" class="btn btn-green mt-5">Manage Counselors →</a>
@endsection
