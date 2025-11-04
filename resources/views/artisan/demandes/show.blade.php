@extends('artisan.layouts.app')
@section('title','Demande #'.$demande->id.' — Artisan')
@section('page_title','Demande #'.$demande->id)

@section('content')
  @php
    $status = $demande->status ?? ($demande->etat ?? (isset($demande->is_completed) ? ($demande->is_completed ? 'terminee' : 'en_cours') : '—'));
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
    $clientName = trim(($demande->client->prenom ?? '').' '.($demande->client->nom ?? '')) ?: ($demande->client->name ?? '—');
    $serviceTitle = $demande->service->titre ?? $demande->service->title ?? $demande->service_title ?? (is_string($demande->service ?? null) ? $demande->service : '—');
  @endphp

  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
    <div class="mb-4 flex items-center justify-between">
      <div class="text-sm text-gray-500">Créée le {{ optional($demande->created_at)->format('d/m/Y H:i') }}</div>
      <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs {{ $statusBadge($status) }}">
        {{ $statusLabel($status) }}
      </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Client</h3>
        <p class="text-gray-900">{{ $clientName }}</p>
        @if(!empty($demande->telephone))
          <p class="text-gray-600 text-sm">Tél: {{ $demande->telephone }}</p>
        @endif
        @if(!empty($demande->email))
          <p class="text-gray-600 text-sm">Email: {{ $demande->email }}</p>
        @endif
      </div>

      <div>
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Service</h3>
        <p class="text-gray-900">{{ $serviceTitle }}</p>
      </div>

      <div>
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Détails</h3>
        <p class="text-gray-800 whitespace-pre-line">
          {{ $demande->description ?? $demande->details ?? '—' }}
        </p>
      </div>

      <div>
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Adresse</h3>
        <p class="text-gray-800">{{ $demande->adresse ?? $demande->lieu ?? '—' }}</p>
      </div>
    </div>

    {{-- Actions statut --}}
    <div class="mt-6 flex items-center gap-2">
      <form method="POST" action="{{ route('artisan.demandes.updateStatus', $demande->id) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="nouvelle">
        <button class="rounded-full border px-3 py-1.5 text-xs {{ $status==='nouvelle' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'text-gray-700 hover:bg-gray-50' }}">
          Marquer “Nouvelle”
        </button>
      </form>

      <form method="POST" action="{{ route('artisan.demandes.updateStatus', $demande->id) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="en_cours">
        <button class="rounded-full border px-3 py-1.5 text-xs {{ in_array($status,['en_cours','en cours']) ? 'bg-blue-50 text-blue-700 border-blue-200' : 'text-gray-700 hover:bg-gray-50' }}">
          Marquer “En cours”
        </button>
      </form>

      <form method="POST" action="{{ route('artisan.demandes.updateStatus', $demande->id) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="terminee">
        <button class="rounded-full border px-3 py-1.5 text-xs {{ $status==='terminee' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'text-gray-700 hover:bg-gray-50' }}">
          Marquer “Terminée”
        </button>
      </form>
    </div>
  </div>
@endsection
