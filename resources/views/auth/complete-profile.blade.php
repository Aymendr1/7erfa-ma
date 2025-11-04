@extends('layouts.app')
<style>
/* ===== Onboarding form (scoped to the existing container) ===== */
.max-w-md.mx-auto.p-6{
  max-width: 640px;
  margin: 48px auto;
  padding: 28px;
  background:#fff;
  border-radius:16px;
  border:1px solid #e5e7eb;
  box-shadow: 0 12px 30px rgba(2,6,23,.10), 0 1px 2px rgba(2,6,23,.06);
}

/* Heading */
.max-w-md.mx-auto.p-6 h1{
  margin:0 0 6px;
  font-size: 1.75rem;
  line-height: 1.3;
  font-weight: 700;
  color:#0f172a;
}
.max-w-md.mx-auto.p-6 h1 + p{ /* optional subtitle if you add one later */
  margin-top:4px;
  color:#64748b;
  font-size:.9rem;
}

/* Generic spacing helpers used in your markup */
.mb-3{ margin-bottom:16px; }
.mb-4{ margin-bottom:20px; }
.mb-1{ margin-bottom:6px; }
.mr-4{ margin-right:16px; }

/* Grid (re-implementing Tailwind-like classes) */
.grid{ display:grid; }
.grid.grid-cols-2{ grid-template-columns: repeat(2, minmax(0,1fr)); }
.gap-3{ gap:12px; }

/* Labels */
.block.text-sm.font-medium{
  display:block;
  font-size:.9rem;
  font-weight:600;
  color:#334155;
  margin-bottom:6px;
}

/* Inputs */
.max-w-md.mx-auto.p-6 input[type="text"],
.max-w-md.mx-auto.p-6 input[type="email"],
.max-w-md.mx-auto.p-6 input[type="tel"]{
  width:100%;
  border:1px solid #cbd5e1;
  border-radius:10px;
  padding:10px 12px;
  font-size:0.95rem;
  color:#0f172a;
  background:#fff;
  transition: border-color .2s, box-shadow .2s, background-color .2s;
}
.max-w-md.mx-auto.p-6 input[readonly]{
  background:#f1f5f9;
  color:#475569;
}
.max-w-md.mx-auto.p-6 input::placeholder{ color:#94a3b8; }

.max-w-md.mx-auto.p-6 input:focus{
  outline:0;
  border-color:#6366f1;
  box-shadow:0 0 0 3px rgba(99,102,241,.18);
}

/* Error text (your Blade uses these classes) */
.text-red-600{ color:#dc2626; }
.text-sm{ font-size:.875rem; }

/* Radios (role) */
.max-w-md.mx-auto.p-6 .mb-4 label{
  font-size:.95rem;
  color:#0f172a;
  display:inline-flex;
  align-items:center;
  gap:6px;
}
.max-w-md.mx-auto.p-6 input[type="radio"]{
  width:16px; height:16px;
  accent-color:#4f46e5;
}

/* Primary button */
button.bg-blue-600{
  appearance:none;
  border:1px solid #1d4ed8;
  background:#2563eb;
  color:#fff;
  padding:10px 16px;
  border-radius:10px;
  font-weight:600;
  line-height:1.1;
  cursor:pointer;
  box-shadow:0 10px 18px rgba(37,99,235,.18);
  transition: background .2s, box-shadow .2s, transform .05s;
}
button.bg-blue-600:hover{
  background:#1d4ed8;
  box-shadow:0 12px 22px rgba(29,78,216,.22);
}
button.bg-blue-600:active{ transform: translateY(1px); }

/* Responsive tweaks */
@media (max-width: 640px){
  .grid.grid-cols-2{ grid-template-columns: 1fr; }
  .max-w-md.mx-auto.p-6{ margin:24px 16px; padding:20px; }
}
</style>

@section('content')
<div class="max-w-md mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Compléter votre profil</h1>

  <form method="POST" action="{{ route('onboarding.social.store') }}">
    @csrf

    <div class="mb-3">
      <label class="block text-sm font-medium">E-mail</label>
      <input type="email" value="{{ $prefill['email'] ?? '' }}" class="w-full border p-2" readonly>
    </div>

    <div class="mb-3 grid grid-cols-2 gap-3">
      <div>
        <label class="block text-sm font-medium">Prénom</label>
        <input name="prenom" value="{{ old('prenom', $prefill['prenom'] ?? '') }}" class="w-full border p-2">
      </div>
      <div>
        <label class="block text-sm font-medium">Nom</label>
        <input name="nom" value="{{ old('nom', $prefill['nom'] ?? '') }}" class="w-full border p-2">
      </div>
    </div>

    <div class="mb-3">
      <label class="block text-sm font-medium">Téléphone *</label>
      <input name="telephone" required value="{{ old('telephone') }}" class="w-full border p-2">
      @error('telephone') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Rôle *</label>
      <label class="mr-4"><input type="radio" name="role" value="artisan" {{ old('role')=='artisan'?'checked':'' }}> Artisan</label>
      <label><input type="radio" name="role" value="client" {{ old('role')=='client'?'checked':'' }}> Client</label>
      @error('role') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 font-semibold">Continuer</button>
  </form>
</div>
@endsection