@extends('portal::layouts.app')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-navy-800 to-navy-600 px-4">
  <div class="w-full max-w-md">
    <div class="text-center mb-6 text-white">
      <div class="inline-flex items-center gap-2 mb-2">
        <div class="w-10 h-10 rounded-lg bg-brand-green flex items-center justify-center font-bold">S</div>
        <span class="font-bold text-xl">SnZ Ventures</span>
      </div>
      <p class="text-navy-100/80 text-sm">Student Application & Counseling Portal</p>
    </div>
    <div class="card p-7">
      <h2 class="text-xl font-bold text-navy-800 mb-1">Welcome back</h2>
      <p class="text-sm text-slate-500 mb-5">Sign in to your account</p>
      @if($errors->any())<div class="mb-3 text-sm text-red-600">{{ $errors->first() }}</div>@endif
      <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
        <div><label class="fld">Email</label><input name="email" type="email" required value="{{ old('email') }}" class="input"></div>
        <div><label class="fld">Password</label><input name="password" type="password" required class="input"></div>
        <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember"> Remember me</label>
        <button class="btn btn-primary w-full justify-center">Sign in</button>
      </form>
      <p class="text-sm text-slate-500 mt-5 text-center">New here? <a class="text-brand-green font-semibold" href="{{ route('signup') }}">Create account</a></p>
    </div>
    <p class="text-center text-xs text-navy-100/60 mt-4">© SnZ Ventures · Vilnius, Lithuania</p>
  </div>
</div>
@endsection
