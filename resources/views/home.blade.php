<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

@extends('layouts.app')

@section('content')
@include('partials.categories-row')

<section class="hero">
  <div class="hero-content">
    <h1 class="hero-title">
      <span class="blue-text">L’artisan</span> qu’il te faut.
    </h1>
    <p class="hero-subtitle">Parce que tu mérites le meilleur service !!</p>

    {{-- Search bar --}}
    <div class="search-bar-container">
      <form action="{{ route('services') }}" method="GET" class="search-bar">
        <select name="category" class="search-item">
          <option value="">SERVICE</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ strtoupper($c->nom) }}</option>
          @endforeach
        </select>

        <select name="city" class="search-item">
          <option value="">VILLE</option>
          @foreach($villes as $v)
            <option value="{{ $v }}" {{ request('city')===$v ? 'selected' : '' }}>
              {{ strtoupper($v) }}
            </option>
          @endforeach
        </select>

        <select name="date" class="search-item">
          <option value="">DATE</option>
          <option value="today">AUJOURD’HUI</option>
          <option value="week">CETTE SEMAINE</option>
          <option value="month">CE MOIS-CI</option>
        </select>

        <select name="budget" class="search-item">
          <option value="">BUDGET</option>
          <option value="lt200">MOINS DE 200</option>
          <option value="200-500">200 – 500</option>
          <option value="500-1000">500 – 1000</option>
          <option value="gt1000">PLUS DE 1000</option>
        </select>

        <button type="submit" class="search-button">RECHERCHER</button>
      </form>
    </div>
  </div>
</section>

<div class="section-divider"></div>

<section class="featured-section">
  <h2 class="section-subtitle">ARTISANS EN VEDETTE</h2>
  <h1 class="section-title">Recommandés Pour Vous</h1>

  <div class="category-buttons">
    <button class="category-btn" data-svc="Maçonnerie">MACONNERIE</button>
    <button class="category-btn" data-svc="Peinture">PEINTURE</button>
    <button class="category-btn" data-svc="Nettoyage">NETTOYAGE</button>
    <button class="category-btn" data-svc="Menuiserie">MENUISERIE</button>
    <button class="category-btn" data-all>TOUT VOIR</button>
  </div>

  <div class="cards-container">
  {{-- REMOVE the old $cards fallback logic and loop directly on $recommended --}}
@forelse($recommended as $service)
  @php
  $rating = (float) ($service->service_rating ?? 0);
@endphp


  <div class="artisan-card">
    <div class="card-image">
      <a href="{{ route('services.show', $service->id) }}" class="inherit-link">
        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->titre }}">
      </a>

      {{-- Badge: show only for recommended (rating >= 4.0) --}}
      @if($rating >= 4)
        <span class="disponible-badge">RECOMMANDÉ</span>
      @endif
    </div>

    <div class="card-info">
      <h3 class="artisan-title">
        <a href="{{ route('services.show', $service->id) }}" class="inherit-link">
          {{ strtoupper($service->titre) }}
        </a>
      </h3>

      <p class="artisan-description">{{ \Illuminate\Support\Str::limit($service['description'], 100, '…') }}</p>
      <p class="artisan-location">{{ $service->artisan->ville ?? 'Ville inconnue' }}</p>

      <div class="flex items-center justify-between mt-3">
        <div>
          <p class="artisan-price font-semibold text-sm">
            À partir de {{ number_format($service->prix, 0, ',', ' ') }} MAD
          </p>
          <p class="artisan-rating text-sm text-gray-600">
            ⭐ {{ number_format($rating, 1) }}
          </p>
        </div>

        <button class="voir-button"
                onclick="location.href='{{ route('services.show', $service->id) }}'">
          VOIR
        </button>
      </div>
    </div>
  </div>
@empty
  <p class="text-gray-500">Aucun artisan recommandé pour le moment.</p>
@endforelse

</div>

</section>

<section class="services-section">
  {{-- Show all services --}}
  <button type="button" class="voir-tout-btn" onclick="window.location.href='{{ route('services') }}'">
    VOIR TOUT
  </button>

  <h3 class="section-subtitle1">DECOUVREZ NOS SERVICES</h3>
  <h2 class="section-title1">Qualité et savoir-faire, chez vous</h2>
  <p class="section-description">Des artisans experts pour des services fiables, au service de votre quotidien</p>

  <div class="services-grid">
    <div class="service-card">
      <a href="{{ route('services', ['service' => 'Plomberie']) }}" class="svc-link inherit-link">
        <img src="/images/PLOMBERIE.jpeg" alt="Plomberie">
        <h4>REPARATIONS DE PLOMBERIE</h4>
      </a>
      <p class="service-desc1">Installation, dépannage et entretien pour un réseau sans fuite.</p>
      <a class="voir-service" href="{{ route('services', ['service' => 'Plomberie']) }}">VOIR SERVICE</a>
    </div>

    <div class="service-card">
      <a href="{{ route('services', ['service' => 'Electricite']) }}" class="svc-link inherit-link">
        <img src="/images/ELECTRICITE.jpeg" alt="Electricité">
        <h4>TRAVAUX D’ELECTRICITE</h4>
      </a>
      <p class="service-desc1">Mise aux normes, câblage et réparations rapides, pour un quotidien sécurisé.</p>
      <a class="voir-service" href="{{ route('services', ['service' => 'Electricite']) }}">VOIR SERVICE</a>
    </div>

    <div class="service-card">
      <a href="{{ route('services', ['service' => 'Peinture']) }}" class="svc-link inherit-link">
        <img src="/images/PEINTURE.jpg" alt="Peinture">
        <h4>PEINTURE & RENOVATION</h4>
      </a>
      <p class="service-desc1">Relookez vos espaces avec des finitions soignées et des couleurs durables.</p>
      <a class="voir-service" href="{{ route('services', ['service' => 'Peinture']) }}">VOIR SERVICE</a>
    </div>

    <div class="service-card">
      <a href="{{ route('services', ['service' => 'Maconnerie']) }}" class="svc-link inherit-link">
        <img src="/images/MENUISERIE.jpg" alt="Maçonnerie">
        <h4>TRAVAUX DE MACONNERIE</h4>
      </a>
      <p class="service-desc1">Montage de murs, dalles, fondations solides pour vos projets durables.</p>
      <a class="voir-service" href="{{ route('services', ['service' => 'Maconnerie']) }}">VOIR SERVICE</a>
    </div>

    <div class="service-card">
      <a href="{{ route('services', ['service' => 'Serrurerie']) }}" class="svc-link inherit-link">
        <img src="/images/S.jpg" alt="Serrurerie">
        <h4>SERRURERIE & DÉPANNAGE</h4>
      </a>
      <p class="service-desc1">Interventions rapides, ouverture de porte, remplacement et installation pour votre sécurité.</p>
      <a class="voir-service" href="{{ route('services', ['service' => 'Serrurerie']) }}">VOIR SERVICE</a>
    </div>

    <div class="service-card">
      <a href="{{ route('services', ['service' => 'Jardinage']) }}" class="svc-link inherit-link">
        <img src="/images/JARDINAGE.jpg" alt="Jardinage">
        <h4>ENTRETIEN DE JARDIN</h4>
      </a>
      <p class="service-desc1">Tonte, taille, entretien soigné et aménagement pour des extérieurs impeccables.</p>
      <a class="voir-service" href="{{ route('services', ['service' => 'Jardinage']) }}">VOIR SERVICE</a>
    </div>

    <div class="service-card">
      <a href="{{ route('services', ['service' => 'Maconnerie']) }}" class="svc-link inherit-link">
        <img src="/images/MACONNERIE.jpg" alt="Maçonnerie">
        <h4>TRAVAUX DE MAÇONNERIE</h4>
      </a>
      <p class="service-desc1">Montage de murs, fondations solides, dalles et finitions pour vos projets durables.</p>
      <a class="voir-service" href="{{ route('services', ['service' => 'Maconnerie']) }}">VOIR SERVICE</a>
    </div>

    <div class="service-card">
      <a href="{{ route('services', ['service' => 'Nettoyage']) }}" class="svc-link inherit-link">
        <img src="/images/NETTOYAGE.jpg" alt="Nettoyage">
        <h4>NETTOYAGE PROFESSIONNEL</h4>
      </a>
      <p class="service-desc1">Nettoyage complet, après chantier ou quotidien, pour des espaces impeccables.</p>
      <a class="voir-service" href="{{ route('services', ['service' => 'Nettoyage']) }}">VOIR SERVICE</a>
    </div>

    <div class="service-card">
      <a href="{{ route('services', ['service' => 'Carrelage']) }}" class="svc-link inherit-link">
        <img src="/images/CARRELAGE.jpg" alt="Carrelage">
        <h4>POSE DE CARRELAGE</h4>
      </a>
      <p class="service-desc1">Installation précise, finitions nettes et matériaux de qualité pour vos sols et murs.</p>
      <a class="voir-service" href="{{ route('services', ['service' => 'Carrelage']) }}">VOIR SERVICE</a>
    </div>
  </div>

  <button type="button" class="voir-tout-btn" onclick="window.location.href='{{ route('services') }}'">
    VOIR TOUT
  </button>
</section>

<section class="trust-section">
  <h2>Un réseau de confiance à votre service, partout au Maroc.</h2>
  <p>Trouver les bons artisans n’a jamais été aussi simple.</p>

  <button type="button" class="launch-btn">
    REJOINDRE NOTRE RESEAU
  </button>
</section>

@include('partials.footer')
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.category-btn').forEach(b=>{
    b.addEventListener('click', ()=>{
      if (b.hasAttribute('data-all')) {
        window.location.href = "{{ route('services') }}";
      } else {
        const svc = encodeURIComponent(b.dataset.svc || '');
        window.location.href = "{{ route('services') }}?service=" + svc;
      }
    });
  });
</script>
@endpush
