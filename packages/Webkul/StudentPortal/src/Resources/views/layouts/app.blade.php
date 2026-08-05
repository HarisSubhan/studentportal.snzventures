<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'SnZ Ventures Portal')</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          navy: { 50:'#f1f5fb', 100:'#dbe5f1', 500:'#1d3a6b', 600:'#152c54', 700:'#0f2240', 800:'#0a2540', 900:'#061629' },
          brand: { green:'#16A34A', greenDark:'#0f7a37' },
        },
        boxShadow: { card:'0 1px 2px rgba(10,37,64,.06), 0 6px 24px rgba(10,37,64,.06)' }
      }
    }
  }
</script>
<style>
  body{font-family:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#fff}
  .sidebar-link{display:flex;align-items:center;gap:.65rem;padding:.6rem .85rem;border-radius:.6rem;color:#dbe5f1;font-size:.92rem}
  .sidebar-link:hover{background:rgba(255,255,255,.07);color:#fff}
  .sidebar-link.active{background:#16A34A;color:#fff;font-weight:600}
  .badge{display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .55rem;border-radius:9999px;font-size:.72rem;font-weight:600}
  .input{width:100%;border:1px solid #e2e8f0;border-radius:.55rem;padding:.55rem .75rem;font-size:.92rem;background:#fff}
  .input:focus{outline:none;border-color:#0a2540;box-shadow:0 0 0 3px rgba(10,37,64,.1)}
  .btn{display:inline-flex;align-items:center;gap:.4rem;padding:.55rem 1rem;border-radius:.55rem;font-weight:600;font-size:.9rem}
  .btn-primary{background:#0a2540;color:#fff} .btn-primary:hover{background:#0f2240}
  .btn-green{background:#16A34A;color:#fff} .btn-green:hover{background:#0f7a37}
  .btn-ghost{background:#f1f5f9;color:#0a2540} .btn-ghost:hover{background:#e2e8f0}
  .card{background:#fff;border:1px solid #eef2f7;border-radius:.85rem;box-shadow:0 1px 2px rgba(10,37,64,.06), 0 6px 24px rgba(10,37,64,.06)}
  label.fld{display:block;font-size:.78rem;font-weight:600;color:#334155;margin-bottom:.3rem;text-transform:uppercase;letter-spacing:.03em}
</style>
</head>
<body class="min-h-screen text-slate-800">

@auth('portal')
<div class="flex min-h-screen">
  {{-- Sidebar --}}
  <aside id="sidebar" class="bg-navy-800 text-white w-64 shrink-0 flex flex-col fixed md:sticky top-0 h-screen z-40 -translate-x-full md:translate-x-0 transition-transform">
    <div class="px-5 py-5 border-b border-white/10 flex items-center gap-2">
      <div class="w-9 h-9 rounded-lg bg-brand-green flex items-center justify-center font-bold">S</div>
      <div>
        <div class="font-bold leading-tight">SnZ Ventures</div>
        <div class="text-xs text-navy-100/70">Student Portal</div>
      </div>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
      @php $r = request()->route()?->getName(); @endphp

      @if(auth('portal')->user()->role === 'student')
        <a href="{{ route('student.dashboard') }}"  class="sidebar-link {{ $r==='student.dashboard'?'active':'' }}">🏠 Dashboard</a>
        <a href="{{ route('student.admission') }}"  class="sidebar-link {{ str_starts_with((string)$r,'student.admission')?'active':'' }}">📝 Admission Form</a>
        <a href="{{ route('student.documents') }}"  class="sidebar-link {{ $r==='student.documents'?'active':'' }}">📎 Documents</a>
        <a href="{{ route('student.lead-status') }}" class="sidebar-link {{ $r==='student.lead-status'?'active':'' }}">📊 Lead Status</a>
        <a href="{{ route('student.chat') }}"        class="sidebar-link {{ $r==='student.chat'?'active':'' }}">💬 Counselor Chat</a>
        <a href="{{ route('student.notifications') }}" class="sidebar-link {{ $r==='student.notifications'?'active':'' }}">🔔 Notifications</a>
      @elseif(auth('portal')->user()->role === 'counselor')
        <a href="{{ route('counselor.dashboard') }}" class="sidebar-link {{ $r==='counselor.dashboard'?'active':'' }}">🏠 Dashboard</a>
        <a href="{{ route('counselor.students') }}"  class="sidebar-link {{ $r==='counselor.students'?'active':'' }}">🎓 My Students</a>
      @elseif(auth('portal')->user()->role === 'super_admin')
        <a href="{{ route('super-admin.dashboard') }}" class="sidebar-link {{ $r==='super-admin.dashboard'?'active':'' }}">🏠 Dashboard</a>
        <a href="{{ route('super-admin.portal-admins') }}" class="sidebar-link {{ str_starts_with((string)$r,'super-admin.portal-admins')?'active':'' }}">🛡️ Portal Admins</a>
        <a href="{{ route('super-admin.counselors') }}" class="sidebar-link {{ str_starts_with((string)$r,'super-admin.counselors')?'active':'' }}">🎓 Counselors</a>
      @else
        <a href="{{ route('portal-admin.dashboard') }}" class="sidebar-link {{ $r==='admin.dashboard'?'active':'' }}">🏠 Dashboard</a>
        <a href="{{ route('portal-admin.users') }}"     class="sidebar-link {{ $r==='admin.users'?'active':'' }}">👥 Students</a>
        <a href="{{ route('portal-admin.counselors') }}" class="sidebar-link {{ $r==='admin.counselors'?'active':'' }}">🎓 Counselors</a>
        <a href="{{ route('portal-admin.counselors.create') }}" class="sidebar-link {{ $r==='admin.counselors.create'?'active':'' }}">➕ Add Counselor</a>
      @endif

      <div class="pt-4 mt-4 border-t border-white/10">
        <a href="{{ route('settings.index') }}" class="sidebar-link {{ str_starts_with((string)$r,'settings')?'active':'' }}">⚙️ Settings</a>
      </div>
    </nav>

    <div class="p-3 border-t border-white/10">
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="sidebar-link w-full text-left">🚪 Logout</button>
      </form>
    </div>
  </aside>

  {{-- Main --}}
  <div class="flex-1 min-w-0 md:ml-0">
    <header class="bg-white border-b border-slate-200 px-5 py-3 flex items-center gap-3 sticky top-0 z-30">
      <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="md:hidden p-2 rounded hover:bg-slate-100">☰</button>
      <h1 class="text-lg font-semibold text-navy-800">@yield('title','Dashboard')</h1>
      <div class="ml-auto flex items-center gap-3">
        <span class="text-sm text-slate-500 hidden sm:inline">{{ auth('portal')->user()->name }}</span>
        <span class="badge bg-brand-green/10 text-brand-green capitalize">{{ auth('portal')->user()->role }}</span>
      </div>
    </header>

    <main class="p-5 md:p-8 max-w-6xl mx-auto">
      @if(session('ok'))
        <div class="mb-4 px-4 py-2.5 rounded-lg bg-brand-green/10 text-brand-greenDark border border-brand-green/20 text-sm">{{ session('ok') }}</div>
      @endif
      @if($errors->any())
        <div class="mb-4 px-4 py-2.5 rounded-lg bg-red-50 text-red-700 border border-red-200 text-sm">
          @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
        </div>
      @endif
      @yield('content')
    </main>
  </div>
</div>
@else
  @yield('content')
@endauth

</body>
</html>
