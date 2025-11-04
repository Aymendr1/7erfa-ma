@extends('artisan.layouts.app')
@section('title','Paramètres')
@section('page_title','Paramètres')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
  {{-- Alerts --}}
  @if(session('success_prefs'))
    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700 text-sm">
      {{ session('success_prefs') }}
    </div>
  @endif
  @if(session('success_pwd'))
    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700 text-sm">
      {{ session('success_pwd') }}
    </div>
  @endif
  @if ($errors->any())
    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-700 text-sm">
      <ul class="list-disc list-inside">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- ✨ Apparence & Interface (remplace l’ancienne section Préférences) --}}
    <section
      class="xl:col-span-2 bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6"
      x-data="{
        theme:   localStorage.getItem('ui_theme')   || 'system',   // system | light | dark
        density: localStorage.getItem('ui_density') || 'normal',   // normal | compact
        lang:    localStorage.getItem('ui_lang')    || 'fr',       // fr | ar | en
        accent:  localStorage.getItem('ui_accent')  || 'blue',     // blue | green | purple
        flash:false,
        apply(){
          // 1) Thème (classe 'dark' sur <html>)
          const prefDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
          document.documentElement.classList.toggle('dark', this.theme === 'dark' || (this.theme === 'system' && prefDark));

          // 2) Densité (classe utilitaire sur <body>)
          document.body.classList.toggle('ui-compact', this.density === 'compact');

          // 3) Couleur d’accent → variable CSS (mapping pour une teinte nette)
          const MAP = { blue:'#2563eb', green:'#059669', purple:'#7c3aed' };
          document.documentElement.style.setProperty('--ui-accent', MAP[this.accent] || this.accent);
        },
        save(){
          localStorage.setItem('ui_theme',   this.theme);
          localStorage.setItem('ui_density', this.density);
          localStorage.setItem('ui_lang',    this.lang);
          localStorage.setItem('ui_accent',  this.accent);
          this.apply();
          this.flash = true; setTimeout(()=> this.flash = false, 1200);
        },
        reset(){
          ['ui_theme','ui_density','ui_lang','ui_accent'].forEach(k=>localStorage.removeItem(k));
          this.theme='system'; this.density='normal'; this.lang='fr'; this.accent='blue';
          this.apply();
          this.flash = true; setTimeout(()=> this.flash = false, 1200);
        }
      }"
      x-init="apply()"
    >
      {{-- ➕ Styles minimes pour voir l’effet immédiatement (dark + accent) --}}
      <style>
        /* Thème sombre (sans dépendre du prefixe Tailwind 'dark:') */
        .dark body { background-color:#0b1220; color:#e5e7eb; }
        .dark .bg-white { background-color:#111827 !important; }
        .dark .text-gray-900 { color:#e5e7eb !important; }
        .dark .text-gray-800 { color:#e5e7eb !important; }
        .dark .text-gray-700 { color:#d1d5db !important; }
        .dark .text-gray-600 { color:#9ca3af !important; }
        .dark .border-gray-100 { border-color:#1f2937 !important; }
        .dark .ring-gray-100 { --tw-ring-color:#1f2937 !important; }
        .dark .hover\:bg-gray-50:hover { background-color:#0f172a !important; }

        /* Accent global (remplace le bleu Tailwind le plus courant) */
        :root { --ui-accent:#2563eb; } /* défaut */
        .text-blue-600, .hover\:text-blue-600:hover { color: var(--ui-accent) !important; }
        .bg-blue-600, .hover\:bg-blue-700:hover { background-color: var(--ui-accent) !important; }
        .border-blue-200 { border-color: color-mix(in srgb, var(--ui-accent) 30%, white) !important; }

        /* Densité compacte : réduis subtilement les espacements */
        .ui-compact .p-6{padding:1.25rem;}
        .ui-compact .px-5{padding-left:1rem;padding-right:1rem;}
        .ui-compact .py-2{padding-top:0.375rem;padding-bottom:0.375rem;}
      </style>

      <div class="mb-4">
        <h2 class="text-base font-semibold text-gray-900">Apparence & Interface</h2>
        <p class="text-sm text-gray-500">
          Personnalisez l’affichage côté appareil (enregistré sur votre navigateur). Aucune donnée envoyée au serveur.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Thème</label>
          <select x-model="theme" class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="system">Système</option>
            <option value="light">Clair</option>
            <option value="dark">Sombre</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Densité</label>
          <select x-model="density" class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="normal">Normale</option>
            <option value="compact">Compacte</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Langue (préférence locale)</label>
          <select x-model="lang" class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="fr">Français</option>
            <option value="ar">العربية</option>
            <option value="en">English</option>
          </select>
          <p class="text-xs text-gray-500 mt-1">Astuce : on pourra brancher cette valeur plus tard au système d’i18n.</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Couleur d’accent</label>
          <select x-model="accent" class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <option value="blue">Bleu</option>
            <option value="green">Vert</option>
            <option value="purple">Violet</option>
          </select>
        </div>
      </div>

      {{-- Aperçu mini --}}
      <div class="mt-6">
        <div class="rounded-xl border border-gray-200 p-4" :class="density === 'compact' ? 'text-sm' : ''">
          <div class="flex items-center justify-between">
            <div>
              <p class="font-medium text-gray-900">Aperçu</p>
              <p class="text-xs text-gray-500">Boutons et densité s’adaptent à vos choix.</p>
            </div>
            <button type="button"
                    class="rounded-full px-3 py-1.5 text-white text-xs font-medium"
                    :style="background-color: var(--ui-accent)">
              Bouton d’exemple
            </button>
          </div>
        </div>
      </div>

      <div class="pt-4 mt-4 border-t border-gray-100 flex items-center gap-3">
        <button type="button" @click="save()"
                class="rounded-full bg-blue-600 px-5 py-2 text-white text-sm font-medium hover:bg-blue-700 transition">
          Enregistrer
        </button>
        <button type="button" @click="reset()"
                class="rounded-full bg-white border px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
          Réinitialiser
        </button>
        <span x-show="flash" class="text-xs text-emerald-600">Sauvegardé ✓</span>
      </div>
    </section>

    {{-- Security --}}
    <aside class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
      <div class="mb-4">
        <h2 class="text-base font-semibold text-gray-900">Sécurité</h2>
        <p class="text-sm text-gray-500">Mettre à jour votre mot de passe.</p>
      </div>

      <form method="POST" action="{{ route('artisan.settings.updatePassword') }}" class="space-y-3">
        @csrf
        <div>
          <label class="block text-sm font-medium text-gray-700">Mot de passe actuel</label>
          <input type="password" name="current_password"
                 class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Nouveau mot de passe</label>
          <input type="password" name="password"
                 class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
          <p class="text-xs text-gray-500 mt-1">8 caractères mini, lettres & chiffres.</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
          <input type="password" name="password_confirmation"
                 class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
        </div>

        <div class="pt-2">
          <button class="rounded-full bg-blue-400 px-5 py-2 text-white text-sm font-medium hover:bg-blue-500 transition">
            Mettre à jour
          </button>
        </div>
      </form>
    </aside>

    {{-- Ne pas déranger (client-side only) --}}
    <section
      x-data="{
        enabled: localStorage.getItem('dnd_enabled') === '1',
        start: localStorage.getItem('dnd_start') || '22:00',
        end:   localStorage.getItem('dnd_end')   || '08:00',
        save(){
          localStorage.setItem('dnd_enabled', this.enabled ? '1' : '0');
          localStorage.setItem('dnd_start', this.start);
          localStorage.setItem('dnd_end', this.end);
          this.flash=true; setTimeout(()=>this.flash=false, 1200);
        },
        flash:false
      }"
      class="xl:col-span-3 bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6"
    >
      <div class="mb-4">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="text-base font-semibold text-gray-900">Ne pas déranger</h2>
            <p class="text-sm text-gray-500">Bloquez les notifications locales pendant une plage horaire.</p>
          </div>
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" x-model="enabled" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            <span class="text-sm text-gray-800" x-text="enabled ? 'Activé' : 'Désactivé'"></span>
          </label>
        </div>

        <div class="pt-4 mt-4 border-t border-gray-100">
          <button type="button" @click="save()"
                  class="w-full rounded-full bg-blue-600 px-5 py-2 text-white text-sm font-medium hover:bg-blue-700 transition">
            Enregistrer
          </button>
          <span x-show="flash" class="block mt-2 text-xs text-emerald-600">Sauvegardé ✓</span>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Début</label>
          <input type="time" x-model="start" class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Fin</label>
          <input type="time" x-model="end" class="mt-1 w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
        </div>
      </div>

      <p class="mt-3 text-xs text-gray-500">
        Conseil : la plage DND est stockée dans votre navigateur (localStorage). Vous pourrez plus tard la synchroniser côté serveur
        si on souhaite bloquer aussi les e-mails/SMS pendant ces heures.
      </p>
    </section>
  </div>

  {{-- Popup settings --}}
<div id="settingsModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Succès</div>
    <div class="cm-body" id="settingsModalText">Action effectuée.</div>
    <button type="button" id="settingsModalClose" class="cm-btn">OK</button>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('settingsModal');
  if (!modal) return;

  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('settingsModalText');
  const close = document.getElementById('settingsModalClose');

  function show(t, msg){
    title.textContent = t || 'Succès';
    if (Array.isArray(msg)) {
      text.innerHTML = '<ul style="margin:0 0 0 18px;padding:0">'+ msg.map(e=>`<li>${e}</li>`).join('') +'</ul>';
    } else {
      text.textContent = msg || 'Action effectuée.';
    }
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  // Rendre dispo pour Alpine (si tu veux l’appeler depuis save()) :
  window.cmPopup = (t, msg) => show(t, msg);

  // ① Popups après retour serveur (mot de passe / erreurs de validation)
  const successPrefs = @json(session('success_prefs'));
  const successPwd   = @json(session('success_pwd'));
  const errors       = @json($errors->all());

  if (successPrefs) { show('Préférences enregistrées', successPrefs); return; }
  if (successPwd)   { show('Mot de passe mis à jour', successPwd);     return; }
  if (errors && errors.length) { show('Erreurs', errors); return; }

  // ② Popups immédiats côté client pour les boutons "Enregistrer"
  //    (préférences & ne pas déranger) – sans modifier ton HTML existant.
  const saveButtons = Array.from(document.querySelectorAll('button'))
    .filter(b => b.textContent.trim().toLowerCase() === 'enregistrer');
  saveButtons.forEach(b => {
    b.addEventListener('click', () => {
      // Laisse Alpine/JS faire la vraie sauvegarde (localStorage),
      // on affiche juste un feedback visuel instantané.
      show('Préférences enregistrées', 'Vos préférences ont été enregistrées sur cet appareil.');
    });
  });
});
</script>
@endpush
