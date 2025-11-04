{{-- resources/views/admin/blog/edit.blade.php --}}
@extends('admin.layouts.app')
@section('title','Éditer article — Admin')

@section('content')
<div
  x-data="blogEditorPlus({
    initial: {
      title: @js(old('titre', $post->titre)),
      content: @js(old('contenu', $post->contenu)),
      category: @js(old('category', $post->category)),
      datePub: @js(old('date_publication', optional($post->date_publication)->toDateString())),
      img: @js($post->image_path ? asset('storage/'.$post->image_path) : null),
      hasImg: @js((bool) $post->image_path),
      tags: @js(old('tags', $post->tags->pluck('name')->join(', '))) {{-- expects $post->tags relation --}}
    },
    draftKey: 'blog-edit-{{ $post->id }}'
  })"
  x-init="init()"
  class="space-y-8"
>

  {{-- TOP BAR + PROGRESS --}}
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
              <li class="text-gray-900 font-medium">Éditer</li>
            </ol>
          </nav>
          <div class="mt-2 flex items-center gap-2">
            <h1 class="text-xl md:text-2xl font-semibold text-gray-900">Modifier l’article</h1>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 text-xs">
              <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> en cours
            </span>
          </div>
          <div class="mt-1 text-xs text-gray-500">
            Brouillon local : <span x-text="lastSavedAt || '—'"></span>
          </div>
        </div>

        <div class="hidden md:flex items-center gap-2">
          <button type="button" class="px-3 py-2 text-xs rounded-full border bg-white hover:bg-gray-50"
                  @click="showHelp = true">Raccourcis ?</button>
          <button type="button" class="px-3 py-2 text-xs rounded-full border bg-white hover:bg-gray-50"
                  @click="formatDoc()">Formater</button>
          <a href="{{ route('admin.blog.index') }}"
             class="px-4 py-2 rounded-full border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">Annuler</a>
          <button form="edit-form" type="submit"
                  class="px-4 py-2 rounded-full bg-blue-400 text-white text-sm font-medium shadow-sm hover:bg-blue-700">
            Enregistrer
          </button>
        </div>
      </div>
    </div>
    <div class="absolute -bottom-1 left-0 right-0 h-1 bg-gray-100 rounded-b-2xl overflow-hidden">
      <div class="h-full bg-gradient-to-r from-blue-400 to-violet-400"
           :style="`width:${scrollPct}%`"></div>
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

  <form id="edit-form" method="POST" action="{{ route('admin.blog.update', $post) }}" enctype="multipart/form-data" x-on:submit="beforeSubmit">
    @csrf @method('PUT')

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
                      @click="clearPreview()" x-show="imagePreview || hasImage">Retirer</button>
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
              <div class="flex items-center gap-3">
                <span x-show="fileName" class="truncate">Fichier : <span class="font-medium" x-text="fileName"></span></span>
                <span x-show="hasImage" class="inline-flex items-center gap-2">
                  <input type="checkbox" name="delete_image" value="1"
                         class="rounded border-gray-300 text-red-600 focus:ring-red-500"> Supprimer l’image actuelle
                </span>
              </div>
              <a x-show="hasImage" :href="imageOriginal" target="_blank" class="text-blue-400 hover:underline">Voir l’original</a>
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
                     required>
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
              <label class="inline-flex items-center gap-2">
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
            <button type="button" class="btn-tool" @click="insert('> Astuce\n')" title="Citation">Citation</button>
            <button type="button" class="btn-tool" @click="insert('```\ncode ici\n```\n')" title="Code">Code</button>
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
               :class="darkPreview ? 'mt-4 prose prose-sm max-w-none bg-gray-900 text-gray-100 rounded-xl p-4 border border-gray-800' : 'mt-4 prose prose-sm max-w-none bg-gray-50 text-gray-900 rounded-xl p-4 border'}">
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
                   class="mt-2 w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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

          <div class="pt-3 mt-2 border-t">
            <div class="flex items-center justify-between">
              <button type="button" class="text-xs px-3 py-1.5 rounded-full border bg-white hover:bg-gray-50"
                      @click="saveDraft()">Sauver le brouillon</button>
              <div class="flex items-center gap-2">
                <button type="button" class="text-xs text-gray-500 hover:underline" @click="restoreDraft()">Restaurer</button>
                <button type="button" class="text-xs text-red-600 hover:underline" @click="clearDraft()">Vider</button>
              </div>
            </div>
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

        {{-- TOC --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
          <h3 class="text-sm font-semibold text-gray-900 mb-2">Plan de l’article</h3>
          <ol class="text-sm text-gray-700 space-y-1 list-decimal list-inside">
            <template x-for="h in headings(content)" :key="h">
              <li x-text="h"></li>
            </template>
            <p x-show="!headings(content).length" class="text-gray-400">— Aucun titre (H2) —</p>
          </ol>
        </div>

        {{-- Quick insert --}}
        <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
          <h3 class="text-sm font-semibold text-gray-900 mb-3">Blocs rapides</h3>
          <div class="flex flex-wrap gap-2">
            <button type="button" class="btn-tool" @click="insert('## Introduction\n\n')">Intro</button>
            <button type="button" class="btn-tool" @click="insert('## Étapes\n- Étape 1\n- Étape 2\n- Étape 3\n')">Étapes</button>
            <button type="button" class="btn-tool" @click="insert('## Astuces\n> Conseil pratique…\n')">Astuces</button>
            <button type="button" class="btn-tool" @click="insert('## Conclusion\n\n')">Conclusion</button>
          </div>
        </div>

        {{-- Mobile actions --}}
        <div class="md:hidden flex gap-3">
          <a href="{{ route('admin.blog.index') }}"
             class="flex-1 text-center px-4 py-2 rounded-full border border-gray-300 text-sm font-medium text-gray-700 bg-white">
            Annuler
          </a>
          <button form="edit-form" type="submit"
                  class="flex-1 px-4 py-2 rounded-full bg-blue-400 text-white text-sm font-medium shadow-sm">
            Enregistrer
          </button>
        </div>
      </aside>
    </div>
  </form>

  {{-- FLOAT DOCK --}}
  <div class="hidden md:flex fixed bottom-4 left-1/2 -translate-x-1/2 z-30 bg-white/95 backdrop-blur rounded-2xl shadow-lg ring-1 ring-gray-100 px-4 py-2 items-center gap-3"
       x-show="showDock" x-transition.opacity>
    <span class="text-xs text-gray-500">Brouillon: <span x-text="lastSavedAt || '—'"></span></span>
    <button type="button" class="text-xs px-3 py-1.5 rounded-full border bg-white hover:bg-gray-50"
            @click="saveDraft()">Sauver</button>
    <button form="edit-form" class="px-3 py-1.5 text-xs rounded-full bg-blue-400 text-white hover:bg-blue-700">Enregistrer</button>
  </div>

  {{-- HELP --}}
  <div x-show="showHelp" x-transition.opacity
       class="fixed inset-0 z-40 bg-black/30 grid place-items-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6 space-y-3">
      <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold">Raccourcis & astuces</h3>
        <button class="text-gray-400 hover:text-gray-600" @click="showHelp=false">✕</button>
      </div>
      <ul class="text-sm text-gray-700 space-y-1">
        <li><strong>Ctrl/Cmd + B</strong> : gras</li>
        <li><strong>Ctrl/Cmd + I</strong> : italique</li>
        <li><strong>Ctrl/Cmd + K</strong> : lien</li>
        <li><strong>Formater</strong> : nettoie lignes vides, normalise listes & titres</li>
        <li><strong>Brouillon local</strong> : Sauver / Restaurer / Vider depuis la colonne de droite</li>
      </ul>
    </div>
  </div>
</div>

<script>
function blogEditorPlus({ initial, draftKey }) {
  return {
    // state
    title: initial.title || '',
    content: initial.content || '',
    category: initial.category || '',
    datePub: initial.datePub || '',
    tags: initial.tags || '',         // ⬅️ NEW
    imagePreview: initial.img || null,
    imageOriginal: initial.img || null,
    hasImage: !!initial.hasImg,
    fileName: '',
    lastSavedAt: null,
    showDock: false,
    tab: 'write',
    draftKey,
    scrollPct: 0,
    showHelp: false,
    darkPreview: false,
    dirty: false,

    init() {
      // dirty flag
      this.$watch('title', () => this.dirty = true);
      this.$watch('content', () => this.dirty = true);
      this.$watch('category', () => this.dirty = true);
      this.$watch('datePub', () => this.dirty = true);
      this.$watch('tags', () => this.dirty = true);     // ⬅️ NEW

      // scroll progress + dock
      const onScroll = () => {
        const h = document.documentElement;
        const max = h.scrollHeight - h.clientHeight;
        this.scrollPct = max > 0 ? Math.round((h.scrollTop / max) * 100) : 0;
        this.showDock = h.scrollTop > 300;
      };
      window.addEventListener('scroll', onScroll); onScroll();

      // leave guard
      window.addEventListener('beforeunload', (e) => {
        if (this.dirty) { e.preventDefault(); e.returnValue = ''; }
      });

      // keyboard
      window.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') { e.preventDefault(); this.wrap('**','**'); }
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'i') { e.preventDefault(); this.wrap('*','*'); }
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); this.insert('[texte](https://)'); }
      });
    },

    beforeSubmit() { this.dirty = false; },

    // image
    handleFile(e) { const f = e.target.files?.[0]; if (f) this.selectImage(f); },
    selectImage(file) {
      this.fileName = file.name;
      const reader = new FileReader();
      reader.onload = (ev) => { this.imagePreview = ev.target.result; };
      reader.readAsDataURL(file);
    },
    clearPreview() { this.imagePreview = null; this.fileName=''; },

    // editor utils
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
      const ta = this.$refs.content; if(!ta) return;
      const s = ta.selectionStart, e = ta.selectionEnd;
      const before = this.content.slice(0,s), sel = this.content.slice(s,e), after = this.content.slice(e);
      const block = (sel || '').split('\n').map(l => l.startsWith(pfx)? l : pfx + l).join('\n') || pfx;
      this.content = before + block + after; this.$nextTick(()=>ta.focus());
    },
    wrap(L,R){
      const ta = this.$refs.content; if(!ta) return;
      const s=ta.selectionStart, e=ta.selectionEnd;
      const before=this.content.slice(0,s), sel=this.content.slice(s,e)||'texte', after=this.content.slice(e);
      this.content = before + L + sel + R + after;
      this.$nextTick(()=>{ ta.focus(); ta.selectionStart=s+L.length; ta.selectionEnd=s+L.length+sel.length; });
    },

    // formatter
    formatDoc(){
      let t = (this.content||'').replace(/\t/g,'  ');
      t = t.replace(/\n{3,}/g, '\n\n');
      t = t.replace(/^(## .+)\n(?!\n)/gm, '$1\n\n');
      t = t.replace(/^\* /gm, '- ');
      t = t.replace(/[ \t]+$/gm, '');
      this.content = t;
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

    // drafts
    saveDraft(){
      const payload = {
        title:this.title,
        content:this.content,
        category:this.category,
        datePub:this.datePub,
        tags:this.tags,                 // ⬅️ NEW
        imagePreview:this.imagePreview
      };
      localStorage.setItem(this.draftKey, JSON.stringify(payload));
      this.lastSavedAt = new Date().toLocaleString();
      this.dirty = false;
    },
    restoreDraft(){
      const raw = localStorage.getItem(this.draftKey); if(!raw) return;
      try{
        const d = JSON.parse(raw);
        this.title = d.title ?? this.title;
        this.content = d.content ?? this.content;
        this.category = d.category ?? this.category;
        this.datePub = d.datePub ?? this.datePub;
        this.tags = d.tags ?? this.tags;            // ⬅️ NEW
        this.imagePreview = d.imagePreview ?? this.imagePreview;
      }catch{}
    },
    clearDraft(){ localStorage.removeItem(this.draftKey); this.lastSavedAt=null; },
  }
}
</script>
@endsection
