@extends('artisan.layouts.app')

@section('title', 'Nouvelle mission — Espace Artisan')
@section('page_title', 'Nouvelle mission')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
<div class="max-w-3xl mx-auto p-4 md:p-6">
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">

    {{-- ===== Résumé d’erreurs ===== --}}
    @if ($errors->any())
      <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <p class="font-medium mb-1">Veuillez corriger les champs suivants :</p>
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    {{-- ===== Fin résumé d’erreurs ===== --}}

    <form action="{{ route('artisan.missions.store') }}" method="POST">
      @csrf

      {{-- ===== Champs cachés ===== --}}
      @if(request()->filled('demande_id'))
        <input type="hidden" name="demande_id" value="{{ request('demande_id') }}">
      @endif
      @if(request()->filled('return'))
        <input type="hidden" name="return" value="{{ request('return') }}">
      @endif
      {{-- ===== Fin champs cachés ===== --}}

      <div class="grid md:grid-cols-2 gap-4">
        {{-- Titre --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Titre *</label>
          <input type="text" name="title" value="{{ old('title') }}" required
                 class="w-full rounded-xl border-gray-200" placeholder="Ex: Peinture salon 30m²">
          @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Client --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Client</label>
          <select name="client_id" class="w-full rounded-xl border-gray-200">
            <option value="">—</option>
            @foreach(($clients ?? []) as $c)
              <option value="{{ $c->id }}" @selected(old('client_id')==$c->id)>
                {{ $c->name ?? trim(($c->prenom ?? '').' '.($c->nom ?? '')) ?: $c->email }}
              </option>
            @endforeach
          </select>
          @error('client_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Service --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Service</label>
          <select name="service_id" class="w-full rounded-xl border-gray-200">
            <option value="">—</option>
            @foreach(($services ?? []) as $s)
              <option value="{{ $s->id }}" @selected(old('service_id')==$s->id)>{{ $s->title }}</option>
            @endforeach
          </select>
          @error('service_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Priorité --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Priorité</label>
          <select name="priority" class="w-full rounded-xl border-gray-200">
            @foreach(['low','normal','high','urgent'] as $p)
              <option value="{{ $p }}" @selected(old('priority','normal')==$p)>{{ $p }}</option>
            @endforeach
          </select>
          @error('priority') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Statut --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Statut</label>
          <select name="status" class="w-full rounded-xl border-gray-200">
            @foreach(['pending','accepted','in_progress','paused','completed','cancelled'] as $s)
              <option value="{{ $s }}" @selected(old('status','pending')==$s)>{{ $s }}</option>
            @endforeach
          </select>
          @error('status') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- RDV --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">RDV prévu</label>
          <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}"
                 class="w-full rounded-xl border-gray-200">
          @error('scheduled_at') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Échéance --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Échéance</label>
          <input type="datetime-local" name="due_at" value="{{ old('due_at') }}"
                 class="w-full rounded-xl border-gray-200">
          @error('due_at') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Ville --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Ville</label>
          <input type="text" name="city" value="{{ old('city') }}" class="w-full rounded-xl border-gray-200">
          @error('city') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Adresse --}}
        <div class="md:col-span-2">
          <label class="block text-sm text-gray-600 mb-1">Adresse</label>
          <input type="text" name="address" value="{{ old('address') }}" class="w-full rounded-xl border-gray-200">
          @error('address') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Latitude --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Latitude</label>
          <input type="text" name="lat" value="{{ old('lat') }}" class="w-full rounded-xl border-gray-200">
          @error('lat') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Longitude --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Longitude</label>
          <input type="text" name="lng" value="{{ old('lng') }}" class="w-full rounded-xl border-gray-200">
          @error('lng') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Devis --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Devis (MAD)</label>
          <input type="number" name="price_quote" min="0" step="1" value="{{ old('price_quote') }}"
                 class="w-full rounded-xl border-gray-200">
          @error('price_quote') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Prix final --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Prix final (MAD)</label>
          <input type="number" name="price_final" min="0" step="1" value="{{ old('price_final') }}"
                 class="w-full rounded-xl border-gray-200">
          @error('price_final') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Devise --}}
        <div>
          <label class="block text-sm text-gray-600 mb-1">Devise</label>
          <input type="text" name="currency" value="{{ old('currency','MAD') }}"
                 class="w-full rounded-xl border-gray-200">
          @error('currency') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Description --}}
        <div class="md:col-span-2">
          <label class="block text-sm text-gray-600 mb-1">Description</label>
          <textarea name="description" rows="5" class="w-full rounded-xl border-gray-200"
                    placeholder="Détails de la mission...">{{ old('description') }}</textarea>
          @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
      </div>

      {{-- Actions --}}
      <div class="mt-6 flex items-center justify-end gap-3">
        <a href="{{ route('artisan.missions.index') }}" class="px-4 py-2 rounded-full border border-gray-200 text-sm">
          Annuler
        </a>
        <button type="submit"
                class="px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
          Créer la mission
        </button>
      </div>
    </form>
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

  const success = @json(session('ok') ?? session('success'));
  const errors  = @json($errors->all());

  if (success) {
    title.textContent = success.toLowerCase().includes('créée') ? 'Mission créée' : 'Succès';
    text.textContent  = success;
    show();
    return;
  }

  if (errors.length) {
    title.textContent = 'Erreurs de validation';
    text.innerHTML = '<ul style="margin:0 0 0 18px;padding:0">'
      + errors.map(e => `<li>${e}</li>`).join('')
      + '</ul>';
    show();
  }
})();
</script>
@endpush
