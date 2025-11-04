@extends('artisan.layouts.app')
@section('title','Profil')
@section('page_title','Profil')

@section('content')
<style>
.cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
.cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
.cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
.cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
.cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>


  <form method="POST" action="{{ route('artisan.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf

    {{-- TOP CARD --}}
    <div class="rounded-2xl bg-white ring-1 ring-gray-100 shadow-sm p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-base font-semibold text-gray-900">Informations personnelles</h2>
        <p class="text-sm text-gray-500">Mettez à jour votre nom, numéro et zone d’intervention.</p>
      </div>
      <div class="flex items-center gap-3">
        <a href="{{ route('artisan.dashboard') }}" class="px-4 py-2 rounded-full border text-sm font-medium hover:bg-gray-50">Annuler</a>
        <button type="submit" class="px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">Enregistrer</button>
      </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
      {{-- COL 1-2 : USER + ARTISAN FIELDS --}}
      <section class="xl:col-span-2 space-y-6">
        <div class="rounded-2xl bg-white ring-1 ring-gray-100 shadow-sm p-6">
          <h3 class="text-sm font-semibold text-gray-900 mb-4">Identité</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Prénom</label>
              <input type="text" name="prenom" value="{{ old('prenom',$user->prenom) }}"
                     class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Nom</label>
              <input type="text" name="nom" value="{{ old('nom',$user->nom) }}"
                     class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Téléphone</label>
              <input type="text" name="telephone" value="{{ old('telephone',$user->telephone) }}"
                     class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Zone d’intervention</label>
              <input type="text" name="zone_intervention" value="{{ old('zone_intervention',$user->zone_intervention) }}"
                     class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Ex: Casablanca, Mohammedia…">
            </div>
          </div>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-gray-100 shadow-sm p-6">
          <h3 class="text-sm font-semibold text-gray-900 mb-4">Fiche artisan</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Spécialité / Catégorie</label>
              <input type="text" name="category" value="{{ old('category',$artisan->category) }}"
                     class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Ex: Plâtrerie, Jardinage…">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Ville</label>
              <input type="text" name="ville" value="{{ old('ville',$artisan->ville) }}"
                     class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700">Adresse</label>
              <input type="text" name="address" value="{{ old('address',$artisan->address) }}"
                     class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Entreprise</label>
              <input type="text" name="company_name" value="{{ old('company_name',$artisan->company_name) }}"
                     class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Prix min (MAD)</label>
                <input type="number" step="0.01" name="price_min" value="{{ old('price_min',$artisan->price_min) }}"
                       class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Prix max (MAD)</label>
                <input type="number" step="0.01" name="price_max" value="{{ old('price_max',$artisan->price_max) }}"
                       class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
              </div>
            </div>

            {{-- Services proposés (un par ligne) --}}
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700">Services proposés <span class="text-gray-400">(un par ligne)</span></label>
              <textarea name="services_proposes" rows="5"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Ex :
Conception de cuisine sur mesure
Installation de salle de bain clé en main
Pose de robinetterie et sanitaires
Travaux de carrelage et faïence
Éclairage">{{ old('services_proposes', is_array($artisan->services_proposes) ? implode("\n", $artisan->services_proposes) : ($artisan->services_proposes ?? '')) }}</textarea>
            </div>

            {{-- Périmètre (villes, une par ligne) --}}
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700">Périmètre <span class="text-gray-400">(villes — une par ligne)</span></label>
              <textarea name="perimetre" rows="4"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Casablanca
Mohammedia
Rabat
Marrakech">{{ old('perimetre', is_array($artisan->perimetre) ? implode("\n", $artisan->perimetre) : ($artisan->perimetre ?? '')) }}</textarea>
            </div>

            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700">Bio / Description</label>
              <textarea name="description" rows="5"
                        class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Parlez brièvement de votre expertise…">{{ old('description',$artisan->description) }}</textarea>
            </div>
          </div>
        </div>

        {{-- ===================  Galerie de projets (ALIGNÉE ICI)  =================== --}}
        <div class="rounded-2xl bg-white ring-1 ring-gray-100 shadow-sm p-6"
             x-data="{ files: [], onPick(e){ this.files = [...e.target.files].slice(0, 12) } }">
          <div class="mb-4 flex items-center justify-between">
            <div>
              <h3 class="text-sm font-semibold text-gray-900">Galerie de projets</h3>
              <p class="text-sm text-gray-500">Ajoutez des photos de vos réalisations (jusqu’à 12 images).</p>
            </div>
          </div>

          {{-- Aperçu des images déjà enregistrées --}}
          @php $projectImages = $projectImages ?? collect(); @endphp
          @if($projectImages->count())
            <div class="mb-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
              @foreach($projectImages as $img)
                <div class="relative">
                  <img src="{{ asset('storage/'.$img->path) }}" class="h-28 w-full object-cover rounded-xl border">
                  @if(Route::has('artisan.profile.project-images.destroy'))
                    <form method="POST" action="{{ route('artisan.profile.project-images.destroy', $img->id) }}"
                          class="absolute top-1 right-1">
                      @csrf @method('DELETE')
                      <button type="submit"
                              class="rounded-full bg-white/90 hover:bg-white text-rose-600 text-xs px-2 py-1 shadow">
                        Supprimer
                      </button>
                    </form>
                  @endif
                </div>
              @endforeach
            </div>
          @endif

          {{-- Upload multiple + preview --}}
          <div class="rounded-xl border border-dashed border-gray-300 p-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Ajouter des images</label>
            <input type="file" name="project_images[]" multiple accept="image/*"
                   @change="onPick($event)"
                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <p class="text-xs text-gray-500 mt-1">PNG/JPG/WEBP — max 6 Mo par image.</p>

            <template x-if="files.length">
              <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <template x-for="(file, idx) in files" :key="idx">
                  <div class="relative">
                    <img :src="URL.createObjectURL(file)" class="h-28 w-full object-cover rounded-xl border">
                    <span class="absolute bottom-1 left-1 bg-black/60 text-white text-[10px] px-1 py-0.5 rounded"
                          x-text="(file.size/1024/1024).toFixed(1)+' Mo'"></span>
                  </div>
                </template>
              </div>
            </template>
          </div>
        </div>
        {{-- ===================  /Galerie de projets  =================== --}}
      </section>

      {{-- COL 3 : PHOTOS --}}
      <aside class="space-y-6">
        <div class="rounded-2xl bg-white ring-1 ring-gray-100 shadow-sm p-6">
          <h3 class="text-sm font-semibold text-gray-900">Photo de profil</h3>
          @if($user->photo)
            <img src="{{ asset('storage/'.$user->photo) }}" class="mt-3 h-28 w-28 rounded-full object-cover border">
          @endif
          <input type="file" name="photo" accept="image/*"
                 class="mt-3 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
          <p class="text-xs text-gray-500 mt-1">PNG/JPG/WEBP — max 4 Mo</p>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-gray-100 shadow-sm p-6">
          <h3 class="text-sm font-semibold text-gray-900">Image de couverture</h3>
          @if($artisan->image)
            <img src="{{ asset('storage/'.$artisan->image) }}" class="mt-3 h-28 w-full rounded-xl object-cover border">
          @endif
          <input type="file" name="image" accept="image/*"
                 class="mt-3 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
          <p class="text-xs text-gray-500 mt-1">PNG/JPG/WEBP — max 6 Mo</p>
        </div>

        <button type="submit"
                class="w-full rounded-full bg-blue-600 text-white text-sm font-medium px-5 py-2 hover:bg-blue-700">
          Enregistrer les modifications
        </button>
      </aside>
    </div>
  </form>

  {{-- Popup modal réutilisable --}}
{{-- Popup profil --}}
<div id="profileModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Profil mis à jour</div>
    <div class="cm-body" id="profileModalText">Votre profil a été mis à jour.</div>
    <button type="button" id="profileModalClose" class="cm-btn">OK</button>
  </div>
</div>


@endsection

@push('scripts')
<script>
(function () {
  const modal = document.getElementById('profileModal');
  const title = modal?.querySelector('.cm-title');
  const text  = document.getElementById('profileModalText');
  const close = document.getElementById('profileModalClose');
  if (!modal || !title || !text || !close) return;

  function show() {
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  // ✅ Succès (flash: session('success'))
  const success = @json(session('success'));
  if (success) {
    title.textContent = 'Profil mis à jour';
    text.textContent  = success;          // "Profil mis à jour !"
    show();
    return;                                // priorité au succès
  }

  // ⚠️ Erreurs de validation (bag par défaut)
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

