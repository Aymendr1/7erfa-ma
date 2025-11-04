{{-- resources/views/admin/demandes/show.blade.php --}}
@extends('admin.layouts.app')
@section('title','Demande — Admin')

@section('content')
@php
  // Status: $statusCol est un booléen (colonne existe ?)
  $statusVal = $statusCol ? ($demande->status ?? '—') : '—';

  // City (ta table 'demandes' n'a probablement pas 'ville', donc '—')
  $city = $cityCol ? ($demande->ville ?? '—') : '—';

  // Client: utiliser la relation chargée; fallback via $userById
  $client     = $demande->client ?? null;
  $clientName = trim(((string)($client->prenom ?? '')).' '.((string)($client->nom ?? '')));
  if ($clientName === '' && !empty($userFk) && !empty($demande->{$userFk}) && !empty($userById[$demande->{$userFk}])) {
      $clientName = $userById[$demande->{$userFk}];
  }
  if ($clientName === '') $clientName = '—';

  $clientEmail = $client->email ?? null;
  $clientPhone = $client->telephone ?? null;

  // Service title: tenter via service_id->$serviceById, sinon la colonne string 'service'
  $serviceTitle = '—';
  if (!empty($serviceFk) && !empty($demande->{$serviceFk})) {
      $sid = $demande->{$serviceFk};
      $serviceTitle = $serviceById[$sid] ?? ('Service #'.$sid);
  } elseif (!empty($demande->service)) {
      $serviceTitle = $demande->service;
  }

  // Badge de statut
  $badge = function($txt) {
    $s = strtolower((string)$txt);
    return match (true) {
      str_contains($s,'progress') || str_contains($s,'cours')   => 'border-blue-200 bg-blue-50 text-blue-700',
      str_contains($s,'done')     || str_contains($s,'term')    => 'border-emerald-200 bg-emerald-50 text-emerald-700',
      str_contains($s,'attente')  || str_contains($s,'pend')    => 'border-amber-200 bg-amber-50 text-amber-700',
      default => 'border-gray-200 bg-gray-50 text-gray-700',
    };
  };
@endphp

{{-- Flash --}}
@if(session('success'))
  <div class="mb-4 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
  </div>
@endif
@if(session('error'))
  <div class="mb-4 rounded-full border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
    {{ session('error') }}
  </div>
@endif

{{-- Header / Toolbar --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Demande #{{ $demande->id }}</h1>
    <p class="text-sm text-gray-500">Créée le {{ optional($demande->created_at)->format('d/m/Y H:i') }}</p>
  </div>
  <a href="{{ route('admin.demandes.index') }}"
     class="inline-flex items-center rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
    ← Retour
  </a>
</div>

{{-- Summary cards --}}
<div class="grid md:grid-cols-3 gap-4 mb-6">
  <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
    <div class="text-xs font-medium text-gray-500 uppercase">Client</div>
    <div class="mt-1 font-semibold text-gray-900">{{ $clientName }}</div>
    @if($clientEmail)<div class="text-sm text-gray-700">{{ $clientEmail }}</div>@endif
    @if($clientPhone)<div class="text-sm text-gray-700">{{ $clientPhone }}</div>@endif
  </div>

  <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
    <div class="text-xs font-medium text-gray-500 uppercase">Service</div>
    <div class="mt-1 font-semibold text-gray-900">{{ $serviceTitle }}</div>
    @if(!empty($serviceFk) && !empty($demande->{$serviceFk}))
      <a href="{{ route('services.show', $demande->{$serviceFk}) }}" target="_blank" rel="noopener"
         class="text-sm text-blue-600 hover:underline">Voir la fiche publique</a>
    @endif
  </div>

  <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
    <div class="text-xs font-medium text-gray-500 uppercase">Statut / Ville</div>
    <div class="mt-1">
      @if($statusCol)
        <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badge($statusVal) }}">
          {{ ucfirst($statusVal) }}
        </span>
      @else
        <span class="text-gray-600">—</span>
      @endif
    </div>
    <div class="mt-2 text-gray-900">{{ $city }}</div>
  </div>
</div>

{{-- Details --}}
<div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
  <div class="px-5 py-4 border-b border-gray-100 text-sm text-gray-500">Détails de la demande</div>
  <div class="px-5 py-5">
    <dl class="grid md:grid-cols-2 gap-6 text-sm">
      <div>
        <dt class="text-gray-500">ID</dt>
        <dd class="mt-0.5 text-gray-900 font-medium">#{{ $demande->id }}</dd>
      </div>
      <div>
        <dt class="text-gray-500">Créée le</dt>
        <dd class="mt-0.5 text-gray-900 font-medium">{{ optional($demande->created_at)->format('d/m/Y H:i') }}</dd>
      </div>

      @if(!empty($demande->description))
        <div class="md:col-span-2">
          <dt class="text-gray-500 mb-1">Description</dt>
          <dd class="text-gray-900 whitespace-pre-line">{{ $demande->description }}</dd>
        </div>
      @endif
    </dl>
  </div>
</div>
@endsection
