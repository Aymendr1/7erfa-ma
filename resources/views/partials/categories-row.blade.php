<style>
/* Make sure the chips are on top of any header/brand overlay */
.categories-text-row { 
  position: relative; 
  z-index: 20;
  margin-left: -20px;
  gap: 35px;
}
.categories-text-row a {
  text-decoration: none; 
  color: inherit; 
  display: inline-block;   /* bigger hit area */
  padding: 2px 0;          /* optional */
}
.categories-text-row a:hover span { 
  color: #3F71AC;          /* your hover tint */
}

/* If your centered brand (logo) has a wide invisible box that overlaps,
   let clicks pass THROUGH it. Only do this if the logo doesn’t need to be clickable. */
.navbar-brand,
.header-logo-overlay { 
  pointer-events: auto;    /* <- comment out if you want logo clickable */
}
</style>    
@php
  // Always pull service categories from the Category model
  // (id + name). This guarantees it's the same list on every page.
  $serviceCats = \App\Models\Category::orderBy('nom')->get(['id','nom']);
@endphp

<div class="categories-text-row">
  @foreach($serviceCats as $c)
    <a class="cat-chip" href="{{ route('services') }}?category={{ $c->id }}">
      <span>{{ strtoupper($c->nom) }}</span>
    </a>
  @endforeach
</div>