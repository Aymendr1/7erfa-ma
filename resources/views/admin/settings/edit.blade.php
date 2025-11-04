{{-- resources/views/admin/settings/edit.blade.php --}}
@extends('admin.layouts.app')
@section('title','Settings — Admin')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-actions{display:flex;gap:8px;justify-content:flex-end}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
  .cm-btn-alt{background:#eef2f7;color:#111827}
</style>

@php use Illuminate\Support\Facades\Route as R; @endphp

{{-- Header --}}
<div class="mb-6 flex items-center justify-between">
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Paramètres du site</h1>
    <p class="mt-1 text-sm text-gray-500">Identité, contact, accueil, médias & réseaux sociaux.</p>
  </div>
  @if(R::has('admin.settings.index'))
    <a href="{{ route('admin.settings.index') }}"
       class="inline-flex items-center rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
      ← Retour à l’aperçu
    </a>
  @endif
</div>

{{-- Flash / Errors --}}
@if(session('success'))
  <div class="mb-4 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow-sm">
    {{ session('success') }}
  </div>
@endif
@if($errors->any())
  <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm">
    <ul class="list-disc list-inside space-y-1">
      @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
  </div>
@endif

@php
  $card   = "bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 overflow-hidden";
  $label  = "block text-[13px] font-semibold text-gray-800";
  $input  = "mt-1 w-full rounded-full border border-gray-200 bg-white/90 py-2.5 pl-10 pr-3 text-sm shadow-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition";
  $input2 = "mt-1 w-full rounded-xl border border-gray-200 bg-white/90 py-2.5 px-3 text-sm shadow-sm outline-none focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition";
@endphp

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" id="settingsForm" class="space-y-8">
  @csrf

  {{-- SECTION : Général --}}
  <section class="{{ $card }}">
    <header class="border-b border-gray-100 px-5 py-4">
      <h2 class="text-lg font-semibold text-gray-900">Général</h2>
      <p class="text-sm text-gray-500">Nom du site & informations de contact.</p>
    </header>

    <div class="grid grid-cols-1 gap-6 px-5 py-6 md:grid-cols-2">
      {{-- Nom du site --}}
      <div>
        <label class="{{ $label }}">Nom du site <span class="text-red-500">*</span></label>
        <div class="relative">
          <span class="pointer-events-none absolute left-3 top-2.5 text-gray-400">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M2 5a2 2 0 012-2h3l2 2h7a2 2 0 012 2v2H2V5z"/><path d="M2 9h16v6a2 2 0 01-2 2H4a2 2 0 01-2-2V9z"/></svg>
          </span>
          <input type="text" name="site_name" value="{{ old('site_name', $values['site_name']) }}"
                 class="{{ $input }} @error('site_name') ring-2 ring-red-400 @enderror"
                 placeholder="7erfa.ma" required>
        </div>
        @error('site_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
      </div>

      {{-- Email --}}
      <div>
        <label class="{{ $label }}">Email</label>
        <div class="relative">
          <span class="pointer-events-none absolute left-3 top-2.5 text-gray-400">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M2 4a2 2 0 012-2h12a2 2 0 012 2v1l-8 5-8-5V4z"/><path d="M18 8l-8 5-8-5v6a2 2 0 002 2h12a2 2 0 002-2V8z"/></svg>
          </span>
          <input type="email" name="contact_email" value="{{ old('contact_email', $values['contact_email']) }}"
                 class="{{ $input }}" placeholder="contact@7erfa.ma">
        </div>
      </div>

      {{-- Téléphone --}}
      <div>
        <label class="{{ $label }}">Téléphone</label>
        <div class="relative">
          <span class="pointer-events-none absolute left-3 top-2.5 text-gray-400">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M2 3a1 1 0 011-1h3l2 3-2 2 3 3 2-2 3 2v3a1 1 0 01-1 1c-8 0-11-7-11-11z"/></svg>
          </span>
          <input type="text" name="contact_phone" value="{{ old('contact_phone', $values['contact_phone']) }}"
                 class="{{ $input }}" placeholder="+212 5x xx xx xx">
        </div>
      </div>

      {{-- WhatsApp --}}
      <div>
        <label class="{{ $label }}">WhatsApp</label>
        <div class="relative">
          <span class="pointer-events-none absolute left-3 top-2.5 text-gray-400">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a9 9 0 00-7.7 13.5L3 22l6.7-1.3A9 9 0 1012 2z"/></svg>
          </span>
          <input type="text" name="whatsapp" value="{{ old('whatsapp', $values['whatsapp'] ?? '') }}"
                 class="{{ $input }}" placeholder="+212 6x xx xx xx">
        </div>
      </div>

      {{-- Ville --}}
      <div>
        <label class="{{ $label }}">Ville</label>
        <div class="relative">
          <span class="pointer-events-none absolute left-3 top-2.5 text-gray-400">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2l6 6-6 10L4 8l6-6z"/></svg>
          </span>
          <input type="text" name="city" value="{{ old('city', $values['city'] ?? '') }}"
                 class="{{ $input }}" placeholder="Casablanca">
        </div>
      </div>

      {{-- Adresse --}}
      <div>
        <label class="{{ $label }}">Adresse</label>
        <input type="text" name="contact_address" value="{{ old('contact_address', $values['contact_address']) }}"
               class="{{ $input2 }}" placeholder="Adresse complète">
      </div>

      {{-- À propos --}}
      <div class="md:col-span-2">
        <label class="{{ $label }}">À propos (court)</label>
        <div class="relative">
          <textarea id="short_about" name="short_about" rows="4" data-max="2000"
                    class="{{ $input2 }} min-h-[110px] pr-12"
                    placeholder="Brève description affichée sur la home.">{{ old('short_about', $values['short_about'] ?? '') }}</textarea>
          <span id="counter_short_about" class="absolute right-3 bottom-2 text-[11px] text-gray-400">0/2000</span>
        </div>
      </div>
    </div>
  </section>

  {{-- SECTION : Accueil (Hero) --}}
  <section class="{{ $card }}">
    <header class="border-b border-gray-100 px-5 py-4">
      <h2 class="text-lg font-semibold text-gray-900">Accueil (Hero)</h2>
      <p class="text-sm text-gray-500">Titre & sous-titre de la page d’accueil.</p>
    </header>
    <div class="grid grid-cols-1 gap-6 px-5 py-6 md:grid-cols-2">
      <div>
        <label class="{{ $label }}">Titre</label>
        <input type="text" name="hero_title" value="{{ old('hero_title', $values['hero_title']) }}"
               class="{{ $input2 }}" placeholder="Trouvez un artisan de confiance">
      </div>
      <div>
        <label class="{{ $label }}">Sous-titre</label>
        <input type="text" name="hero_subtitle" value="{{ old('hero_subtitle', $values['hero_subtitle']) }}"
               class="{{ $input2 }}" placeholder="Plomberie, électricité, peinture… près de chez vous">
      </div>
    </div>
  </section>

  {{-- SECTION : Logos & Favicon --}}
  <section class="{{ $card }}">
    <header class="border-b border-gray-100 px-5 py-4">
      <h2 class="text-lg font-semibold text-gray-900">Logos & Favicon</h2>
    </header>

    <div class="grid grid-cols-1 gap-6 px-5 py-6 md:grid-cols-3">
      @foreach(['logo_light' => 'Logo (clair)','logo_dark'=>'Logo (sombre)','favicon'=>'Favicon'] as $key=>$labelTxt)
        <div>
          <label class="{{ $label }}">{{ $labelTxt }}</label>

          @php $has = !empty($values[$key]); @endphp
          <div class="mt-2 flex items-center gap-3">
            <img id="preview_{{ $key }}"
                 @if($has) src="{{ asset('storage/'.$values[$key]) }}" @endif
                 class="@if(!$has) hidden @endif h-12 w-auto rounded border bg-gray-50 object-contain">
            @if($has)
              <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs text-red-600">
                <input type="checkbox" name="delete_{{ $key }}" value="1" class="rounded border-gray-300">
                Supprimer
              </label>
            @endif
          </div>

          <div data-drop="{{ $key }}"
               class="mt-3 cursor-pointer rounded-2xl border-2 border-dashed border-gray-300 p-4 text-center text-xs text-gray-500 transition hover:bg-gray-50">
            Glisser-déposer ou cliquer pour choisir
            <input type="file" name="{{ $key }}" accept="{{ $key=='favicon'?'.png,.ico':'.png,.jpg,.jpeg,.webp' }}"
                   class="hidden" id="input_{{ $key }}">
          </div>

          <p class="mt-1 text-xs text-gray-400">
            @if($key=='favicon') PNG/ICO ≤ 1 Mo — idéal 32×32 ou 64×64
            @else PNG/JPG/WEBP ≤ 2 Mo
            @endif
          </p>
        </div>
      @endforeach
    </div>
  </section>

  {{-- SECTION : Réseaux sociaux --}}
  <section class="{{ $card }}">
    <header class="border-b border-gray-100 px-5 py-4">
      <h2 class="text-lg font-semibold text-gray-900">Réseaux sociaux</h2>
    </header>

    <div class="grid grid-cols-1 gap-6 px-5 py-6 md:grid-cols-3">
      <div>
        <label class="{{ $label }}">Facebook</label>
        <div class="relative">
          <span class="pointer-events-none absolute left-3 top-2.5 text-gray-400">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M11 2h3v4h-2c-.5 0-1 .5-1 1v2h3l-1 4h-2v5H8v-5H6v-4h2V7a3 3 0 013-3z"/></svg>
          </span>
          <input type="url" name="facebook_url" value="{{ old('facebook_url', $values['facebook_url']) }}"
                 class="{{ $input }}" placeholder="https://facebook.com/…">
        </div>
      </div>
      <div>
        <label class="{{ $label }}">Instagram</label>
        <div class="relative">
          <span class="pointer-events-none absolute left-3 top-2.5 text-gray-400">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm11 3a1 1 0 100 2 1 1 0 000-2zM7 8a5 5 0 105 5 5 5 0 00-5-5z"/></svg>
          </span>
          <input type="url" name="instagram_url" value="{{ old('instagram_url', $values['instagram_url']) }}"
                 class="{{ $input }}" placeholder="https://instagram.com/…">
        </div>
      </div>
      <div>
        <label class="{{ $label }}">Twitter / X</label>
        <div class="relative">
          <span class="pointer-events-none absolute left-3 top-2.5 text-gray-400">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 4l7 8-7 8h4l7-8-7-8H3zm10 0l7 8-7 8h4l7-8-7-8h-4z"/></svg>
          </span>
          <input type="url" name="twitter_url" value="{{ old('twitter_url', $values['twitter_url']) }}"
                 class="{{ $input }}" placeholder="https://x.com/…">
        </div>
      </div>
    </div>
  </section>

  {{-- Actions --}}
  <div class="sticky bottom-0 left-0 right-0 border-t border-gray-200 bg-white/90 px-3 py-3 shadow-sm backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-end gap-3">
      <a href="{{ route('admin.settings.index') }}"
         class="inline-flex items-center rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
        Annuler
      </a>
      <button type="submit"
              class="inline-flex items-center rounded-full bg-blue-600 px-5 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
        Enregistrer
      </button>
    </div>
  </div>
</form>

<p class="mt-6 text-xs text-gray-400">Si les images n’apparaissent pas : <code>php artisan storage:link</code>.</p>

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


{{-- JS: drag & drop + preview + compteur caractères --}}
<script>
(function () {
  // Drag & drop + previews
  ['logo_light','logo_dark','favicon'].forEach((id)=>{
    const box=document.querySelector(`[data-drop="${id}"]`);
    const input=document.getElementById(`input_${id}`);
    const preview=document.getElementById(`preview_${id}`);
    if(!box||!input) return;

    const setPreview=(file)=>{
      if(!file) return;
      const r=new FileReader();
      r.onload=(e)=>{ if(preview){ preview.src=e.target.result; preview.classList.remove('hidden'); } };
      r.readAsDataURL(file);
    };

    box.addEventListener('click',()=>input.click());
    ['dragenter','dragover'].forEach(evt=>box.addEventListener(evt,(e)=>{e.preventDefault(); box.classList.add('bg-gray-100');}));
    ['dragleave','drop'].forEach(evt=>box.addEventListener(evt,(e)=>{e.preventDefault(); box.classList.remove('bg-gray-100');}));
    box.addEventListener('drop',(e)=>{ const f=e.dataTransfer?.files?.[0]; if(!f) return; input.files=e.dataTransfer.files; setPreview(f); });
    input.addEventListener('change',()=>setPreview(input.files?.[0]));
  });

  // Compteur de caractères
  const ta=document.getElementById('short_about');
  const badge=document.getElementById('counter_short_about');
  if(ta && badge){
    const max=parseInt(ta.getAttribute('data-max')||'2000',10);
    const upd=()=>{ badge.textContent = `${ta.value.length}/${max}`; };
    ta.addEventListener('input',upd); upd();
  }
})();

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
@endsection
