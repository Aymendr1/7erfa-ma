@extends('artisan.layouts.app')
@section('title', $mode === 'create' ? 'Nouveau service' : 'Modifier le service')
@section('page_title', $mode === 'create' ? 'Nouveau service' : 'Modifier le service')


@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
<div class="space-y-8">

  {{-- TOP BAR --}}
  <div class="relative rounded-2xl bg-gradient-to-br from-sky-600 via-indigo-400 to-purple-400 p-[1px] shadow-sm">
    <div class="rounded-2xl bg-white/95 backdrop-blur p-5 md:p-6">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          {{-- fil d’ariane --}}
          <nav class="text-xs md:text-sm text-gray-500">
            <ol class="flex items-center gap-2">
              <li><a href="{{ route('artisan.dashboard') }}" class="hover:text-gray-700">Dashboard</a></li>
              <li class="text-gray-400">/</li>
              <li><a href="{{ route('artisan.services.index') }}" class="hover:text-gray-700">Services</a></li>
              <li class="text-gray-400">/</li>
              <li class="text-gray-900 font-medium">{{ $mode==='create' ? 'Créer' : 'Modifier' }}</li>
            </ol>
          </nav>

          <div class="mt-2 flex items-center gap-2">
            <h1 class="text-xl md:text-2xl font-semibold text-gray-900">
              {{ $mode==='create' ? 'Nouveau service' : 'Modifier le service' }}
            </h1>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full
                         {{ $mode==='create' ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-100' : 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' }}
                         text-xs">
              <span class="h-1.5 w-1.5 rounded-full {{ $mode==='create' ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
              {{ $mode==='create' ? 'brouillon' : 'édition' }}
            </span>
          </div>
        </div>

        {{-- actions desktop --}}
        <div class="hidden md:flex items-center gap-2">
          <a href="{{ route('artisan.services.index') }}"
             class="px-4 py-2 rounded-full border border-gray-300 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
            Annuler
          </a>
          <button form="service-form" type="submit"
                  class="px-4 py-2 rounded-full bg-blue-400 text-white text-sm font-medium shadow-sm hover:bg-blue-700">
            {{ $mode==='create' ? 'Créer' : 'Enregistrer' }}
          </button>
        </div>
      </div>
    </div>
  </div>

  {{-- ERRORS --}}
  @if ($errors->any())
    <div class="rounded-xl bg-red-50 text-red-800 px-5 py-4 text-sm border border-red-200 shadow-sm">
      <ul class="list-disc list-inside space-y-1">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  {{-- FORM --}}
  <form id="service-form" method="POST"
        action="{{ $mode==='create' ? route('artisan.services.store') : route('artisan.services.update', $service->id) }}"
        enctype="multipart/form-data">

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

      {{-- COLONNE PRINCIPALE (span 2) --}}
      <section class="xl:col-span-2 space-y-6">

        {{-- INFOS DE BASE --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6 space-y-5">
          @csrf
          @if($mode==='edit') @method('PUT') @endif

          <div>
            <label class="block text-sm font-semibold text-gray-900">Titre *</label>
            <input type="text" name="titre" value="{{ old('titre', $service->titre) }}"
                   class="mt-2 w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                   required>
            @error('titre') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-800">Catégorie</label>
              <select name="category_id"
                      class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">—</option>
                @foreach($categories as $c)
                  <option value="{{ $c->id }}" @selected(old('category_id', $service->category_id)==$c->id)>{{ $c->nom }}</option>
                @endforeach
              </select>
              @error('category_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-800">Prix (MAD)</label>
              <input type="number" step="0.01" name="prix" value="{{ old('prix', $service->prix) }}"
                     class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
              @error('prix') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
          </div>
        </div>

        {{-- DESCRIPTION --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
          <label class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
          <textarea name="description" rows="6"
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm leading-6 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Décrivez votre service…">{{ old('description', $service->description) }}</textarea>
          @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        {{-- IMAGES --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6 space-y-5">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-base font-semibold text-gray-900">Images</h2>
              <p class="text-sm text-gray-500">Ajoutez une image principale et une galerie (plusieurs fichiers).</p>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Image principale --}}
            <div>
              <label class="block text-sm font-medium text-gray-800">Image principale</label>
              <input type="file" name="image" accept="image/*"
                     class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
              @if($mode==='edit' && $service->image)
                <img src="{{ asset('storage/'.$service->image) }}"
                     class="mt-3 h-32 w-full rounded-xl border object-cover">
              @endif
              @error('image') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            {{-- Galerie --}}
            <div>
              <label class="block text-sm font-medium text-gray-800">Galerie (plusieurs images)</label>
              <input type="file" name="gallery[]" accept="image/*" multiple
                     class="mt-2 w-full rounded-xl border border-gray-200 px-3 py-2.5 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
              @error('gallery.*') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror

              @if($mode==='edit' && $service->relationLoaded('images') && $service->images->count())
                <div class="mt-3 grid grid-cols-3 sm:grid-cols-4 gap-2">
                  @foreach($service->images as $img)
                    <label class="relative block group">
                      <img src="{{ asset('storage/'.$img->image_path) }}"
                           class="h-24 w-full rounded-xl border object-cover group-hover:opacity-90 transition">
                      <input type="checkbox" name="delete_images[]" value="{{ $img->id }}"
                             class="absolute left-1.5 top-1.5 h-4 w-4 rounded border-gray-300 bg-white/90">
                      <span class="absolute left-7 top-1 text-[11px] bg-white/90 px-1 rounded border shadow-sm">
                        Suppr.
                      </span>
                    </label>
                  @endforeach
                </div>
              @endif
            </div>
          </div>
        </div>
      </section>

      {{-- SIDEBAR (petite aide) --}}
      <aside class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
          <h3 class="text-sm font-semibold text-gray-900 mb-2">Conseils</h3>
          <ul class="text-sm text-gray-700 space-y-2 list-disc pl-4">
            <li>Un titre clair et court aide les clients à vous trouver.</li>
            <li>Décrivez les étapes, délais et zones couvertes.</li>
            <li>Des photos réelles et nettes augmentent la confiance.</li>
          </ul>
        </div>

        {{-- Actions mobiles --}}
        <div class="md:hidden flex gap-3">
          <a href="{{ route('artisan.services.index') }}"
             class="flex-1 text-center px-4 py-2 rounded-full border border-gray-300 text-sm font-medium text-gray-700 bg-white">
            Annuler
          </a>
          <button form="service-form" type="submit"
                  class="flex-1 px-4 py-2 rounded-full bg-blue-400 text-white text-sm font-medium shadow-sm">
            {{ $mode==='create' ? 'Créer' : 'Enregistrer' }}
          </button>
        </div>
      </aside>
    </div>

    {{-- ACTIONS DESKTOP (bas de page) --}}
    <div class="hidden md:flex justify-end gap-3">
      <a href="{{ route('artisan.services.index') }}"
         class="px-4 py-2 rounded-full border border-gray-300 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
        Annuler
      </a>
      <button type="submit"
              class="px-4 py-2 rounded-full bg-blue-400 text-white text-sm font-medium shadow-sm hover:bg-blue-700">
        {{ $mode==='create' ? 'Créer' : 'Enregistrer' }}
      </button>
    </div>
  </form>
</div>

{{-- Popup service --}}
<div id="serviceModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Enregistré</div>
    <div class="cm-body" id="serviceModalText">Votre service a été enregistré.</div>
    <button type="button" id="serviceModalClose" class="cm-btn">OK</button>
  </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
  const modal = document.getElementById('serviceModal');
  const title = modal?.querySelector('.cm-title');
  const text  = document.getElementById('serviceModalText');
  const close = document.getElementById('serviceModalClose');
  if (!modal || !title || !text || !close) return;

  function show() {
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  // ✅ succès
  const success = @json(session('success'));
  if (success) {
    title.textContent = '{{ $mode==="create" ? "Service créé" : "Service mis à jour" }}';
    text.textContent  = success;
    show();
    return;
  }

  // ⚠️ erreurs
  const errors = @json($errors->all());
  if (errors.length) {
    title.textContent = 'Erreur de validation';
    text.innerHTML = '<ul style="margin:0 0 0 18px;padding:0">'
      + errors.map(e => `<li>${e}</li>`).join('')
      + '</ul>';
    show();
  }
})();
</script>
@endpush

