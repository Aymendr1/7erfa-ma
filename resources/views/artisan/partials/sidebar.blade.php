@php
  use Illuminate\Support\Facades\Route;

  $url = fn($name) => Route::has($name) ? route($name) : '#';
  $cls = function (bool $active, bool $enabled = true) {
      $base = 'block rounded-lg font-medium
               px-2 py-1 sm:px-2.5 sm:py-1.5 lg:px-3 lg:py-2
               text-[13px] sm:text-[14px] lg:text-[15px]';
      if (!$enabled) return $base.' text-gray-400 cursor-not-allowed';
      return $base.' '.($active ? 'bg-blue-50 text-blue-700'
                                : 'text-gray-800 hover:bg-blue-50 hover:text-blue-700');
  };

  // route availabilities (unchanged)
  $hasServices  = Route::has('artisan.services.index');
  $hasDemandes  = Route::has('artisan.demandes.index');
  $hasJobs      = Route::has('artisan.jobs.index');
  $hasMissions  = Route::has('artisan.missions.index');
  $hasMessagesIndex = Route::has('artisan.messages.index') || Route::has('artisan.chat.index');
  $messagesHref = Route::has('artisan.messages.index') ? route('artisan.messages.index')
               : (Route::has('artisan.chat.index') ? route('artisan.chat.index') : '#');
  $hasReviews   = Route::has('artisan.reviews.index');
  $hasPlan      = Route::has('artisan.plan.index');
  $planRoutesExist = Route::has('artisan.plan.index') || Route::has('artisan.pricing');
  $planHref = Route::has('artisan.plan.index') ? route('artisan.plan.index')
            : (Route::has('artisan.pricing') ? route('artisan.pricing') : '#');
  $hasNotificationsPage = Route::has('me.notifications.page') || Route::has('artisan.notifications.page');
  $notificationsHref = Route::has('me.notifications.page') ? route('me.notifications.page')
                     : (Route::has('artisan.notifications.page') ? route('artisan.notifications.page') : '#');
  $hasSettingsIndex = Route::has('artisan.settings.index');
  $hasSettingsPrefs = Route::has('artisan.settings.updatePreferences');
  $hasSettingsPwd   = Route::has('artisan.settings.updatePassword');
  $hasSettings      = $hasSettingsIndex || $hasSettingsPrefs || $hasSettingsPwd;
  $hasProfile       = Route::has('artisan.profile.edit');
@endphp

{{-- Mobile hamburger (only < lg) --}}
<button id="artisanMenuBtn"
        class="lg:hidden fixed top-3 left-3 z-[60] h-10 w-10 rounded-full border border-gray-200 bg-white grid place-items-center shadow-sm"
        aria-label="Ouvrir le menu" type="button">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
    <path d="M4 7h16M4 12h16M4 17h16" stroke="#111" stroke-width="2" stroke-linecap="round"/>
  </svg>
</button>

{{-- Backdrop for drawer (only used on mobile) --}}
<div id="artisanSidebarBackdrop"
     class="hidden lg:hidden fixed inset-0 bg-black/40 z-[59]"></div>

<aside id="artisanSidebar"
  class="artisan-sidebar shrink-0 bg-white shadow-md flex flex-col border-r border-gray-100
         fixed inset-y-0 left-0 w-72 max-w-[85vw] -translate-x-full transition-transform duration-200 ease-out z-[60]
         lg:static lg:translate-x-0 lg:w-64 lg:z-auto">

  <div class="p-4 lg:p-5 border-b border-gray-200">
    <h1 class="text-xl lg:text-2xl font-bold text-blue-600 leading-none">7erfa Artisan</h1>
    {{-- Close (mobile only) --}}
    <button id="artisanMenuClose"
            class="lg:hidden absolute top-3 right-3 h-9 w-9 grid place-items-center rounded-full border border-gray-200 bg-white"
            aria-label="Fermer">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
        <path d="M6 6l12 12M18 6L6 18" stroke="#111" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </button>
  </div>

  <nav class="flex-1 p-4 lg:p-5 space-y-1 sm:space-y-1.5 text-sm overflow-y-auto">
    @php $active = request()->routeIs('artisan.dashboard'); @endphp
    <a href="{{ $url('artisan.dashboard') }}" class="{{ $cls($active, Route::has('artisan.dashboard')) }}" @if($active) aria-current="page" @endif>Tableau de bord</a>

    @php $active = request()->routeIs('artisan.profile.*'); @endphp
    <a href="{{ $url('artisan.profile.edit') }}" class="{{ $cls($active, $hasProfile) }}" @if($active) aria-current="page" @endif>Profil</a>

    @php $active = request()->routeIs('artisan.services.*'); @endphp
    <a href="{{ $hasServices ? route('artisan.services.index') : '#' }}" class="{{ $cls($active, $hasServices) }}" @if($active) aria-current="page" @endif>Services / Offres</a>

    @php $active = request()->routeIs('artisan.demandes.*'); @endphp
    <a href="{{ $hasDemandes ? route('artisan.demandes.index') : '#' }}" class="{{ $cls($active, $hasDemandes) }}" @if($active) aria-current="page" @endif>Demandes / Projets</a>

    @php $active = request()->routeIs('artisan.jobs.') || request()->routeIs('artisan.missions.'); @endphp
    <a href="{{ $hasMissions ? route('artisan.missions.index') : ($hasJobs ? route('artisan.jobs.index') : '#') }}" class="{{ $cls($active, $hasMissions || $hasJobs) }}" @if($active) aria-current="page" @endif>Missions</a>

    @php $active = request()->routeIs('artisan.messages.') || request()->routeIs('artisan.chat.'); @endphp
    <a href="{{ $messagesHref }}" class="{{ $cls($active, $hasMessagesIndex) }}" @if($active) aria-current="page" @endif>Messages</a>

    @php $active = request()->routeIs('me.notifications.page') || request()->routeIs('artisan.notifications.page'); @endphp
    <a href="{{ $notificationsHref }}" class="{{ $cls($active, $hasNotificationsPage) }} flex items-center justify-between" @if($active) aria-current="page" @endif>
      <span>Notifications</span>
      <span class="ml-2 inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1 rounded-full bg-red-500 text-white text-[11px] font-bold"
            x-data x-show="{{ (int)session('notif_unread', 0) }} > 0" x-cloak>
        {{ (int)session('notif_unread', 0) > 9 ? '9+' : (int)session('notif_unread', 0) }}
      </span>
    </a>

    @php $active = request()->routeIs('artisan.reviews.*'); @endphp
    <a href="{{ $url('artisan.reviews.index') }}" class="{{ $cls($active, $hasReviews) }}" @if($active) aria-current="page" @endif>Avis & Évaluations</a>

    @php $active = request()->routeIs('artisan.plan.') || request()->routeIs('artisan.pricing'); @endphp
    <a href="{{ $planHref }}" class="{{ $cls($active, $planRoutesExist) }}" @if($active) aria-current="page" @endif>Abonnement / Plan</a>

    @php
      $settingsHref = $hasSettingsIndex ? route('artisan.settings.index')
                     : ($hasProfile ? route('artisan.profile.edit') : '#');
      $active = request()->routeIs('artisan.settings.') || request()->routeIs('artisan.profile.');
    @endphp
    <a href="{{ $settingsHref }}" class="{{ $cls($active, $hasSettings || $hasProfile) }}" @if($active) aria-current="page" @endif>Paramètres</a>
  </nav>

  <div class="p-4 lg:p-5 border-t border-gray-200">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit"
              class="inline-flex items-center rounded-full border border-rose-200 px-3 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50">
        Déconnexion
      </button>
    </form>
  </div>
</aside>

@push('scripts')
<script>
(() => {
  const mq = window.matchMedia('(min-width: 1024px)'); // lg breakpoint
  const sidebar  = document.getElementById('artisanSidebar');
  const openBtn  = document.getElementById('artisanMenuBtn');
  const closeBtn = document.getElementById('artisanMenuClose');
  const backdrop = document.getElementById('artisanSidebarBackdrop');

  function open() {
    if (mq.matches) return;                 // desktop: sidebar is static
    sidebar.classList.remove('-translate-x-full');
    backdrop.classList.remove('hidden');
    document.documentElement.style.overflow = 'hidden';
  }
  function close() {
    sidebar.classList.add('-translate-x-full');
    backdrop.classList.add('hidden');
    document.documentElement.style.overflow = '';
  }
  function toggle() {
    sidebar.classList.contains('-translate-x-full') ? open() : close();
  }

  openBtn?.addEventListener('click', (e) => { e.preventDefault(); toggle(); });
  closeBtn?.addEventListener('click', (e) => { e.preventDefault(); close();  });
  backdrop?.addEventListener('click', close);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  window.addEventListener('resize', () => { if (mq.matches) close(); }); // ensure reset when jumping to desktop
})();
</script>
@endpush
