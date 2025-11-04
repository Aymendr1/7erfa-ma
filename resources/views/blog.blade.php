{{-- resources/views/blog.blade.php --}}
@extends('layouts.app')

@section('content')
@include('partials.categories-row')

<div style="background-color:#0F2A4A;height:104px;width:100%;margin-top:100px;display:flex;align-items:center;justify-content:center;">
  <h1 style="font-family:'Inter ExtraBold';font-size:40px;color:white;">BLOG</h1>
</div>
<style>
.blog-container {
    display: flex;
    padding: 40px;
    gap: 40px;
}

.blog-sidebar {
    width: 25%;
}

.blog-content {
    width: 75%;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 40px;
}

.sidebar-title {
    font-family: 'Inter Medium';
    font-size: 29px;
    margin-bottom: 10px;
}

/* make search white with a subtle border */
.blog-search{
  position:relative;
  background:#fff;              /* ⬅ white */
  width:316px;height:41px;
  border-radius:20px;
  margin-bottom:30px;
  border:1px solid rgba(0,0,0,.2);
  box-shadow:0 1px 2px rgba(0,0,0,.04);
}
.blog-search input{
  width:100%;height:100%;
  border:none;padding-left:35px;
  background:#fff;              /* ⬅ white */
  color:#111;font-size:16px;
}
.search-icon{
  position:absolute;left:10px;top:9px;
  width:20px;height:20px;
  filter:brightness(0) saturate(100%);  /* ⬅ black loupe no matter the asset */
}

.blog-categories {
    list-style: none;
    padding: 0;
    margin: 0 0 30px 0;
}

.blog-categories li {
    font-family: 'Inter Regular';
    font-size: 18px;
    border-bottom: 1px solid rgba(0, 0, 0, 0.45);
    padding: 15px 0; 
    width: 315px;
}

.tag-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.tag {
    border: 2px solid black;
    background-color: white;
    color: black;
    padding: 10px 15px;
    font-family: 'Inter SemiBold';
    font-size: 16px;
    height: 22px;
    border-radius: 21px; /* pour rendre arrondi */
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ⬇️ Keep look identical in all link states (no underline, no black on click) */
.tag,
.tag:link,
.tag:visited,
.tag:hover,
.tag:active,
.tag:focus {
  text-decoration: none;
  color: black;
  background: white;
}
.tag:focus { outline: none; }
.tag { -webkit-tap-highlight-color: transparent; }

.tag:nth-child(1) { width: 121px; }
.tag:nth-child(2) { width: 133px; }
.tag:nth-child(3) { width: 121px; }
.tag:nth-child(4) { width: 133px; }
.tag:nth-child(5) { width: 70px; }
.tag:nth-child(6) { width: 40px; }
.tag:nth-child(7) { width: 100px; }

.blog-card {
    width: 433px;
}

/* cover image (only the image inside the top link) */
.blog-card > a { display: block; }
.blog-card > a > img{
  width:433px;height:358px;object-fit:cover;
  border:1px solid #ddd;border-radius:0;margin-bottom:10px;display:block;
}

/* Heart button */
/* Heart button — crisp outline when off, solid red when liked */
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

/* keep your old image selector just in case there are still PNGs somewhere */
.blog-card .like-icon{width:23px;height:23px;display:inline-block}

.blog-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
}

.category {
     font-family: 'Inter', sans-serif;
    font-weight: 600; /* SemiBold */
    font-size: 24px;
    margin-bottom: 10px;
}

.blog-title {
    font-family: 'Inter', sans-serif;
    font-weight: 400;
    font-size: 22px;
    margin-top: 10px;
    margin-bottom: 0px;
}
/* keep the title link looking like text, not blue/underlined */
.blog-title-link { color: inherit; text-decoration: none; }
.blog-title-link:hover { text-decoration: underline; }

.blog-description{
  font-family:'Inter',sans-serif;font-weight:300;font-size:18px;margin-top:10px;
  display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;overflow:hidden;min-height:3.6em;
}

.blog-date {
    font-family: 'Inter', sans-serif;
    font-weight: 700;
    font-size: 20px;
    margin-top: 10px;
}

@media (max-width: 768px) {
  .blog-container {
    flex-direction: column;
    padding: 20px;
  }

  .blog-sidebar {
    width: 100%;
    margin-bottom: 30px;
  }

  .blog-search {
    width: 100%;
  }

  .blog-categories li {
    width: 100%;
  }

  .tag-list {
    justify-content: flex-start;
  }

  .tag {
    font-size: 14px;
    padding: 8px 12px;
  }

  .blog-content {
    width: 100%;
    grid-template-columns: 1fr;
    gap: 30px;
  }

  .blog-card {
    width: 100%;
  }

  .blog-card > a > img{ width:100%; height:400px; }

  .category {
    font-size: 20px;
  }

  .blog-title {
    font-size: 20px;
  }

  .blog-description {
    font-size: 16px;
  }

  .blog-date {
    font-size: 16px;
  }
}
</style>


<div class="blog-container">
  {{-- Left sidebar --}}
  <aside class="blog-sidebar">
    <h2 class="sidebar-title">Search Blog</h2>

    <form action="{{ route('blog') }}" method="GET" class="blog-search">
  <img src="/images/SEARCH.png" class="search-icon" alt="">
  <input type="text" name="s" value="{{ request('s') }}" placeholder="Rechercher un article...">
  {{-- keep current cat when typing --}}
  @if(request('cat')) <input type="hidden" name="cat" value="{{ request('cat') }}"> @endif
  {{-- 🔹 ADD THIS: keep current tag too --}}
  @if(request('tag')) <input type="hidden" name="tag" value="{{ request('tag') }}"> @endif
</form>


    <h2 class="sidebar-title">Categories</h2>
    <ul class="blog-categories">
      @forelse($catCounts as $cat => $count)
        <li>
          <a href="{{ route('blog', array_filter(['s'=>request('s'),'cat'=>$cat])) }}" style="text-decoration:none;color:inherit">
            {{ $cat }} ({{ $count }})
          </a>
        </li>
      @empty
        <li>Aucune catégorie</li>
      @endforelse
    </ul>

    <h2 class="sidebar-title">Tags Populaires</h2>
<div class="tag-list">
  @php $qBase = array_filter(['s'=>request('s'),'cat'=>request('cat')]); @endphp

  @forelse($popularTags as $t)
    @php $active = request('tag') === $t->slug; @endphp
    <a href="{{ route('blog', $qBase + ['tag'=>$t->slug]) }}"
       class="tag"
       style="{{ $active ? 'background:#111;color:#fff;border-color:#111' : '' }}">
      {{ mb_strtoupper($t->name) }}
    </a>
  @empty
    <span class="text-gray-500">Aucun tag</span>
  @endforelse
</div>


  </aside>

  {{-- Right grid --}}
  <section class="blog-content">
    @forelse ($blogs as $blog)
      <article class="blog-card">
        <a href="{{ route('blog.show', $blog) }}" class="blog-title-link" aria-label="Ouvrir l’article">
          <img src="{{ asset('images/'.$blog->image_path) }}" alt="{{ $blog->category }}">
        </a>

        <div class="blog-meta">
  <span class="category">{{ $blog->category }}</span>

  <button type="button"
          class="heart-btn {{ !empty($likedSet[$blog->id]) ? 'is-liked' : '' }}"
          data-id="{{ $blog->id }}"
          data-authed="{{ auth()->check() ? '1' : '0' }}"
          aria-pressed="{{ !empty($likedSet[$blog->id]) ? 'true' : 'false' }}"
          title="{{ !empty($likedSet[$blog->id]) ? 'Retirer J’aime' : 'J’aime' }}">
    <svg viewBox="0 0 24 24" width="22" height="22" class="heart-ic" aria-hidden="true">
      <!-- Lucide Heart path (nice, symmetric) -->
      <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/>
    </svg>
  </button>
</div>


        <a href="{{ route('blog.show', $blog) }}" class="blog-title-link">
          <h3 class="blog-title">{{ $blog->titre }}</h3>
        </a>
        <p class="blog-description">{{ \Illuminate\Support\Str::limit($blog->contenu, 150) }}</p>
        <p class="blog-date">{{ \Carbon\Carbon::parse($blog->date_publication)->translatedFormat('d F Y') }}</p>
      </article>
    @empty
      <p>Aucun article disponible pour le moment.</p>
    @endforelse
  </section>
</div>

{{-- (optional) pagination --}}
@if($blogs->hasPages())
  <div style="display:flex;justify-content:center;margin:30px 0">
    {{ $blogs->onEachSide(1)->links() }}
  </div>
@endif

@include('partials.footer')
@endsection


@push('scripts')
<script>
/* LIKE: optimistic toggle */
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('.heart-btn'); // new button
  if (!btn) return;

  if ((btn.dataset.authed || '0') !== '1') {
    window.location.href = "{{ route('login') }}";
    return;
  }

  const wasLiked = btn.classList.contains('is-liked');
  btn.classList.toggle('is-liked'); // optimistic
  btn.setAttribute('aria-pressed', (!wasLiked).toString());

  try {
    const res = await fetch(`/blog/${btn.dataset.id}/like`, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    });
    if (!res.ok) throw new Error();
    const data = await res.json();
    btn.classList.toggle('is-liked', !!data.liked);
    btn.setAttribute('aria-pressed', (!!data.liked).toString());
  } catch {
    btn.classList.toggle('is-liked', wasLiked); // rollback
    btn.setAttribute('aria-pressed', wasLiked.toString());
  }
});

/* SEARCH: debounced autosubmit (keeps your current UI) */
(() => {
  const form  = document.querySelector('.blog-search');
  const input = form?.querySelector('input[name="s"]');
  if (!form || !input) return;
  let t = null;
  input.addEventListener('input', () => {
    clearTimeout(t);
    t = setTimeout(() => form.submit(), 350);
  });
})();
</script>


@endpush