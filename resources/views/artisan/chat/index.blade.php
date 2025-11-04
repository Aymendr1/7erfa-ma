{{-- Artisan chat index — uses the dashboard layout with left sidebar --}}
@extends('artisan.layouts.app')

@section('title', 'Messagerie — Espace Artisan')
@section('page_title', 'Messagerie')

@php use Illuminate\Support\Str; @endphp

@section('content')
  <div class="grid grid-cols-12 gap-6">
    {{-- Conversations list (admins for now) --}}
    <aside class="col-span-12 md:col-span-4 xl:col-span-3">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="px-4 py-3 border-b">
          <h3 class="text-sm font-semibold text-gray-700">Conversations</h3>
        </div>

        <nav class="divide-y">
          @forelse($admins as $admin)
            @php $active = $receiver && $receiver->id === $admin->id; @endphp
            <a href="{{ route('artisan.messages.index', ['admin' => $admin->id]) }}"
               class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 {{ $active ? 'bg-blue-50' : '' }}">
              <img class="w-9 h-9 rounded-full object-cover"
                   src="{{ $admin->profile_photo_url ?? 'https://i.pravatar.cc/96?img='.($admin->id%70) }}"
                   alt="Avatar">
              <div class="min-w-0">
                <div class="text-sm font-medium truncate {{ $active ? 'text-blue-700' : 'text-gray-800' }}">
                  {{ $admin->name ?? 'Admin #'.$admin->id }}
                </div>
                <div class="text-xs text-gray-500 truncate">{{ $admin->email }}</div>
              </div>
            </a>
          @empty
            <div class="px-4 py-8 text-center text-sm text-gray-400">
              Aucune conversation disponible.
            </div>
          @endforelse
        </nav>
      </div>
    </aside>

    {{-- Thread --}}
    <section class="col-span-12 md:col-span-8 xl:col-span-9">
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 h-[70vh] flex flex-col">
        {{-- header --}}
        <div class="px-5 py-4 border-b">
          <div class="flex items-center gap-3">
            <img class="w-9 h-9 rounded-full object-cover"
                 src="{{ $receiver->profile_photo_url ?? 'https://i.pravatar.cc/96?img='.($receiver->id%70) }}"
                 alt="Avatar">
            <div class="min-w-0">
              <div class="text-sm font-semibold text-gray-800 truncate">
                {{ $receiver->name ?? 'Admin #'.$receiver->id }}
              </div>
              <div class="text-xs text-gray-500 truncate">{{ $receiver->email }}</div>
            </div>
          </div>

          {{-- ✅ Indicateur "en train d’écrire…" --}}
          <div id="typing-indicator" class="mt-2 hidden">
            <span class="inline-flex items-center gap-2 text-xs text-gray-500">
              <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 bg-gray-400"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-gray-400"></span>
              </span>
              <span>En train d’écrire…</span>
            </span>
          </div>
        </div>

        {{-- messages --}}
        <div id="chat-box"
             class="flex-1 overflow-y-auto px-5 py-4 space-y-3 bg-gray-50">
          @foreach($messages as $m)
            @php
              $mine = $m->sender_id === auth()->id();
              $status = null;
              if ($mine) {
                $status = $m->read_at ? 'Lu' : ($m->delivered_at ? 'Distribué' : 'Envoyé');
              }
              $url = $m->file_path ? asset('storage/'.$m->file_path) : null;
              $isImage = $m->file_type ? Str::startsWith($m->file_type, 'image/') : false;
            @endphp
            <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}" id="message-{{ $m->id }}" data-id="{{ $m->id }}">
              <div class="max-w-[75%]">
                <div class="inline-block px-3 py-2 rounded-2xl text-sm
                            {{ $mine ? 'bg-blue-600 text-white' : 'bg-white border border-gray-200 text-gray-800' }}">
                  {{-- Texte --}}
                  @if($m->content)
                    <div class="whitespace-pre-line message-content">{{ $m->content }}</div>
                  @endif

                  {{-- Pièce jointe (image/PDF/…) --}}
                  @if($url)
                    <div class="mt-2">
                      @if($isImage)
                        <a href="{{ $url }}" target="_blank" class="block">
                          <img src="{{ $url }}" alt="{{ $m->file_name }}" class="max-h-56 rounded-lg border">
                        </a>
                      @else
                        <a href="{{ $url }}" target="_blank" class="inline-flex items-center gap-2 underline">
                          📄 {{ $m->file_name ?? 'Document' }}
                        </a>
                      @endif
                    </div>
                  @endif
                </div>
                <div class="mt-1 text-[11px] text-gray-400 {{ $mine ? 'text-right' : '' }}">
                  <span class="message-time">{{ $m->created_at->format('H:i') }}</span>
                  @if($mine)
                    · <span>{{ $status }}</span>
                    {{-- ➕ Actions locales (éditer / supprimer) — masquées car on passe au clic droit --}}
                    <span class="ml-2 hidden md:hidden">
                      <button type="button" class="underline message-edit" data-id="{{ $m->id }}" data-current="{{ $m->content }}">Modifier</button>
                      <span class="mx-1">·</span>
                      <button type="button" class="underline text-rose-600 message-delete" data-id="{{ $m->id }}">Supprimer</button>
                    </span>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>

        {{-- composer --}}
        <form id="chat-form" method="POST" action="{{ route('artisan.messages.send') }}"
              class="border-t px-4 py-3 flex items-center gap-3" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="receiver_id" id="receiver_id" value="{{ $receiver->id }}">

          {{-- input fichier caché + bouton trombone --}}
          <input
            type="file"
            name="file"
            id="chat-file"
            class="hidden"
            accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.7z"
          >
          <button type="button" id="attach-btn"
                  class="inline-flex items-center justify-center rounded-full border border-gray-200 px-3 py-2 text-sm hover:bg-gray-50"
                  title="Joindre une image ou un document">
            📎
          </button>

          <input type="text" name="content" id="content" autocomplete="off"
                 class="flex-1 rounded-full border-gray-200 focus:border-blue-400 focus:ring-blue-200"
                 placeholder="Écrire un message…">
          <button type="submit"
                  class="inline-flex items-center gap-2 rounded-full bg-blue-600 text-white px-4 py-2 text-sm font-medium hover:bg-blue-700">
            Envoyer
          </button>
        </form>
      </div>

      {{-- ✅ MENU CONTEXTUEL (clic droit) --}}
      <div id="msg-menu"
           class="hidden fixed z-50 w-40 rounded-xl border border-gray-200 bg-white shadow-lg text-sm overflow-hidden">
        <button type="button" data-action="edit"
                class="w-full text-left px-3 py-2 hover:bg-gray-50"> Modifier</button>
        <button type="button" data-action="delete"
                class="w-full text-left px-3 py-2 hover:bg-gray-50 text-rose-600"> Supprimer</button>
      </div>
      {{-- /MENU CONTEXTUEL --}}
    </section>
  </div>
@endsection

@push('scripts')
  @vite(['resources/js/app.js'])

  <script>
  function scrollToBottom () {
    const box = document.getElementById('chat-box');
    if (box) box.scrollTop = box.scrollHeight;
  }
  scrollToBottom();

  // ----- Helpers statut -----
  function computeStatus(msg) {
    if (msg.read_at) return 'Lu';
    if (msg.delivered_at) return 'Distribué';
    return 'Envoyé';
  }

  function postJSON(url, body = null, method = 'POST') {
    const headers = {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      'Accept': 'application/json'
    };
    if (body && !(body instanceof FormData)) headers['Content-Type'] = 'application/json';

    return fetch(url, {
      method,
      headers,
      body: body ? (body instanceof FormData ? body : JSON.stringify(body)) : null
    }).then(r => r.ok ? r.json() : r.json().then(x => Promise.reject(x)));
  }

  function markDelivered(id) {
    return postJSON(@json(route('chat.status.delivered', ['message' => '___ID___'])).replace('___ID___', id));
  }
  function markRead(id) {
    return postJSON(@json(route('chat.status.read', ['message' => '___ID___'])).replace('___ID___', id));
  }
  // ---------------------------------------------------

  // 📎 open file picker
  document.getElementById('attach-btn')?.addEventListener('click', () => {
    document.getElementById('chat-file')?.click();
  });

  // auto send when a file is picked
  const fileInput = document.getElementById('chat-file');
  const formEl    = document.getElementById('chat-form');
  const sendBtn   = formEl?.querySelector('button[type="submit"]');
  fileInput?.addEventListener('change', () => {
    if (!fileInput.files?.length || !formEl) return;

    const fd = new FormData(formEl);
    sendBtn?.setAttribute('disabled', 'disabled');

    fetch(formEl.action, {
      method: 'POST',
      body: fd,
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(r => r.json())
    .then(data => {
      if (data && data.message) {
        renderMessage(data.message);
        scrollToBottom();
      }
      formEl.reset();
    })
    .catch(console.error)
    .finally(() => sendBtn?.removeAttribute('disabled'));
  });

  // typing indicator (presence)
  const meId = Number({{ auth()->id() }});
  const typingEl = document.getElementById('typing-indicator');
  let presenceChannel = null;
  let typingHideTimer = null;
  let lastWhisperAt = 0;

  function showTyping() {
    if (!typingEl) return;
    typingEl.classList.remove('hidden');
    clearTimeout(typingHideTimer);
    typingHideTimer = setTimeout(() => typingEl.classList.add('hidden'), 2000);
  }

  function threadChannelName() {
    const otherId = Number(document.getElementById('receiver_id')?.value || {{ $receiver->id }});
    if (!otherId) return null;
    const a = Math.min(meId, otherId);
    const b = Math.max(meId, otherId);
    return `chat.thread.${a}.${b}`;
  }

  function joinPresence() {
    const chan = threadChannelName();
    if (!chan || !window.Echo) return;

    try { Echo.leave(chan); } catch(e) {}
    presenceChannel = Echo.join(chan)
      .here(() => {})
      .joining(() => {})
      .leaving(() => {})
      .listenForWhisper('typing', (data) => {
        if (Number(data?.from) !== meId) showTyping();
      });
  }

  const contentInput = document.getElementById('content');
  if (contentInput) {
    contentInput.addEventListener('input', () => {
      const now = Date.now();
      if (presenceChannel && now - lastWhisperAt > 400) {
        presenceChannel.whisper('typing', { from: meId });
        lastWhisperAt = now;
      }
    });
    contentInput.addEventListener('blur', () => {
      if (typingEl) typingEl.classList.add('hidden');
    });
  }

  function renderMessage(msg) {
    const mine   = Number(msg.sender_id) === meId;
    const box    = document.getElementById('chat-box');

    const wrap   = document.createElement('div');
    wrap.className = 'flex ' + (mine ? 'justify-end' : 'justify-start');
    wrap.id = `message-${msg.id}`;
    wrap.dataset.id = msg.id;

    const inner  = document.createElement('div');
    inner.className = 'max-w-[75%]';

    const bubble = document.createElement('div');
    bubble.className = 'inline-block px-3 py-2 rounded-2xl text-sm ' +
                       (mine ? 'bg-blue-600 text-white' : 'bg-white border border-gray-200 text-gray-800');

    // text
    if (msg.content) {
      const text = document.createElement('div');
      text.className = 'message-content';
      text.textContent = msg.content;
      bubble.appendChild(text);
    }

    // attachment
    if (msg.file_url) {
      const fileWrap = document.createElement('div');
      fileWrap.className = 'mt-2';

      if ((msg.file_type || '').startsWith('image/')) {
        const link = document.createElement('a');
        link.href = msg.file_url;
        link.target = '_blank';

        const img = document.createElement('img');
        img.src = msg.file_url;
        img.alt = msg.file_name || 'Image';
        img.className = 'max-h-56 rounded-lg border';

        link.appendChild(img);
        fileWrap.appendChild(link);
      } else {
        const link = document.createElement('a');
        link.href = msg.file_url;
        link.target = '_blank';
        link.className = 'inline-flex items-center gap-2 underline';
        link.textContent = `📄 ${msg.file_name || 'Document'}`;
        fileWrap.appendChild(link);
      }

      bubble.appendChild(fileWrap);
    }

    const time   = document.createElement('div');
    time.className = 'mt-1 text-[11px] text-gray-400 ' + (mine ? 'text-right' : '');
    const dt = typeof msg.created_at === 'string' ? new Date(msg.created_at) : new Date();
    let label = dt.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
    if (mine) label += ' · ' + computeStatus(msg);
    const timeSpan = document.createElement('span');
    timeSpan.className = 'message-time';
    timeSpan.textContent = label;
    time.appendChild(timeSpan);

    if (mine) {
      const actions = document.createElement('span');
      actions.className = 'ml-2 hidden md:hidden';
      const editBtn = document.createElement('button');
      editBtn.type = 'button';
      editBtn.className = 'underline message-edit';
      editBtn.dataset.id = msg.id;
      editBtn.dataset.current = msg.content || '';
      editBtn.textContent = 'Modifier';

      const dot = document.createElement('span');
      dot.className = 'mx-1';
      dot.textContent = '·';

      const delBtn = document.createElement('button');
      delBtn.type = 'button';
      delBtn.className = 'underline text-rose-600 message-delete';
      delBtn.dataset.id = msg.id;
      delBtn.textContent = 'Supprimer';

      actions.appendChild(editBtn);
      actions.appendChild(dot);
      actions.appendChild(delBtn);
      time.appendChild(document.createTextNode(' '));
      time.appendChild(actions);
    }

    inner.appendChild(bubble);
    inner.appendChild(time);
    wrap.appendChild(inner);
    box.appendChild(wrap);

    if (!mine && msg.id) {
      markDelivered(msg.id).catch(() => {});
      markRead(msg.id).catch(() => {});
    }
  }

  // ---- Edit / Delete (AJAX) ----
  document.addEventListener('click', function(e) {
    const editBtn = e.target.closest('.message-edit');
    const delBtn  = e.target.closest('.message-delete');

    if (editBtn) {
      const id = editBtn.dataset.id;
      const current = editBtn.dataset.current || '';
      const updated = prompt('Modifier le message :', current);
      if (updated === null) return;

      postJSON(
        @json(route('artisan.messages.update', ['message' => '___ID___'])).replace('___ID___', id),
        { content: updated },
        'PATCH'
      ).then(({message}) => {
        const wrap = document.getElementById(`message-${id}`);
        wrap?.querySelector('.message-content')?.replaceChildren(document.createTextNode(message.content || ''));
        const btn = wrap?.querySelector('.message-edit');
        if (btn) btn.dataset.current = message.content || '';
      }).catch(err => console.error(err));
    }

    if (delBtn) {
      const id = delBtn.dataset.id;
      if (!confirm('Supprimer ce message ?')) return;

      postJSON(
        @json(route('artisan.messages.destroy', ['message' => '___ID___'])).replace('___ID___', id),
        null,
        'DELETE'
      ).then(() => {
        document.getElementById(`message-${id}`)?.remove();
      }).catch(err => console.error(err));
    }
  });
  // --------------------------------------

  // ====== Context menu (right click) ======
  const chatBox = document.getElementById('chat-box');
  const menu    = document.getElementById('msg-menu');
  let menuForId = null;

  function hideMsgMenu() {
    if (!menu) return;
    menu.classList.add('hidden');
    menuForId = null;
  }
  function showMsgMenu(id, x, y) {
    if (!menu) return;
    menuForId = id;

    const mw = 160; const mh = 84;
    const vw = window.innerWidth; const vh = window.innerHeight;
    const left = Math.min(x, vw - mw - 8);
    const top  = Math.min(y, vh - mh - 8);

    menu.style.left = `${left}px`;
    menu.style.top  = `${top}px`;
    menu.classList.remove('hidden');
  }

  chatBox?.addEventListener('contextmenu', (e) => {
    const wrap = e.target.closest('[id^="message-"]');
    if (!wrap) return;
    const canEdit = !!wrap.querySelector('.message-edit'); // only my messages
    if (!canEdit) return;

    e.preventDefault();
    const id = wrap.dataset.id || (wrap.id || '').replace('message-', '');
    if (!id) return;
    showMsgMenu(id, e.clientX, e.clientY);
  });

  menu?.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-action]');
    if (!btn || !menuForId) return;

    if (btn.dataset.action === 'edit') {
      const wrap = document.getElementById(`message-${menuForId}`);
      const current = wrap?.querySelector('.message-content')?.textContent ?? '';
      const updated = prompt('Modifier le message :', current);
      if (updated !== null) {
        postJSON(
          @json(route('artisan.messages.update', ['message' => '___ID___'])).replace('___ID___', menuForId),
          { content: updated },
          'PATCH'
        ).then(({message}) => {
          wrap?.querySelector('.message-content')?.replaceChildren(document.createTextNode(message.content || ''));
          const btnEdit = wrap?.querySelector('.message-edit');
          if (btnEdit) btnEdit.dataset.current = message.content || '';
        }).catch(console.error);
      }
    }

    if (btn.dataset.action === 'delete') {
      if (confirm('Supprimer ce message ?')) {
        postJSON(
          @json(route('artisan.messages.destroy', ['message' => '___ID___'])).replace('___ID___', menuForId),
          null,
          'DELETE'
        ).then(() => document.getElementById(`message-${menuForId}`)?.remove())
         .catch(console.error);
      }
    }

    hideMsgMenu();
  });

  document.addEventListener('click', (e) => { if (menu && !menu.contains(e.target)) hideMsgMenu(); });
  document.addEventListener('scroll', hideMsgMenu, true);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') hideMsgMenu(); });
  window.addEventListener('resize', hideMsgMenu);
  // ==========================================

  // send (AJAX)
  document.getElementById('chat-form').addEventListener('submit', function(e){
    e.preventDefault();
    const form = this;

    fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(r => r.json())
    .then(data => {
      if (data && data.message) {
        renderMessage(data.message);
        scrollToBottom();
      }
      form.reset();
    })
    .catch(console.error);
  });

  // realtime
  if (window.Echo) {
    Echo.private('chat.{{ auth()->id() }}')
      .listen('.ChatMessageSent', (e) => {
        const m = e?.message ?? e ?? {};
        if ((m.content || m.file_url)) {
          renderMessage(m);
          scrollToBottom();
        }
      })
      .listen('.ChatMessageUpdated', (e) => {
        const m = e?.message ?? {};
        const wrap = document.getElementById(`message-${m.id}`);
        if (!wrap) return;
        const contentEl = wrap.querySelector('.message-content');
        if (contentEl) contentEl.textContent = m.content || '';
        const editBtn = wrap.querySelector('.message-edit');
        if (editBtn) editBtn.dataset.current = m.content || '';
        hideMsgMenu();
      })
      .listen('.ChatMessageDeleted', (e) => {
        const id = e?.id ?? e?.message?.id;
        if (!id) return;
        document.getElementById(`message-${id}`)?.remove();
        hideMsgMenu();
      });

    joinPresence();
  } else {
    console.warn('Echo non initialisé — vérifie resources/js/bootstrap.js et VITE_PUSHER_* dans .env.');
  }
</script>

@endpush