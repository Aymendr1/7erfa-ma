@php
    use Illuminate\Support\Facades\Route;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title','7erfa — Espace Artisan')</title>

  <!-- CSRF -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Alpine.js -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  {{-- ✅ AJOUT: applique Apparence & Interface dès le chargement --}}
  <script>
    (function () {
      const pref = k => localStorage.getItem(k);
      const root = document.documentElement;

      // Thème (classe 'dark' sur <html>)
      const theme = pref('ui_theme') || 'system';
      const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      root.classList.toggle('dark', theme === 'dark' || (theme === 'system' && prefersDark));

      // Densité (classe 'ui-compact' sur <body>)
      const density = pref('ui_density') || 'normal';
      const setDensity = () => document.body && document.body.classList.toggle('ui-compact', density === 'compact');
      if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', setDensity); else setDensity();

      // Accent (variable CSS globale)
      const MAP = { blue:'#2563eb', green:'#059669', purple:'#7c3aed' };
      const accent = pref('ui_accent') || 'blue';
      root.style.setProperty('--ui-accent', MAP[accent] || accent);
    })();
  </script>

  {{-- ✅ AJOUT: styles globaux (accent + dark + compact) --}}
  <style>
    /* Accent global : remap les utilitaires bleus les plus courants vers --ui-accent */
    :root { --ui-accent:#2563eb; }
    .text-blue-600, .hover\:text-blue-600:hover { color: var(--ui-accent) !important; }
    .bg-blue-600, .hover\:bg-blue-700:hover { background-color: var(--ui-accent) !important; }
    .border-blue-200 { border-color: color-mix(in srgb, var(--ui-accent) 30%, white) !important; }

    /* Mode sombre de base (sans dépendre de dark:*) */
    .dark body { background-color:#0b1220; color:#e5e7eb; }
    .dark .bg-white { background-color:#111827 !important; }
    .dark .text-gray-900, .dark .text-gray-800 { color:#e5e7eb !important; }
    .dark .text-gray-700 { color:#d1d5db !important; }
    .dark .text-gray-600 { color:#9ca3af !important; }
    .dark .border-gray-100 { border-color:#1f2937 !important; }
    .dark .ring-gray-100 { --tw-ring-color:#1f2937 !important; }
    .dark .hover\:bg-gray-50:hover { background-color:#0f172a !important; }

    /* Densité compacte : petits ajustements génériques */
    .ui-compact .p-6 { padding:1.25rem; }
    .ui-compact .px-5 { padding-left:1rem; padding-right:1rem; }
    .ui-compact .py-2 { padding-top:0.375rem; padding-bottom:0.375rem; }
  </style>
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="flex h-screen">

    {{-- Sidebar --}}
    @include('artisan.partials.sidebar')

    {{-- Main --}}
    <main class="flex-1 p-6 overflow-y-auto">
      {{-- Header (notif + profil) --}}
     @php
        $me = Auth()->user();
        $avatar = $me?->profile_photo_url
            ?: ($me?->email ? 'https://www.gravatar.com/avatar/'.md5(strtolower(trim($me->email))).'?s=96&d=identicon' : null)
            ?: 'https://i.pravatar.cc/96';
        // gardé mais non requis désormais
        $unreadCount = isset($unreadNotificationsCount) ? (int) $unreadNotificationsCount : 0;
     @endphp

      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-gray-800">@yield('page_title','Tableau de bord')</h2>

        <div class="flex items-center gap-4">
          {{-- Notifications (header) — branchée sur /me/notifications* --}}
          <div x-data="headerNotifDropdown()" x-init="init()" class="relative">
            <button @click="toggle" @keydown.escape.window="open=false"
                    class="relative p-2 rounded-full hover:bg-gray-100" title="Notifications">
              <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
              </svg>
              <template x-if="unreadCount > 0">
                <span class="absolute -top-1 -right-1 flex items-center justify-center h-5 w-5 rounded-full bg-red-500 text-white text-xs font-bold"
                      x-text="unreadCount > 9 ? '9+' : unreadCount"></span>
              </template>
            </button>

            <div x-show="open" x-cloak @click="open=false" class="fixed inset-0 z-10"></div>
            <div x-show="open" x-cloak x-transition
                 class="absolute right-0 mt-2 w-80 z-20 bg-white rounded-2xl shadow-lg border border-gray-100">
              {{-- ⬇ entête avec bouton "Tout marquer comme lu" --}}
              <div class="px-4 py-3 border-b flex items-center justify-between">
                <span class="text-sm font-semibold">Notifications</span>
                <button @click.stop="markAll"
                        class="inline-flex items-center rounded-full border border-blue-200 px-3 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50">
                  Tout marquer comme lu
                </button>
              </div>

              <ul class="max-h-72 overflow-auto divide-y">
                <template x-if="items.length === 0">
                  <li class="px-4 py-6 text-center text-sm text-gray-400">Aucune notification</li>
                </template>

                <!-- ✅ Pastille bleu/lu identique à l'admin -->
                <template x-for="n in items" :key="n.id">
                  <li class="px-4 py-3 hover:bg-gray-50">
                    <a href="#" @click.prevent="go(n.id)" class="block">
                      <div class="flex items-start gap-3">
                        <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full"
                              :class="n.read_at ? 'bg-gray-300' : 'bg-blue-500'"></span>
                        <div class="flex-1 min-w-0">
                          <p class="text-sm text-gray-800 truncate" x-text="n.text || 'Nouvelle notification'"></p>
                          <p class="text-xs text-gray-500 mt-0.5" x-text="n.created_at"></p>
                        </div>
                      </div>
                    </a>
                  </li>
                </template>
              </ul>

              <div class="px-4 py-2 bg-gray-50 text-right rounded-b-2xl">
                @if(Route::has('me.notifications.page'))
                  <a href="{{ route('me.notifications.page') }}" class="text-sm text-blue-600 hover:underline">Voir tout</a>
                @else
                  <a href="{{ route('artisan.demandes.index') }}" class="text-sm text-blue-600 hover:underline">Voir mes demandes</a>
                @endif
              </div>
            </div>
          </div>

          {{-- Profil --}}
          <div x-data="{open:false}" class="relative">
            <button @click="open = !open" @keydown.escape.window="open=false"
                    class="flex items-center gap-2 rounded-full hover:bg-gray-100 px-2 py-1">
              <img src="{{ $avatar }}" class="w-9 h-9 rounded-full object-cover" alt="Avatar">
              <div class="hidden sm:flex flex-col items-start leading-4 mr-1">
                <span class="text-sm font-medium text-gray-800">{{ $me?->name ?? 'Artisan' }}</span>
                <span class="text-[11px] text-gray-500">Artisan</span>
              </div>
              <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>

            <div x-show="open" x-cloak class="fixed inset-0 z-10" @click="open=false"></div>
            <div x-show="open" x-cloak x-transition
                 class="absolute right-0 mt-2 w-72 z-20 bg-white rounded-2xl shadow-lg border border-gray-100">
              <div class="px-4 py-3 border-b flex items-center gap-3">
                <img src="{{ $avatar }}" class="w-11 h-11 rounded-full object-cover" alt="Avatar">
                <div class="min-w-0">
                  <p class="text-sm font-semibold text-gray-800 truncate">{{ $me?->name ?? 'Artisan' }}</p>
                  <p class="text-xs text-gray-500 truncate">{{ $me?->email ?? '' }}</p>
                </div>
              </div>
              <div class="border-t rounded-b-2xl">
                @if(Route::has('artisan.profile.edit'))
                  <a href="{{ route('artisan.profile.edit') }}" class="block px-4 py-2.5 text-sm hover:bg-gray-50">Mon profil</a>
                @endif
                <button type="button" onclick="postLogout()"
                        class="w-full text-left px-4 py-2.5 text-sm text-rose-700 hover:text-rose-700 hover:bg-rose-50 rounded-full border border-rose-200 my-2">
                  Se déconnecter
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Contenu page --}}
      @yield('content')
    </main>
  </div>

  {{-- Helpers --}}
  <script>
    function postLogout() {
      const form = document.getElementById('logout-form');
      if (form) form.submit();
    }

    /* === DND helpers (NEW) ============================================ */
    function getDndConfig() {
      return {
        enabled: localStorage.getItem('dnd_enabled') === '1',
        start:   localStorage.getItem('dnd_start') || '22:00',
        end:     localStorage.getItem('dnd_end')   || '08:00',
      };
    }
    // Active si: start<=end  => s <= now < e
    //        sinon           => now >= s  OU  now < e  (plage qui passe minuit)
    function isDndNow(cfg = getDndConfig(), now = new Date()) {
      if (!cfg.enabled) return false;
      const toMin = (t) => {
        const [h, m] = String(t).split(':').map(Number);
        return (h * 60) + (m || 0);
      };
      const n = now.getHours() * 60 + now.getMinutes();
      const s = toMin(cfg.start);
      const e = toMin(cfg.end);
      return (s <= e) ? (n >= s && n < e) : (n >= s || n < e);
    }
    /* =================================================================== */

    // 🔔 Header notifications (utilise les routes /me/notifications*)
    function headerNotifDropdown() {
      return {
        open: false,
        items: [],
        unreadCount: 0,

        async init() {
          await this.load();
          await this.refreshCount();
          setInterval(() => this.refreshCount().catch(() => {}), 15000);
        },

        async load() {
          try {
            const res = await fetch('{{ route('me.notifications.index') }}', {
              headers: { 'Accept': 'application/json' }
            });
            this.items = await res.json();

            // ✅ DND: on garde le badge silencieux pendant la plage
            if (isDndNow()) {
              this.unreadCount = 0;
            } else {
              this.unreadCount = (this.items || []).filter(n => !n.read_at).length;
            }
          } catch (e) { console.error(e); }
        },

        async refreshCount() {
          try {
            // ✅ DND: court-circuit — badge à 0 pendant la plage
            if (isDndNow()) {
              this.unreadCount = 0;
              return;
            }

            const res = await fetch('{{ route('me.notifications.unreadCount') }}', {
              headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            this.unreadCount = data.count ?? 0;
          } catch (e) { console.error(e); }
        },

        async markAll() {
          try {
            await fetch('{{ route('me.notifications.readAll') }}', {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json'
              }
            });
            this.unreadCount = 0;
            await this.load();
          } catch (e) { console.error(e); }
        },

        go(id) {
  const to = '{{ route('notifications.open', ['notification' => '__ID__']) }}'.replace('__ID__', id);
  window.location.href = to;
}
,

        async toggle() {
          this.open = !this.open;
          if (this.open) await this.load();
        }
      }
    }
  </script>

  {{-- Hidden logout form --}}
  <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
    @csrf
  </form>

  @stack('scripts')
</body>
</html>