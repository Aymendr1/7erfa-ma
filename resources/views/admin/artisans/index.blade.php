{{-- resources/views/admin/artisans/index.blade.php --}}
@extends('admin.layouts.app')
@section('title','Artisans — Admin')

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

    $canCreate  = R::has('admin.artisans.create');
    $canEdit    = R::has('admin.artisans.edit');
    $canDestroy = R::has('admin.artisans.destroy');

    // Total items
    $count = method_exists($artisans, 'total') ? $artisans->total() : $artisans->count();

    // Helper format prix
    $fmt = fn($n) => number_format((float)$n, 0, ',', ' ');
  @endphp

  {{-- Flash --}}
  @if(session('success'))
    <div class="mb-4 rounded-xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm border border-emerald-200">
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="mb-4 rounded-xl bg-rose-50 text-rose-800 px-4 py-3 text-sm border border-rose-200">
      {{ session('error') }}
    </div>
  @endif

  {{-- Header --}}
  <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
    <div>
      <h2 class="text-2xl font-semibold text-gray-900">Artisans</h2>
      <p class="text-sm text-gray-500">Gérez les artisans de 7erfa.</p>
    </div>

    <div class="flex items-center gap-3 w-full md:w-auto">
      {{-- Recherche --}}
      <form method="GET" action="{{ route('admin.artisans.index') }}" class="flex-1 md:w-72">
        <label class="relative block">
          <span class="sr-only">Rechercher</span>
          <span class="absolute inset-y-0 left-0 flex items-center pl-3">
            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
            </svg>
          </span>
          <input type="text" name="q" value="{{ request('q') }}" placeholder="Nom d’entreprise, catégorie, ville…"
                 class="w-full rounded-full border border-gray-200 pl-10 pr-9 py-2 text-sm bg-white
                        focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
          @if(request('q'))
            <a href="{{ route('admin.artisans.index', collect(request()->except('q'))->all()) }}"
               class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
               title="Réinitialiser">✕</a>
          @endif
        </label>
      </form>

      @if($canCreate)
        <a href="{{ route('admin.artisans.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Nouvel artisan
        </a>
      @endif
    </div>
  </div>

  {{-- Table/Card --}}
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
      <div class="text-sm text-gray-500">
        @if($count) {{ $count }} artisan(s) @else Aucun artisan pour le moment @endif
        @if(request('q')) • <span class="italic">filtre: “{{ request('q') }}”</span> @endif
      </div>
      @if(method_exists($artisans, 'total') && method_exists($artisans, 'currentPage'))
        <div class="text-xs text-gray-400">
          Page {{ $artisans->currentPage() }} / {{ $artisans->lastPage() }}
        </div>
      @endif
    </div>

    @if($count)
      {{-- Desktop table --}}
      <div class="hidden md:block overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-600 uppercase text-xs sticky top-0 z-10">
            <tr>
              <th class="px-5 py-3 text-left font-semibold">#</th>
              <th class="px-5 py-3 text-left font-semibold">Artisan</th>
              <th class="px-5 py-3 text-left font-semibold">Catégorie</th>
              <th class="px-5 py-3 text-left font-semibold">Ville</th>
              <th class="px-5 py-3 text-left font-semibold">Tarifs</th>
              <th class="px-5 py-3 text-left font-semibold">Inscrit le</th>
              <th class="px-5 py-3 text-right font-semibold">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach($artisans as $a)
              @php
                $name   = $a->company_name ?: '—';
                $cat    = $a->category ?: '—';
                $ville  = $a->ville ?: '—';
                $tarif  = (!is_null($a->price_min) || !is_null($a->price_max))
                          ? trim(($a->price_min!==null ? $fmt($a->price_min) : '—').' - '.($a->price_max!==null ? $fmt($a->price_max) : '—')).' MAD'
                          : '—';
                $publicShow = route('artisans.show', $a->id);
                $img = $a->image;
                if ($img && !str_starts_with($img,'http')) {
                  $img = asset('storage/'.$img);
                }
                $img = $img ?: asset('images/placeholder-service.jpg');
              @endphp
              <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-3 text-gray-500">#{{ $a->id }}</td>

                <td class="px-5 py-3">
                  <div class="flex items-start gap-3">
                    <img src="{{ $img }}" alt="" class="w-10 h-10 rounded-xl object-cover bg-gray-100">
                    <div class="min-w-0">
                      <div class="font-medium text-gray-900 truncate">{{ $name }}</div>
                      @if(!empty($a->description))
                        <div class="text-xs text-gray-500 truncate max-w-[520px]">{{ $a->description }}</div>
                      @endif
                    </div>
                  </div>
                </td>

                <td class="px-5 py-3">
                  <span class="inline-flex items-center rounded-full bg-blue-50 text-blue-700 border border-blue-100 px-2 py-0.5 text-xs">
                    {{ $cat }}
                  </span>
                </td>

                <td class="px-5 py-3 text-gray-700">{{ $ville }}</td>
                <td class="px-5 py-3 text-gray-700">{{ $tarif }}</td>

                <td class="px-5 py-3">
                  <div class="text-gray-700">{{ optional($a->created_at)->format('d/m/Y') }}</div>
                  @if($a->created_at)
                    <div class="text-[11px] text-gray-400">{{ $a->created_at->diffForHumans() }}</div>
                  @endif
                </td>

                {{-- Actions --}}
                <td class="px-5 py-3">
                  <div class="flex items-center justify-end gap-2">
                    <a href="{{ $publicShow }}" target="_blank"
                       class="inline-flex items-center gap-1 rounded-full border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                      Voir
                    </a>
                    @if($canEdit)
                      <a href="{{ route('admin.artisans.edit', $a->id) }}"
                         class="inline-flex items-center gap-1 rounded-full border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50">
                        Éditer
                      </a>
                    @endif
                    @if($canDestroy)
                      <form method="POST" action="{{ route('admin.artisans.destroy', $a->id) }}"
                            onsubmit="return confirm('Supprimer « {{ $a->company_name ?: 'cet artisan' }} » ?');">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1 rounded-full border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-50">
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

      {{-- Mobile list --}}
      <div class="md:hidden divide-y divide-gray-100">
        @foreach($artisans as $a)
          @php
            $name   = $a->company_name ?: '—';
            $cat    = $a->category ?: '—';
            $ville  = $a->ville ?: '—';
            $tarif  = (!is_null($a->price_min) || !is_null($a->price_max))
                      ? trim(($a->price_min!==null ? $fmt($a->price_min) : '—').' - '.($a->price_max!==null ? $fmt($a->price_max) : '—')).' MAD'
                      : '—';
            $publicShow = route('artisans.show', $a->id);
            $img = $a->image;
            if ($img && !str_starts_with($img,'http')) $img = asset('storage/'.$img);
            $img = $img ?: asset('images/placeholder-service.jpg');
          @endphp
          <div class="p-4">
            <div class="flex items-start justify-between gap-3">
              <div class="flex items-start gap-3 min-w-0">
                <img src="{{ $img }}" alt="" class="w-10 h-10 rounded-xl object-cover bg-gray-100">
                <div class="min-w-0">
                  <div class="font-semibold text-gray-900 truncate">{{ $name }}</div>
                  <div class="text-xs text-gray-500">{{ $cat }} • {{ $ville }}</div>
                  <div class="text-xs text-gray-500">Tarifs : {{ $tarif }}</div>
                  <div class="mt-1 text-xs text-gray-400">
                    {{ optional($a->created_at)->format('d/m/Y') }}
                    @if($a->created_at) • {{ $a->created_at->diffForHumans() }} @endif
                  </div>
                </div>
              </div>
              <div class="shrink-0 flex items-center gap-2">
                <a href="{{ $publicShow }}" target="_blank"
                   class="inline-flex items-center gap-1 rounded-full border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Voir</a>
                @if($canEdit)
                  <a href="{{ route('admin.artisans.edit', $a->id) }}"
                     class="inline-flex items-center gap-1 rounded-full border border-blue-200 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50">Éditer</a>
                @endif
                @if($canDestroy)
                  <form method="POST" action="{{ route('admin.artisans.destroy', $a->id) }}" onsubmit="return confirm('Supprimer cet artisan ?');">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1 rounded-full border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-50">Supprimer</button>
                  </form>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>

      {{-- Pagination --}}
      @if(method_exists($artisans, 'links'))
        <div class="px-5 py-4 border-t border-gray-100">
          {{ $artisans->appends(['q'=>request('q')])->links() }}
        </div>
      @endif
    @else
      {{-- Empty state --}}
      <div class="px-6 py-16 text-center">
        <div class="mx-auto mb-4 h-12 w-12 rounded-full bg-blue-50 flex items-center justify-center">
          <svg class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7H7a2 2 0 00-2 2v8"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 012-2h8"/>
          </svg>
        </div>
        <p class="text-gray-800 font-medium">Aucun artisan trouvé</p>
        <p class="text-gray-500 text-sm">Ajoutez un artisan pour commencer.</p>
        @if($canCreate)
          <a href="{{ route('admin.artisans.create') }}"
             class="mt-4 inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
            Nouvel artisan
          </a>
        @endif
      </div>
    @endif
  </div>

  {{-- Popup artisans --}}
<div id="artisanModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Succès</div>
    <div class="cm-body" id="artisanModalText">Action effectuée.</div>
    <button type="button" id="artisanModalClose" class="cm-btn">OK</button>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('artisanModal');
  if (!modal) return;

  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('artisanModalText');
  const close = document.getElementById('artisanModalClose');

  function show(t, msg){
    title.textContent = t || 'Succès';
    if (Array.isArray(msg)) {
      text.innerHTML = '<ul style="margin:0 0 0 18px;padding:0">' + msg.map(e=>`<li>${e}</li>`).join('') + '</ul>';
    } else {
      text.textContent = msg || 'Action effectuée.';
    }
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  // Récupère les flashs envoyés par le contrôleur (on ne touche pas à ton HTML)
  const okMsg = @json(session('success'));
  const koMsg = @json(session('error'));
  const errs  = @json($errors->all());

  if (okMsg) {
    const m = String(okMsg).toLowerCase();
    if (m.includes('supprim'))      show('Artisan supprimé', okMsg);
    else if (m.includes('cré'))     show('Artisan créé', okMsg);
    else if (m.includes('mis') && m.includes('jour')) show('Artisan mis à jour', okMsg);
    else                            show('Succès', okMsg);
    return;
  }

  if (koMsg)   { show('Erreur', koMsg); return; }
  if (errs && errs.length) { show('Erreurs', errs); }
});
</script>
@endpush
