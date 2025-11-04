{{-- resources/views/admin/blog/create.blade.php --}}
@extends('admin.layouts.app')
@section('title','Créer un article — Admin')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
<div
  x-data="blogCreate({
    initial: {
      title: @js(old('titre','')),
      content: @js(old('contenu','')),
      category: @js(old('category','')),
      datePub: @js(old('date_publication','')),
      tags: @js(old('tags','')),      // ⬅️ NEW
    }
  })"
  x-init="init()"
  class="space-y-8"
>
  {{-- TOP BAR --}}
  <div class="relative rounded-2xl bg-gradient-to-br from-sky-600 via-indigo-400 to-purple-400 p-[1px] shadow-sm">
    <div class="rounded-2xl bg-white/95 backdrop-blur p-5 md:p-6">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <nav class="text-xs md:text-sm text-gray-500">
            <ol class="flex items-center gap-2">
              <li><a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a></li>
              <li class="text-gray-400">/</li>
              <li><a href="{{ route('admin.blog.index') }}" class="hover:text-gray-700">Blog</a></li>
              <li class="text-gray-400">/</li>
              <li class="text-gray-900 font-medium">Créer</li>
            </ol>
          </nav>
          <div class="mt-2 flex items-center gap-2">
            <h1 class="text-xl md:text-2xl font-semibold text-gray-900">Nouvel article</h1>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 text-xs">
              <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> brouillon
            </span>
          </div>
        </div>

        <div class="hidden md:flex items-center gap-2">
          <a href="{{ route('admin.blog.index') }}"
             class="px-4 py-2 rounded-full border border-gray-300 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Annuler</a>
          <button form="create-form" type="submit"
                  class="px-4 py-2 rounded-full bg-blue-400 text-white text-sm font-medium shadow-sm hover:bg-blue-700">
            Enregistrer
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

  <form id="create-form" method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">

      {{-- WRITER (span 3) --}}
      <section class="xl:col-span-3 space-y-6">

        {{-- COVER --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-base font-semibold text-gray-900">Image de couverture</h2>
              <p class="text-sm text-gray-500">PNG/JPG/WEBP (≤4Mo) — idéal ~1200×630</p>
            </div>
            <div class="flex items-center gap-2">
              <button type="button" class="text-xs px-3 py-1.5 rounded-full border bg-white hover:bg-gray-50"
                      @click="$refs.file.click()">Choisir…</button>
              <button type="button" class="text-xs px-3 py-1.5 rounded-full border bg-white hover:bg-gray-50"
                      @click="clearPreview()" x-show="imagePreview">Retirer</button>
            </div>
          </div>

          <div class="mt-4">
            <div
              class="group relative rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50 overflow-hidden"
              x-on:dragover.prevent="$el.classList.add('ring-2','ring-blue-400')"
              x-on:dragleave.prevent="$el.classList.remove('ring-2','ring-blue-400')"
              x-on:drop.prevent="
                $el.classList.remove('ring-2','ring-blue-400');
                const f = $event.dataTransfer.files?.[0]; if (f) selectImage(f);
              "
            >
              <template x-if="imagePreview">
                <img :src="imagePreview" class="w-full h-64 md:h-72 object-cover transition-transform duration-300 group-hover:scale-[1.02]">
              </template>

              <template x-if="!imagePreview">
                <div class="h-64 md:h-72 grid place-items-center text-center p-6 text-gray-600">
                  <div>
                    <div class="text-4xl mb-1">🖼️</div>
                    <p class="text-sm">Glissez-déposez une image ou cliquez pour sélectionner.</p>
                  </div>
                </div>
              </template>

              <input id="image" name="image" type="file" accept=".png,.jpg,.jpeg,.webp"
                     class="sr-only" x-ref="file" @change="handleFile($event)">
            </div>

            <div class="mt-3 flex items-center justify-between text-xs text-gray-500">
              <span x-show="fileName" class="truncate">Fichier : <span class="font-medium" x-text="fileName"></span></span>
            </div>
          </div>
        </div>

        {{-- TITLE + EDITOR --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
          <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-900">Titre *</label>
            <div class="mt-2 relative">
              <input type="text" name="titre" x-model="title" maxlength="180"
                     class="w-full rounded-xl border border-gray-200 px-4 py-3 text-base shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                     placeholder="Titre de l’article" required>
              <div class="absolute bottom-2 right-3 text-xs text-gray-400" x-text="`${title.length}/180`"></div>
            </div>
          </div>

          {{-- Tabs --}}
          <div class="flex items-center gap-2 border-b">
            <button type="button" :class="tab==='write' ? 'tab-active' : 'tab'" @click="tab='write'">Écrire</button>
            <button type="button" :class="tab==='preview' ? 'tab-active' : 'tab'" @click="tab='preview'">Aperçu</button>
            <div class="ml-auto flex items-center gap-3 text-xs text-gray-500">
              <span x-text="`${wordCount(content)} mots`"></span>
              <span>•</span>
              <span x-text="`${readingTime(content)} min`"></span>
              <label class="inline-flex items-center gap-2 ml-2">
                <input type="checkbox" class="rounded border-gray-300 text-gray-700" x-model="darkPreview">
                Thème sombre
              </label>
            </div>
          </div>
          <style>
            .tab{@apply px-3 py-2 text-sm text-gray-500 hover:text-gray-700;}
            .tab-active{@apply px-3 py-2 text-sm text-blue-400 border-b-2 border-blue-400;}
            .btn-tool{ @apply px-3 py-1.5 text-xs rounded-full border border-gray-200 bg-white hover:bg-gray-50 shadow-sm; }
          </style>

          {{-- Toolbar --}}
          <div x-show="tab==='write'" class="mt-4 flex flex-wrap items-center gap-2">
            <button type="button" class="btn-tool" @click="wrap('**','**')" title="Gras (Ctrl/Cmd+B)"><span class="font-semibold">B</span></button>
            <button type="button" class="btn-tool italic" @click="wrap('*','*')" title="Italique (Ctrl/Cmd+I)">I</button>
            <button type="button" class="btn-tool" @click="prefix('## ')" title="Titre H2">H2</button>
            <button type="button" class="btn-tool" @click="prefix('- ')" title="Liste">Liste</button>
            <button type="button" class="btn-tool" @click="insert('[texte](https://)')" title="Lien (Ctrl/Cmd+K)">Lien</button>
            <button type="button" class="btn-tool" @click="insert('> Astuce\\n')" title="Citation">Citation</button>
            <button type="button" class="btn-tool" @click="insert('```\\ncode ici\\n```\\n')" title="Code">Code</button>
            <span class="text-xs text-gray-400 ml-2">Astuce : Ctrl/Cmd+B, I, K</span>
          </div>

          {{-- Textarea --}}
          <div x-show="tab==='write'" class="mt-3">
            <textarea name="contenu" rows="16" x-model="content" x-ref="content"
                      class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm leading-6 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                      placeholder="Rédigez votre article ici…" required></textarea>
          </div>

          {{-- Preview --}}
          <div x-show="tab==='preview'"
               :class="darkPreview ? 'mt-4 prose prose-sm max-w-none bg-gray-900 text-gray-100 rounded-xl p-4 border border-gray-800' : 'mt-4 prose prose-sm max-w-none bg-gray-50 text-gray-900 rounded-xl p-4 border'">
            <div x-html="renderPreview(content, darkPreview)"></div>
          </div>
        </div>
      </section>

      {{-- SIDEBAR --}}
      <aside class="space-y-6">
        {{-- Meta --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6 space-y-4">
          <h2 class="text-base font-semibold text-gray-900">Métadonnées</h2>

          <div>
            <label class="block text-sm font-medium text-gray-800">Catégorie</label>
            <input type="text" name="category" x-model="category"
                   class="mt-2 w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                   placeholder="Ex: Décoration, Plomberie…">
          </div>

          {{-- ⭐ NEW: Tags --}}
          <div>
            <label class="block text-sm font-medium text-gray-800">Tags</label>
            <input type="text" name="tags" x-model="tags"
                   class="mt-2 w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                   placeholder="Ex: plomberie, DIY, réparation">
            <p class="text-xs text-gray-500 mt-1">Séparez par des virgules.</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-800">Date de publication *</label>
            <input type="date" name="date_publication" x-model="datePub"
                   class="mt-2 w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                   required>
          </div>
        </div>

        {{-- Quick insert --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
          <h3 class="text-sm font-semibold text-gray-900 mb-3">Blocs rapides</h3>
          <div class="flex flex-wrap gap-2">
            <button type="button" class="btn-tool" @click="insert('## Introduction\\n\\n')">Intro</button>
            <button type="button" class="btn-tool" @click="insert('## Étapes\\n- Étape 1\\n- Étape 2\\n- Étape 3\\n')">Étapes</button>
            <button type="button" class="btn-tool" @click="insert('## Astuces\\n> Conseil pratique…\\n')">Astuces</button>
            <button type="button" class="btn-tool" @click="insert('## Conclusion\\n\\n')">Conclusion</button>
          </div>
        </div>

        {{-- Stats --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
          <h3 class="text-sm font-semibold text-gray-900 mb-3">Statistiques</h3>
          <ul class="text-sm text-gray-700 space-y-2">
            <li class="flex justify-between"><span>Mots</span><span x-text="wordCount(content)"></span></li>
            <li class="flex justify-between"><span>Lecture</span><span x-text="`${readingTime(content)} min`"></span></li>
            <li class="flex justify-between"><span>Paragraphes</span><span x-text="paragraphs(content)"></span></li>
            <li class="flex justify-between"><span>H2</span><span x-text="headings(content).length"></span></li>
          </ul>
        </div>

        {{-- Mobile actions --}}
        <div class="md:hidden flex gap-3">
          <a href="{{ route('admin.blog.index') }}"
             class="flex-1 text-center px-4 py-2 rounded-full border border-gray-300 text-sm font-medium text-gray-700 bg-white">
            Annuler
          </a>
          <button form="create-form" type="submit"
                  class="flex-1 px-4 py-2 rounded-full bg-blue-400 text-white text-sm font-medium shadow-sm">
            Enregistrer
          </button>
        </div>
      </aside>
    </div>

    {{-- DESKTOP ACTIONS --}}
    <div class="hidden md:flex justify-end gap-3">
      <a href="{{ route('admin.blog.index') }}"
         class="px-4 py-2 rounded-full border border-gray-300 text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
        Annuler
      </a>
      <button type="submit"
              class="px-4 py-2 rounded-full bg-blue-400 text-white text-sm font-medium shadow-sm hover:bg-blue-700">
        Enregistrer
      </button>
    </div>
  </form>
</div>

{{-- Popup blog create --}}
<div id="blogCreateModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Succès</div>
    <div class="cm-body" id="blogCreateModalText">Action effectuée.</div>
    <button type="button" id="blogCreateModalClose" class="cm-btn">OK</button>
  </div>
</div>


<script>
function blogCreate({ initial }) {
  return {
    // state
    title: initial.title || '',
    content: initial.content || '',
    category: initial.category || '',
    datePub: initial.datePub || '',
    tags: initial.tags || '',            // ⬅️ NEW
    imagePreview: null,
    fileName: '',
    tab: 'write',
    darkPreview: false,

    init(){},

    // image
    handleFile(e){ const f=e.target.files?.[0]; if(f) this.selectImage(f); },
    selectImage(file){
      this.fileName = file.name;
      const reader = new FileReader();
      reader.onload = (ev) => { this.imagePreview = ev.target.result; };
      reader.readAsDataURL(file);
    },
    clearPreview(){ this.imagePreview = null; this.fileName=''; },

    // editor utils (lite)
    wordCount(t){ return (t||'').trim().split(/\s+/).filter(Boolean).length; },
    readingTime(t){ const mins = Math.max(1, Math.round(this.wordCount(t)/200)); return mins; },
    paragraphs(t){ return (t||'').split(/\n\s*\n/).filter(s=>s.trim().length).length; },
    headings(t){ return (t||'').split(/\n/).filter(l=>l.startsWith('## ')).map(h=>h.replace(/^##\s+/,'').trim()); },

    insert(snippet){
      const ta = this.$refs.content; if(!ta) return;
      const s = ta.selectionStart, e = ta.selectionEnd;
      this.content = (this.content||'').slice(0,s) + snippet + (this.content||'').slice(e);
      this.$nextTick(()=>{ ta.selectionStart = ta.selectionEnd = s + snippet.length; ta.focus(); });
    },
    prefix(pfx){
      const ta=this.$refs.content; if(!ta) return;
      const s=ta.selectionStart, e=ta.selectionEnd;
      const before=this.content.slice(0,s), sel=this.content.slice(s,e), after=this.content.slice(e);
      const block=(sel||'').split('\n').map(l=>l.startsWith(pfx)?l:pfx+l).join('\n') || pfx;
      this.content = before + block + after; this.$nextTick(()=>ta.focus());
    },
    wrap(L,R){
      const ta=this.$refs.content; if(!ta) return;
      const s=ta.selectionStart, e=ta.selectionEnd;
      const before=this.content.slice(0,s), sel=this.content.slice(s,e)||'texte', after=this.content.slice(e);
      this.content = before + L + sel + R + after;
      this.$nextTick(()=>{ ta.focus(); ta.selectionStart=s+L.length; ta.selectionEnd=s+L.length+sel.length; });
    },

    // preview
    renderPreview(t, dark=false){
      if(!t) return '<p class="opacity-60">(Aucun contenu)</p>';
      let html = t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
      html = html.replace(/^###\s(.+)$/gm, '<h3 class="font-semibold text-base mt-3 mb-2">$1</h3>');
      html = html.replace(/^##\s(.+)$/gm, '<h2 class="font-semibold text-lg mt-5 mb-3">$1</h2>');
      html = html.replace(/^>\s(.+)$/gm, `<blockquote class="${dark?'border-l-4 border-blue-400/60 bg-white/5 text-inherit':'border-l-4 border-blue-200 bg-blue-50 text-gray-700'} rounded-r px-3 py-2 my-3">$1</blockquote>`);
      html = html.replace(/^\-\s(.+)$/gm, '<li>$1</li>');
      html = html.replace(/```([\s\S]*?)```/g, '<pre class="rounded-lg p-3 overflow-x-auto '+(dark?'bg-black/40 text-gray-100 border border-gray-800':'bg-gray-900 text-gray-100')+'"><code>$1</code></pre>');
      html = html.replace(/\*\*(.+?)\*\*/g,'<strong>$1</strong>').replace(/\*(.+?)\*/g,'<em>$1</em>');
      html = html.replace(/\[(.+?)\]\((.+?)\)/g,'<a class="underline '+(dark?'text-blue-300 hover:text-blue-200':'text-blue-600 hover:text-blue-700')+'" href="$2" target="_blank">$1</a>');
      html = html.replace(/(?:\r?\n){2,}/g,'</p><p>');
      html = '<p>'+html+'</p>';
      html = html.replace(/(<p>)(<li>)/g,'<ul class="list-disc pl-5 space-y-1">$2')
                 .replace(/(<\/li>)(<\/p>)/g,'$1</ul>');
      return html;
    },
  }
}

document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('blogCreateModal');
  if (!modal) return;

  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('blogCreateModalText');
  const close = document.getElementById('blogCreateModalClose');

  function show(t, msg){
    title.textContent = t || 'Succès';
    if (Array.isArray(msg)){
      text.innerHTML = '<ul style="margin:0 0 0 18px;padding:0">' + msg.map(e=>`<li>${e}</li>`).join('') + '</ul>';
    } else {
      text.textContent = msg || 'Action effectuée.';
    }
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  const okMsg = @json(session('success') ?? session('ok'));
  const koMsg = @json(session('error') ?? session('ko'));
  const errs  = @json($errors->all());

  if (okMsg){
    const m = String(okMsg).toLowerCase();
    if (m.includes('enregistr'))        show('Article enregistré', okMsg);
    else if (m.includes('cré')||m.includes('cree')) show('Article créé', okMsg);
    else if (m.includes('brouillon'))   show('Brouillon enregistré', okMsg);
    else                                 show('Succès', okMsg);
    return;
  }
  if (koMsg){ show('Erreur', koMsg); return; }
  if (errs && errs.length){ show('Erreurs de validation', errs); }
});
</script>
@endsection