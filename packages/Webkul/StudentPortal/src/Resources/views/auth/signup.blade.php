@extends('portal::layouts.app')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-navy-800 to-navy-600 px-4 py-10">
  <div class="w-full max-w-md">
    <div class="text-center mb-6 text-white">
      <div class="inline-flex items-center gap-2 mb-2">
        <div class="w-10 h-10 rounded-lg bg-brand-green flex items-center justify-center font-bold">S</div>
        <span class="font-bold text-xl">SnZ Ventures</span>
      </div>
    </div>
    <div class="card p-7">
      <h2 class="text-xl font-bold text-navy-800 mb-1">Create your account</h2>
      <p class="text-sm text-slate-500 mb-5">Start your study-abroad journey</p>
      <form method="POST" action="{{ route('signup') }}" class="space-y-3">@csrf
        <div><label class="fld">Full Name</label><input name="name" required value="{{ old('name') }}" class="input"></div>
        <div><label class="fld">Email</label><input name="email" type="email" required value="{{ old('email') }}" class="input"></div>
        <div><label class="fld">Phone</label><input name="phone" value="{{ old('phone') }}" class="input"></div>
        <div><label class="fld">Password</label><input name="password" type="password" required class="input"></div>
        <div><label class="fld">Confirm Password</label><input name="password_confirmation" type="password" required class="input"></div>
        <button class="btn btn-green w-full justify-center mt-2">Create account</button>
      </form>
      <p class="text-sm text-slate-500 mt-5 text-center">Already registered? <a class="text-brand-green font-semibold" href="{{ route('login') }}">Sign in</a></p>
    </div>
  </div>
</div>
@endsection
