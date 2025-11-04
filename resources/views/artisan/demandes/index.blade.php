{{-- resources/views/artisan/demandes/index.blade.php --}}
@extends('artisan.layouts.app')
@section('title','Demandes — Artisan')
@section('page_title','Demandes / Projets')

@section('content')
  @php
    $statusBadge = function ($s) {
      $s = strtolower((string)$s);
      return match($s) {
        'nouvelle' => 'bg-amber-50 text-amber-700 border border-amber-100',
        'en_cours','en cours' => 'bg-blue-50 text-blue-700 border border-blue-100',
        'terminee' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
        default    => 'bg-gray-50 text-gray-700 border border-gray-100',
      };
    };
    $statusLabel = function ($s) {
      $s = strtolower((string)$s);
      return match($s) {
        'nouvelle' => 'Nouvelle',
        'en_cours','en cours' => 'En cours',
        'terminee' => 'Terminée',
        default    => ucfirst((string)$s),
      };
    };
    // Helpers d’URL pour les filtres chips
    $urlWith = function(array $params = []) {
      return request()->fullUrlWithQuery($params);
    };
    $is = fn($s) => ($status === $s);
  @endphp

  {{-- Bandeau filtres + recherche --}}
  <div class="mb-5 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
    {{-- Chips de statut --}}
    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('artisan.demandes.index') }}"
         class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium
                {{ $status ? 'text-gray-700 hover:bg-gray-50' : 'bg-blue-50 text-blue-700 border-blue-200' }}">
        Tous <span class="rounded-full bg-white/70 px-2 py-0.5">{{ $counts['all'] ?? 0 }}</span>
      </a>
      <a href="{{ $urlWith(['status'=>'nouvelle']) }}"
         class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium
                {{ $is('nouvelle') ? 'bg-amber-50 text-amber-700 border-amber-200' : 'text-gray-700 hover:bg-gray-50' }}">
        Nouvelles <span class="rounded-full bg-white/70 px-2 py-0.5">{{ $counts['nouvelle'] ?? 0 }}</span>
      </a>
      <a href="{{ $urlWith(['status'=>'en_cours']) }}"
         class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium
                {{ $is('en_cours') ? 'bg-blue-50 text-blue-700 border-blue-200' : 'text-gray-700 hover:bg-gray-50' }}">
        En cours <span class="rounded-full bg-white/70 px-2 py-0.5">{{ $counts['en_cours'] ?? 0 }}</span>
      </a>
      <a href="{{ $urlWith(['status'=>'terminee']) }}"
         class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-medium
                {{ $is('terminee') ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'text-gray-700 hover:bg-gray-50' }}">
        Terminées <span class="rounded-full bg-white/70 px-2 py-0.5">{{ $counts['terminee'] ?? 0 }}</span>
      </a>
    </div>

    {{-- Recherche --}}
    <form method="GET" class="flex items-center gap-2">
      {{-- garder les filtres en cours --}}
      @if($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
      <div class="relative">
        <input type="text" name="q" value="{{ $search }}" autocomplete="off"
               placeholder="Rechercher (client, service, description...)"
               class="w-96 rounded-full border-gray-300 pl-10 pr-4 py-2 text-sm focus:border-blue-400 focus:ring-blue-400">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
          <path d="M21 21l-4.3-4.3" stroke-width="2" stroke-linecap="round"></path>
        </svg>
      </div>
      <button class="rounded-full bg-blue-600 px-5 py-2 text-white text-sm font-medium hover:bg-blue-700 transition">
        Chercher
      </button>
      @if($search || $status)
        <a href="{{ route('artisan.demandes.index') }}"
           class="text-sm text-gray-600 hover:underline">Réinitialiser</a>
      @endif
    </form>
  </div>

  {{-- Table Desktop --}}
  <div class="hidden md:block bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50 text-xs uppercase text-gray-600">
        <tr>
          <th class="px-4 py-3 text-left">#</th>
          <th class="px-4 py-3 text-left">Client</th>
          <th class="px-4 py-3 text-left">Service</th>
          <th class="px-4 py-3 text-left">Créée le</th>
          <th class="px-4 py-3 text-left">Statut</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        @forelse($demandes as $d)
          @php
            $client = $d->client ?? null;
            $clientName = trim(($client->prenom ?? '').' '.($client->nom ?? ''));
            if ($clientName === '') { $clientName = $client->email ?? '—'; }

            // ✅ On utilise l'accessor du modèle
            $serviceTitle = $d->service_title !== '' ? $d->service_title : '—';

            $statusVal = $d->status
              ?? ($d->etat ?? (isset($d->is_completed) ? ($d->is_completed ? 'terminee' : 'en_cours') : '—'));
          @endphp
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-gray-500">#{{ $d->id }}</td>
            <td class="px-4 py-3">{{ $clientName }}</td>
            <td class="px-4 py-3">{{ $serviceTitle }}</td>
            <td class="px-4 py-3 text-gray-600">{{ optional($d->created_at)->format('d/m/Y H:i') }}</td>
            <td class="px-4 py-3">
              <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs {{ $statusBadge($statusVal) }}">
                {{ $statusLabel($statusVal) }}
              </span>
            </td>
            <td class="px-4 py-3 text-right">
              <div class="inline-flex items-center gap-2">
                {{-- Actions rapides de statut --}}
                <form method="POST" action="{{ route('artisan.demandes.updateStatus', $d->id) }}" class="hidden lg:inline">
                  @csrf @method('PATCH')
                  <input type="hidden" name="status" value="en_cours">
                  <button class="rounded-full border px-2.5 py-1 text-[11px] text-gray-700 hover:bg-gray-50">En cours</button>
                </form>
                <form method="POST" action="{{ route('artisan.demandes.updateStatus', $d->id) }}" class="hidden lg:inline">
                  @csrf @method('PATCH')
                  <input type="hidden" name="status" value="terminee">
                  <button class="rounded-full border px-2.5 py-1 text-[11px] text-gray-700 hover:bg-gray-50">Terminer</button>
                </form>
                <a href="{{ route('artisan.demandes.show', $d->id) }}"
                   class="inline-flex items-center rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                  Ouvrir
                </a>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-4 py-12">
              <div class="flex flex-col items-center justify-center text-center">
                <div class="mb-3 h-10 w-10 rounded-full bg-blue-50 flex items-center justify-center">
                  <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M3 7h18M5 7v10a2 2 0 002 2h10a2 2 0 002-2V7" stroke-width="2"/>
                    <path d="M9 7V5a3 3 0 013-3h0a3 3 0 013 3v2" stroke-width="2"/>
                  </svg>
                </div>
                <p class="text-sm text-gray-700 font-medium">Aucune demande trouvée</p>
                <p class="text-xs text-gray-500">Lorsque des clients vous contacteront, elles apparaîtront ici.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Cartes Mobile --}}
  <div class="md:hidden space-y-3">
    @forelse($demandes as $d)
      @php
        $client = $d->client ?? null;
        $clientName = trim(($client->prenom ?? '').' '.($client->nom ?? ''));
        if ($clientName === '') { $clientName = $client->email ?? '—'; }

        $serviceTitle = $d->service_title !== '' ? $d->service_title : '—';
        $statusVal = $d->status
          ?? ($d->etat ?? (isset($d->is_completed) ? ($d->is_completed ? 'terminee' : 'en_cours') : '—'));
      @endphp
      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-4">
        <div class="flex items-start justify-between gap-3">
          <div>
            <div class="text-sm font-semibold text-gray-900">#{{ $d->id }} · {{ $serviceTitle }}</div>
            <div class="text-xs text-gray-600">Client: {{ $clientName }}</div>
          </div>
          <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] {{ $statusBadge($statusVal) }}">
            {{ $statusLabel($statusVal) }}
          </span>
        </div>
        <div class="mt-2 text-xs text-gray-500">
          Créée le {{ optional($d->created_at)->format('d/m/Y H:i') }}
        </div>
        <div class="mt-3 flex items-center gap-2">
          <form method="POST" action="{{ route('artisan.demandes.updateStatus', $d->id) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="en_cours">
            <button class="rounded-full border px-3 py-1.5 text-[11px] text-gray-700 hover:bg-gray-50">En cours</button>
          </form>
          <form method="POST" action="{{ route('artisan.demandes.updateStatus', $d->id) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="terminee">
            <button class="rounded-full border px-3 py-1.5 text-[11px] text-gray-700 hover:bg-gray-50">Terminer</button>
          </form>
          <a href="{{ route('artisan.demandes.show', $d->id) }}"
             class="ml-auto inline-flex items-center rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-medium text-gray-700 hover:bg-gray-50">
            Ouvrir
          </a>
        </div>
      </div>
    @empty
      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6 text-center">
        <p class="text-sm text-gray-700 font-medium">Aucune demande trouvée</p>
        <p class="text-xs text-gray-500">Essayez d’élargir la recherche ou de retirer les filtres.</p>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  <div class="mt-4">
    {{ $demandes->links() }}
  </div>
@endsection
