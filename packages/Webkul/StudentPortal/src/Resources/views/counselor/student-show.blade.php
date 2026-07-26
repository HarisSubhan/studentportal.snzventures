@extends('portal::layouts.app')
@section('title','Student · '.$s->name)
@section('content')
<div class="grid lg:grid-cols-3 gap-5">
  <div class="card p-5 lg:col-span-2">
    <h3 class="font-bold text-navy-800 mb-3">{{ $s->name }}</h3>
    <div class="text-sm text-slate-600 space-y-1">
      <div>📧 {{ $s->email }}</div>
      <div>📞 {{ $s->phone ?: '—' }}</div>
      <div>Status: <span class="badge bg-brand-green/10 text-brand-greenDark capitalize">{{ str_replace('_',' ',$s->status) }}</span></div>
    </div>

    <form method="POST" action="{{ route('counselor.student.status',$s) }}" class="mt-5 flex items-end gap-2">@csrf
      <div class="flex-1">
        <label class="fld">Update status</label>
        <select name="status" class="input">
          @php
            $statusOptions = [
              'new' => 'New',
              'follow_up' => 'Under Review',
              'prospect' => 'Application Sent',
              'negotiation' => 'University Accepted',
              'won' => 'Visa Processing',
              'lost' => 'Enrolled',
              'rejected' => 'Reject',
            ];
          @endphp
          @foreach($statusOptions as $val => $label)
            <option value="{{ $val }}" @selected($s->status===$val)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <button class="btn btn-primary">Save</button>
    </form>

    <a href="{{ route('counselor.chat.thread',$s) }}" class="btn btn-green mt-4">💬 Open chat</a>
  </div>

  <div class="card p-5">
    <h3 class="font-bold text-navy-800 mb-3">Tags</h3>
    <div class="flex flex-wrap gap-1 mb-3">
      @forelse($tags as $tag)<span class="badge bg-navy-50 text-navy-700">{{ $tag->label }}</span>@empty<span class="text-sm text-slate-500">No tags yet.</span>@endforelse
    </div>
    <form method="POST" action="{{ route('counselor.student.tag',$s) }}" class="flex gap-2">@csrf
      <input name="label" required class="input" placeholder="Add tag…">
      <button class="btn btn-primary">Add</button>
    </form>
  </div>
</div>
@endsection
