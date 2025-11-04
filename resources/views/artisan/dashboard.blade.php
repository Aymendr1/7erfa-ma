{{-- resources/views/artisan/dashboard.blade.php --}}
@extends('artisan.layouts.app')
@php
    use Illuminate\Support\Facades\Route;
@endphp
@section('title','Tableau de bord — Artisan')
@section('page_title','Tableau de bord')

@section('content')
  @php
    $blue = 'rgb(37,99,235)'; // blue-600

    // --- Stats (robuste si certaines clés manquent) ---
    $nouvelles = (int)($stats['nouvelles']  ?? 0);
    $en_cours  = (int)($stats['en_cours']   ?? 0);
    $terminees = (int)($stats['terminees']  ?? 0);
    $annulees  = (int)($stats['annulees']   ?? 0);
    $tot       = (int)($stats['demandes_total']    ?? ($nouvelles + $en_cours + $terminees + $annulees));
    $enc       = (int)($stats['demandes_en_cours'] ?? ($nouvelles + $en_cours));
    $unread    = (int)($stats['messages_non_lus']  ?? 0);

    // --- Helpers UI ---
    $pill = fn (int $n) => $n > 0
        ? 'bg-emerald-50 text-emerald-700 border-emerald-100'
        : 'bg-amber-50 text-amber-700 border-amber-100';

    $statusBadge = function ($s) {
      $s = strtolower((string)$s);
      return match($s) {
        'nouvelle' => 'bg-amber-50 text-amber-700 border border-amber-100',
        'en_cours' => 'bg-blue-50 text-blue-700 border border-blue-100',
        'terminee', 'terminée' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
        'annulee', 'annulée'  => 'bg-rose-50 text-rose-700 border border-rose-100',
        default => 'bg-gray-50 text-gray-700 border border-gray-100',
      };
    };
    $statusLabel = function ($s) {
      $s = strtolower((string)$s);
      return match($s) {
        'nouvelle' => 'Nouvelle',
        'en_cours' => 'En cours',
        'terminee', 'terminée' => 'Terminée',
        'annulee', 'annulée'   => 'Annulée',
        default => ucfirst((string)$s),
      };
    };

    // --- Données optionnelles ---
    $upcomingRdv     = ($upcomingRdv ?? collect());
    $recentMessages  = ($recentMessages ?? collect());
    $recentDemandes  = ($recentDemandes ?? collect());
  @endphp

  {{-- Bandeau état profil artisan --}}
  @if(empty($artisan))
    <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
      Votre compte n’est pas encore relié à un profil artisan. Contactez l’administrateur pour lier votre profil.
    </div>
  @endif

  {{-- KPIs --}}
  <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white p-5 rounded-2xl shadow-sm ring-1 ring-gray-100">
      <h3 class="text-sm text-gray-500">Demandes totales</h3>
      <p class="text-3xl font-bold text-gray-900 mt-1">{{ $tot }}</p>
      <span class="mt-3 inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] {{ $pill($tot) }}">
        {{ $tot > 0 ? 'Actif' : 'En attente de demandes' }}
      </span>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-sm ring-1 ring-gray-100">
      <h3 class="text-sm text-gray-500">Nouvelles + En cours</h3>
      <p class="text-3xl font-bold text-gray-900 mt-1">{{ $enc }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-sm ring-1 ring-gray-100">
      <h3 class="text-sm text-gray-500">Terminées</h3>
      <p class="text-3xl font-bold text-gray-900 mt-1">{{ $terminees }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-sm ring-1 ring-gray-100">
      <h3 class="text-sm text-gray-500">Messages non lus</h3>
      <p class="text-3xl font-bold text-blue-600 mt-1">{{ $unread }}</p>
    </div>
  </div>

  {{-- Zone 2 colonnes : Rendez-vous & Messages --}}
  <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
    {{-- Rendez-vous à venir (7 jours) --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm ring-1 ring-gray-100">
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-lg font-semibold">Rendez-vous à venir</h3>
        <span class="text-xs text-gray-500">Prochaine semaine</span>
      </div>

      @if($upcomingRdv->isEmpty())
        <p class="text-sm text-gray-500">Aucun rendez-vous planifié.</p>
      @else
        <ul class="divide-y divide-gray-100">
          @foreach($upcomingRdv as $r)
            @php
              // props libres : titre / client_name / date / lieu / demande_id
              $dateTxt = optional($r->date)->format('d/m H:i');
            @endphp
            <li class="py-3 flex items-center justify-between">
              <div class="min-w-0">
                <p class="text-sm font-medium text-gray-800 truncate">
                  {{ $r->titre ?? 'Intervention' }} — <span class="text-gray-600">{{ $r->client_name ?? 'Client' }}</span>
                </p>
                <p class="text-xs text-gray-500">{{ $dateTxt ?: 'Date à confirmer' }} @if(!empty($r->lieu)) • {{ $r->lieu }} @endif</p>
              </div>
              @if(Route::has('artisan.demandes.show') && !empty($r->demande_id))
                <a href="{{ route('artisan.demandes.show', $r->demande_id) }}"
                   class="ml-3 inline-flex items-center rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                  Ouvrir
                </a>
              @endif
            </li>
          @endforeach
        </ul>
      @endif
    </div>

    {{-- Messages récents / non lus --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm ring-1 ring-gray-100">
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-lg font-semibold">Messages récents</h3>
        @if(Route::has('artisan.messages.index'))
          <a href="{{ route('artisan.messages.index') }}" class="text-xs text-blue-600 hover:underline">Voir la messagerie</a>
        @endif
      </div>

      @if($recentMessages->isEmpty())
        <p class="text-sm text-gray-500">Aucun message récent.</p>
      @else
        <ul class="divide-y divide-gray-100">
          @foreach($recentMessages as $m)
            @php
              // props libres : from_name, snippet, created_at, demande_id
              $when = optional($m->created_at)->diffForHumans() ?? '';
            @endphp
            <li class="py-3">
              <p class="text-sm font-medium text-gray-800">
                {{ $m->from_name ?? 'Client' }}
                <span class="ml-2 text-xs text-gray-500">{{ $when }}</span>
              </p>
              <p class="text-sm text-gray-600 line-clamp-2">{{ $m->snippet ?? '—' }}</p>
              @if(Route::has('artisan.demandes.show') && !empty($m->demande_id))
                <a href="{{ route('artisan.demandes.show', $m->demande_id) }}"
                   class="mt-2 inline-flex items-center rounded-full border border-gray-200 bg-white px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                  Ouvrir la conversation
                </a>
              @endif
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>

  {{-- Raccourcis vers les sections clés --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @if(Route::has('artisan.profile.edit'))
    <a href="{{ route('artisan.profile.edit') }}" class="group bg-white rounded-2xl p-4 shadow-sm ring-1 ring-gray-100 hover:ring-blue-200">
      <p class="text-sm font-semibold text-gray-800">Profil</p>
      <p class="text-xs text-gray-500">Infos personnelles & photo</p>
    </a>
    @endif

    @if(Route::has('artisan.services.index'))
    <a href="{{ route('artisan.services.index') }}" class="group bg-white rounded-2xl p-4 shadow-sm ring-1 ring-gray-100 hover:ring-blue-200">
      <p class="text-sm font-semibold text-gray-800">Services / Offres</p>
      <p class="text-xs text-gray-500">Gérez vos prestations</p>
    </a>
    @endif

    @if(Route::has('artisan.demandes.index'))
    <a href="{{ route('artisan.demandes.index') }}" class="group bg-white rounded-2xl p-4 shadow-sm ring-1 ring-gray-100 hover:ring-blue-200">
      <p class="text-sm font-semibold text-gray-800">Demandes / Projets</p>
      <p class="text-xs text-gray-500">Tous les dossiers</p>
    </a>
    @endif

    @if(Route::has('artisan.messages.index'))
    <a href="{{ route('artisan.messages.index') }}" class="group bg-white rounded-2xl p-4 shadow-sm ring-1 ring-gray-100 hover:ring-blue-200">
      <p class="text-sm font-semibold text-gray-800">Messages</p>
      <p class="text-xs text-gray-500">Espace d’échange</p>
    </a>
    @endif
  </div>

  {{-- Courbe --}}
  <div class="bg-white p-6 rounded-2xl shadow-sm ring-1 ring-gray-100 mb-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-lg font-semibold">Demandes mensuelles</h3>
      <span class="text-xs text-gray-500">Année: {{ now()->year }}</span>
    </div>
    <div class="h-64">
      <canvas id="artisanMonthlyChart"></canvas>
    </div>
  </div>

  {{-- Activité récente : dernières demandes --}}
  <div class="bg-white p-6 rounded-2xl shadow-sm ring-1 ring-gray-100">
    <div class="mb-4 flex items-center justify-between">
      <h3 class="text-lg font-semibold">Activité récente</h3>
      @if(Route::has('artisan.demandes.index'))
        <a href="{{ route('artisan.demandes.index') }}" class="text-xs text-blue-600 hover:underline">Voir toutes les demandes</a>
      @endif
    </div>

    @if($recentDemandes->isEmpty())
      <p class="text-sm text-gray-500">Aucune demande récente.</p>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="text-left text-gray-500 border-b">
              <th class="py-2">#</th>
              <th class="py-2">Client</th>
              <th class="py-2">Service</th>
              <th class="py-2">Date</th>
              <th class="py-2">Statut</th>
              <th class="py-2 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recentDemandes as $d)
              @php
                // Nom du client : prenom + nom, sinon fallback email
                $client = $d->client ?? null;
                $clientName = trim(($client->prenom ?? '').' '.($client->nom ?? ''));
                if ($clientName === '') { $clientName = $client->email ?? '—'; }

                // Titre du service via accessor robuste
                $serviceTitle = $d->service_title !== '' ? $d->service_title : '—';

                $status = $d->status ?? ($d->etat ?? (isset($d->is_completed) ? ($d->is_completed ? 'terminee' : 'en_cours') : '—'));
              @endphp
              <tr class="border-b last:border-0">
                <td class="py-2 text-gray-500">#{{ $d->id }}</td>
                <td class="py-2">{{ $clientName }}</td>
                <td class="py-2">{{ $serviceTitle }}</td>
                <td class="py-2 text-gray-500">{{ optional($d->created_at)->format('d/m/Y H:i') }}</td>
                <td class="py-2">
                  <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs {{ $statusBadge($status) }}">
                    {{ $statusLabel($status) }}
                  </span>
                </td>
                <td class="py-2 text-right">
                  @if(Route::has('artisan.demandes.show'))
                    <a href="{{ route('artisan.demandes.show', $d->id) }}"
                       class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                      Ouvrir
                    </a>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
@endsection

@push('scripts')
  @if(!empty($monthlyLabels))
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      (function () {
        const labels = @json($monthlyLabels);
        const dataPoints = @json($monthlyCounts);
        const ctx = document.getElementById('artisanMonthlyChart').getContext('2d');

        const grad = ctx.createLinearGradient(0, 0, 0, 300);
        grad.addColorStop(0, 'rgba(37,99,235,0.35)');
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
      })();
    </script>
  @endif
@endpush