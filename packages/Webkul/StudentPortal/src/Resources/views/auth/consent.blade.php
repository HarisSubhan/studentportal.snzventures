@extends('portal::layouts.app')
@section('content')
<div class="fixed inset-0 bg-navy-900/70 backdrop-blur-sm flex items-center justify-center p-4 z-50">
  <div class="card w-full max-w-2xl">
    <div class="bg-navy-800 text-white px-6 py-4 rounded-t-[.85rem] flex items-center gap-3">
      <div class="w-9 h-9 rounded-lg bg-brand-green flex items-center justify-center font-bold">S</div>
      <div>
        <div class="font-bold">Student Consent &amp; Undertaking</div>
        <div class="text-xs text-navy-100/80">SnZ Ventures MB · Vilnius, Lithuania</div>
      </div>
    </div>
    <div class="p-6 max-h-[55vh] overflow-y-auto text-sm text-slate-700 space-y-3 leading-relaxed">
      <p>I, the undersigned, confirm that I have voluntarily engaged <b>SnZ Ventures MB</b> for consultancy services related to <b>university admission and student visa application processing</b>.</p>
      <p>I understand and agree that the <b>consultancy service charges are independent of the visa decision</b>. SnZ Ventures provides guidance, documentation support, and application assistance only. The <b>final visa decision is solely made by the Embassy / Immigration Authority</b>.</p>
      <p>I acknowledge that the <b>consultancy fees paid for services are non-refundable</b> once the admission and visa application process has commenced, regardless of whether the visa is approved or refused.</p>
      <p>I also confirm that all documents and information provided by me are genuine and accurate. Any false or misleading information may affect the application outcome, for which SnZ Ventures will not be held responsible.</p>
      <p>By signing this form, I confirm that I have read, understood, and agreed to the above terms.</p>
    </div>
    <form method="POST" action="{{ route('consent.accept') }}" class="p-6 border-t border-slate-100 space-y-4">@csrf
      <div class="grid sm:grid-cols-2 gap-3">
        <div><label class="fld">Student Name</label><input name="full_name" required value="{{ auth('portal')->user()->name }}" class="input"></div>
        <div><label class="fld">Passport Number (optional)</label><input name="passport" class="input" placeholder="AB1234567"></div>
      </div>
      <label class="flex items-start gap-2 text-sm text-slate-700">
        <input type="checkbox" name="agree" value="1" required class="mt-1">
        <span>I have read, understood and agreed to the Student Consent &amp; Undertaking terms above.</span>
      </label>
      <div class="flex items-center justify-end">
        <button class="btn btn-green">Accept &amp; Continue →</button>
      </div>
    </form>
    <form method="POST" action="{{ route('logout') }}" class="px-6 pb-5 -mt-2">@csrf
      <button class="text-xs text-slate-400 hover:text-slate-700">Decline & logout</button>
    </form>
  </div>
</div>
@endsection
