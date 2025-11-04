{{-- resources/views/admin/clients/show.blade.php --}}
@extends('admin.layouts.app')
@section('title','Client — Admin')

@section('content')
@php
  $nom     = $client->name ?? $client->nom ?? '—';
  $email   = $client->email ?? '—';
  $phone   = $client->phone ?? $client->telephone ?? '—';
  $ville   = $client->ville ?? '—';
  $address = $client->address ?? '—';

  $badge = function($status) {
    $s = strtolower((string)$status);
    $map = [
      'pending'    => 'border-amber-200 bg-amber-50 text-amber-700',
      'nouvelle'   => 'border-amber-200 bg-amber-50 text-amber-700',
      'en_attente' => 'border-amber-200 bg-amber-50 text-amber-700',
      'in_progress'=> 'border-blue-200 bg-blue-50 text-blue-700',
      'processing' => 'border-blue-200 bg-blue-50 text-blue-700',
      'en_cours'   => 'border-blue-200 bg-blue-50 text-blue-700',
      'done'       => 'border-emerald-200 bg-emerald-50 text-emerald-700',
      'completed'  => 'border-emerald-200 bg-emerald-50 text-emerald-700',
      'terminee'   => 'border-emerald-200 bg-emerald-50 text-emerald-700',
      'terminée'   => 'border-emerald-200 bg-emerald-50 text-emerald-700',
    ];
    return $map[$s] ?? 'border-gray-200 bg-gray-50 text-gray-700';
  };

  $serviceTitle = function ($demande) {
    $s = $demande->service ?? null;

    // Eloquent relation loaded
    if (is_object($s)) {
      $title = $s->titre ?? $s->nom ?? $s->name ?? null;
      $id    = $s->id   ?? null;
      return $title ?: ($id ? 'Service #'.$id : '—');
    }

    // JSON/array payload
    if (is_array($s)) {
      $title = $s['titre'] ?? $s['nom'] ?? $s['name'] ?? null;
      $id    = $s['id']    ?? null;
      return $title ?: ($id ? 'Service #'.$id : '—');
    }

    // Already a string label
    if (is_string($s) && trim($s) !== '') {
      return $s;
    }

    // Fallbacks on the Demande itself
    if (!empty($demande->service_title)) return $demande->service_title;
    if (!empty($demande->service_name))  return $demande->service_name;
    if (!empty($demande->service_id))    return 'Service #'.$demande->service_id;

    return '—';
  };
@endphp

{{-- Header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Fiche client</h1>
    <p class="text-sm text-gray-500">Informations du client et ses demandes.</p>
  </div>
  <a href="{{ route('admin.clients.index') }}"
     class="inline-flex items-center rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
    ← Retour
  </a>
</div>

{{-- Infos client --}}
<div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm mb-6">
  <div class="px-5 py-4 border-b border-gray-100">
    <div class="font-semibold text-gray-900">{{ $nom }}</div>
    <div class="text-sm text-gray-500">Créé le {{ optional($client->created_at)->format('d/m/Y') }}</div>
  </div>
  <div class="px-5 py-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <div>
      <div class="text-xs font-medium text-gray-500 uppercase">Email</div>
      <div class="text-gray-800">{{ $email }}</div>
    </div>
    <div>
      <div class="text-xs font-medium text-gray-500 uppercase">Téléphone</div>
      <div class="text-gray-800">{{ $phone }}</div>
    </div>
    <div>
      <div class="text-xs font-medium text-gray-500 uppercase">Ville</div>
      <div class="text-gray-800">{{ $ville }}</div>
    </div>
    <div class="sm:col-span-2 lg:col-span-3">
      <div class="text-xs font-medium text-gray-500 uppercase">Adresse</div>
      <div class="text-gray-800">{{ $address }}</div>
    </div>
  </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
    <div class="text-xs font-medium text-gray-500 uppercase">Total demandes</div>
    <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $stats['total'] }}</div>
  </div>
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
    <div class="text-xs font-medium text-gray-500 uppercase">En attente</div>
    <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $stats['pending'] }}</div>
  </div>
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
    <div class="text-xs font-medium text-gray-500 uppercase">En cours</div>
    <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $stats['in_progress'] }}</div>
  </div>
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
    <div class="text-xs font-medium text-gray-500 uppercase">Terminées</div>
    <div class="mt-1 text-2xl font-semibold text-gray-900">{{ $stats['done'] }}</div>
  </div>
</div>

{{-- Demandes --}}
<div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
  <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
    <div class="text-sm text-gray-500">Dernières demandes</div>
    @if(method_exists($demandes,'currentPage'))
      <div class="text-xs text-gray-400">Page {{ $demandes->currentPage() }} / {{ $demandes->lastPage() }}</div>
    @endif
  </div>

  @if($demandes->count())
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="sticky top-0 z-10 bg-gray-50 text-gray-600">
          <tr>
            <th class="px-5 py-3 text-left">#</th>
            <th class="px-5 py-3 text-left">Service</th>
            <th class="px-5 py-3 text-left">Statut</th>
            <th class="px-5 py-3 text-left">Créée le</th>
            <th class="px-5 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @foreach($demandes as $d)
            @php
              $titre = $serviceTitle($d);
              $st    = $d->status ?? '—';
            @endphp
            <tr class="hover:bg-gray-50/60">
              <td class="px-5 py-3 text-gray-500">#{{ $d->id }}</td>
              <td class="px-5 py-3 text-gray-900">{{ $titre }}</td>
              <td class="px-5 py-3">
                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badge($st) }}">
                  {{ ucfirst($st) }}
                </span>
              </td>
              <td class="px-5 py-3">
                <div class="text-gray-700">{{ optional($d->created_at)->format('d/m/Y') }}</div>
                @if($d->created_at)
                  <div class="text-[11px] text-gray-400">{{ $d->created_at->diffForHumans() }}</div>
                @endif
              </td>
              <td class="px-5 py-3">
                <div class="flex items-center justify-end gap-2">
                  @if(!empty($d->service_id))
                    <a href="{{ route('services.show',$d->service_id) }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-700 hover:bg-gray-50">
                      Voir service
                    </a>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="border-t border-gray-100 px-5 py-4">
      {{ $demandes->links() }}
    </div>
  @else
    <div class="px-6 py-12 text-center text-sm text-gray-500">Aucune demande pour ce client.</div>
  @endif
</div>
@endsection