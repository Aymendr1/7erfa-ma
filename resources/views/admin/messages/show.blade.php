{{-- resources/views/admin/messages/show.blade.php --}}
@extends('admin.layouts.app')
@section('title','Message — Admin')

@section('content')
@php
  // ✅ Fallbacks si le contrôleur ne fournit pas les mappings
  $nameCol  = $nameCol  ?? (property_exists($msg, 'nom')      ? 'nom'      : null);
  $emailCol = $emailCol ?? (property_exists($msg, 'email')    ? 'email'    : null);
  $phoneCol = $phoneCol ?? (property_exists($msg, 'telephone')? 'telephone': null);
  $bodyCol  = $bodyCol  ?? (property_exists($msg, 'message')  ? 'message'  : null);

  $readAtCol = $readAtCol ?? (property_exists($msg, 'read_at') ? 'read_at' : null);
  $isReadCol = $isReadCol ?? (property_exists($msg, 'is_read') ? 'is_read' : null);

  $name   = $nameCol  ? ($msg->{$nameCol}  ?? '—') : '—';
  $email  = $emailCol ? ($msg->{$emailCol} ?? '—') : '—';
  $phone  = $phoneCol ? ($msg->{$phoneCol} ?? null) : null;
  $body   = $bodyCol  ? ($msg->{$bodyCol}  ?? '')  : '';

  // ✅ Détermine "lu" même si un seul des deux champs existe
  $isRead = false;
  if ($isReadCol !== null)     { $isRead = (int)($msg->{$isReadCol}) === 1; }
  elseif ($readAtCol !== null) { $isRead = !is_null($msg->{$readAtCol}); }

  $badgeClass = $isRead
    ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
    : 'border-amber-200 bg-amber-50 text-amber-700';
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
    <h1 class="text-3xl font-bold text-gray-900">Message #{{ $msg->id }}</h1>
    <p class="text-sm text-gray-500">Reçu le {{ optional($msg->created_at)->format('d/m/Y H:i') }}</p>
  </div>
  <div class="flex items-center gap-2">
    <a href="{{ route('admin.messages.index') }}"
       class="inline-flex items-center rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
      ← Retour
    </a>

    <form method="POST" action="{{ route('admin.messages.toggle', $msg->id) }}">
      @csrf
      <button type="submit"
              class="inline-flex items-center rounded-full border border-blue-200 bg-white px-4 py-2 text-sm font-medium text-blue-700 hover:bg-blue-50">
        {{ $isRead ? 'Marquer non lu' : 'Marquer lu' }}
      </button>
    </form>

    <form method="POST" action="{{ route('admin.messages.destroy', $msg->id) }}"
          onsubmit="return confirm('Supprimer ce message ?');">
      @csrf @method('DELETE')
      <button type="submit"
              class="inline-flex items-center rounded-full border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
        Supprimer
      </button>
    </form>
  </div>
</div>

{{-- Carte infos expéditeur --}}
<div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm mb-6">
  <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
    <div class="text-gray-900 font-semibold">{{ $name }}</div>
    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badgeClass }}">
      {{ $isRead ? 'Lu' : 'Non lu' }}
    </span>
  </div>
  <div class="grid grid-cols-1 gap-4 px-5 py-5 sm:grid-cols-2 lg:grid-cols-3">
    <div>
      <div class="text-xs text-gray-500 uppercase">Email</div>
      <div class="text-gray-900">{{ $email }}</div>
    </div>
    @if($phone)
      <div>
        <div class="text-xs text-gray-500 uppercase">Téléphone</div>
        <div class="text-gray-900">{{ $phone }}</div>
      </div>
    @endif
    {{-- ✅ Affiche "Lu le" si read_at est présent OU mappé --}}
    @php
      $readAtVal = $readAtCol ? ($msg->{$readAtCol} ?? null) : null;
    @endphp
    @if($readAtVal)
      <div>
        <div class="text-xs text-gray-500 uppercase">Lu le</div>
        <div class="text-gray-900">
          {{ $readAtVal instanceof \Illuminate\Support\Carbon ? $readAtVal->format('d/m/Y H:i') : \Illuminate\Support\Carbon::parse($readAtVal)->format('d/m/Y H:i') }}
        </div>
      </div>
    @endif
  </div>
</div>

{{-- Contenu du message --}}
<div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
  <div class="border-b border-gray-100 px-5 py-4">
    <div class="text-sm text-gray-500">Contenu du message</div>
  </div>
  <div class="px-5 py-5">
    <div class="whitespace-pre-line leading-relaxed text-gray-900">
      {{ $body }}
    </div>
  </div>
</div>
@endsection