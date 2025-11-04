@php use Illuminate\Support\Str; @endphp
@php
    use Illuminate\Support\Facades\Route;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>7erfa Admin Dashboard</title>

  <!-- CSRF for JS fetch etc. -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Alpine.js -->
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-md flex flex-col">
      <div class="p-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-blue-600">7erfa Admin</h1>
      </div>

      <nav class="flex-1 p-6 space-y-2 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl font-medium text-blue-600 bg-blue-50">Dashboard</a>
        <a href="{{ route('admin.artisans.index') }}" class="block px-3 py-2 rounded-xl font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">Artisans</a>
        <a href="{{ route('admin.clients.index') }}" class="block px-3 py-2 rounded-xl font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">Clients</a>
        <a href="{{ route('admin.services.index') }}" class="block px-3 py-2 rounded-xl font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">Services</a>
        <a href="{{ route('admin.demandes.index') }}" class="block px-3 py-2 rounded-xl font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">Demandes</a>

        {{-- ✅ Chat ajouté ici --}}
        <a href="{{ route('admin.chat.index') }}"
           class="block px-3 py-2 rounded-xl font-medium {{ request()->routeIs('admin.chat.*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }}">
          Chat
        </a>

        <a href="{{ route('admin.messages.index') }}" class="block px-3 py-2 rounded-xl font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">Messages</a>
        <a href="{{ route('admin.blog.index') }}" class="block px-3 py-2 rounded-xl font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">Blog</a>

        {{-- ✅ Notifications (nouvelle entrée avec badge non-lus) --}}
        <a href="{{ Route::has('admin.notifications.page') ? route('admin.notifications.page') : route('me.notifications.page') }}"
           class="block px-3 py-2 rounded-xl font-medium {{ request()->routeIs('admin.notifications.*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }} flex items-center justify-between"
           x-data="{
             c: 0, t: null,
             async init(){ await this.refresh(); this.t=setInterval(()=>this.refresh().catch(()=>{}),15000); },
             async refresh(){
               try{
                 const r = await fetch('{{ route('admin.notifications.unreadCount') }}', { headers:{ 'Accept':'application/json' }});
                 const d = await r.json();
                 this.c = d?.count ?? 0;
               }catch(e){}
             },
             destroy(){ if(this.t) clearInterval(this.t); }
           }"
        >
          <span>Notifications</span>
          <span x-show="c>0" x-cloak
                class="ml-2 inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1 rounded-full bg-red-500 text-white text-[11px] font-bold"
                x-text="c>9 ? '9+' : c"></span>
        </a>

        <a href="{{ route('admin.virements.index') }}"
           class="block px-3 py-2 rounded-xl font-medium {{ request()->routeIs('admin.virements.*') ? 'text-blue-600 bg-blue-50' : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50' }}">
          Virements / Paiements
        </a>

        <a href="{{ route('admin.settings.index') }}" class="block px-3 py-2 rounded-xl font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">Settings</a>
      </nav>

      <div class="p-6 border-t border-gray-200">
        <!-- Sidebar logout uses the global hidden form -->
        <button type="button"
                onclick="postLogout()"
                class="inline-flex items-center rounded-full border border-rose-200 px-3 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50">
          Logout
        </button>
      </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 p-6 overflow-y-auto">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-gray-800">Tableau de bord</h2>

        <div class="flex items-center gap-4">
          <!-- Notifications -->
          <div x-data="notifDropdown()" x-init="init()" class="relative"> {{-- ⬅ ajout x-init="init()" --}}
            <button @click="toggle" @keydown.escape.window="open=false"
                    class="relative p-2 rounded-full hover:bg-gray-100" title="Notifications">
              <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
              </svg>
              <template x-if="unreadCount > 0">
                <span class="absolute -top-1 -right-1 flex items-center justify-center h-5 w-5 rounded-full bg-red-500 text-white text-xs font-bold"
                      x-text="unreadCount"></span>
              </template>
            </button>

            <div x-show="open" x-cloak @click="open=false" class="fixed inset-0 z-10"></div>

            <div x-show="open" x-cloak x-transition
                 class="absolute right-0 mt-2 w-80 z-20 bg-white rounded-2xl shadow-lg border border-gray-100">
              <div class="flex items-center justify-between px-4 py-3 border-b">
                <span class="text-sm font-semibold text-gray-800">Notifications</span>
                <button @click="markAll"
                        class="inline-flex items-center rounded-full border border-blue-200 px-3 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50 disabled:opacity-60"
                        :disabled="loading">
                  <span x-show="!loading">Tout marquer comme lu</span>
                  <span x-show="loading">...</span>
                </button>
              </div>

              <ul class="max-h-72 overflow-auto divide-y">
                <template x-if="items.length === 0">
                  <li class="px-4 py-6 text-center text-sm text-gray-400">Aucune notification</li>
                </template>

                <template x-for="n in items" :key="n.id">
                  <li class="px-4 py-3 hover:bg-gray-50">
                    <!-- ✅ Clique: marque comme lue côté serveur puis redirige -->
                    <a href="#" @click.prevent="go(n.id)" class="block">
                      <div class="flex items-start gap-3">
                        <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full"
                              :class="n.read_at ? 'bg-gray-300' : 'bg-blue-500'"></span>
                        <div class="flex-1">
                          <p class="text-sm text-gray-800" x-text="n.text"></p>
                          <p class="text-xs text-gray-500 mt-0.5" x-text="n.created_at"></p>
                        </div>
                      </div>
                    </a>
                  </li>
                </template>
              </ul>

              <div class="px-4 py-2 border-t bg-gray-50 text-right rounded-b-2xl">
                <a href="{{ Route::has('admin.notifications.page') ? route('admin.notifications.page') : route('me.notifications.page') }}"
                   class="text-sm text-blue-600 hover:underline">
                  Voir tout
                </a>
              </div>

            </div>
          </div>

          <!-- Profil -->
          @php
            $me = Auth()->user();
            $avatar = $me?->profile_photo_url;
            if (!$avatar && $me?->email) {
              $avatar = 'https://www.gravatar.com/avatar/'.md5(strtolower(trim($me->email))).'?s=96&d=identicon';
            }
            $avatar = $avatar ?: 'https://i.pravatar.cc/96';
          @endphp

          <div x-data="{ open:false }" class="relative">
            <button @click="open = !open" @keydown.escape.window="open=false"
                    class="flex items-center gap-2 rounded-full hover:bg-gray-100 px-2 py-1">
              <img src="{{ $avatar }}" class="w-9 h-9 rounded-full object-cover" alt="Avatar">
              <div class="hidden sm:flex flex-col items-start leading-4 mr-1">
                <span class="text-sm font-medium text-gray-800">Admin</span>
                <span class="text-[11px] text-gray-500">{{ Str::headline($me?->role ?? 'admin') }}</span>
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
                  <p class="text-sm font-semibold text-gray-800 truncate">{{ $me?->name ?? 'Admin' }}</p>
                  <p class="text-xs text-gray-500 truncate">{{ $me?->email ?? '' }}</p>
                </div>
              </div>

              <div class="px-4 py-3 text-sm text-gray-700 space-y-1">
                <div class="flex items-center justify-between">
                  <span class="text-gray-500">Rôle</span>
                  <span class="font-medium">{{ Str::headline($me?->role ?? 'admin') }}</span>
                </div>
                @if(!empty($me?->telephone))
                  <div class="flex items-center justify-between">
                    <span class="text-gray-500">Téléphone</span>
                    <span class="font-medium">{{ $me->telephone }}</span>
                  </div>
                @endif
                @if(!empty($me?->zone_intervention))
                  <div class="flex items-center justify-between">
                    <span class="text-gray-500">Zone</span>
                    <span class="font-medium">{{ $me->zone_intervention }}</span>
                  </div>
                @endif
              </div>

              <div class="border-t rounded-b-2xl">
                <a href="{{ route('artisan.profile.edit') }}" class="block px-4 py-2.5 text-sm hover:bg-gray-50">Voir le profil</a>
                <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2.5 text-sm hover:bg-gray-50">Paramètres</a>

                <!-- Dropdown logout -->
                <button type="button"
                        onclick="postLogout()
                        "
                        class="w-full text-left px-4 py-2.5 text-sm text-rose-700 hover:text-rose-700 hover:bg-rose-50 rounded-full border border-rose-200 my-2">
                  Se déconnecter
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- KPIs -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-5 rounded-2xl shadow-sm ring-1 ring-gray-100">
          <h3 class="text-sm text-gray-500">Services</h3>
          <p class="text-3xl font-bold text-gray-900 mt-1">{{ $servicesCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm ring-1 ring-gray-100">
          <h3 class="text-sm text-gray-500">Artisans actifs</h3>
          <p class="text-3xl font-bold text-gray-900 mt-1">{{ $activeArtisans }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm ring-1 ring-gray-100">
          <h3 class="text-sm text-gray-500">Clients</h3>
          <p class="text-3xl font-bold text-blue-600 mt-1">{{ $clientsCount ?? 0 }}</p>
        </div>
      </div>

      <!-- Chart -->
      <div class="bg-white p-6 rounded-2xl shadow-sm ring-1 ring-gray-100 mb-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold">Demandes mensuelles</h3>
          <span class="text-xs text-gray-500">Année: {{ now()->year }}</span>
        </div>
        <div class="h-64">
          <canvas id="monthlyChart"></canvas>
        </div>
      </div>

      <!-- Two columns -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm ring-1 ring-gray-100">
          <h3 class="text-lg font-semibold mb-4">Activités Récentes</h3>
          <ul class="space-y-3 text-sm">
            @forelse(($recentActivities ?? collect()) as $activity)
              <li>
                <span class="font-medium text-blue-600">{{ $activity->type }}</span>
                — {{ $activity->description }}
              </li>
            @empty
              <li class="text-gray-400">Aucune activité récente</li>
            @endforelse
          </ul>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm ring-1 ring-gray-100">
          <h3 class="text-lg font-semibold mb-4">Dernières Demandes</h3>
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead>
                <tr class="text-left text-gray-500 border-b">
                  <th class="py-2">Client</th>
                  <th class="py-2">Service</th>
                  <th class="py-2">Date</th>
                  <th class="py-2">Statut</th>
                </tr>
              </thead>
              <tbody>
                @forelse (($latestDemandes ?? collect()) as $demande)
                  @php
                    $statusLabel = $demande->status
                      ?? $demande->etat
                      ?? (isset($demande->is_completed) ? ($demande->is_completed ? 'terminée' : 'en cours') : '—');
                  @endphp
                  <tr class="border-b last:border-0">
                    <td class="py-2 font-medium">{{ optional($demande->client)->name ?? 'Inconnu' }}</td>
                    <td class="py-2">{{ optional($demande->service)->title ?? '—' }}</td>
                    <td class="py-2 text-gray-500">{{ optional($demande->created_at)->format('d/m/Y H:i') }}</td>
                    <td class="py-2">
                      <span class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 border border-blue-100 px-2 py-0.5 text-xs">
                        {{ $statusLabel }}
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="py-4 text-center text-gray-400">Aucune demande trouvée</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const labels = @json($monthlyLabels ?? []);
    const dataPoints = @json($monthlyDemandes ?? []);

    const ctx = document.getElementById('monthlyChart').getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 0, 300);
    grad.addColorStop(0, 'rgba(37,99,235,0.35)'); // blue-600
    grad.addColorStop(1, 'rgba(37,99,235,0.05)');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Demandes / mois',
          data: dataPoints,
          fill: true,
          backgroundColor: grad,
          borderColor: 'rgba(37,99,235,1)',
          borderWidth: 2,
          tension: 0.35,
          pointRadius: 3,
          pointHoverRadius: 5,
        }]
      },
      options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { mode: 'index', intersect: false } },
        interaction: { mode: 'index', intersect: false },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#6b7280' } },
          y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { color: '#6b7280', precision: 0 } }
        }
      }
    });

    // ---- Alpine store: notifications (sans temps réel) ----
    function notifDropdown() {
      return {
        open: false,
        items: [],
        unreadCount: 0,
        loading: false,

        async init() {
          await this.load();          // hydrate la liste
          await this.refreshCount();  // hydrate le badge
          setInterval(() => this.refreshCount().catch(() => {}), 15000); // poll badge toutes les 15s
        },

        async load() {
          try {
            const res = await fetch('{{ route('admin.notifications.index') }}', {
              headers: { 'Accept': 'application/json' }
            });
            this.items = await res.json();
            this.unreadCount = this.items.filter(n => n.read_at === null).length;
          } catch(e) { console.error(e); }
        },

        async refreshCount() {
          try {
            const res = await fetch('{{ route('admin.notifications.unreadCount') }}', {
              headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            this.unreadCount = data.count ?? 0;
          } catch(e) { console.error(e); }
        },

        async markAll() {
          this.loading = true;
          try {
            await fetch('{{ route('admin.notifications.readAll') }}', {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
              }
            });
            this.items = this.items.map(n => ({ ...n, read_at: (new Date()).toISOString() }));
            this.unreadCount = 0;
          } catch(e) {
            console.error(e);
          } finally {
            this.loading = false;
          }
        },

        // ✅ ouvre la route notifications.open/{id} (marque comme lue + redirige serveur)
        go(id) {
          const to = '{{ route('notifications.open', ['notification' => '_ID']) }}'.replace('ID_', id);
          window.location.href = to;
        },

        async toggle() {
          this.open = !this.open;
          if (this.open) await this.load(); // recharge la liste à l’ouverture
        }
      }
    }

    // Global logout helper — submits the hidden POST form
    function postLogout() {
      const form = document.getElementById('logout-form');
      if (form) form.submit();
    }
  </script>

  <!-- (Supprimé) Echo + Pusher: non nécessaires en version sans temps réel -->

  <!-- Hidden POST logout form (single source of truth) -->
  <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
    @csrf
  </form>
</body>
</html>