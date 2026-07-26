@props(['n','stages'])
<div class="card p-2 mb-5">
  <ol class="grid grid-cols-3 gap-1">
    @foreach($stages as $i => $label)
      <li class="px-3 py-2 rounded-md text-center text-xs sm:text-sm font-semibold {{ $i==$n?'bg-navy-800 text-white':($i<$n?'bg-brand-green/10 text-brand-greenDark':'bg-slate-50 text-slate-500') }}">
        Stage {{ $i }} — {{ $label }}
      </li>
    @endforeach
  </ol>
</div>
