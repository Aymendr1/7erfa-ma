@extends('artisan.layouts.app')
@php use Illuminate\Support\Facades\Route; @endphp
@section('title','Mes services')
@section('page_title','Mes services')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
  @php $fmtPrice = fn($p) => is_null($p) ? '—' : number_format($p, 0, ',', ' ').' MAD'; @endphp

  <div class="mb-5">
    <form method="GET"
          class="flex flex-wrap items-end gap-3 justify-between bg-white p-4 rounded-2xl shadow-sm ring-1 ring-gray-100">
      <div class="flex flex-wrap items-end gap-3">
        <div>
          <label class="block text-xs text-gray-500 mb-1">Recherche</label>
          <div class="relative">
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" autocomplete="off"
                   placeholder="Titre, description…"
                   class="w-72 rounded-full border-gray-300 pl-10 pr-4 py-2 text-sm focus:border-blue-400 focus:ring-blue-400">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
              <path d="M21 21l-4.3-4.3" stroke-width="2" stroke-linecap="round"></path>
            </svg>
          </div>
        </div>

        <div>
          <label class="block text-xs text-gray-500 mb-1">Catégorie</label>
          <select name="category"
                  class="rounded-full border-gray-300 px-3 py-2 text-sm focus:border-blue-400 focus:ring-blue-400">
            <option value="">Toutes</option>
            @foreach($categories as $c)
              <option value="{{ $c->id }}" @selected(($filters['cat'] ?? request('category')) == $c->id)>{{ $c->nom }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-xs text-gray-500 mb-1">Prix min</label>
          <input type="number" name="price_min" value="{{ $filters['pmin'] ?? '' }}"
                 class="w-28 rounded-full border-gray-300 px-3 py-2 text-sm focus:border-blue-400 focus:ring-blue-400">
        </div>

        <div>
          <label class="block text-xs text-gray-500 mb-1">Prix max</label>
          <input type="number" name="price_max" value="{{ $filters['pmax'] ?? '' }}"
                 class="w-28 rounded-full border-gray-300 px-3 py-2 text-sm focus:border-blue-400 focus:ring-blue-400">
        </div>

        <div>
          <label class="block text-xs text-gray-500 mb-1">Tri</label>
          <select name="sort"
                  class="rounded-full border-gray-300 px-3 py-2 text-sm focus:border-blue-400 focus:ring-blue-400">
            <option value="recent"     @selected(($filters['sort'] ?? '')==='recent')>Plus récents</option>
            <option value="price_asc"  @selected(($filters['sort'] ?? '')==='price_asc')>Prix ↑</option>
            <option value="price_desc" @selected(($filters['sort'] ?? '')==='price_desc')>Prix ↓</option>
          </select>
        </div>
      </div>

      <div class="flex items-center gap-2 ml-auto">
        <button class="h-9 rounded-full bg-blue-600 px-5 text-white text-sm font-medium hover:bg-blue-700 transition">
          Filtrer
        </button>

        <a href="{{ route('artisan.services.index') }}"
           class="h-9 inline-flex items-center rounded-full border px-3 text-sm hover:bg-gray-50 transition">
          Réinitialiser
        </a>

        <a href="{{ route('artisan.services.create') }}"
           class="h-9 inline-flex items-center rounded-full bg-blue-400 px-4 text-white shadow-sm hover:bg-blue-700 transition">
          Nouveau service
        </a>
      </div>
    </form>
  </div>

  <div class="hidden md:block bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50 text-xs uppercase text-gray-600">
        <tr>
          <th class="px-4 py-3 text-left">#</th>
          <th class="px-4 py-3 text-left">Titre</th>
          <th class="px-4 py-3 text-left">Catégorie</th>
          <th class="px-4 py-3 text-left">Prix</th>
          <th class="px-4 py-3 text-left">Photos</th>
          <th class="px-4 py-3 text-left">Créé le</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        @forelse($services as $s)
          @php $photos = ($s->image ? 1 : 0) + ($s->images_count ?? 0); @endphp
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-gray-500">#{{ $s->id }}</td>
            <td class="px-4 py-3 font-medium text-gray-900">{{ $s->titre }}</td>
            <td class="px-4 py-3 text-gray-700">{{ optional($s->category)->nom ?? '—' }}</td>
            <td class="px-4 py-3">{{ $fmtPrice($s->prix) }}</td>
            <td class="px-4 py-3">{{ $photos }}</td>
            <td class="px-4 py-3 text-gray-600">{{ optional($s->created_at)->format('d/m/Y H:i') }}</td>
            <td class="px-4 py-3 text-right">
              <div class="inline-flex items-center gap-2">
                <a href="{{ route('artisan.services.edit', $s->id) }}"
                   class="inline-flex items-center rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                  Modifier
                </a>
                <form method="POST" action="{{ route('artisan.services.destroy', $s->id) }}"
                      onsubmit="return confirm('Supprimer ce service ?')">
                  @csrf @method('DELETE')
                  <button class="inline-flex items-center rounded-full border border-rose-200 bg-white px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-50">
                    Supprimer
                  </button>
                </form>
                @if(Route::has('services.show'))
                  <a href="{{ route('services.show', $s->id) }}"
                     class="inline-flex items-center rounded-full border border-blue-200 bg-white px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50">
                    Voir
                  </a>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="px-4 py-12">
              <div class="flex flex-col items-center justify-center text-center">
                <div class="mb-3 h-10 w-10 rounded-full bg-blue-50 flex items-center justify-center">
                  <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M3 7h18M5 7v10a2 2 0 002 2h10a2 2 0 002-2V7" stroke-width="2"/>
                    <path d="M9 7V5a3 3 0 013-3h0a3 3 0 013 3v2" stroke-width="2"/>
                  </svg>
                </div>
                <p class="text-sm text-gray-700 font-medium">Aucun service trouvé</p>
                <p class="text-xs text-gray-500">Créez votre premier service pour qu’il apparaisse ici.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Cartes Mobile --}}
  <div class="md:hidden space-y-3">
    @forelse($services as $s)
      @php $photos = ($s->image ? 1 : 0) + ($s->images_count ?? 0); @endphp
      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-4">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <p class="text-sm font-semibold text-gray-900 truncate">#{{ $s->id }} · {{ $s->titre }}</p>
            <p class="text-xs text-gray-600">
              {{ optional($s->category)->nom ?? '—' }} • {{ $fmtPrice($s->prix) }} • {{ $photos }} photos
            </p>
          </div>
          <span class="text-xs text-gray-500">{{ optional($s->created_at)->format('d/m/Y H:i') }}</span>
        </div>

        <div class="mt-3 flex items-center gap-2">
          <a href="{{ route('artisan.services.edit', $s->id) }}"
             class="rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-medium text-gray-700 hover:bg-gray-50">
            Modifier
          </a>
          <form method="POST" action="{{ route('artisan.services.destroy', $s->id) }}"
                onsubmit="return confirm('Supprimer ce service ?')">
            @csrf @method('DELETE')
            <button class="rounded-full border border-rose-200 bg-white px-3 py-1.5 text-[11px] font-medium text-rose-700 hover:bg-rose-50">
              Supprimer
            </button>
          </form>
          @if(Route::has('services.show'))
            <a href="{{ route('services.show', $s->id) }}"
               class="ml-auto inline-flex items-center rounded-full border border-blue-200 bg-white px-3 py-1.5 text-[11px] font-medium text-blue-700 hover:bg-blue-50">
              Voir
            </a>
          @endif
        </div>
      </div>
    @empty
      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6 text-center">
        <p class="text-sm text-gray-700 font-medium">Aucun service.</p>
        <p class="text-xs text-gray-500">Essayez d’ajuster les filtres ou créez un nouveau service.</p>
      </div>
    @endforelse
  </div>

  <div class="mt-4">{{ $services->links() }}</div>

  {{-- Popup feedback --}}
<div id="serviceModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Succès</div>
    <div class="cm-body" id="serviceModalText">Action effectuée.</div>
    <button type="button" id="serviceModalClose" class="cm-btn">OK</button>
  </div>
</div>

@endsection
@push('scripts')
<script>
(function () {
  const modal = document.getElementById('serviceModal');
  if (!modal) return;
  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('serviceModalText');
  const close = document.getElementById('serviceModalClose');

  function show(){
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  const success = @json(session('success'));
  if (success) {
    // Titre sympa selon le message
    title.textContent = /supprim/i.test(success) ? 'Service supprimé' : 'Succès';
    text.textContent  = success;
    show();
  }
})();
</script>
@endpush
