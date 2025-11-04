{{-- resources/views/admin/blog/index.blade.php --}}
@extends('admin.layouts.app')
@section('title','Blog — Admin')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
  {{-- Header / Toolbar --}}
  <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Articles du blog</h1>
      <p class="text-sm text-gray-500">Gérez vos articles, catégories et images de couverture.</p>
    </div>

    <div class="flex w-full gap-2 sm:w-auto">
      {{-- Search --}}
      <form action="{{ route('admin.blog.index') }}" method="get" class="flex-1 sm:w-72">
        <div class="relative">
          <input
            type="text"
            name="s"
            value="{{ request('s') }}"
            placeholder="Rechercher un article…"
            class="w-full rounded-full border border-gray-200 bg-white py-2.5 pl-10 pr-10 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
          />
          <svg class="pointer-events-none absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>
          </svg>

          @if(request()->filled('s') || request()->filled('cat'))
            <a href="{{ route('admin.blog.index') }}"
               class="absolute right-2 top-2 inline-flex rounded-full border border-gray-200 bg-white px-2 py-1 text-[11px] text-gray-600 hover:bg-gray-50">Reset</a>
          @endif
        </div>
      </form>

      {{-- New Post --}}
      <a href="{{ route('admin.blog.create') }}"
         class="inline-flex items-center rounded-full bg-blue-400 px-5 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
        Nouvel article
      </a>
    </div>
  </div>

  {{-- Flash --}}
  @if(session('success'))
    <div class="mb-4 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
      {{ session('success') }}
    </div>
  @endif

  {{-- Table Card --}}
  <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
    @isset($allCategories)
      @if($allCategories->count())
        <div class="flex flex-wrap items-center gap-2 border-b border-gray-100 px-4 py-3">
          <span class="mr-1 text-xs font-medium text-gray-500">Catégories :</span>
          <a href="{{ route('admin.blog.index') }}"
             class="rounded-full border px-3 py-1 text-xs {{ request('cat') ? 'border-gray-200 text-gray-600 hover:bg-gray-50' : 'border-blue-200 bg-blue-50 text-blue-700' }}">
            Toutes
          </a>
          @foreach($allCategories as $cat)
            <a href="{{ route('admin.blog.index', array_filter(['s'=>request('s'),'cat'=>$cat])) }}"
               class="rounded-full border px-3 py-1 text-xs transition
                 {{ request('cat')===$cat ? 'border-blue-200 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50' }}">
              {{ $cat }}
            </a>
          @endforeach
        </div>
      @endif
    @endisset

    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="sticky top-0 z-10 bg-gray-50 text-gray-600">
          <tr>
            <th class="px-4 py-3 text-left w-24">Image</th>
            <th class="px-4 py-3 text-left">Titre</th>
            <th class="px-4 py-3 text-left">Catégorie</th>
            <th class="px-4 py-3 text-left">Publication</th>
            <th class="px-4 py-3 text-right">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
        @forelse($posts as $post)
          @php
            $thumb = $post->image_path
              ? asset('storage/'.$post->image_path)
              : 'https://placehold.co/160x100?text=Blog';
            $isFuture = $post->date_publication && \Illuminate\Support\Carbon::parse($post->date_publication)->isFuture();
          @endphp
          <tr class="hover:bg-gray-50/60">
            <td class="px-4 py-3 align-top">
              <div class="h-16 w-24 overflow-hidden rounded-lg border border-gray-200 bg-gray-50">
                <img src="{{ $thumb }}" alt="Image {{ $post->titre }}" class="h-full w-full object-cover">
              </div>
            </td>

            <td class="px-4 py-3 align-top">
              <div class="flex flex-col">
                <span class="font-medium text-gray-900">{{ $post->titre }}</span>
                @if(!empty($post->contenu))
                  <span class="mt-0.5 line-clamp-1 text-xs text-gray-500">
                    {{ \Illuminate\Support\Str::limit(strip_tags($post->contenu), 90) }}
                  </span>
                @endif
              </div>
            </td>

            <td class="px-4 py-3 align-top">
              @if($post->category)
                <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs text-gray-700">
                  {{ $post->category }}
                </span>
              @else
                <span class="text-gray-400">—</span>
              @endif
            </td>

            <td class="px-4 py-3 align-top">
              <div class="flex items-center gap-2">
                <span class="text-gray-700">
                  {{ optional($post->date_publication)->format('d/m/Y') ?: '—' }}
                </span>
                @if($post->date_publication)
                  <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-medium
                    {{ $isFuture ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                    {{ $isFuture ? 'À venir' : 'Publié' }}
                  </span>
                @endif
              </div>
            </td>

            <td class="px-4 py-3 align-top">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.blog.edit', $post) }}"
                   class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-700 hover:bg-gray-50">
                  Modifier
                </a>
                <form method="POST" action="{{ route('admin.blog.destroy', $post) }}"
                      onsubmit="return confirm('Supprimer cet article ?')">
                  @csrf @method('DELETE')
                  <button
                    class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-white px-3 py-1.5 text-xs text-red-600 hover:bg-red-50">
                    Supprimer
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="px-6 py-12">
              <div class="flex flex-col items-center justify-center text-center">
                <div class="mb-3 h-12 w-12 rounded-full bg-gray-100 p-2 text-gray-400">
                  <svg class="h-full w-full" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v8m-4-4h8M21 12A9 9 0 113 12a9 9 0 0118 0z"/>
                  </svg>
                </div>
                <p class="text-sm text-gray-500">Aucun article pour le moment.</p>
                <a href="{{ route('admin.blog.create') }}"
                   class="mt-3 inline-flex items-center rounded-full bg-blue-600 px-5 py-2 text-sm font-medium text-white hover:bg-blue-700">
                  Créer le premier article
                </a>
              </div>
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Pagination --}}
  <div class="mt-6">
    {{ $posts->links() }}
  </div>
  {{-- Popup blog index --}}
<div id="blogIndexModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Succès</div>
    <div class="cm-body" id="blogIndexModalText">Action effectuée.</div>
    <button type="button" id="blogIndexModalClose" class="cm-btn">OK</button>
  </div>
</div>

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('blogIndexModal');
  if (!modal) return;

  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('blogIndexModalText');
  const close = document.getElementById('blogIndexModalClose');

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
    if (m.includes('cré'))        show('Article créé', okMsg);
    else if (m.includes('modifi'))show('Article mis à jour', okMsg);
    else if (m.includes('supprim'))show('Article supprimé', okMsg);
    else                          show('Succès', okMsg);
    return;
  }
  if (koMsg){ show('Erreur', koMsg); return; }
  if (errs && errs.length){ show('Erreurs', errs); }
});
</script>
@endpush
