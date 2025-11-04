@extends('artisan.layouts.app')

@section('title', 'Mission #'.$mission->id.' — Espace Artisan')
@section('page_title', 'Détail mission')

@section('content')
<div class="max-w-5xl mx-auto p-4 md:p-6 space-y-6">
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>

  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-semibold">
      #{{ $mission->id }} — {{ $mission->title }}
    </h1>

    <div class="flex items-center gap-2">
      {{-- Lien retour --}}
      @php
        $backUrl = request('return') ?: route('artisan.missions.index');
      @endphp
      <a href="{{ $backUrl }}"
         class="inline-flex items-center rounded-full border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
        ← Retour
      </a>

      <a href="{{ route('artisan.missions.edit', $mission) }}"
         class="inline-flex items-center rounded-full border border-amber-200 px-3 py-2 text-sm text-amber-700 hover:bg-amber-50">
         Modifier
      </a>

      <form action="{{ route('artisan.missions.destroy', $mission) }}" method="POST"
            onsubmit="return confirm('Supprimer cette mission ?');">
        @csrf @method('DELETE')
        <button type="submit"
                class="inline-flex items-center rounded-full border border-rose-200 px-3 py-2 text-sm text-rose-700 hover:bg-rose-50">
          Supprimer
        </button>
      </form>
    </div>
  </div>

  <div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-6">
      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-800 mb-3">Infos</h3>
        <dl class="grid md:grid-cols-2 gap-x-6 gap-y-3 text-sm">
          <div>
            <dt class="text-gray-500">Statut</dt>
            <dd class="mt-0.5">
              <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs border
                @class([
                  'bg-gray-50 text-gray-700 border-gray-200' => $mission->status === 'pending',
                  'bg-blue-50 text-blue-700 border-blue-200' => $mission->status === 'accepted',
                  'bg-amber-50 text-amber-700 border-amber-200' => in_array($mission->status, ['in_progress','paused']),
                  'bg-emerald-50 text-emerald-700 border-emerald-200' => $mission->status === 'completed',
                  'bg-rose-50 text-rose-700 border-rose-200' => $mission->status === 'cancelled',
                ])">
                {{ $mission->status }}
              </span>
            </dd>
          </div>

          <div>
            <dt class="text-gray-500">Priorité</dt>
            <dd class="mt-0.5">
              <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs border
                @class([
                  'bg-gray-50 text-gray-700 border-gray-200' => $mission->priority === 'low',
                  'bg-slate-50 text-slate-700 border-slate-200' => $mission->priority === 'normal',
                  'bg-orange-50 text-orange-700 border-orange-200' => $mission->priority === 'high',
                  'bg-red-50 text-red-700 border-red-200' => $mission->priority === 'urgent',
                ])">
                {{ $mission->priority }}
              </span>
            </dd>
          </div>

          <div>
            <dt class="text-gray-500">Client</dt>
            <dd class="mt-0.5">{{ optional($mission->client)->name ?? '—' }}</dd>
          </div>

          <div>
            <dt class="text-gray-500">Service</dt>
            <dd class="mt-0.5">{{ optional($mission->service)->title ?? '—' }}</dd>
          </div>

          <div>
            <dt class="text-gray-500">RDV prévu</dt>
            <dd class="mt-0.5">{{ optional($mission->scheduled_at)->format('d/m/Y H:i') ?? '—' }}</dd>
          </div>

          <div>
            <dt class="text-gray-500">Échéance</dt>
            <dd class="mt-0.5">{{ optional($mission->due_at)->format('d/m/Y H:i') ?? '—' }}</dd>
          </div>

          <div>
            <dt class="text-gray-500">Début réel</dt>
            <dd class="mt-0.5">{{ optional($mission->starts_at)->format('d/m/Y H:i') ?? '—' }}</dd>
          </div>

          <div>
            <dt class="text-gray-500">Fin réelle</dt>
            <dd class="mt-0.5">{{ optional($mission->completed_at)->format('d/m/Y H:i') ?? '—' }}</dd>
          </div>
        </dl>

        @if($mission->description)
          <div class="mt-4">
            <h4 class="text-sm font-semibold text-gray-800 mb-1">Description</h4>
            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $mission->description }}</p>
          </div>
        @endif
      </div>

      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-800 mb-3">Adresse</h3>
        <div class="text-sm text-gray-700">
          <div>{{ $mission->address ?? '—' }}</div>
          <div class="text-gray-500">{{ $mission->city ?? '' }}</div>
          @if($mission->lat && $mission->lng)
            <div class="mt-1 text-xs text-gray-500">GPS: {{ $mission->lat }}, {{ $mission->lng }}</div>
          @endif
        </div>
      </div>
    </div>

    <div class="space-y-6">
      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-800 mb-3">Chiffrage</h3>
        <dl class="text-sm space-y-2">
          <div class="flex items-center justify-between">
            <dt class="text-gray-500">Devis</dt>
            <dd class="font-medium">
              {{ $mission->price_quote ? number_format($mission->price_quote, 0, ',', ' ') : '—' }}
              {{ $mission->currency }}
            </dd>
          </div>
          <div class="flex items-center justify-between">
            <dt class="text-gray-500">Prix final</dt>
            <dd class="font-medium">
              {{ $mission->price_final ? number_format($mission->price_final, 0, ',', ' ') : '—' }}
              {{ $mission->currency }}
            </dd>
          </div>
        </dl>
      </div>

      {{-- Quick actions statut -> routes dédiées --}}
      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-800 mb-3">Actions rapides</h3>
        <div class="flex flex-col gap-2">
          <form action="{{ route('artisan.missions.start', $mission) }}" method="POST">
            @csrf
            <button class="w-full rounded-full border border-blue-200 px-3 py-2 text-sm text-blue-700 hover:bg-blue-50">
              Démarrer la mission
            </button>
          </form>
          <form action="{{ route('artisan.missions.complete', $mission) }}" method="POST">
            @csrf
            <button class="w-full rounded-full border border-emerald-200 px-3 py-2 text-sm text-emerald-700 hover:bg-emerald-50">
              Marquer comme terminée
            </button>
          </form>
        </div>
      </div>

      {{-- Quick contacts client --}}
      @if($mission->client)
        @php
          $telE164 = $mission->client->telephone_e164;
          $waNum   = $mission->client->whatsapp_number;
        @endphp
        @if($telE164 || $waNum)
          <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Contacter le client</h3>
            <div class="flex flex-col gap-2">
              @if($telE164)
                <a href="tel:{{ $telE164 }}"
                   class="w-full text-center rounded-full border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                  Appeler ({{ $telE164 }})
                </a>
              @endif
              @if($waNum)
                <a href="https://wa.me/{{ $waNum }}"
                   class="w-full text-center rounded-full border border-green-200 px-3 py-2 text-sm text-green-700 hover:bg-green-50"
                   target="_blank" rel="noopener">
                  WhatsApp
                </a>
              @endif
            </div>
          </div>
        @endif
      @endif

    </div>
  </div>

</div>
{{-- Popup mission --}}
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

  // le contrôleur met ->with('ok', 'Mission créée avec succès.')
  const ok = @json(session('ok') ?? session('success'));
  if (ok) {
    title.textContent = ok.toLowerCase().includes('créée') ? 'Mission créée' : 'Succès';
    text.textContent  = ok;
    show();
  }
})();
</script>
@endpush
