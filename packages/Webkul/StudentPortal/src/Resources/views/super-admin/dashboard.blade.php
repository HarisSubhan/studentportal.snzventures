@extends('portal::layouts.app')
@section('title','Super Admin Dashboard')
@section('content')
<div class="grid sm:grid-cols-3 gap-4">
  <div class="card p-5">
    <div class="text-xs text-slate-500 uppercase font-semibold">Portal Admins</div>
    <div class="text-3xl font-bold text-navy-800 mt-1">{{ $portalAdminsCount }}</div>
  </div>
  <div class="card p-5">
    <div class="text-xs text-slate-500 uppercase font-semibold">Counselors</div>
    <div class="text-3xl font-bold text-navy-800 mt-1">{{ $counselorsCount }}</div>
  </div>
  <div class="card p-5">
    <div class="text-xs text-slate-500 uppercase font-semibold">Students</div>
    <div class="text-3xl font-bold text-navy-800 mt-1">{{ $studentsCount }}</div>
  </div>
</div>
<div class="mt-6 flex flex-wrap gap-3">
  <a href="{{ route('super-admin.portal-admins') }}" class="btn btn-primary">Manage Portal Admins →</a>
  <a href="{{ route('super-admin.counselors') }}" class="btn btn-green">Manage Counselors →</a>
</div>
@endsection