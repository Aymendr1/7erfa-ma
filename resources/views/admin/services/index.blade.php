{{-- resources/views/admin/services/index.blade.php --}}
@extends('admin.layouts.app')
@section('title','Services — Admin')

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
    $canCreate  = R::has('admin.services.create');
    $canEdit    = R::has('admin.services.edit');
    $canDestroy = R::has('admin.services.destroy');
    $count      = method_exists($services,'total') ? $services->total() : $services->count();
  @endphp

  {{-- Header / Toolbar --}}
  <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Services</h1>
      <p class="text-sm text-gray-500">Gérez les services affichés sur 7erfa.</p>
    </div>

    <div class="flex w-full gap-2 sm:w-auto">
      {{-- Search --}}
      <form method="GET" action="{{ route('admin.services.index') }}" class="flex-1 sm:w-80">
        <div class="relative">
          <input
            type="text" name="q" value="{{ request('q') }}"
            placeholder="Rechercher un service…"
            class="w-full rounded-full border border-gray-200 bg-white py-2.5 pl-10 pr-10 text-sm shadow-sm
                   focus:border-blue-500 focus:ring-2 focus:ring-blue-500" />
          <svg class="pointer-events-none absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>
          </svg>
          @if(request('q'))
            <a href="{{ route('admin.services.index') }}"
               class="absolute right-2 top-2 inline-flex rounded-full border border-gray-200 bg-white px-2 py-1 text-[11px] text-gray-600 hover:bg-gray-50">
              Reset
            </a>
          @endif
        </div>
      </form>

      @if($canCreate)
        <a href="{{ route('admin.services.create') }}"
           class="inline-flex items-center rounded-full bg-blue-400 px-5 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
          Nouveau
        </a>
      @endif
    </div>
  </div>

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

  {{-- Table Card --}}
  <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
      <div class="text-sm text-gray-500">
        @if($count) {{ $count }} service(s) @else Aucun service pour le moment @endif
        @if(request('q')) • <span class="italic">filtre: “{{ request('q') }}”</span> @endif
      </div>
      @if(method_exists($services,'currentPage'))
        <div class="text-xs text-gray-400">Page {{ $services->currentPage() }} / {{ $services->lastPage() }}</div>
      @endif
    </div>

    @if($count)
      {{-- Desktop table --}}
      <div class="hidden md:block overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="sticky top-0 z-10 bg-gray-50 text-gray-600">
            <tr>
              <th class="px-5 py-3 text-left w-20">#</th>
              <th class="px-5 py-3 text-left">Titre</th>
              <th class="px-5 py-3 text-left w-44">Créé le</th>
              <th class="px-5 py-3 text-right w-56">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach($services as $s)
              @php
                $title      = $s->titre ?? $s->nom ?? $s->name ?? '—';
                $publicShow = route('services.show', $s->id);
              @endphp
              <tr class="hover:bg-gray-50/60">
                <td class="px-5 py-3 text-gray-500">#{{ $s->id }}</td>
                <td class="px-5 py-3">
                  <div class="font-medium text-gray-900">{{ $title }}</div>
                  @if(!empty($s->description))
                    <div class="text-xs text-gray-500 truncate max-w-[520px]">{{ $s->description }}</div>
                  @endif
                </td>
                <td class="px-5 py-3">
                  <div class="text-gray-700">{{ optional($s->created_at)->format('d/m/Y') ?: '—' }}</div>
                  @if($s->created_at)
                    <div class="text-[11px] text-gray-400">{{ $s->created_at->diffForHumans() }}</div>
                  @endif
                </td>
                <td class="px-5 py-3">
                  <div class="flex items-center justify-end gap-2">
                    <a href="{{ $publicShow }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-3 py-1.5
                              text-xs font-medium text-gray-700 hover:bg-gray-50">
                      Voir (public)
                    </a>

                    @if($canEdit)
                      <a href="{{ route('admin.services.edit', $s->id) }}"
                         class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-white px-3 py-1.5
                                text-xs font-medium text-blue-700 hover:bg-blue-50">
                        Éditer
                      </a>
                    @endif

                    @if($canDestroy)
                      <form method="POST" action="{{ route('admin.services.destroy', $s->id) }}"
                            onsubmit="return confirm('Supprimer ce service ? Cette action est irréversible.');">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-white px-3 py-1.5
                                       text-xs font-medium text-red-600 hover:bg-red-50">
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
        @foreach($services as $s)
          @php
            $title      = $s->titre ?? $s->nom ?? $s->name ?? '—';
            $publicShow = route('services.show', $s->id);
          @endphp
          <div class="p-4">
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <div class="text-sm text-gray-500">#{{ $s->id }}</div>
                <div class="font-semibold text-gray-900">{{ $title }}</div>
                @if(!empty($s->description))
                  <div class="text-xs text-gray-500 truncate">{{ $s->description }}</div>
                @endif
                <div class="mt-1 text-xs text-gray-400">
                  {{ optional($s->created_at)->format('d/m/Y') }}
                  @if($s->created_at) • {{ $s->created_at->diffForHumans() }} @endif
                </div>
              </div>
              <div class="shrink-0 flex items-center gap-2">
                <a href="{{ $publicShow }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-3 py-1.5
                          text-xs font-medium text-gray-700 hover:bg-gray-50">
                  Voir (public)
                </a>
                @if($canDestroy)
                  <form method="POST" action="{{ route('admin.services.destroy', $s->id) }}"
                        onsubmit="return confirm('Supprimer ce service ?');">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-white px-3 py-1.5
                                   text-xs font-medium text-red-600 hover:bg-red-50">
                      Supprimer
                    </button>
                  </form>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>

      {{-- Pagination --}}
      @if(method_exists($services,'links'))
        <div class="px-5 py-4 border-t border-gray-100">
          {{ $services->appends(['q'=>request('q')])->links() }}
        </div>
      @endif
    @else
      {{-- Empty state --}}
      <div class="px-6 py-16 text-center">
        <div class="mx-auto mb-4 h-12 w-12 rounded-full bg-gray-100 p-2 text-gray-400">
          <svg class="h-full w-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v8m-4-4h8M21 12A9 9 0 113 12a9 9 0 0118 0z"/>
          </svg>
        </div>
        <p class="text-sm text-gray-500">Aucun service pour le moment.</p>
        @if($canCreate)
          <a href="{{ route('admin.services.create') }}"
             class="mt-3 inline-flex items-center rounded-full bg-blue-400 px-5 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
            Ajouter un service
          </a>
        @endif
      </div>
    @endif
  </div>

  {{-- Popup services --}}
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
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('serviceModal');
  if (!modal) return;

  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('serviceModalText');
  const close = document.getElementById('serviceModalClose');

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
    if (m.includes('supprim'))          show('Service supprimé', okMsg);
    else if (m.includes('créé') || m.includes('crée')) show('Service créé', okMsg);
    else if (m.includes('mis') && m.includes('jour'))  show('Service mis à jour', okMsg);
    else                                    show('Succès', okMsg);
    return;
  }
  if (koMsg){ show('Erreur', koMsg); return; }
  if (errs && errs.length){ show('Erreurs', errs); }
});
</script>
@endpush

