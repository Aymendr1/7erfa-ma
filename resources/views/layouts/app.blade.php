@php use Illuminate\Support\Str; @endphp
@php
    use Illuminate\Support\Facades\Route;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>7erfa.ma</title>

    {{-- Styles --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rock+Salt&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    

</head>
<body>
    {{-- Navbar --}}
    <header class="navbar">
        {{-- Toggle Button visible sur mobile --}}
        <button class="nav-toggle" aria-label="Menu">&#9776;</button>

        <div class="nav-left">
            <a href="{{ route('home') }}" class="nav-link">ACCUEIL</a>
            <a href="{{ route('services') }}" class="nav-link">SERVICES</a>
        </div>

        <div class="nav-logo">
  <a href="{{ route('home') }}" aria-label="Accueil">
    <img src="{{ asset('images/logo1.png') }}" alt="Logo" class="logo">
  </a>
</div>



        <div class="nav-right">
            <a href="{{ route('artisans') }}" class="nav-link">ARTISANS</a>
            <a href="{{ route('blog') }}" class="nav-link">BLOG</a>
        </div>

        <div class="nav-auth">
  @auth
    @php
      // Pull the latest 10 favorites for this user
      $likedItems = \App\Models\ServiceLike::with([
          'service:id,titre,prix,image,artisan_id',
          'service.images:id,service_id,image_path',
          'service.artisan:id,ville'
      ])
      ->where('user_id', auth()->id())
      ->latest()
      ->take(10)
      ->get();
    @endphp

    <div class="nav-icons">
      {{-- Chatbot (left) --}}
<button id="btnChatbot" type="button" class="icon-btn" title="Chatbot" aria-label="Chatbot" onclick="toggleChatbot()">
  <i class="fa-regular fa-message"></i>
</button>
      {{-- Favorites (middle) — dropdown --}}
      <div class="dropdown" id="likesDropdown">
        <button class="icon-btn" id="likesMenuBtn" aria-haspopup="true" aria-expanded="false" title="Mes favoris">
          <i class="fa-regular fa-heart"></i>
        </button>

        <div class="dropdown-menu likes-menu" aria-labelledby="likesMenuBtn">
          <div class="likes-head">Mes favoris</div>

          @if($likedItems->isEmpty())
            <div class="likes-empty">Aucun favori pour l’instant.</div>
          @else
            @foreach($likedItems as $like)
              @php
                $s = $like->service;
                if (!$s) continue;
                $coverPath = $s->image ?: optional($s->images->first())->image_path;
                $cover = $coverPath ? asset('storage/'.ltrim($coverPath,'/')) : asset('images/placeholder.jpg');
                $city  = $s->artisan->ville ?? 'Ville inconnue';
              @endphp
              <a class="like-row" href="{{ route('services.show', $s->id) }}">
                <img class="like-thumb" src="{{ $cover }}" alt="{{ $s->titre }}">
                <div class="like-meta">
                  <div class="like-title">{{ Str::limit($s->titre, 48) }}</div>
                  <div class="like-sub">
                    <span class="like-city"><i class="fa fa-map-marker-alt"></i> {{ $city }}</span>
                    <span class="like-price">{{ number_format($s->prix, 0, ',', ' ') }} DH</span>
                  </div>
                </div>
              </a>
            @endforeach
          @endif

          {{-- Optional footer link (make a page later if you want) --}}
          {{-- <a class="likes-footer" href="{{ route('likes.index') }}">Voir tous les favoris</a> --}}
        </div>
      </div>

      {{-- Profile (right) --}}
      <div class="dropdown">
        <button class="icon-btn" id="profileMenuBtn" aria-haspopup="true" aria-expanded="false" title="Profil">
          <i class="fa-regular fa-user"></i>
        </button>

        <div class="dropdown-menu" aria-labelledby="profileMenuBtn">
          <div class="dropdown-user">
            <div class="u-name">
              {{ auth()->user()->name ?? trim((auth()->user()->prenom ?? '').' '.(auth()->user()->nom ?? '')) }}
            </div>
            <div class="u-email">{{ auth()->user()->email }}</div>
            @if(!empty(auth()->user()->telephone))
              <div class="u-phone">{{ auth()->user()->telephone }}</div>
            @endif
          </div>

          @if(auth()->user()->role === 'artisan' && Route::has('artisan.profile.edit'))
            <a href="{{ route('artisan.profile.edit') }}" class="dropdown-item">Voir le profil</a>
          @endif

          <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="dropdown-item danger">Se déconnecter</button>
          </form>
        </div>
      </div>
    </div>
  @else
    <a href="{{ route('register') }}" class="btn-signup">SIGNUP</a>
    <a href="{{ route('login') }}" class="btn-login">LOGIN</a>
  @endauth
</div>

    </header>

    {{-- Contenu principal --}}
    <main>
        @yield('content')
    </main>


    {{-- Toggle script --}}
    <script>
document.addEventListener('DOMContentLoaded', () => {
  const profileBtn  = document.getElementById('profileMenuBtn');
  const profileMenu = profileBtn ? profileBtn.closest('.dropdown').querySelector('.dropdown-menu') : null;

  const likesBtn    = document.getElementById('likesMenuBtn');
  const likesMenu   = likesBtn ? likesBtn.closest('.dropdown').querySelector('.dropdown-menu') : null;

  const closeAll = () => {
    if (profileMenu) { profileMenu.classList.remove('show'); profileBtn.setAttribute('aria-expanded','false'); }
    if (likesMenu)   { likesMenu.classList.remove('show');   likesBtn.setAttribute('aria-expanded','false'); }
  };

  const toggle = (btn, menu) => {
    if (!btn || !menu) return;
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const willShow = !menu.classList.contains('show');
      closeAll();
      if (willShow) {
        menu.classList.add('show');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  };

  toggle(profileBtn, profileMenu);
  toggle(likesBtn, likesMenu);

  document.addEventListener('click', (e) => {
    if (
      (profileMenu && profileMenu.contains(e.target)) ||
      (likesMenu && likesMenu.contains(e.target)) ||
      e.target === profileBtn || e.target === likesBtn
    ) return;
    closeAll();
  });

  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAll(); });
});
//////////////// CHATBOT ////////////////////////
(function () {
  const ID_WIDGET = 'chatbotWidget';
  const ID_OPEN   = 'btnChatbot';
  const ID_CLOSE  = 'btnCloseChatbot';

  const $ = (id) => document.getElementById(id);
  const widget = () => $(ID_WIDGET);

  function open()  { const w = widget(); if (!w) return; w.classList.add('is-open'); w.style.display = 'flex'; }
  function close() { const w = widget(); if (!w) return; w.classList.remove('is-open'); w.style.display = 'none'; }
  function toggle(){ const w = widget(); if (!w) return; (w.classList.contains('is-open') ? close : open)(); }

  // expose for inline onclick="toggleChatbot()"
  window.toggleChatbot = toggle;

  // Delegate clicks (works even if listeners fail to bind earlier)
  document.addEventListener('click', (e) => {
    if (e.target.closest('#' + ID_OPEN))  { e.preventDefault(); toggle(); }
    if (e.target.closest('#' + ID_CLOSE)) { e.preventDefault(); close();  }
  });

  // Start hidden even if CSS didn't load
  close();

  // Simple safety check: log when the button is really clickable
  const btn = $(ID_OPEN);
  if (btn) btn.addEventListener('click', () => console.log('[chatbot] button clicked'));
})();

// === CHATBOT — SEND MESSAGE ===
document.addEventListener('DOMContentLoaded', () => {
  const form  = document.getElementById('chatForm');
  const input = document.getElementById('chatInput');
  const body  = document.getElementById('chatBody');
  const csrf  = (document.querySelector('meta[name="csrf-token"]')||{}).content || '';

  if (!form || !input || !body) return;

  const append = (role, text) => {
    const d = document.createElement('div');
    d.className = 'chatbot-msg ' + (role === 'user' ? 'user' : 'bot');
    d.textContent = text;
    body.appendChild(d);
    body.scrollTop = body.scrollHeight;
  };

  const typing = (on) => {
    let t = document.getElementById('typingBubble');
    if (on) {
      if (!t) {
        t = document.createElement('div');
        t.id = 'typingBubble';
        t.className = 'chatbot-msg bot';
        t.textContent = '…';
        body.appendChild(t);
      }
    } else if (t) t.remove();
    body.scrollTop = body.scrollHeight;
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const msg = input.value.trim();
    if (!msg) return;

    append('user', msg);
    input.value = '';
    typing(true);

    try {
      const res = await fetch(`{{ route('chatbot.reply') }}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({ message: msg })
      });

      const data = await res.json().catch(() => ({}));
      typing(false);

      if (!res.ok) {
        append('bot', (data && data.message) ? data.message : `Erreur (HTTP ${res.status})`);
        return;
      }

      if (data.type === 'bot' && data.reply) {
        append('bot', data.reply);
      } else if (data.type === 'escalate') {
        append('bot', data.reply || "Je n’ai pas la réponse sûre. Je peux transmettre à l’équipe si vous êtes connecté.");
      } else {
        append('bot', 'Oups, réponse inconnue.');
      }
    } catch (err) {
      typing(false);
      append('bot', 'Erreur réseau. Réessayez.');
    }
  });
});

/* Chatbot wiring (delegated = works regardless of DOM order) */
(function () {
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;

  const $W = () => document.getElementById('chatbotWidget');
  const open  = () => $W()?.classList.add('is-open');
  const close = () => $W()?.classList.remove('is-open');
  window.toggleChatbot = () => $W()?.classList.toggle('is-open');

  // Open/close from navbar buttons
  document.addEventListener('click', (e) => {
    if (e.target.closest('#btnChatbot'))     { e.preventDefault(); window.toggleChatbot(); }
    if (e.target.closest('#btnCloseChatbot')){ e.preventDefault(); close(); }
  });

  // Handle chat form submit (never navigate)
  document.addEventListener('submit', async (e) => {
    const form = e.target.closest('#chatForm');
    if (!form) return;
    e.preventDefault();

    const body  = document.getElementById('chatBody');
    const input = document.getElementById('chatInput');

    const append = (role, text) => {
      const d = document.createElement('div');
      d.className = 'chatbot-msg ' + (role === 'user' ? 'user' : 'bot');
      d.textContent = text;
      body.appendChild(d);
      body.scrollTop = body.scrollHeight;
    };

    const msg = (input?.value || '').trim();
    if (!msg) return;
    append('user', msg);
    input.value = '';

    try {
      const res = await fetch("{{ route('chatbot.reply') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': CSRF
        },
        body: JSON.stringify({ message: msg })
      });
      const data = await res.json().catch(() => null);
      append('bot', data?.reply ?? data?.message ?? "Oups, réessayez plus tard.");
    } catch {
      append('bot', "Erreur réseau. Réessayez.");
    }
  });
})();

function toggleChatbot(){
  const w = document.getElementById('chatbotWidget');
  if (w) w.classList.toggle('is-open');
}

document.addEventListener('DOMContentLoaded', () => {
  const w      = document.getElementById('chatbotWidget');
  const close  = document.getElementById('btnCloseChatbot');
  const body   = document.getElementById('chatBody');
  const form   = document.getElementById('chatForm');
  const input  = document.getElementById('chatInput');
  const csrf   = document.querySelector('meta[name="csrf-token"]').content;

  // close button
  close?.addEventListener('click', () => w.classList.remove('is-open'));
  // ESC to close
  document.addEventListener('keydown', e => { if (e.key === 'Escape') w.classList.remove('is-open'); });

  function append(role, text){
    const d = document.createElement('div');
    d.className = 'chatbot-msg ' + (role === 'user' ? 'user' : 'bot');
    d.textContent = text;
    body.appendChild(d);
    body.scrollTop = body.scrollHeight;
  }

  function typing(on){
    let t = document.getElementById('typingBubble');
    if (on) {
      if (!t){ t = document.createElement('div'); t.id='typingBubble'; t.className='chatbot-msg bot'; t.textContent='…'; body.appendChild(t); }
    } else if (t){ t.remove(); }
    body.scrollTop = body.scrollHeight;
  }

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg = (input.value || '').trim();
    if (!msg) return;
    append('user', msg);
    input.value = '';
    typing(true);

    try {
      const res = await fetch('{{ route('chatbot.reply') }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({ message: msg })
      });
      const data = await res.json().catch(()=> ({}));
      typing(false);
      append('bot', data?.reply || data?.message || "Je n'ai pas la réponse sûre. Je peux transmettre à l’équipe si vous êtes connecté.");
    } catch (_) {
      typing(false);
      append('bot', "Erreur réseau. Réessayez.");
    }
  });
});

(() => {
  const header = document.querySelector('header.navbar');
  const btn = header?.querySelector('.nav-toggle');
  if (!header || !btn) return;

  const mq = window.matchMedia('(max-width: 768px)');

  // Create drawer/backdrop once
  let drawer, backdrop, drawerHeader, drawerContent, placeholders;
  function ensureDrawer(){
    if (drawer) return;
    backdrop = document.createElement('div');
    backdrop.id = 'mobileBackdrop';
    document.body.appendChild(backdrop);

    drawer = document.createElement('aside');
    drawer.id = 'mobileDrawer';
    drawer.innerHTML = `
      <div id="mobileDrawerHeader">
        <img class="drawer-logo" src="${header.querySelector('.nav-logo img')?.src || ''}" alt="logo">
        <button class="drawer-close" aria-label="Fermer">✕</button>
      </div>
      <div id="mobileDrawerContent"></div>
    `;
    document.body.appendChild(drawer);
    drawerHeader  = drawer.querySelector('#mobileDrawerHeader');
    drawerContent = drawer.querySelector('#mobileDrawerContent');

    drawerHeader.querySelector('.drawer-close').addEventListener('click', closeMenu);
    backdrop.addEventListener('click', closeMenu);
  }

  // Move groups into drawer (and remember where to put back)
  function moveIntoDrawer(){
    placeholders = [];
    ['.nav-left','.nav-right','.nav-auth'].forEach(sel => {
      const el = header.querySelector(sel);
      if (!el) return;
      const ph = document.createComment(sel+'-ph');
      el.parentNode.insertBefore(ph, el);
      placeholders.push([el, ph]);
      el.style.display = ''; // let drawer CSS handle it
      drawerContent.appendChild(el);
    });
  }

  // Restore groups to original places
  function restoreFromDrawer(){
    if (!placeholders) return;
    placeholders.forEach(([el, ph]) => {
      if (ph.parentNode) ph.parentNode.insertBefore(el, ph);
      ph.remove();
    });
    placeholders = null;
  }

  function openMenu(){
    if (!mq.matches) return;
    ensureDrawer();
    moveIntoDrawer();
    document.documentElement.classList.add('menu-open');
    btn.setAttribute('aria-expanded','true');
    btn.setAttribute('aria-label','Fermer le menu');
  }

  function closeMenu(){
    document.documentElement.classList.remove('menu-open');
    btn.setAttribute('aria-expanded','false');
    btn.setAttribute('aria-label','Menu');
    restoreFromDrawer();
  }

  function toggleMenu(){
    if (!mq.matches) return;
    if (document.documentElement.classList.contains('menu-open')) closeMenu();
    else openMenu();
  }

  // Click hamburger
  document.addEventListener('click', (e) => {
    const b = e.target.closest('.nav-toggle');
    if (b && header.contains(b)) { e.preventDefault(); toggleMenu(); }
  });

  // Click outside (already handled by backdrop), ESC, and resize
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMenu(); });
  window.addEventListener('resize', () => { if (!mq.matches) closeMenu(); });
})();
</script>

<!-- Chatbot Widget -->
<div id="chatbotWidget" class="chatbot-widget" aria-live="polite">
  <div class="chatbot-header">
    <div><strong>Assistant 7ERFA</strong></div>
    <button id="btnCloseChatbot" class="icon-btn" aria-label="Fermer">&times;</button>
  </div>

  <div id="chatBody" class="chatbot-body">
    <div class="chatbot-msg bot">Pose ta question (réservation, paiement, etc.).</div>
  </div>

  <form id="chatForm" class="chatbot-footer">
    <input id="chatInput" class="chatbot-input" placeholder="Écrire..." autocomplete="off">
    <button class="chatbot-send" type="submit">Envoyer</button>
  </form>
</div>

    @stack('scripts')
</body>
</html>