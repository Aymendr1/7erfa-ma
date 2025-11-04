{{-- resources/views/admin/demandes/index.blade.php --}}
@extends('admin.layouts.app')
@section('title','Demandes — Admin')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
@php
  use Illuminate\Support\Facades\Route as R;

  $canDestroy = R::has('admin.demandes.destroy');
  $count      = method_exists($demandes,'total') ? $demandes->total() : $demandes->count();

  // Couleurs des badges selon le statut
  $badge = function($txt) {
    $s = strtolower((string)$txt);
    return match (true) {
      str_contains($s,'en_cours')         => 'border-blue-200 bg-blue-50 text-blue-700',
      str_contains($s,'terminee')         => 'border-emerald-200 bg-emerald-50 text-emerald-700',
      str_contains($s,'nouvelle')         => 'border-amber-200 bg-amber-50 text-amber-700',
      str_contains($s,'annulee')          => 'border-red-200 bg-red-50 text-red-700',
      default                              => 'border-gray-200 bg-gray-50 text-gray-700',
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
    <h1 class="text-3xl font-bold text-gray-900">Demandes</h1>
    <p class="text-sm text-gray-500">Gérez les demandes reçues.</p>
  </div>

  <form method="GET" action="{{ route('admin.demandes.index') }}" class="flex w-full flex-wrap gap-2 sm:w-auto sm:flex-nowrap">
    {{-- Statut --}}
    <select name="s"
            class="rounded-full border border-gray-200 bg-white py-2.5 px-3 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
      <option value="">-- Statut --</option>
      @foreach(($statusOptions ?? ['nouvelle'=>'Nouvelle','en_cours'=>'En cours','terminee'=>'Terminée','annulee'=>'Annulée']) as $k=>$label)
        <option value="{{ $k }}" @selected(request('s')===$k)>{{ $label }}</option>
      @endforeach
    </select>

    {{-- Client ID --}}
    <input type="number" name="client" value="{{ request('client') }}"
           placeholder="Client ID"
           class="w-28 rounded-full border border-gray-200 bg-white py-2.5 px-3 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500"/>

    {{-- Artisan ID --}}
    <input type="number" name="artisan" value="{{ request('artisan') }}"
           placeholder="Artisan ID"
           class="w-28 rounded-full border border-gray-200 bg-white py-2.5 px-3 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500"/>

    {{-- Search --}}
    <div class="relative flex-1 sm:w-80">
      <input type="text" name="q" value="{{ request('q') }}"
             placeholder="Recherche… (service, description, email, nom…)"
             class="w-full rounded-full border border-gray-200 bg-white py-2.5 pl-10 pr-10 text-sm shadow-sm
                    focus:border-blue-500 focus:ring-2 focus:ring-blue-500"/>
      <svg class="pointer-events-none absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>
      </svg>
      @if(request('q') || request('s') || request('client') || request('artisan'))
        <a href="{{ route('admin.demandes.index') }}"
           class="absolute right-2 top-2 inline-flex rounded-full border border-gray-200 bg-white px-2 py-1 text-[11px] text-gray-600 hover:bg-gray-50">
          Reset
        </a>
      @endif
    </div>

    <button class="hidden sm:inline-flex rounded-full bg-blue-400 px-5 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
      Filtrer
    </button>
  </form>
</div>

{{-- Stats rapides --}}
@if(!empty($stats))
  <div class="mb-4 grid grid-cols-2 gap-2 md:grid-cols-5">
    <div class="rounded-xl border border-gray-100 bg-white px-4 py-3 text-sm">Total <b>{{ $stats['total'] ?? 0 }}</b></div>
    <div class="rounded-xl border border-gray-100 bg-white px-4 py-3 text-sm">Nouvelles <b>{{ $stats['nouvelles'] ?? 0 }}</b></div>
    <div class="rounded-xl border border-gray-100 bg-white px-4 py-3 text-sm">En cours <b>{{ $stats['en_cours'] ?? 0 }}</b></div>
    <div class="rounded-xl border border-gray-100 bg-white px-4 py-3 text-sm">Terminées <b>{{ $stats['terminees'] ?? 0 }}</b></div>
    <div class="rounded-xl border border-gray-100 bg-white px-4 py-3 text-sm">Annulées <b>{{ $stats['annulees'] ?? 0 }}</b></div>
  </div>
@endif

{{-- Table Card --}}
<div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
  <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
    <div class="text-sm text-gray-500">
      @if($count) {{ $count }} demande(s) @else Aucune demande pour le moment @endif
      @if(request('q')) • <span class="italic">filtre: “{{ request('q') }}”</span> @endif
      @if(request('s')) • <span class="italic">statut: “{{ request('s') }}”</span> @endif
      @if(request('client')) • <span class="italic">client: #{{ request('client') }}</span> @endif
      @if(request('artisan')) • <span class="italic">artisan: #{{ request('artisan') }}</span> @endif
    </div>
    @if(method_exists($demandes,'currentPage'))
      <div class="text-xs text-gray-400">Page {{ $demandes->currentPage() }} / {{ $demandes->lastPage() }}</div>
    @endif
  </div>

  @if($count)
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="sticky top-0 z-10 bg-gray-50 text-gray-600">
          <tr>
            <th class="w-16 px-5 py-3 text-left">#</th>
            <th class="px-5 py-3 text-left">Client</th>
            <th class="px-5 py-3 text-left">Artisan</th>
            <th class="px-5 py-3 text-left">Service</th>
            <th class="w-36 px-5 py-3 text-left">Statut</th>
            <th class="w-40 px-5 py-3 text-left">Créée le</th>
            <th class="w-48 px-5 py-3 text-right">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @foreach($demandes as $d)
            @php
              $clientName  = trim(($d->client->prenom ?? '').' '.($d->client->nom ?? '')) ?: '—';
              $clientEmail = $d->client->email ?? null;

              $artisanName  = trim(($d->artisan->prenom ?? '').' '.($d->artisan->nom ?? '')) ?: '—';
              $artisanEmail = $d->artisan->email ?? null;

              $serviceTitle = $d->service ?? '—';
              $st           = $d->status ?? '—';
            @endphp
            <tr class="hover:bg-gray-50/60">
              <td class="px-5 py-3 text-gray-500">#{{ $d->id }}</td>

              <td class="px-5 py-3">
                <div class="truncate font-medium text-gray-900">{{ $clientName }}</div>
                @if($clientEmail)
                  <div class="max-w-[320px] truncate text-xs text-gray-500">{{ $clientEmail }}</div>
                @endif
              </td>

              <td class="px-5 py-3">
                <div class="truncate text-gray-900">{{ $artisanName }}</div>
                @if($artisanEmail)
                  <div class="max-w-[320px] truncate text-xs text-gray-500">{{ $artisanEmail }}</div>
                @endif
              </td>

              <td class="px-5 py-3 truncate text-gray-700">{{ $serviceTitle }}</td>

              <td class="px-5 py-3">
                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badge($st) }}">
                  {{ $d->status_label ?? ucfirst($st) }}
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
                  <a href="{{ route('admin.demandes.show', $d->id) }}"
                     class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    Voir
                  </a>
                  @if($canDestroy)
                    <form method="POST" action="{{ route('admin.demandes.destroy', $d->id) }}"
                          onsubmit="return confirm('Supprimer cette demande ?');">
                      @csrf @method('DELETE')
                      <button type="submit"
                              class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                        Supprimer
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="border-t border-gray-100 px-5 py-4">
      {{ $demandes->appends([
          'q'=>request('q'),
          's'=>request('s'),
          'client'=>request('client'),
          'artisan'=>request('artisan'),
      ])->links() }}
    </div>
  @else
    {{-- Empty state --}}
    <div class="px-6 py-16 text-center">
      <div class="mx-auto mb-4 h-12 w-12 rounded-full bg-gray-100 p-2 text-gray-400">
        <svg class="h-full w-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v8m-4-4h8M21 12A9 9 0 113 12a9 9 0 0118 0z"/>
        </svg>
      </div>
      <p class="text-sm text-gray-500">Aucune demande pour le moment.</p>
    </div>
  @endif
</div>

{{-- Popup demandes --}}
<div id="demandesModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Succès</div>
    <div class="cm-body" id="demandesModalText">Action effectuée.</div>
    <button type="button" id="demandesModalClose" class="cm-btn">OK</button>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('demandesModal');
  if (!modal) return;

  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('demandesModalText');
  const close = document.getElementById('demandesModalClose');

  function show(t, msg){
    title.textContent = t || 'Succès';
    if (Array.isArray(msg)){
      text.innerHTML = '<ul style="margin:0 0 0 18px;padding:0">' + msg.map(e=>`<li>${e}</li>`).join('') + '</ul>';
    } else {
      text.textContent = msg || 'Action effectuée.';
    }
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  const okMsg = @json(session('success'));
  const koMsg = @json(session('error'));
  const errs  = @json($errors->all());

  if (okMsg){
    const m = String(okMsg).toLowerCase();
    if (m.includes('supprim'))      show('Demande supprimée', okMsg);
    else if (m.includes('cré')||m.includes('cree')) show('Demande créée', okMsg);
    else if (m.includes('mise à jour')||m.includes('modifi')) show('Demande mise à jour', okMsg);
    else                           show('Succès', okMsg);
    return;
  }
  if (koMsg){ show('Erreur', koMsg); return; }
  if (errs && errs.length){ show('Erreurs', errs); }
});
</script>
@endpush
