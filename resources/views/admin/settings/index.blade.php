{{-- resources/views/admin/settings/index.blade.php --}}
@extends('admin.layouts.app')
@section('title','Paramètres — Aperçu')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-actions{display:flex;gap:8px;justify-content:flex-end}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
  .cm-btn-alt{background:#eef2f7;color:#111827}
</style>

@php
  $S = $settings ?? (object)[];

  // Helpers
  $filled = fn($v) => isset($v) && trim((string)$v) !== '';

  // Groupes & scoring
  $identityFields = [
      'Nom du site'   => $S->site_name ?? null,
      'Logo (clair)'  => $S->logo_light ?? null,
      'Logo (sombre)' => $S->logo_dark ?? null,
      'Favicon'       => $S->favicon ?? null,
  ];
  $contactFields = [
      'Email'     => $S->contact_email ?? null,
      'Téléphone' => $S->contact_phone ?? null,
      'WhatsApp'  => $S->whatsapp ?? null,
      'Adresse'   => $S->contact_address ?? null,
      'Ville'     => $S->city ?? null,
  ];
  $homeFields = [
      'Hero — Titre'      => $S->hero_title ?? null,
      'Hero — Sous-titre' => $S->hero_subtitle ?? null,
      'À propos (court)'  => $S->short_about ?? null,
  ];

  $score = function(array $arr) use ($filled) {
      $total = max(count($arr), 1);
      $ok = collect($arr)->filter($filled)->count();
      return (int) round(($ok / $total) * 100);
  };

  $identityScore = $score($identityFields);
  $contactScore  = $score($contactFields);
  $homeScore     = $score($homeFields);
  $overallScore  = (int) round(($identityScore + $contactScore + $homeScore) / 3);

  $pill = function (int $s) {
    return $s >= 90
      ? 'bg-emerald-50 text-emerald-700 border-emerald-100'
      : ($s >= 60
          ? 'bg-amber-50 text-amber-700 border-amber-100'
          : 'bg-rose-50 text-rose-700 border-rose-100');
  };

  // Accès fichiers (si Storage public configuré)
  $imgExists = function ($path) {
      try {
          return $path ? \Storage::disk('public')->exists($path) : false;
      } catch (\Throwable $e) {
          return false;
      }
  };
@endphp

@section('content')
  {{-- Flash --}}
  @if(session('success'))
    <div class="mb-4 rounded-xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm border border-emerald-200">
      {{ session('success') }}
    </div>
  @endif

  {{-- Header --}}
  <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
    <div class="flex items-start gap-3">
      <div class="relative h-12 w-12 shrink-0 rounded-full"
           style="background: conic-gradient(rgb(37,99,235) {{ $overallScore }}%, #e5e7eb 0);">
        <div class="absolute inset-1 rounded-full bg-white"></div>
        <div class="absolute inset-0 flex items-center justify-center text-xs font-semibold text-gray-700">
          {{ $overallScore }}%
        </div>
      </div>
      <div>
        <h2 class="text-2xl font-semibold text-gray-900">Paramètres du site</h2>
        <p class="text-sm text-gray-500">Aperçu global de la configuration actuelle.</p>
        <span class="mt-2 inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] {{ $pill($overallScore) }}">
          État global : {{ $overallScore >= 90 ? 'Excellent' : ($overallScore >= 60 ? 'À améliorer' : 'Incomplet') }}
        </span>
      </div>
    </div>

    <div class="flex items-center gap-2">
      <a href="{{ route('admin.settings.edit') }}"
         class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                d="M15.232 5.232l3.536 3.536M4 13.5V19h5.5L19 9.5l-5.5-5.5L4 13.5z"/>
        </svg>
        Modifier
      </a>
    </div>
  </div>

  {{-- Cards synthèse --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    {{-- Identité --}}
    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M2 5a2 2 0 012-2h3l2 2h7a2 2 0 012 2v2H2V5z"/><path d="M2 9h16v6a2 2 0 01-2 2H4a2 2 0 01-2-2V9z"/></svg>
          </span>
          <h3 class="text-sm font-semibold text-gray-800">Identité</h3>
        </div>
        <span class="text-xs px-2 py-1 rounded-full {{ $pill($identityScore) }}">{{ $identityScore }}%</span>
      </div>
      <div class="mt-4 flex items-center gap-3">
        <div class="relative h-10 w-10 shrink-0 rounded-full"
             style="background: conic-gradient(rgb(37,99,235) {{ $identityScore }}%, #e5e7eb 0);">
          <div class="absolute inset-1 rounded-full bg-white"></div>
        </div>
        <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
          <div class="h-2 bg-blue-600" style="width: {{ $identityScore }}%"></div>
        </div>
      </div>
      <p class="text-xs text-gray-500 mt-3">Nom, logos et favicon.</p>
    </div>

    {{-- Contact --}}
    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M2 3a1 1 0 011-1h3l2 3-2 2 3 3 2-2 3 2v3a1 1 0 01-1 1c-8 0-11-7-11-11z"/></svg>
          </span>
          <h3 class="text-sm font-semibold text-gray-800">Contact</h3>
        </div>
        <span class="text-xs px-2 py-1 rounded-full {{ $pill($contactScore) }}">{{ $contactScore }}%</span>
      </div>
      <div class="mt-4 flex items-center gap-3">
        <div class="relative h-10 w-10 shrink-0 rounded-full"
             style="background: conic-gradient(rgb(37,99,235) {{ $contactScore }}%, #e5e7eb 0);">
          <div class="absolute inset-1 rounded-full bg-white"></div>
        </div>
        <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
          <div class="h-2 bg-blue-600" style="width: {{ $contactScore }}%"></div>
        </div>
      </div>
      <p class="text-xs text-gray-500 mt-3">Coordonnées & adresse.</p>
    </div>

    {{-- Accueil --}}
    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6h16v2H4zM4 10h10v2H4zM4 14h16v2H4zM4 18h10v2H4z"/></svg>
          </span>
          <h3 class="text-sm font-semibold text-gray-800">Accueil</h3>
        </div>
        <span class="text-xs px-2 py-1 rounded-full {{ $pill($homeScore) }}">{{ $homeScore }}%</span>
      </div>
      <div class="mt-4 flex items-center gap-3">
        <div class="relative h-10 w-10 shrink-0 rounded-full"
             style="background: conic-gradient(rgb(37,99,235) {{ $homeScore }}%, #e5e7eb 0);">
          <div class="absolute inset-1 rounded-full bg-white"></div>
        </div>
        <div class="h-2 w-full rounded-full bg-gray-100 overflow-hidden">
          <div class="h-2 bg-blue-600" style="width: {{ $homeScore }}%"></div>
        </div>
      </div>
      <p class="text-xs text-gray-500 mt-3">Hero & À propos.</p>
    </div>
  </div>

  {{-- Grille détaillée --}}
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Identité --}}
    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-gray-800">Identité</h3>
        @if(!$filled($S->site_name) || !$filled($S->logo_light) || !$filled($S->favicon))
          <span class="text-[11px] px-2 py-1 rounded-full bg-amber-50 text-amber-700">Champs manquants</span>
        @endif
      </div>
      <div class="px-5 py-5 space-y-4 text-sm">
        <div class="flex items-center justify-between gap-4">
          <span class="text-gray-500">Nom du site</span>
          <span class="font-medium text-gray-900">
            {{ $filled($S->site_name) ? $S->site_name : '—' }}
          </span>
        </div>

        <div class="grid grid-cols-3 gap-4">
          <div>
            <div class="text-gray-500 mb-1">Logo (clair)</div>
            @if($filled($S->logo_light))
              <img src="{{ asset('storage/'.$S->logo_light) }}"
                   class="h-10 w-auto object-contain bg-gray-50 rounded border border-gray-100"
                   alt="Logo clair">
              <div class="mt-1 text-[11px] {{ $imgExists($S->logo_light) ? 'text-emerald-600' : 'text-red-600' }}">
                {{ $imgExists($S->logo_light) ? 'Accessible' : 'Introuvable' }}
              </div>
            @else
              <span class="inline-flex items-center rounded-lg bg-gray-50 px-2 py-1 text-xs text-gray-500">—</span>
            @endif
          </div>
          <div>
            <div class="text-gray-500 mb-1">Logo (sombre)</div>
            @if($filled($S->logo_dark))
              <img src="{{ asset('storage/'.$S->logo_dark) }}"
                   class="h-10 w-auto object-contain bg-gray-50 rounded border border-gray-100"
                   alt="Logo sombre">
              <div class="mt-1 text-[11px] {{ $imgExists($S->logo_dark) ? 'text-emerald-600' : 'text-red-600' }}">
                {{ $imgExists($S->logo_dark) ? 'Accessible' : 'Introuvable' }}
              </div>
            @else
              <span class="inline-flex items-center rounded-lg bg-gray-50 px-2 py-1 text-xs text-gray-500">—</span>
            @endif
          </div>
          <div>
            <div class="text-gray-500 mb-1">Favicon</div>
            @if($filled($S->favicon))
              <img src="{{ asset('storage/'.$S->favicon) }}"
                   class="h-10 w-10 object-contain bg-gray-50 rounded border border-gray-100"
                   alt="Favicon">
              <div class="mt-1 text-[11px] {{ $imgExists($S->favicon) ? 'text-emerald-600' : 'text-red-600' }}">
                {{ $imgExists($S->favicon) ? 'Accessible' : 'Introuvable' }}
              </div>
            @else
              <span class="inline-flex items-center rounded-lg bg-gray-50 px-2 py-1 text-xs text-gray-500">—</span>
            @endif
          </div>
        </div>
      </div>
    </div>

    {{-- Contact --}}
    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-gray-800">Contact</h3>
        @if(!$filled($S->contact_email) || !$filled($S->contact_phone) || !$filled($S->contact_address))
          <span class="text-[11px] px-2 py-1 rounded-full bg-amber-50 text-amber-700">À compléter</span>
        @endif
      </div>
      <div class="px-5 py-5 space-y-4 text-sm">
        <div class="flex items-center justify-between gap-4">
          <span class="text-gray-500">Email</span>
          <span class="font-medium text-gray-900">
            @if($filled($S->contact_email))
              <a href="mailto:{{ $S->contact_email }}" class="text-blue-600 hover:underline">{{ $S->contact_email }}</a>
            @else — @endif
          </span>
        </div>
        <div class="flex items-center justify-between gap-4">
          <span class="text-gray-500">Téléphone</span>
          <span class="font-medium text-gray-900">
            @if($filled($S->contact_phone))
              <a href="tel:{{ $S->contact_phone }}" class="text-blue-600 hover:underline">{{ $S->contact_phone }}</a>
            @else — @endif
          </span>
        </div>
        <div class="flex items-center justify-between gap-4">
          <span class="text-gray-500">WhatsApp</span>
          <span class="font-medium text-gray-900">{{ $filled($S->whatsapp) ? $S->whatsapp : '—' }}</span>
        </div>
        <div class="space-y-1">
          <div class="text-gray-500">Adresse</div>
          <div class="font-medium text-gray-900">{{ $filled($S->contact_address) ? $S->contact_address : '—' }}</div>
          @if($filled($S->city))
            <div class="text-xs text-gray-500">{{ $S->city }}</div>
          @endif
        </div>
      </div>
    </div>

    {{-- Accueil & Réseaux --}}
    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 overflow-hidden">
      <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-gray-800">Accueil & Réseaux</h3>
        @if(!$filled($S->hero_title) || !$filled($S->hero_subtitle))
          <span class="text-[11px] px-2 py-1 rounded-full bg-amber-50 text-amber-700">À compléter</span>
        @endif
      </div>
      <div class="px-5 py-5 space-y-5 text-sm">
        <div>
          <div class="text-gray-500">Hero — Titre</div>
          <div class="font-medium text-gray-900">{{ $filled($S->hero_title) ? $S->hero_title : '—' }}</div>
        </div>
        <div>
          <div class="text-gray-500">Hero — Sous-titre</div>
          <div class="font-medium text-gray-900">{{ $filled($S->hero_subtitle) ? $S->hero_subtitle : '—' }}</div>
        </div>
        <div>
          <div class="text-gray-500">À propos (court)</div>
          <div class="font-medium text-gray-900 whitespace-pre-line">
            {{ $filled($S->short_about) ? $S->short_about : '—' }}
          </div>
        </div>

        <div class="pt-2">
          <div class="text-gray-500 mb-1">Réseaux sociaux</div>
          <div class="flex flex-wrap items-center gap-2">
            <a href="{{ $filled($S->facebook_url) ? $S->facebook_url : '#' }}"
               target="_blank"
               class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium
                      {{ $filled($S->facebook_url) ? 'border-blue-200 text-blue-700 hover:bg-blue-50' : 'border-gray-200 text-gray-400 pointer-events-none' }}">
              Facebook
            </a>
            <a href="{{ $filled($S->instagram_url) ? $S->instagram_url : '#' }}"
               target="_blank"
               class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium
                      {{ $filled($S->instagram_url) ? 'border-pink-200 text-pink-700 hover:bg-pink-50' : 'border-gray-200 text-gray-400 pointer-events-none' }}">
              Instagram
            </a>
            <a href="{{ $filled($S->twitter_url) ? $S->twitter_url : '#' }}"
               target="_blank"
               class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium
                      {{ $filled($S->twitter_url) ? 'border-sky-200 text-sky-700 hover:bg-sky-50' : 'border-gray-200 text-gray-400 pointer-events-none' }}">
              Twitter/X
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Aide & Diagnostic --}}
  <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
      <h3 class="text-sm font-semibold text-gray-800 mb-3">Champs manquants</h3>
      @php
        $missing = collect([$identityFields, $contactFields, $homeFields])
          ->map(fn($g) => collect($g)->filter(fn($v) => !$filled($v))->keys()->all())
          ->flatten()
          ->values();
      @endphp

      @if($missing->isEmpty())
        <p class="text-sm text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-lg px-3 py-2">
          Tout est complété ✅
        </p>
      @else
        <div class="flex flex-wrap gap-2">
          @foreach($missing as $m)
            <span class="inline-flex items-center rounded-full bg-amber-50 text-amber-800 border border-amber-100 px-3 py-1 text-xs">
              {{ $m }}
            </span>
          @endforeach
        </div>
        <a href="{{ route('admin.settings.edit') }}"
           class="inline-flex items-center mt-3 rounded-full bg-blue-600 px-3 py-2 text-xs font-medium text-white hover:bg-blue-700">
          Compléter maintenant
        </a>
      @endif
    </div>

    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-5">
      <h3 class="text-sm font-semibold text-gray-800 mb-3">Aide & Diagnostic</h3>
      <ul class="text-sm text-gray-700 space-y-2">
        <li>
          Si les logos ou le favicon n’apparaissent pas :
          <code class="px-1.5 py-0.5 text-xs bg-gray-100 rounded">php artisan storage:link</code>
        </li>
        <li>Formats conseillés : PNG ou WEBP (fond transparent pour le logo clair).</li>
        <li>Poids max configurés : 2 Mo pour logos, 1 Mo pour favicon.</li>
      </ul>
    </div>
  </div>
  <!-- Popup: settings -->
<div id="settingsModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title" id="settingsModalTitle">Succès</div>
    <div class="cm-body" id="settingsModalText">Action effectuée.</div>
    <div class="cm-actions">
      <button type="button" class="cm-btn-alt" id="settingsModalCloseAlt">Fermer</button>
      <button type="button" class="cm-btn" id="settingsModalClose">OK</button>
    </div>
  </div>
</div>

@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('settingsModal');
  if (!modal) return;

  const title = document.getElementById('settingsModalTitle');
  const text  = document.getElementById('settingsModalText');
  const close = document.getElementById('settingsModalClose');
  const close2= document.getElementById('settingsModalCloseAlt');

  function show(t, msg){
    title.textContent = t || 'Info';
    if (Array.isArray(msg)){
      text.innerHTML = '<ul style="margin:0 0 0 18px;padding:0">' + msg.map(e=>`<li>${e}</li>`).join('') + '</ul>';
    } else {
      text.textContent = msg || 'Action effectuée.';
    }
    modal.style.display = 'flex';
    const hide = () => (modal.style.display = 'none');
    close.addEventListener('click', hide, { once:true });
    close2.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  // pull Laravel flash + validation errors
  const okMsg = @json(session('success') ?? session('ok'));
  const koMsg = @json(session('error') ?? session('ko'));
  const errs  = @json($errors->any() ? $errors->all() : []);

  if (okMsg){
    const m = String(okMsg).toLowerCase();
    if (m.includes('enregistr'))   show('Paramètres enregistrés', okMsg);
    else if (m.includes('modifi')) show('Modifications appliquées', okMsg);
    else                           show('Succès', okMsg);
    return;
  }
  if (koMsg){ show('Erreur', koMsg); return; }
  if (errs && errs.length){ show('Erreurs de validation', errs); }
});
</script>
