@extends('artisan.layouts.app')

@section('title', 'Missions — Espace Artisan')
@section('page_title', 'Missions')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
<div class="max-w-7xl mx-auto p-4 md:p-6">

  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Missions</h1>

    <a href="{{ route('artisan.missions.create') }}"
       class="inline-flex items-center rounded-full bg-blue-600 px-4 py-2 text-white text-sm font-medium hover:bg-blue-700">
      Nouvelle mission
    </a>
  </div>

  {{-- Flash messages (supporte ok/success et ko/error) --}}
  @php
    $flashOk   = session('ok') ?? session('success');
    $flashKo   = session('ko') ?? session('error');
  @endphp


  {{-- ===== Barre filtres / recherche ===== --}}
  @php
    $statuses   = $statuses   ?? ['pending','accepted','in_progress','paused','completed','cancelled'];
    $priorities = $priorities ?? ['low','normal','high','urgent'];
  @endphp

  <form method="GET" action="{{ route('artisan.missions.index') }}" class="mb-4">
    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-4">
      <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
        <div>
          <label class="block text-xs text-gray-500 mb-1">Recherche</label>
          <input type="text" name="q" value="{{ request('q') }}"
                 class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm"
                 placeholder="Titre, ville, client…">
        </div>

        <div>
          <label class="block text-xs text-gray-500 mb-1">Statut</label>
          <select name="status" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
            <option value="">— Tous —</option>
            @foreach($statuses as $s)
              <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-xs text-gray-500 mb-1">Priorité</label>
          <select name="priority" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
            <option value="">— Toutes —</option>
            @foreach($priorities as $p)
              <option value="{{ $p }}" @selected(request('priority')===$p)>{{ $p }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-xs text-gray-500 mb-1">Trier par</label>
          <select name="sort" class="w-full rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
            <option value="" @selected(request('sort')==='')>Création ↓ (récent)</option>
            <option value="-created_at" @selected(request('sort')==='-created_at')>Création ↓ (récent)</option>
            <option value="created_at"  @selected(request('sort')==='created_at')>Création ↑ (ancien)</option>
            <option value="due_at"      @selected(request('sort')==='due_at')>Échéance ↑</option>
            <option value="-due_at"     @selected(request('sort')==='-due_at')>Échéance ↓</option>
            <option value="scheduled_at"  @selected(request('sort')==='scheduled_at')>RDV ↑</option>
            <option value="-scheduled_at" @selected(request('sort')==='-scheduled_at')>RDV ↓</option>
            <option value="priority"    @selected(request('sort')==='priority')>Priorité ↑</option>
            <option value="-priority"   @selected(request('sort')==='-priority')>Priorité ↓</option>
            <option value="status"      @selected(request('sort')==='status')>Statut ↑</option>
            <option value="-status"     @selected(request('sort')==='-status')>Statut ↓</option>
          </select>
        </div>

        <div class="flex items-end gap-2">
          <button type="submit"
                  class="inline-flex items-center rounded-full bg-blue-600 px-4 py-2 text-white text-sm font-medium hover:bg-blue-700">
            Filtrer
          </button>
          @if(request()->hasAny(['q','status','priority','sort']) && array_filter(request()->only(['q','status','priority','sort'])) )
            <a href="{{ route('artisan.missions.index') }}"
               class="text-sm text-gray-600 hover:text-gray-800">Réinitialiser</a>
          @endif
        </div>
      </div>
    </div>
  </form>
  {{-- ===== Fin filtres ===== --}}

  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-gray-500 border-b">
            <th class="py-3 px-4">#</th>
            <th class="py-3 px-4">Titre</th>
            <th class="py-3 px-4">Client</th>
            <th class="py-3 px-4">Statut</th>
            <th class="py-3 px-4">Priorité</th>
            <th class="py-3 px-4">RDV</th>
            <th class="py-3 px-4 text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($missions as $m)
            <tr class="border-b last:border-0">
              <td class="py-3 px-4 text-gray-500">#{{ $m->id }}</td>
              <td class="py-3 px-4">
                <a href="{{ route('artisan.missions.show', $m) }}" class="font-medium text-blue-700 hover:underline">
                  {{ $m->title }}
                </a>
                @if($m->city)
                  <div class="text-xs text-gray-500">{{ $m->city }}</div>
                @endif
              </td>
              <td class="py-3 px-4">{{ optional($m->client)->name ?? '—' }}</td>
              <td class="py-3 px-4">
                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs border
                  @class([
                    'bg-gray-50 text-gray-700 border-gray-200' => $m->status === 'pending',
                    'bg-blue-50 text-blue-700 border-blue-200' => $m->status === 'accepted',
                    'bg-amber-50 text-amber-700 border-amber-200' => $m->status === 'in_progress' || $m->status === 'paused',
                    'bg-emerald-50 text-emerald-700 border-emerald-200' => $m->status === 'completed',
                    'bg-rose-50 text-rose-700 border-rose-200' => $m->status === 'cancelled',
                  ])">
                  {{ $m->status }}
                </span>
              </td>
              <td class="py-3 px-4">
                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs border
                  @class([
                    'bg-gray-50 text-gray-700 border-gray-200' => $m->priority === 'low',
                    'bg-slate-50 text-slate-700 border-slate-200' => $m->priority === 'normal',
                    'bg-orange-50 text-orange-700 border-orange-200' => $m->priority === 'high',
                    'bg-red-50 text-red-700 border-red-200' => $m->priority === 'urgent',
                  ])">
                  {{ $m->priority }}
                </span>
              </td>
              <td class="py-3 px-4 text-gray-500">
                {{ optional($m->scheduled_at)->format('d/m/Y H:i') ?? '—' }}
              </td>
              <td class="py-3 px-4 text-right space-x-3">
                <a href="{{ route('artisan.missions.edit', $m) }}" class="text-amber-600 hover:text-amber-700">Modifier</a>
                <form action="{{ route('artisan.missions.destroy', $m) }}" method="POST" class="inline"
                      onsubmit="return confirm('Supprimer cette mission ?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="text-rose-600 hover:text-rose-700">Supprimer</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="py-8 px-4 text-center text-gray-400">Aucune mission pour le moment.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Pagination --}}
    @if(method_exists($missions, 'links'))
      <div class="px-4 py-3 border-t bg-gray-50">
        {{ $missions->withQueryString()->links() }}
      </div>
    @endif
  </div>

</div>
{{-- Popup missions --}}
<div id="missionModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Succès</div>
    <div class="cm-body" id="missionModalText">Action effectuée.</div>
    <button type="button" id="missionModalClose" class="cm-btn">OK</button>
  </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
  const modal = document.getElementById('missionModal');
  if (!modal) return;
  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('missionModalText');
  const close = document.getElementById('missionModalClose');

  function show(){
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  const okMsg = @json(session('ok') ?? session('success'));
  const koMsg = @json(session('ko') ?? session('error'));

  if (okMsg) {
    // Titre contextualisé
    const m = okMsg.toLowerCase();
    if (m.includes('supprim')) title.textContent = 'Mission supprimée';
    else if (m.includes('créée') || m.includes('crée')) title.textContent = 'Mission créée';
    else if (m.includes('mise à jour')) title.textContent = 'Mission mise à jour';
    else if (m.includes('démarr')) title.textContent = 'Mission démarrée';
    else if (m.includes('terminée')) title.textContent = 'Mission terminée';
    else title.textContent = 'Succès';

    text.textContent = okMsg;
    show();
    return;
  }

  if (koMsg) {
    title.textContent = 'Erreur';
    text.textContent  = koMsg;
    show();
  }
})();
</script>
@endpush
