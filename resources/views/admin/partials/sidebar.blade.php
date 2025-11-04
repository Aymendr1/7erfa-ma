@php
  use Illuminate\Support\Facades\Route as R;

  $item = 'block rounded-lg font-medium
           px-2 py-1 sm:px-2.5 sm:py-1.5 lg:px-3 lg:py-2
           text-[13px] sm:text-[14px] lg:text-[15px]';

  $active = fn(string $pattern) =>
      request()->routeIs($pattern)
        ? 'text-blue-600 bg-blue-50'
        : 'text-gray-800 hover:text-blue-600 hover:bg-blue-50';

  $href = function (string $name, array $params = []) {
    return R::has($name) ? route($name, $params) : '#';
  };
@endphp

{{-- HAMBURGER (mobile only) --}}
<button id="adminMenuBtn"
        class="lg:hidden fixed top-3 left-3 z-[2000] h-10 w-10 rounded-full border border-gray-200 bg-white grid place-items-center shadow-sm"
        aria-label="Ouvrir le menu" type="button">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
    <path d="M4 7h16M4 12h16M4 17h16" stroke="#111" stroke-width="2" stroke-linecap="round"/>
  </svg>
</button>

{{-- BACKDROP (mobile) --}}
<div id="adminSidebarBackdrop" class="hidden lg:hidden fixed inset-0 bg-black/40 z-[1900]"></div>

<aside id="adminSidebar"
  class="shrink-0 bg-white shadow-md flex flex-col border-r border-gray-100
         fixed inset-y-0 left-0 w-72 max-w-[85vw] transform -translate-x-full transition-transform duration-200 ease-out z-[1950]
         lg:static lg:translate-x-0 lg:w-64 lg:z-auto">

  <div class="p-4 lg:p-5 border-b border-gray-200 relative">
    <h1 class="text-xl lg:text-2xl font-bold text-blue-600 leading-none">7erfa Admin</h1>
    {{-- CLOSE (mobile) --}}
    <button id="adminMenuClose"
            class="lg:hidden absolute top-3 right-3 h-9 w-9 grid place-items-center rounded-full border border-gray-200 bg-white"
            aria-label="Fermer">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
        <path d="M6 6l12 12M18 6L6 18" stroke="#111" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </button>
  </div>

  <nav class="flex-1 p-4 lg:p-5 space-y-1 sm:space-y-1.5 text-sm overflow-y-auto">
    <a href="{{ route('admin.dashboard') }}"           class="{{ $item }} {{ $active('admin.dashboard') }}">Dashboard</a>
    <a href="{{ $href('admin.artisans.index') }}"     class="{{ $item }} {{ $active('admin.artisans.*') }}">Artisans</a>
    <a href="{{ $href('admin.clients.index') }}"      class="{{ $item }} {{ $active('admin.clients.*') }}">Clients</a>
    <a href="{{ $href('admin.services.index') }}"     class="{{ $item }} {{ $active('admin.services.*') }}">Services</a>
    <a href="{{ $href('admin.demandes.index') }}"     class="{{ $item }} {{ $active('admin.demandes.*') }}">Demandes</a>
    <a href="{{ $href('admin.chat.index') }}"         class="{{ $item }} {{ $active('admin.chat.*') }}">Chat</a>
    <a href="{{ $href('admin.messages.index') }}"     class="{{ $item }} {{ $active('admin.messages.*') }}">Messages</a>
    <a href="{{ $href('admin.blog.index') }}"         class="{{ $item }} {{ $active('admin.blog.*') }}">Blog</a>

    <a href="{{ $href('admin.notifications.page') }}"
       class="{{ $item }} {{ $active('admin.notifications.*') }} flex items-center justify-between">
      <span>Notifications</span>
      @if(session('admin_notif_unread', 0) > 0)
        <span class="ml-2 inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1 rounded-full bg-red-500 text-white text-[11px] font-bold">
          {{ session('admin_notif_unread', 0) > 9 ? '9+' : session('admin_notif_unread', 0) }}
        </span>
      @endif
    </a>

    <a href="{{ $href('admin.virements.index') }}"    class="{{ $item }} {{ $active('admin.virements.*') }}">Virements / Paiements</a>
    <a href="{{ $href('admin.settings.index') }}"     class="{{ $item }} {{ $active('admin.settings.*') }}">Settings</a>
  </nav>

  <div class="p-4 lg:p-5 border-t border-gray-200">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit"
              class="inline-flex items-center rounded-full border border-rose-200 px-3 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50">
        Logout
      </button>
    </form>
  </div>
</aside>

{{-- Fallback CSS to guarantee the drawer works even if Tailwind "transform" is missing/purged --}}
<style>
@media (max-width:1023.98px){
  #adminSidebar{ transform: translateX(-100%); }
  #adminSidebar.is-open{ transform: translateX(0); }
}
@media (min-width:1024px){
  #adminSidebarBackdrop, #adminMenuBtn, #adminMenuClose{ display:none !important; }
}
</style>

@push('scripts')
<script>
(() => {
  const mq       = window.matchMedia('(min-width: 1024px)'); // lg
  const sidebar  = document.getElementById('adminSidebar');
  const openBtn  = document.getElementById('adminMenuBtn');
  const closeBtn = document.getElementById('adminMenuClose');
  const backdrop = document.getElementById('adminSidebarBackdrop');

  function open() {
    if (mq.matches) return;           // desktop keeps static sidebar
    sidebar.classList.add('is-open'); // CSS fallback
    sidebar.classList.remove('-translate-x-full'); // Tailwind path (if available)
    backdrop.classList.remove('hidden');
    document.documentElement.style.overflow = 'hidden';
  }
  function close() {
    sidebar.classList.remove('is-open');
    sidebar.classList.add('-translate-x-full');
    backdrop.classList.add('hidden');
    document.documentElement.style.overflow = '';
  }
  function toggle() {
    (sidebar.classList.contains('is-open') || !sidebar.classList.contains('-translate-x-full')) ? close() : open();
  }

  openBtn?.addEventListener('click', (e) => { e.preventDefault(); toggle(); });
  closeBtn?.addEventListener('click', (e) => { e.preventDefault(); close();  });
  backdrop?.addEventListener('click', close);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  window.addEventListener('resize', () => { if (mq.matches) close(); });
})();
</script>
@endpush
