{{-- resources/views/admin/messages/index.blade.php --}}
@extends('admin.layouts.app')
@section('title','Messages — Admin')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
@php
  use Illuminate\Support\Facades\Route as R;
  use Illuminate\Support\Facades\Schema;  // ✅ pour tester dynamiquement les colonnes

  // ✅ Fallbacks si le contrôleur n’a pas fourni les mappings
  $nameCol   = $nameCol   ?? 'nom';
  $emailCol  = $emailCol  ?? 'email';
  $bodyCol   = $bodyCol   ?? 'message';
  $phoneCol  = $phoneCol  ?? (Schema::hasColumn('contact_messages','telephone') ? 'telephone' : null);
  $isReadCol = $isReadCol ?? (Schema::hasColumn('contact_messages','is_read') ? 'is_read' : null);
  $readAtCol = $readAtCol ?? (Schema::hasColumn('contact_messages','read_at') ? 'read_at' : null);

  $canDestroy = R::has('admin.messages.destroy');
  $canToggle  = R::has('admin.messages.toggle');
  $count      = method_exists($messages,'total') ? $messages->total() : $messages->count();

  $badge = function (bool $isRead) {
    return $isRead
      ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
      : 'border-amber-200 bg-amber-50 text-amber-700';
  };
@endphp

{{-- Flash --}}
@if(session('success'))
  <div class="mb-4 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
  </div>
@endif
@if(session('error'))
  <div class="mb-4 rounded-full border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
    {{ session('error') }}
  </div>
@endif

{{-- Header / Toolbar --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
  <div>
    <h1 class="text-3xl font-bold text-gray-900">Messages</h1>
    <p class="text-sm text-gray-500">Boîte de réception des formulaires de contact.</p>
  </div>

  <form method="GET" action="{{ route('admin.messages.index') }}" class="flex w-full gap-2 sm:w-auto">
    {{-- Filtre lu / non-lu si dispo --}}
    @if($isReadCol || $readAtCol)
      <select name="only"
              class="rounded-full border border-gray-200 bg-white py-2.5 px-3 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500">
        <option value="">Tous</option>
        <option value="unread" @selected(request('only')==='unread')>Non lus</option>
        <option value="read"   @selected(request('only')==='read')>Lus</option>
      </select>
    @endif

    {{-- Search --}}
    <div class="relative flex-1 sm:w-80">
      <input
        type="text" name="q" value="{{ request('q') }}" placeholder="Recherche… (nom, email, message, id)"
        class="w-full rounded-full border border-gray-200 bg-white py-2.5 pl-10 pr-10 text-sm shadow-sm
               focus:border-blue-500 focus:ring-2 focus:ring-blue-500" />
      <svg class="pointer-events-none absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>
      </svg>
      @if(request('q') || request('only'))
        <a href="{{ route('admin.messages.index') }}"
           class="absolute right-2 top-2 inline-flex rounded-full border border-gray-200 bg-white px-2 py-1 text-[11px] text-gray-600 hover:bg-gray-50">
          Reset
        </a>
      @endif
    </div>

    <button class="hidden sm:inline-flex rounded-full bg-blue-400 px-5 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
      Filtrer
    </button>
  </form>
</div>

{{-- Card --}}
<div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
  <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
    <div class="text-sm text-gray-500">
      @if($count) {{ $count }} message(s) @else Aucun message pour le moment @endif
      @if(request('q')) • <span class="italic">filtre: “{{ request('q') }}”</span> @endif
      @if(request('only')) • <span class="italic">statut: “{{ request('only') }}”</span> @endif
    </div>
    @if(method_exists($messages,'currentPage'))
      <div class="text-xs text-gray-400">Page {{ $messages->currentPage() }} / {{ $messages->lastPage() }}</div>
    @endif
  </div>

  @if($count)
    {{-- Desktop table --}}
    <div class="hidden md:block overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="sticky top-0 z-10 bg-gray-50 text-gray-600">
          <tr>
            <th class="px-5 py-3 text-left w-16">#</th>
            <th class="px-5 py-3 text-left">Expéditeur</th>
            <th class="px-5 py-3 text-left">Contact</th>
            <th class="px-5 py-3 text-left">Extrait</th>
            <th class="px-5 py-3 text-left w-40">Reçu le</th>
            <th class="px-5 py-3 text-left w-28">Statut</th>
            <th class="px-5 py-3 text-right w-56">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          @foreach($messages as $m)
            @php
              $name   = $m->{$nameCol}  ?? '—';
              $email  = $m->{$emailCol} ?? '—';
              $phone  = $phoneCol ? ($m->{$phoneCol} ?? null) : null;
              $body   = $m->{$bodyCol}  ?? '';
              $isRead = false;
              if ($isReadCol)      { $isRead = (int)($m->{$isReadCol}) === 1; }
              elseif ($readAtCol)  { $isRead = !is_null($m->{$readAtCol}); }
            @endphp
            <tr class="hover:bg-gray-50/60">
              <td class="px-5 py-3 text-gray-500">#{{ $m->id }}</td>

              <td class="px-5 py-3">
                <div class="font-medium text-gray-900 truncate">{{ $name }}</div>
              </td>

              <td class="px-5 py-3">
                <div class="text-gray-700 truncate max-w-[260px]">{{ $email }}</div>
                @if($phone)
                  <div class="text-xs text-gray-500">{{ $phone }}</div>
                @endif
              </td>

              <td class="px-5 py-3 text-gray-700 truncate max-w-[420px]">{{ $body }}</td>

              <td class="px-5 py-3">
                <div class="text-gray-700">{{ optional($m->created_at)->format('d/m/Y H:i') }}</div>
                @if($m->created_at)
                  <div class="text-[11px] text-gray-400">{{ $m->created_at->diffForHumans() }}</div>
                @endif
              </td>

              <td class="px-5 py-3">
                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $badge($isRead) }}">
                  {{ $isRead ? 'Lu' : 'Non lu' }}
                </span>
              </td>

              <td class="px-5 py-3">
                <div class="flex items-center justify-end gap-2">
                  <a href="{{ route('admin.messages.show', $m->id) }}"
                     class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    Voir
                  </a>

                  @if($canToggle)
                    <form method="POST" action="{{ route('admin.messages.toggle', $m->id) }}">
                      @csrf
                      <button type="submit"
                              class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-white px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50">
                        {{ $isRead ? 'Marquer non lu' : 'Marquer lu' }}
                      </button>
                    </form>
                  @endif

                  @if($canDestroy)
                    <form method="POST" action="{{ route('admin.messages.destroy', $m->id) }}"
                          onsubmit="return confirm('Supprimer ce message ?');">
                      @csrf @method('DELETE')
                      <button type="submit"
                              class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                        Supprimer
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- Mobile list --}}
    <div class="md:hidden divide-y divide-gray-100">
      @foreach($messages as $m)
        @php
          $name   = $m->{$nameCol}  ?? '—';
          $email  = $m->{$emailCol} ?? '—';
          $phone  = $phoneCol ? ($m->{$phoneCol} ?? null) : null;
          $body   = $m->{$bodyCol}  ?? '';
          $isRead = false;
          if ($isReadCol)      { $isRead = (int)($m->{$isReadCol}) === 1; }
          elseif ($readAtCol)  { $isRead = !is_null($m->{$readAtCol}); }
        @endphp
        <div class="p-4">
          <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
              <div class="flex items-center gap-2">
                <div class="font-semibold text-gray-900 truncate">{{ $name }}</div>
                <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] {{ $badge($isRead) }}">
                  {{ $isRead ? 'Lu' : 'Non lu' }}
                </span>
              </div>
              <div class="text-xs text-gray-500 truncate">{{ $email }}</div>
              @if($phone)<div class="text-xs text-gray-500">{{ $phone }}</div>@endif
              <div class="mt-1 text-sm text-gray-700 line-clamp-3">{{ $body }}</div>
              <div class="mt-1 text-xs text-gray-400">
                {{ optional($m->created_at)->format('d/m/Y H:i') }}
                @if($m->created_at) • {{ $m->created_at->diffForHumans() }} @endif
              </div>
            </div>
            <div class="shrink-0 flex flex-col items-end gap-2">
              <a href="{{ route('admin.messages.show', $m->id) }}"
                 class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                Voir
              </a>
              @if($canToggle)
                <form method="POST" action="{{ route('admin.messages.toggle', $m->id) }}">
                  @csrf
                  <button type="submit"
                          class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-white px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50">
                    {{ $isRead ? 'Non lu' : 'Lu' }}
                  </button>
                </form>
              @endif
              @if($canDestroy)
                <form method="POST" action="{{ route('admin.messages.destroy', $m->id) }}"
                      onsubmit="return confirm('Supprimer ce message ?');">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-white px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50">
                    Supprimer
                  </button>
                </form>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>

    {{-- Pagination --}}
    @if(method_exists($messages,'links'))
      <div class="px-5 py-4 border-t border-gray-100">
        {{ $messages->appends(['q'=>request('q'),'only'=>request('only')])->links() }}
      </div>
    @endif
  @else
    {{-- Empty state --}}
    <div class="px-6 py-16 text-center">
      <div class="mx-auto mb-4 h-12 w-12 rounded-full bg-gray-100 p-2 text-gray-400">
        <svg class="h-full w-full" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
      </div>
      <p class="text-sm text-gray-500">Aucun message.</p>
    </div>
  @endif
</div>

{{-- Popup messages --}}
<div id="messagesModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Succès</div>
    <div class="cm-body" id="messagesModalText">Action effectuée.</div>
    <button type="button" id="messagesModalClose" class="cm-btn">OK</button>
  </div>
</div>

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('messagesModal');
  if (!modal) return;

  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('messagesModalText');
  const close = document.getElementById('messagesModalClose');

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

  const okMsg = @json(session('success'));
  const koMsg = @json(session('error'));
  const errs  = @json($errors->all());

  if (okMsg){
    const m = String(okMsg).toLowerCase();
    if (m.includes('supprim'))            show('Message supprimé', okMsg);
    else if (m.includes('marqu') && m.includes('lu'))     show('Message marqué comme lu', okMsg);
    else if (m.includes('marqu') && m.includes('non'))    show('Message marqué non lu', okMsg);
    else if (m.includes('cré') || m.includes('cree'))     show('Message créé', okMsg);
    else if (m.includes('mise à jour') || m.includes('modifi')) show('Message mis à jour', okMsg);
    else                                    show('Succès', okMsg);
    return;
  }
  if (koMsg){ show('Erreur', koMsg); return; }
  if (errs && errs.length){ show('Erreurs', errs); }
});
</script>
@endpush
