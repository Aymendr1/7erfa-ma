
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

@extends('layouts.app')

@section('content')

@include('partials.categories-row')
@php
  $authorId   = $service['author_id'] ?? null;                // or 'artisan_id' if you used that
  $authorImg  = $service['author_image'] ?? 'default.jpg';
  $authorName = $service['author_name']  ?? 'Artisan';
@endphp
{{-- FILTER BAR --}}
<section class="services-header">
  <form id="servicesFilters" action="{{ route('services') }}" method="GET" class="w-100 d-flex align-items-center justify-content-between">

    {{-- Search (keeps what the user typed) --}}
    <div class="search-container">
      <img src="/images/SEARCHH.png" class="icon-loop" />
      <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="Rechercher un artisan ou service"
        class="services-search-input"
      />
    </div>

    {{-- Middle pills --}}
    <div class="filters-group d-flex align-items-center gap-2">

      {{-- SERVICE (category id) --}}
      <select name="category" class="services-filter-btn select-pill">
        <option value="">SERVICE</option>
        @foreach($categories as $c)
          <option value="{{ $c->id }}" {{ (string)request('category') === (string)$c->id ? 'selected' : '' }}>
            {{ strtoupper($c->nom) }}
          </option>
        @endforeach
      </select>

      {{-- VILLE --}}
      <select name="city" class="services-filter-btn select-pill">
        <option value="">VILLE</option>
        @foreach($cities as $v)
          <option value="{{ $v }}" {{ request('city') === $v ? 'selected' : '' }}>
            {{ strtoupper($v) }}
          </option>
        @endforeach
      </select>

      {{-- DATE --}}
      <select name="date" class="services-filter-btn select-pill">
        <option value="">DATE</option>
        <option value="today" {{ request('date')==='today' ? 'selected' : '' }}>AUJOURD’HUI</option>
        <option value="week"  {{ request('date')==='week'  ? 'selected' : '' }}>CETTE SEMAINE</option>
        <option value="month" {{ request('date')==='month' ? 'selected' : '' }}>CE MOIS-CI</option>
      </select>

      {{-- BUDGET (presets) --}}
      <select name="budget" class="services-filter-btn select-pill">
        <option value="">BUDGET</option>
        <option value="lt200"     {{ request('budget')==='lt200'     ? 'selected' : '' }}>MOINS DE 200</option>
        <option value="200-500"   {{ request('budget')==='200-500'   ? 'selected' : '' }}>200 – 500</option>
        <option value="500-1000"  {{ request('budget')==='500-1000'  ? 'selected' : '' }}>500 – 1000</option>
        <option value="gt1000"    {{ request('budget')==='gt1000'    ? 'selected' : '' }}>PLUS DE 1000</option>
      </select>
    </div>

    {{-- Actions (right) --}}
    {{-- Actions (right) --}}
<div class="filter-actions d-flex align-items-center gap-2" style="position:relative">
  <button type="button" class="services-filter-icon" id="moreFiltersBtn" aria-expanded="false" aria-controls="moreFiltersPanel">
    <img src="/images/WHITESETTINGS.png" class="icon-settings" />
  </button>

  {{-- ✅ state carrier --}}
  <input type="hidden" name="recommended" id="recommendedInput" value="{{ request('recommended') ? '1' : '' }}"/>

  {{-- ✅ popover panel --}}
  <div id="moreFiltersPanel" class="more-filters-panel" style="display:none">
    <label class="mf-row">
      <input type="checkbox" id="onlyRecoChk" {{ request('recommended') ? 'checked' : '' }}>
      <span>Afficher uniquement les <strong>recommandés</strong></span>
    </label>
    <div class="mf-actions">
      <button type="button" id="mfClear" class="btn btn-sm btn-light">Réinitialiser</button>
      <button type="button" id="mfApply" class="btn btn-sm btn-primary">Appliquer</button>
    </div>
  </div>

      {{-- Keep current sort when pressing FILTRER --}}
      <input type="hidden" name="sort" value="{{ request('sort','popular') }}"/>

      <button type="submit" class="services-filter-apply">FILTRER</button>
    </div>

  </form>
</section>

{{-- SORT ROW --}}
<section class="services-sort">
  <form action="{{ route('services') }}" method="GET" class="d-flex align-items-center gap-2">
    {{-- Preserve current filters while changing sort --}}
    @foreach(['q','category','city','date','budget'] as $keep)
      <input type="hidden" name="{{ $keep }}" value="{{ request($keep) }}">
    @endforeach

    <span class="sort-label">TRIER PAR</span>

    <select name="sort" class="sort-btn select-pill" onchange="this.form.submit()">
      <option value="popular"    {{ request('sort','popular')==='popular'    ? 'selected' : '' }}>PLUS POPULAIRES</option>
      <option value="rating"     {{ request('sort')==='rating'               ? 'selected' : '' }}>MEILLEURES NOTES</option>
      <option value="rating_asc" {{ request('sort')==='rating_asc'           ? 'selected' : '' }}>MOINDRES NOTES</option>
      <option value="price_desc" {{ request('sort')==='price_desc'           ? 'selected' : '' }}>PLUS CHER</option>
      <option value="price_asc"  {{ request('sort')==='price_asc'            ? 'selected' : '' }}>MOINS CHER</option>
      <option value="recent"     {{ request('sort')==='recent'               ? 'selected' : '' }}>PLUS RÉCENTS</option>
    </select>
  </form>
</section>


@foreach($services as $service)
<section class="services-list">
  <div class="service-row">
    <div class="service-images">
      <div class="left-image" style="position:relative">
  @if(!empty($service['is_recommended']))
    <span class="reco-badge tl">RECOMMANDÉ</span>
  @endif

  <a href="{{ route('services.show', $service['id']) }}">
    <img src="{{ asset('storage/' . $service['main_image']) }}" class="service-img-large" alt="">
  </a>

  <div class="photo-count">
    <img src="/images/camera.png" class="icon-camera"> {{ $service['photo_count'] }} PHOTOS
  </div>
</div>


      <div class="service-img-small-wrap">
        @foreach($service['images'] as $image)
          <a href="{{ route('services.show', $service['id']) }}">
            <img src="{{ asset('storage/' . $image) }}" class="service-img-small" alt="">
          </a>
        @endforeach
      </div>
    </div>

    <div class="service-info">
      <div class="service-title-container">
        <h3 class="service-title">
          <a href="{{ route('services.show', $service['id']) }}" class="service-title-link">
            {{ $service['title'] }}
          </a>
        </h3>

        {{-- like heart stays as-is --}}
        @auth
          <form class="like-form" action="{{ route('services.like', $service['id']) }}" method="POST">
            @csrf
            <button type="submit" class="heart-btn"
                    aria-pressed="{{ $service['liked'] ? 'true' : 'false' }}"
                    aria-label="{{ $service['liked'] ? 'Retirer des favoris' : 'Ajouter aux favoris' }}">
              <i class="{{ $service['liked'] ? 'fa-solid text-danger' : 'fa-regular' }} fa-heart"></i>
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" class="heart-btn" aria-label="Connectez-vous pour aimer">
            <i class="fa-regular fa-heart"></i>
          </a>
        @endauth
      </div>

      {{-- simplest: 140 chars + … --}}
<p class="service-desc">{{ \Illuminate\Support\Str::limit($service['description'], 120, '…') }}</p>

      <p class="service-location">Localisation : {{ $service['city'] }}</p>
      <p class="service-price">À partir de {{ $service['price'] }} MAD</p>
      <p class="service-rating">⭐ {{ $service['rating'] }} ({{ $service['reviews_count'] }} avis)</p>

      {{-- AUTHOR → link to artisan profile when we have the id --}}
      @if(!empty($service['author_id']))
        <a href="{{ route('artisans.show', $service['author_id']) }}" class="service-author">
          <img src="{{ $service['author_image_url'] }}" class="service-author-img" alt="Artisan">
          <span>{{ $service['author_name'] }}</span>
        </a>
      @else
        <div class="service-author">
          <img src="{{ $service['author_image_url'] }}" class="service-author-img" alt="Artisan">
          <span>{{ $service['author_name'] }}</span>
        </div>
      @endif

      <div class="service-actions">
        <a href="{{ route('services.show', $service['id']) }}" class="action-btn reserve">VOIR</a>
        <button class="action-btn call">APPELER</button>
        <button class="action-btn whatsapp">WHATSAPP</button>
      </div>
    </div>
  </div>
</section>

@endforeach

@if ($services->lastPage() > 1)
    <div class="custom-pagination-container">
        {{-- Left Arrow --}}
        <div class="pagination-left">
            @if ($services->onFirstPage())
                <span class="pagination-arrow disabled">&lt;</span>
            @else
                <a href="{{ $services->previousPageUrl() }}" class="pagination-arrow" aria-label="Page précédente">&lsaquo;</a>
            @endif
        </div>

        {{-- Page Numbers --}}
        <div class="pagination-center">
            @for ($i = 1; $i <= $services->lastPage(); $i++)
                @if ($i == $services->currentPage())
                    <span class="pagination-page active">{{ $i }}</span>
                @else
                    <a href="{{ $services->url($i) }}" class="pagination-page">{{ $i }}</a>
                @endif
            @endfor
        </div>

        {{-- Right Arrow --}}
        <div class="pagination-right">
            @if ($services->hasMorePages())
                <a href="{{ $services->nextPageUrl() }}" class="pagination-arrow" aria-label="Page suivante">&rsaquo;</a>
            @else
                <span class="pagination-arrow disabled">&gt;</span>
            @endif
        </div>
    </div>
@endif

@include('partials.footer')

@endsection
@push('scripts')
<script>
document.addEventListener('submit', async (e) => {
  const form = e.target.closest('.like-form');
  if (!form) return;

  e.preventDefault();

  const btn  = form.querySelector('.heart-btn');
  const icon = btn.querySelector('i');

  try {
    const res = await fetch(form.action, {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
      }
    });

    // not logged in → send to login
    if (res.status === 401) { window.location = '{{ route('login') }}'; return; }

    const data = await res.json(); // { liked: true|false, count: n }

    // toggle UI instantly
    btn.setAttribute('aria-pressed', data.liked ? 'true' : 'false');
    icon.classList.toggle('fa-solid',  data.liked);
    icon.classList.toggle('fa-regular', !data.liked);
    icon.classList.toggle('text-danger', data.liked);

  } catch (err) {
    console.error('Like toggle failed', err);
  }
});

(() => {
  const btn   = document.getElementById('moreFiltersBtn');
  const panel = document.getElementById('moreFiltersPanel');
  const chk   = document.getElementById('onlyRecoChk');
  const hid   = document.getElementById('recommendedInput');
  const form  = document.getElementById('servicesFilters');
  const apply = document.getElementById('mfApply');
  const clear = document.getElementById('mfClear');

  if (!btn || !panel || !chk || !hid || !form) return;

  const open = () => { panel.style.display = 'block'; btn.setAttribute('aria-expanded','true'); }
  const close = () => { panel.style.display = 'none'; btn.setAttribute('aria-expanded','false'); }

  btn.addEventListener('click', (e) => {
    e.preventDefault();
    const isOpen = panel.style.display !== 'none' && panel.style.display !== '';
    isOpen ? close() : open();
  });

  // click outside to close
  document.addEventListener('click', (e) => {
    if (!panel.contains(e.target) && !btn.contains(e.target)) close();
  }, true);

  // Apply → set hidden field and submit
  apply?.addEventListener('click', () => {
    hid.value = chk.checked ? '1' : '';
    form.submit();
  });

  // Reset (clears only this flag)
  clear?.addEventListener('click', () => {
    chk.checked = false;
    hid.value   = '';
  });
})();
</script>
@endpush