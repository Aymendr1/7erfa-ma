@extends('layouts.app')

@section('content')
@include('partials.categories-row')

<style>
  .post-wrap{max-width:1040px;margin:54px auto 56px;padding:0 14px;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif}
  .post-top{margin-bottom:30px; margin-top: 120px;}
  .back-link{display:inline-flex;gap:8px;font:600 12px/1 Inter;text-transform:uppercase;letter-spacing:.06em;color:#0F2A4A;text-decoration:none}
  .back-link:hover{text-decoration:underline}

  .post-title{font:800 36px/1.2 Inter;margin:8px 0 16px;color:#0b1323}

  /* big, clean hero */
  .hero{border-radius:14px;overflow:hidden;box-shadow:0 8px 24px rgba(15,42,74,.08)}
  .hero img{width:100%;height:640px;object-fit:cover;object-position:center}

  .post-divider{height:3px;background:#0b1323;margin:24px 0}

  .post-meta{display:grid;grid-template-columns:260px 1fr;gap:28px;align-items:flex-start}
  .k{font:600 12px/1 Inter;color:#6b7280;text-transform:uppercase;letter-spacing:.06em;margin:14px 0 4px}
  .v,.author-line{font:600 15px/1.35 Inter;color:#0f2a4a}
  .meta-right{display:flex;justify-content:flex-end;align-items:center}

  /* === SAME HEART AS LIST PAGE === */
  .heart-btn{
    background:transparent;border:0;padding:0;margin:0;
    line-height:1;display:inline-flex;align-items:center;justify-content:center;
    cursor:pointer;
  }
  .heart-ic{
    fill:none;stroke:#111;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;
    transition:fill .15s, stroke .15s, transform .12s;
  }
  .heart-btn:hover .heart-ic{ stroke:#E11D48; }
  .heart-btn:active .heart-ic{ transform:scale(.92); }
  .heart-btn.is-liked .heart-ic{ fill:#E11D48; stroke:#E11D48; }
  .heart-btn:focus-visible{ outline:2px solid rgba(0,0,0,.12); outline-offset:2px; border-radius:4px; }

  .post-body{margin-top:18px;color:#111;font:400 16.5px/1.75 Inter;white-space:pre-wrap}

  .you-like{margin:36px 0 12px;font:800 20px/1.2 Inter}
  .recos{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
  .reco{border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;text-decoration:none;color:inherit;display:block;background:#fff}
  .reco img{width:100%;height:180px;object-fit:cover;display:block}
  .reco .t{font:700 16px/1.3 Inter;margin:10px 12px 6px}
  .reco .d{margin:0 12px 10px;color:#4b5563;font:400 13.5px/1.55 Inter}
  .reco .m{margin:0 12px 12px;color:#6b7280;font:500 12.5px/1 Inter}

  .comments{margin-top:28px}
  .comments h3{font:800 20px/1.2 Inter;margin:0 0 12px}
  .c-form textarea{width:100%;resize:vertical;min-height:100px;border:1px solid #d1d5db;border-radius:10px;padding:12px;font:400 14px Inter}
  .btn{display:inline-flex;align-items:center;justify-content:center;height:42px;padding:0 18px;border:none;border-radius:10px;background:#3F71AC;color:#fff;font:700 14px Inter;cursor:pointer}
  .btn.grey{background:#f3f4f6;color:#111;border:1px solid #e5e7eb}
  .clist{margin-top:14px}
  .c{border:1px solid #e5e7eb;border-radius:10px;padding:12px 14px;margin-bottom:12px;background:#fff}
  .c .who{font:700 14px Inter;margin-bottom:6px}
  .c .when{color:#6b7280;font:500 12px Inter;margin-left:6px}
  .c .text{font:400 14px/1.6 Inter;color:#111}
  .reply-form{margin-top:8px;display:none}
  .reply-form textarea{min-height:80px}
  .child{margin-top:10px;background:#fbfbfb}

  @media (max-width:980px){.recos{grid-template-columns:1fr 1fr}}
  @media (max-width:720px){.post-meta{grid-template-columns:1fr}.meta-right{justify-content:flex-start}.hero img{height:420px}.recos{grid-template-columns:1fr}}
</style>

@php
  $admin = $post->admin;
  $authorLine = trim(($admin->nom ?? '').' '.($admin->prenom ?? ''));
  $dateLine = optional($post->date_publication)->isoFormat('D MMMM YYYY');
@endphp

<div class="post-wrap">
  <div class="post-top">
    <a href="{{ route('blog') }}" class="back-link">← Back to blog</a>
  </div>

  <h1 class="post-title">{{ $post->titre }}</h1>

  <div class="hero">
    <img src="{{ asset('images/'.$post->image_path) }}" alt="{{ $post->titre }}">
  </div>

  <div class="post-divider"></div>

  <div class="post-meta">
    <div>
      <div class="k">Catégorie</div>
      <div class="v">{{ $post->category ?? '—' }}</div>

      <div class="k">Auteur & date</div>
      <div class="author-line">{{ $authorLine }}, {{ $dateLine }}</div>
    </div>

    <div class="meta-right">
      @auth
        <button type="button"
                id="likeBtn"
                class="heart-btn {{ $liked ? 'is-liked' : '' }}"
                data-id="{{ $post->id }}"
                aria-pressed="{{ $liked ? 'true' : 'false' }}"
                title="{{ $liked ? 'Retirer J’aime' : 'J’aime' }}">
          <svg viewBox="0 0 24 24" width="22" height="22" class="heart-ic" aria-hidden="true">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/>
          </svg>
        </button>
      @else
        <a class="heart-btn" href="{{ route('login') }}" aria-label="Se connecter pour aimer">
          <svg viewBox="0 0 24 24" width="22" height="22" class="heart-ic" aria-hidden="true">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/>
          </svg>
        </a>
      @endauth
    </div>
  </div>

  <div class="post-body">{!! nl2br(e($post->contenu)) !!}</div>

  @if($more->count())
    <h3 class="you-like">You may also like</h3>
    <div class="recos">
      @foreach($more as $m)
        <a class="reco" href="{{ route('blog.show',$m) }}">
          <img src="{{ asset('images/'.$m->image_path) }}" alt="">
          <div class="t">{{ $m->titre }}</div>
          <div class="d">{{ \Illuminate\Support\Str::limit($m->contenu, 110) }}</div>
          <div class="m">{{ $m->category }} • {{ optional($m->date_publication)->isoFormat('D MMMM YYYY') }}</div>
        </a>
      @endforeach
    </div>
  @endif

  <div class="comments" id="comments">
    <h3>Leave a comment</h3>

    @auth
      @if(session('ok')) <div class="alert alert-success" style="margin-bottom:10px">{{ session('ok') }}</div> @endif
      <form method="POST" action="{{ route('blog.comment.store', $post) }}" class="c-form">
        @csrf
        <textarea name="body" placeholder="Write your comment…" required></textarea>
        <div style="margin-top:8px"><button class="btn">Publish</button></div>
      </form>
    @else
      <p><a href="{{ route('login') }}">Log in</a> to comment.</p>
    @endauth

    <div class="clist">
      @foreach($post->comments->where('parent_id', null) as $c)
        <div class="c" id="c{{ $c->id }}">
          <div class="who">
            {{ optional($c->user)->prenom }} {{ optional($c->user)->nom }}
            <span class="when">• {{ $c->created_at->diffForHumans() }}</span>
          </div>
          <div class="text">{{ $c->body }}</div>

          @auth
            <button type="button" class="btn grey js-reply-toggle" data-target="#rf-{{ $c->id }}" style="margin-top:8px">Reply</button>
            <form id="rf-{{ $c->id }}" class="reply-form" method="POST" action="{{ route('blog.comment.store', $post) }}">
              @csrf
              <input type="hidden" name="parent_id" value="{{ $c->id }}">
              <textarea name="body" placeholder="Write a reply…" required></textarea>
              <div style="margin-top:8px"><button class="btn">Reply</button></div>
            </form>
          @endauth

          @foreach($post->comments->where('parent_id', $c->id) as $r)
            <div class="c child">
              <div class="who">
                {{ optional($r->user)->prenom }} {{ optional($r->user)->nom }}
                <span class="when">• {{ $r->created_at->diffForHumans() }}</span>
              </div>
              <div class="text">{{ $r->body }}</div>
            </div>
          @endforeach
        </div>
      @endforeach

      @if($post->comments->where('parent_id', null)->isEmpty())
        <p style="color:#6b7280">No comments yet.</p>
      @endif
    </div>
  </div>
</div>

@auth
<script>
  // EXACT same like behavior as the list page
  (function(){
    const btn = document.getElementById('likeBtn');
    if(!btn) return;
    btn.addEventListener('click', async () => {
      const was = btn.classList.contains('is-liked');
      btn.classList.toggle('is-liked');               // optimistic
      btn.setAttribute('aria-pressed', (!was).toString());
      try{
        const res = await fetch(`{{ url('/blog') }}/${btn.dataset.id}/like`, {
          method:'POST',
          headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}
        });
        if(!res.ok) throw 0;
        const data = await res.json();                // { liked: bool }
        btn.classList.toggle('is-liked', !!data.liked);
        btn.setAttribute('aria-pressed', (!!data.liked).toString());
      }catch(e){
        btn.classList.toggle('is-liked', was);        // rollback
        btn.setAttribute('aria-pressed', was.toString());
      }
    });
  })();

  // reply toggles
  document.addEventListener('click',(e)=>{
    const t = e.target.closest('.js-reply-toggle');
    if(!t) return;
    const f = document.querySelector(t.dataset.target);
    if(f){ f.style.display = f.style.display==='block' ? 'none' : 'block'; }
  });
</script>
@endauth
@endsection
