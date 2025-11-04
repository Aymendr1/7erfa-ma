{{-- resources/views/admin/chat/index.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Messagerie — Admin')
@section('page_title', 'Messagerie')

@php use Illuminate\Support\Str; @endphp

@section('content')
<div class="flex gap-6">
  {{-- Colonne gauche : liste des artisans --}}
  <aside class="w-72 bg-white rounded-2xl shadow border border-gray-100 h-[72vh] overflow-hidden">
    <div class="px-4 py-3 border-b">
      <h3 class="text-sm font-semibold text-gray-700">Conversations</h3>
    </div>

    <div class="overflow-y-auto h-[calc(72vh-56px)]">
      @forelse($artisans as $a)
        @php
          $isActive = isset($activeArtisan) && $activeArtisan && $activeArtisan->id === $a->id;
          $initial  = strtoupper(substr(($a->name ?? $a->email ?? 'A'), 0, 1));
        @endphp
        <a href="{{ route('admin.chat.index', ['artisan' => $a->id]) }}"
           class="flex items-center gap-3 px-4 py-3 text-sm transition
                  {{ $isActive ? 'bg-blue-50 text-blue-700' : 'hover:bg-gray-50' }}">
          <div class="w-9 h-9 rounded-full bg-blue-100 grid place-items-center shrink-0">
            <span class="text-blue-700 font-semibold">{{ $initial }}</span>
          </div>
          <div class="min-w-0">
            <div class="font-medium truncate">{{ $a->name ?? ('Artisan #'.$a->id) }}</div>
            <div class="text-xs text-gray-500 truncate">{{ $a->email }}</div>
          </div>
        </a>
      @empty
        <div class="px-4 py-6 text-center text-gray-400 text-sm">Aucun artisan.</div>
      @endforelse
    </div>
  </aside>

  {{-- Colonne droite : thread --}}
  <section class="flex-1 bg-white rounded-2xl shadow border border-gray-100 h-[72vh] flex flex-col overflow-hidden">
    {{-- En-tête du thread --}}
    <div class="px-5 py-4 border-b">
      <div class="flex items-center gap-3">
        @if(!empty($activeArtisan))
          @php $initial = strtoupper(substr(($activeArtisan->name ?? $activeArtisan->email ?? 'A'), 0, 1)); @endphp
          <div class="w-10 h-10 rounded-full bg-indigo-100 grid place-items-center">
            <span class="text-indigo-700 font-semibold">{{ $initial }}</span>
          </div>
          <div class="min-w-0">
            <div class="font-semibold text-gray-800">
              {{ $activeArtisan->name ?? ('Artisan #'.$activeArtisan->id) }}
            </div>
            <div class="text-xs text-gray-500 truncate">{{ $activeArtisan->email }}</div>
          </div>
        @else
          <div class="text-sm text-gray-500">Choisis un artisan à gauche pour afficher la discussion.</div>
        @endif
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

    {{-- Messages --}}
    <div id="chat-box" class="flex-1 overflow-y-auto px-5 py-4 space-y-2 bg-gray-50">
      @if(!empty($activeArtisan))
        @foreach($messages as $m)
          @php
            $mine = ($m->sender_id === auth()->id());
            $status = null;
            if ($mine) {
              $status = $m->read_at ? 'Lu' : ($m->delivered_at ? 'Distribué' : 'Envoyé');
            }
            $url = $m->file_path ? asset('storage/'.$m->file_path) : null;
            $isImage = $m->file_type ? Str::startsWith($m->file_type, 'image/') : false;
          @endphp
          <div id="msg-{{ $m->id }}" class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
            <div class="max-w-[70%]">
              <div class="px-3 py-2 rounded-xl text-sm {{ $mine ? 'bg-blue-600 text-white' : 'bg-white border' }}">
                {{-- Texte --}}
                @if($m->content)
                  <div class="whitespace-pre-line msg-content">{{ $m->content }}</div>
                @endif

                {{-- Pièce jointe (image/PDF) --}}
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

              {{-- ✅ Petites actions (uniquement mes messages) — masquées car on passera par clic-droit --}}
              @if($mine)
                <div class="mt-1 flex gap-3 text-[11px] {{ $mine ? 'justify-end' : '' }} hidden md:hidden">
                  <button type="button"
                          class="text-amber-600 hover:text-amber-700 underline"
                          onclick="editMessage({{ $m->id }})">Modifier</button>
                  <button type="button"
                          class="text-rose-600 hover:text-rose-700 underline"
                          onclick="deleteMessage({{ $m->id }})">Supprimer</button>
                </div>
              @endif

              <div class="text-[11px] text-gray-400 mt-1 {{ $mine ? 'text-right' : '' }}">
                {{ $m->created_at->format('H:i') }}
                @if($mine)
                  · <span class="msg-status">{{ $status }}</span>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      @endif
    </div>

    {{-- Formulaire d’envoi --}}
    <div class="border-t p-3">
      <form id="chat-form" class="flex items-center gap-2"
            method="POST" action="{{ route('admin.chat.send') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="receiver_id" id="receiver_id"
               value="{{ !empty($activeArtisan) ? $activeArtisan->id : '' }}">

        {{-- Input fichier caché + bouton trombone --}}
        <input
          type="file"
          name="file"
          id="chat-file"
          class="hidden"
          accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.7z"
        >
        <button type="button" id="attach-btn"
                class="rounded-full border border-gray-200 px-3 py-2 text-sm hover:bg-gray-50"
                title="Joindre une image ou un document"
                {{ empty($activeArtisan) ? 'disabled' : '' }}>
          📎
        </button>

        <input type="text" name="content" id="content"
               class="flex-1 rounded-xl border-gray-200 focus:border-blue-400 focus:ring-blue-400"
               placeholder="{{ empty($activeArtisan) ? 'Choisis d’abord un artisan…' : 'Écrire un message…' }}"
               {{ empty($activeArtisan) ? 'disabled' : '' }}>

        <button type="submit"
                class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-medium disabled:opacity-50"
                {{ empty($activeArtisan) ? 'disabled' : '' }}>
          Envoyer
        </button>
      </form>
    </div>

    {{-- ✅ MENU CONTEXTUEL (clic droit) --}}
    <div id="msg-menu"
         class="hidden fixed z-50 w-40 rounded-xl border border-gray-200 bg-white shadow-lg text-sm overflow-hidden">
      <button type="button" data-action="edit"
              class="w-full text-left px-3 py-2 hover:bg-gray-50">Modifier</button>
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
  function scrollToBottom() {
    const box = document.getElementById('chat-box');
    if (box) box.scrollTop = box.scrollHeight;
  }
  scrollToBottom();

  // ---- Helpers ----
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

  // ➕ URLs (quoted via @@json)
  function updateUrl(id) {
    return @json(route('admin.chat.messages.update', ['message' => '__ID__'])).replace('__ID__', id);
  }
  function destroyUrl(id) {
    return @json(route('admin.chat.messages.destroy', ['message' => '__ID__'])).replace('__ID__', id);
  }

  // ====== Inline edit ======
  function editMessage(id) {
    const wrap = document.getElementById(`msg-${id}`);
    if (!wrap) return;

    let contentEl = wrap.querySelector('.msg-content');
    if (!contentEl) {
      const bubble = wrap.querySelector('div[class*="rounded-xl"]');
      if (!bubble) return;
      contentEl = document.createElement('div');
      contentEl.className = 'whitespace-pre-line msg-content';
      bubble.prepend(contentEl);
    }
    if (wrap.querySelector('.msg-edit-form')) return;

    const current = (contentEl.textContent || '').trim();

    const form = document.createElement('div');
    form.className = 'msg-edit-form mt-2 flex items-center gap-2';

    const input = document.createElement('input');
    input.type = 'text';
    input.value = current;
    input.className = 'w-full rounded-md border border-gray-300 px-2 py-1 text-sm focus:border-blue-400 focus:ring-blue-200';

    const saveBtn = document.createElement('button');
    saveBtn.type = 'button';
    saveBtn.className = 'px-2 py-1 rounded-md bg-blue-600 text-white text-xs';
    saveBtn.textContent = 'Enregistrer';

    const cancelBtn = document.createElement('button');
    cancelBtn.type = 'button';
    cancelBtn.className = 'px-2 py-1 rounded-md bg-gray-100 text-gray-700 text-xs';
    cancelBtn.textContent = 'Annuler';

    form.appendChild(input);
    form.appendChild(saveBtn);
    form.appendChild(cancelBtn);

    contentEl.after(form);
    input.focus();
    input.setSelectionRange(input.value.length, input.value.length);

    saveBtn.addEventListener('click', () => submitInlineEdit(id, input.value));
    cancelBtn.addEventListener('click', () => cancelInlineEdit(id));
    input.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') submitInlineEdit(id, input.value);
      if (e.key === 'Escape') cancelInlineEdit(id);
    });
  }

  function cancelInlineEdit(id) {
    document.querySelector(`#msg-${id} .msg-edit-form`)?.remove();
  }

  async function submitInlineEdit(id, newContent) {
    const form = document.querySelector(`#msg-${id} .msg-edit-form`);
    if (!form) return;

    const fd = new FormData();
    fd.append('_method', 'PATCH');
    fd.append('content', newContent);

    const res = await fetch(updateUrl(id), {
      method: 'POST',
      body: fd,
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    });

    if (!res.ok) {
      alert('Échec de la modification.');
      return;
    }
    const data = await res.json();

    const node = document.querySelector(`#msg-${id} .msg-content`);
    if (node) node.textContent = (data?.message?.content ?? newContent ?? '').trim();

    form.remove();
  }

  async function deleteMessage(id) {
    if (!confirm('Supprimer ce message ?')) return;
    const fd = new FormData();
    fd.append('_method', 'DELETE');

    const res = await fetch(destroyUrl(id), {
      method: 'POST',
      body: fd,
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    });
    if (!res.ok) {
      alert('Échec de la suppression.');
      return;
    }
    document.getElementById(`msg-${id}`)?.remove();
  }

  // 📎 open file picker
  document.getElementById('attach-btn')?.addEventListener('click', () => {
    document.getElementById('chat-file')?.click();
  });

  // auto-send on file select
  const fileInput = document.getElementById('chat-file');
  const formEl    = document.getElementById('chat-form');
  const sendBtn   = formEl?.querySelector('button[type="submit"]');
  const recvInput = document.getElementById('receiver_id');

  fileInput?.addEventListener('change', () => {
    const hasFiles = !!fileInput.files?.length;
    const hasReceiver = !!recvInput?.value;
    if (!hasFiles || !hasReceiver || !formEl) return;

    const fd = new FormData(formEl);
    sendBtn?.setAttribute('disabled', 'disabled');

    fetch(formEl.action, {
      method: 'POST',
      body: fd,
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    })
    .then(r => r.json())
    .then(data => {
      const payload = data?.message;
      if (payload) {
        renderMessage(payload);
        scrollToBottom();
        formEl.reset();
      }
    })
    .catch(console.error)
    .finally(() => sendBtn?.removeAttribute('disabled'));
  });

  // Typing indicator (presence)
  const meId = Number({{ auth()->id() }});
  const typingEl = document.getElementById('typing-indicator');
  let typingHideTimer = null;
  let presenceChannel = null;
  let lastWhisperAt = 0;

  function threadChannelName() {
    const otherId = Number(document.getElementById('receiver_id')?.value);
    if (!otherId) return null;
    const a = Math.min(meId, otherId);
    const b = Math.max(meId, otherId);
    return `chat.thread.${a}.${b}`;
  }

  function showTyping() {
    if (!typingEl) return;
    typingEl.classList.remove('hidden');
    clearTimeout(typingHideTimer);
    typingHideTimer = setTimeout(() => typingEl.classList.add('hidden'), 2000);
  }

  function joinPresenceIfPossible() {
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

  // Render message
  function renderMessage(msg) {
    const mine = Number(msg.sender_id) === meId;
    const chatBox = document.getElementById('chat-box');
    if (!chatBox) return;

    const line = document.createElement('div');
    line.id = `msg-${msg.id}`;
    line.className = 'flex ' + (mine ? 'justify-end' : 'justify-start');

    const wrapper = document.createElement('div');
    wrapper.className = 'max-w-[70%]';

    const bubble = document.createElement('div');
    bubble.className = 'px-3 py-2 rounded-xl text-sm ' + (mine ? 'bg-blue-600 text-white' : 'bg-white border');

    if (msg.content) {
      const textDiv = document.createElement('div');
      textDiv.className = 'msg-content';
      textDiv.textContent = msg.content;
      bubble.appendChild(textDiv);
    }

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

    const meta = document.createElement('div');
    meta.className = 'text-[11px] text-gray-400 mt-1 ' + (mine ? 'text-right' : '');
    const dt = typeof msg.created_at === 'string' ? new Date(msg.created_at) : new Date();
    let metaText = dt.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    if (mine) metaText += ' · ' + computeStatus(msg);
    meta.textContent = metaText;

    wrapper.appendChild(bubble);

    if (mine) {
      const actions = document.createElement('div');
      actions.className = 'mt-1 flex gap-3 text-[11px] justify-end hidden md:hidden';

      const btnEdit = document.createElement('button');
      btnEdit.type = 'button';
      btnEdit.className = 'text-amber-600 hover:text-amber-700 underline';
      btnEdit.textContent = 'Modifier';
      btnEdit.onclick = () => editMessage(msg.id);

      const btnDel = document.createElement('button');
      btnDel.type = 'button';
      btnDel.className = 'text-rose-600 hover:text-rose-700 underline';
      btnDel.textContent = 'Supprimer';
      btnDel.onclick = () => deleteMessage(msg.id);

      actions.appendChild(btnEdit);
      actions.appendChild(btnDel);
      wrapper.appendChild(actions);
    }

    wrapper.appendChild(meta);
    line.appendChild(wrapper);
    chatBox.appendChild(line);

    if (!mine && msg.id) {
      markDelivered(msg.id).catch(() => {});
      markRead(msg.id).catch(() => {});
    }
  }

  // ====== Context menu (right click) ======
  const chatBoxEl = document.getElementById('chat-box');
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

  chatBoxEl?.addEventListener('contextmenu', (e) => {
    const wrap = e.target.closest('[id^="msg-"]');
    if (!wrap) return;
    const canEdit = !!wrap.querySelector('button[onclick^="editMessage"]');
    if (!canEdit) return;

    e.preventDefault();
    const id = (wrap.id || '').replace('msg-', '');
    if (!id) return;
    showMsgMenu(id, e.clientX, e.clientY);
  });

  menu?.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-action]');
    if (!btn || !menuForId) return;

    if (btn.dataset.action === 'edit') editMessage(menuForId);
    if (btn.dataset.action === 'delete') deleteMessage(menuForId);
    hideMsgMenu();
  });

  document.addEventListener('click', (e) => { if (menu && !menu.contains(e.target)) hideMsgMenu(); });
  document.addEventListener('scroll', hideMsgMenu, true);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') hideMsgMenu(); });

  // ✅ Intercept text submit so we stay on the page
  document.getElementById('chat-form')?.addEventListener('submit', function (e) {
    e.preventDefault();

    const form      = this;
    const recvInput = document.getElementById('receiver_id');
    const fileInput = document.getElementById('chat-file');
    const sendBtn   = form.querySelector('button[type="submit"]');

    // guards
    if (!recvInput?.value) return;
    const hasText = (form.content?.value || '').trim().length > 0;
    const hasFile = !!fileInput?.files?.length;
    if (!hasText && !hasFile) return; // nothing to send

    const fd = new FormData(form);
    sendBtn?.setAttribute('disabled', 'disabled');

    fetch(form.action, {
      method: 'POST',
      body: fd,
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
      }
    })
      .then(r => r.ok ? r.json() : r.json().then(x => Promise.reject(x)))
      .then(data => {
        if (data?.message) {
          renderMessage(data.message);
          const box = document.getElementById('chat-box');
          if (box) box.scrollTop = box.scrollHeight;
        }
        form.reset();
      })
      .catch(err => console.error('Send failed', err))
      .finally(() => sendBtn?.removeAttribute('disabled'));
  });

  // ====== Realtime ======
  if (window.Echo) {
    Echo.private('chat.{{ auth()->id() }}')
      .listen('.ChatMessageSent', (e) => {
        const m = e?.message ?? e ?? {};
        const activeId = Number(document.getElementById('receiver_id')?.value);
        if (!activeId) return;
        const involvesActive = Number(m.sender_id) === activeId || Number(m.receiver_id) === activeId;
        if ((m.content || m.file_url) && involvesActive) {
          renderMessage(m);
          scrollToBottom();
        }
      })
      .listen('.ChatMessageUpdated', (e) => {
        const id = e?.message?.id;
        const content = e?.message?.content ?? '';
        if (!id) return;
        const node = document.querySelector(`#msg-${id} .msg-content`);
        if (node) node.textContent = content;
        document.querySelector(`#msg-${id} .msg-edit-form`)?.remove();
        hideMsgMenu();
      })
      .listen('.ChatMessageDeleted', (e) => {
        const id = e?.id ?? e?.message?.id;
        if (!id) return;
        document.getElementById(`msg-${id}`)?.remove();
        hideMsgMenu();
      });

    joinPresenceIfPossible();
  } else {
    console.warn('Echo non initialisé (vérifie resources/js/bootstrap.js et VITE_PUSHER_*).');
  }
</script>
@endpush
