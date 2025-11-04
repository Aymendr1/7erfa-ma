<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
@extends('layouts.app')

@section('content')

@include('partials.categories-row')
<style>

  .filter-actions{ position: relative; }           /* anchor */
  .settings-pop{
    position:absolute; right:0; top:56px; z-index:50;
    width:280px; background:#fff; border:1px solid rgba(0,0,0,.12);
    border-radius:12px; box-shadow:0 10px 25px rgba(0,0,0,.12);
    padding:14px; display:none;
  }
  .settings-pop h5{ font:700 14px Inter,sans-serif; margin:0 0 10px; }
  .settings-pop label{ display:flex; gap:10px; align-items:center; font:500 14px Inter,sans-serif; }
  .sp-actions{ display:flex; justify-content:flex-end; gap:8px; margin-top:12px; }
  .sp-btn{ padding:8px 14px; border-radius:9999px; border:1px solid #0F2A4A; background:#fff; color:#0F2A4A; font-weight:600; }
  .sp-btn.primary{ background:#3F71AC; border-color:#3F71AC; color:#fff; }
/* === Artisans page: button row === */
.artisan-profile .service-actions{
  display:flex;
  gap:12px;
  align-items:center;
  margin-top:10px;
}

/* Base pill */
.artisan-profile .action-btn,
.artisan-profile .action-btn:link,
.artisan-profile .action-btn:visited{
  height:50px;
  padding:0 24px;
  border-radius:45px;
  font:700 16px/1 'Inter',sans-serif;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  cursor:pointer;
  text-decoration:none !important;  /* make <a> look like a button */
  border:1.5px solid #0F2A4A;
  background:#fff;
  color:#0F2A4A;
  transition:background .2s, color .2s, border-color .2s, box-shadow .2s;
}

/* VOIR (blue filled) */
.artisan-profile .action-btn.reserve{
  background:#3F71AC;
  border-color:#3F71AC;
  color:#fff;
}
.artisan-profile .action-btn.reserve:hover{
  filter:brightness(0.95);
}

/* APPELER (outlined) */
.artisan-profile .action-btn.call{
  background:#fff;
  border-color:#0F2A4A;
  color:#0F2A4A;
}
.artisan-profile .action-btn.call:hover{
  background:#0F2A4A;
  color:#fff;
}

/* WHATSAPP (green filled) */
.artisan-profile .action-btn.whatsapp{
  background:#2ECC71;
  border-color:#2ECC71;
  color:#fff;
}
.artisan-profile .action-btn.whatsapp:hover{
  filter:brightness(0.95);
}

/* Optional: consistent min-width so the 3 buttons feel balanced */
.artisan-profile .action-btn{ min-width:120px; }

/* keep links looking like the existing content */
.artisan-card-link{ color:inherit; text-decoration:none; }
.artisan-card-link:hover{ text-decoration:underline; }

/* make the image link behave like the old block */
.artisan-logo a{ display:block; }

</style>  
{{-- resources/views/artisans.blade.php --}}

{{-- FILTER BAR (identical classes to Services) --}}
<section class="services-header">
  <form id="filtersForm" action="{{ route('artisans') }}" method="GET"
        class="w-100 d-flex align-items-center justify-content-between">

    {{-- Search --}}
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

      {{-- SERVICE (category string) --}}
      <select name="category" class="services-filter-btn select-pill">
        <option value="">SERVICE</option>
        @foreach($categories as $c)
          <option value="{{ $c }}" {{ request('category')===$c ? 'selected' : '' }}>
            {{ strtoupper($c) }}
          </option>
        @endforeach
      </select>

      {{-- VILLE --}}
      <select name="city" class="services-filter-btn select-pill">
        <option value="">VILLE</option>
        @foreach($cities as $v)
          <option value="{{ $v }}" {{ request('city')===$v ? 'selected' : '' }}>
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

      {{-- BUDGET --}}
      <select name="budget" class="services-filter-btn select-pill">
        <option value="">BUDGET</option>
        <option value="lt200"     {{ request('budget')==='lt200'     ? 'selected' : '' }}>MOINS DE 200</option>
        <option value="200-500"   {{ request('budget')==='200-500'   ? 'selected' : '' }}>200 – 500</option>
        <option value="500-1000"  {{ request('budget')==='500-1000'  ? 'selected' : '' }}>500 – 1000</option>
        <option value="gt1000"    {{ request('budget')==='gt1000'    ? 'selected' : '' }}>PLUS DE 1000</option>
      </select>
    </div>

    {{-- Actions (right) --}}
    <div class="filter-actions d-flex align-items-center gap-2">
  <button type="button" class="services-filter-icon" id="gearBtn">
    <img src="/images/WHITESETTINGS.png" class="icon-settings" />
  </button>

  {{-- ✅ keeps the state across submits --}}
  <input type="hidden" name="recommended" id="recoInput" value="{{ request('recommended') ? 1 : '' }}"/>

  {{-- ✅ little popover --}}
  <div class="settings-pop" id="gearPanel">
    <h5>Filtres avancés</h5>
    <label>
      <input type="checkbox" id="chkReco" {{ request('recommended') ? 'checked' : '' }}>
      Artisans recommandés (premium + ≥ 4.0)
    </label>
    <div class="sp-actions">
      <button type="button" class="sp-btn" id="spCancel">Annuler</button>
      <button type="button" class="sp-btn primary" id="spApply">Appliquer</button>
    </div>
  </div>

  {{-- Keep current sort on submit --}}
  <input type="hidden" name="sort" value="{{ request('sort','popular') }}"/>

  <button type="submit" class="services-filter-apply">FILTRER</button>
</div>

  </form>
</section>

{{-- SORT ROW (identical classes to Services) --}}
<section class="services-sort">
  <form action="{{ route('artisans') }}" method="GET" class="d-flex align-items-center gap-2">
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

@foreach ($artisans as $artisan)
    <section class="artisan-row artisan-profile">
  <div class="artisan-logo">
    <!-- make the image clickable -->
    <a href="{{ route('artisans.show', $artisan['id']) }}" class="artisan-card-link">
      <img src="{{ asset('storage/' . $artisan['image']) }}" alt="{{ $artisan['nom'] }}">
    </a>
  </div>

  <div class="artisan-info">
    <!-- make the name clickable -->
    <h3 class="artisan-name">
      <a href="{{ route('artisans.show', $artisan['id']) }}" class="artisan-card-link">
        {{ $artisan['prenom'] }} {{ $artisan['nom'] }}
      </a>
    </h3>

    <p class="artisan-category">{{ $artisan['category'] }}</p>
    <p class="artisan-desc">{{ $artisan['description'] }}</p>
    <p class="artisan-location">
      <img src="/images/location.png" class="location-icon" />
      {{ $artisan['ville'] }}
    </p>
    <p class="artisan-rating">⭐ {{ $artisan['rating'] }} ({{ $artisan['reviews_count'] }} avis)</p>

    <div class="service-actions">
      <a href="{{ route('artisans.show', $artisan['id']) }}" class="action-btn reserve">VOIR</a>
      <button class="action-btn call" data-phone="{{ $artisan['telephone'] }}">APPELER</button>
      <button class="action-btn whatsapp" data-phone="{{ $artisan['telephone'] }}">WHATSAPP</button>
    </div>
  </div>
</section>

@endforeach

@if ($artisans->lastPage() > 1)
    <div class="custom-pagination-container">
        {{-- Left Arrow --}}
        <div class="pagination-left">
            @if ($artisans->onFirstPage())
                <span class="pagination-arrow disabled">&lt;</span>
            @else
                <a href="{{ $artisans->previousPageUrl() }}" class="pagination-arrow" aria-label="Page précédente">&lsaquo;</a>
            @endif
        </div>

        {{-- Page Numbers --}}
        <div class="pagination-center">
            @for ($i = 1; $i <= $artisans->lastPage(); $i++)
                @if ($i == $artisans->currentPage())
                    <span class="pagination-page active">{{ $i }}</span>
                @else
                    <a href="{{ $artisans->url($i) }}" class="pagination-page">{{ $i }}</a>
                @endif
            @endfor
        </div>

        {{-- Right Arrow --}}
        <div class="pagination-right">
            @if ($artisans->hasMorePages())
                <a href="{{ $artisans->nextPageUrl() }}" class="pagination-arrow" aria-label="Page suivante">&rsaquo;</a>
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
document.addEventListener('click', (e) => {
  const callBtn = e.target.closest('.action-btn.call');
  const waBtn   = e.target.closest('.action-btn.whatsapp');

  if (callBtn) {
    const phone = callBtn.dataset.phone || '';
    if (phone) window.location.href = `tel:${phone}`;
  }

  if (waBtn) {
    let phone = waBtn.dataset.phone || '';
    // normalize for wa.me (e.g. +212 / 212; convert 0XXXXXXXXX -> 212XXXXXXXXX)
    phone = phone.replace(/\D+/g, '');
    if (phone.startsWith('0')) phone = '212' + phone.slice(1);
    window.open(`https://wa.me/${phone}`, '_blank');
  }
});

(() => {
  const form   = document.getElementById('filtersForm');
  const gear   = document.getElementById('gearBtn');
  const panel  = document.getElementById('gearPanel');
  const chk    = document.getElementById('chkReco');
  const input  = document.getElementById('recoInput');
  const apply  = document.getElementById('spApply');
  const cancel = document.getElementById('spCancel');

  if (!form || !gear || !panel) return;

  const toggle = () => {
    panel.style.display = (panel.style.display === 'block' ? 'none' : 'block');
  };

  // Open/close gear → STOP bubbling so the doc handler doesn't immediately close it
  gear.addEventListener('click', (e) => {
    e.preventDefault();
    e.stopPropagation();     // <-- key line
    toggle();
  });

  // Keep clicks inside the panel from closing it
  panel.addEventListener('click', (e) => e.stopPropagation());

  cancel.addEventListener('click', () => { panel.style.display = 'none'; });

  apply.addEventListener('click', () => {
    input.value = chk.checked ? 1 : '';
    form.submit();
  });

  // Click outside to close
  document.addEventListener('click', (e) => {
    // treat clicks on the img INSIDE the gear as the gear itself
    const clickedGear   = gear.contains(e.target);   // <-- instead of e.target !== gear
    const clickedPanel  = panel.contains(e.target);
    if (!clickedGear && !clickedPanel) panel.style.display = 'none';
  });

  // (optional) make sure it sits on top of other stuff
  panel.style.zIndex = 1000;
})();
</script>

@endpush