@extends('layouts.app')

@section('content')
<style>
/* container */
.profile-edit-wrap{max-width:1100px;margin:32px auto;padding:0 20px;font-family:Inter,system-ui,sans-serif}
.pe-title{font-size:22px;font-weight:700;margin:0 0 14px}

/* card */
.pe-card{background:#fff;border:1px solid rgba(96,95,95,.25);border-radius:12px;box-shadow:0 0 15px rgba(0,0,0,.03);padding:24px}

/* form */
.pe-form h3{font-size:18px;font-weight:700;margin:18px 0 8px}
.pe-form label{font-size:14px;font-weight:600;color:#333;display:block;margin-bottom:6px}
.pe-input,.pe-textarea{width:100%;padding:12px 14px;border:1px solid rgba(96,95,95,.25);background:#fafafa;border-radius:12px;font-size:14px;box-sizing:border-box}
.pe-textarea{min-height:110px;resize:vertical}
.pe-hint{font-size:12px;color:#666;margin-top:6px}

/* grid */
.pe-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:14px}

/* alerts */
.pe-alert{padding:12px 14px;border-radius:10px;margin-bottom:16px;border:1px solid;font-size:14px}
.pe-success{background:#e7f7ee;border-color:#b9ebd3}
.pe-error{background:#fdecea;border-color:#f5c6cb}

/* actions */
.pe-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:18px}

/* mobile */
@media (max-width:900px){.pe-grid-2{grid-template-columns:1fr}}
</style>

<div class="profile-edit-wrap">
  <div class="pe-title">Modifier mon profil artisan</div>

  @if(session('success'))
    <div class="pe-alert pe-success">{{ session('success') }}</div>
  @endif
  @if ($errors->any())
    <div class="pe-alert pe-error">
      <ul style="margin:0;padding-left:18px">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="pe-card">
    <form method="POST" action="{{ route('artisan.profile.update') }}" class="pe-form">
      @csrf

      {{-- Description / Spécialiste de --}}
      <h3>Spécialiste de</h3>
      <label for="description">Description</label>
      <textarea id="description" name="description" class="pe-textarea"
        placeholder="Ex: Entreprise spécialisée dans la création et l’entretien d’espaces verts…">{{ old('description', $artisan->description) }}</textarea>
      @error('description')<div class="pe-hint" style="color:#c00">{{ $message }}</div>@enderror

      {{-- Services proposés (keep your array name) --}}
      <h3 style="margin-top:22px;">Services proposés</h3>
      <label for="services_proposes">Un par ligne</label>
      <textarea id="services_proposes" name="services_proposes[]" class="pe-textarea"
        placeholder="Ex: Conception de cuisine sur mesure&#10;Installation de salle de bain clé en main&#10;…">{{ old('services_proposes.0', isset($artisan->services_proposes) ? implode("\n", $artisan->services_proposes) : '') }}</textarea>
      @error('services_proposes')<div class="pe-hint" style="color:#c00">{{ $message }}</div>@enderror

      {{-- Périmètre (keep your array name) --}}
      <h3 style="margin-top:22px;">Périmètre</h3>
      <label for="perimetre">Villes — une par ligne</label>
      <textarea id="perimetre" name="perimetre[]" class="pe-textarea"
        placeholder="Casablanca&#10;Bouskoura&#10;Sidi Maarouf…">{{ old('perimetre.0', isset($artisan->perimetre) ? implode("\n", $artisan->perimetre) : '') }}</textarea>
      @error('perimetre')<div class="pe-hint" style="color:#c00">{{ $message }}</div>@enderror

      {{-- Détails professionnels --}}
      <h3 style="margin-top:22px;">Détails professionnels</h3>
      <div class="pe-grid-2">
        <div>
          <label for="company_name">Nom de votre entreprise / artisan</label>
          <input id="company_name" type="text" name="company_name" class="pe-input"
                 value="{{ old('company_name', $artisan->company_name) }}">
          @error('company_name')<div class="pe-hint" style="color:#c00">{{ $message }}</div>@enderror
        </div>
        <div>
          <label for="address">Adresse</label>
          <input id="address" type="text" name="address" class="pe-input"
                 value="{{ old('address', $artisan->address) }}">
          @error('address')<div class="pe-hint" style="color:#c00">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="pe-grid-2" style="margin-top:12px;">
        <div>
          <label for="price_min">Devis moyen (min)</label>
          <input id="price_min" type="number" step="0.01" min="0" name="price_min" class="pe-input"
                 value="{{ old('price_min', $artisan->price_min) }}">
          @error('price_min')<div class="pe-hint" style="color:#c00">{{ $message }}</div>@enderror
        </div>
        <div>
          <label for="price_max">Devis moyen (max)</label>
          <input id="price_max" type="number" step="0.01" min="0" name="price_max" class="pe-input"
                 value="{{ old('price_max', $artisan->price_max) }}">
          @error('price_max')<div class="pe-hint" style="color:#c00">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="pe-actions">
        <a href="{{ route('artisans.show', $artisan->id) }}" class="btn-pill btn-outline">Annuler</a>
        <button type="submit" class="btn-pill btn-primary">Enregistrer</button>
      </div>
    </form>
  </div>
</div>
@endsection
