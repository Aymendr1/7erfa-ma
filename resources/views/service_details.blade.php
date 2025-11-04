@extends('layouts.app')
@php use Illuminate\Support\Str; @endphp


@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightgallery@2.7.1/css/lightgallery-bundle.min.css" />

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.1/lightgallery.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.1/plugins/zoom/lg-zoom.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.1/plugins/thumbnail/lg-thumbnail.umd.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




<style>
html, body {
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 0;
    color: #222;
    height: 100%;
}

.service-details-container {
    padding: 60px 100px;
    max-width: 1440px;
    margin: 0 auto;
}

/* ---------------- PHOTOS ------------------ */
.photo-gallery{
  position: relative;
  /* 2 images (600px each) + the 12px gap between them */
  width: calc(600px * 2 + 12px);
  margin: -45px auto 0;   /* center horizontally */
}


.reco-badge.tr{
  position:absolute; top:12px; right:12px; z-index:6; pointer-events:none;
  background:#2563eb; color:#fff; font:700 .80rem/1 Inter, sans-serif;
  padding:8px 14px; border-radius:9999px; box-shadow:0 6px 16px rgba(0,0,0,.12);
}

.gallery-wrapper {
    position: relative;
    overflow: hidden;
}

.gallery-scroll {
    display: flex;
    transition: transform 0.4s ease;
}

.image-container {
    position: relative;
    width: 600px;
    height: 504px;
    margin-right: 12px;
    flex-shrink: 0;
}

.image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 0px;
}

.photo-count {
    position: absolute;
    bottom: 20px;
    right: 20px;
    margin-left: 420px;
    background: white;
    color: black;
    padding: 10px 15px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 25px;
    width: fit-content;
    height: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}

.photo-count i {
    font-size: 18px;
}
/* Modal styles */
.image-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(0, 0, 0, 0.9);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.image-modal .modal-content {
    position: relative;
    max-width: 80%;
    max-height: 90%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-modal img {
    max-width: 100%;
    max-height: 100%;
    border-radius: 8px;
}
/* Lightbox actions (share / save) */
.image-modal .modal-actions{
  position:absolute;
  top:18px; left:20px;
  display:flex; gap:8px;
  z-index:10002;
}
.image-modal .lb-btn{
  background:rgba(255,255,255,.95);
  color:#0F2A4A;
  border:1px solid rgba(15,42,74,.25);
  border-radius:24px;
  font:600 13px Inter,sans-serif;
  padding:8px 14px;
  cursor:pointer;
}
.image-modal .lb-btn:hover{ background:#fff; box-shadow:0 2px 6px rgba(0,0,0,.15); }

.photo-index {
    position: absolute;
    top: 15px;
    right: 20px;
    background: white;
    color: black;
    padding: 4px 12px;
    font-weight: bold;
    border-radius: 15px;
    font-size: 13px;
}

.image-modal .arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    font-size: 40px;
    color: white;
    background: none;
    border: none;
    cursor: pointer;
    z-index: 10000;
}

.image-modal .arrow.left { left: 20px; }
.image-modal .arrow.right { right: 20px; }

.image-modal .close-btn {
    position: absolute;
    top: 20px;
    right: 25px;
    font-size: 35px;
    color: white;
    cursor: pointer;
    z-index: 10001;
}

/* Arrows */
.arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    border: none;
    padding: 12px 18px;
    font-size: 24px;
    border-radius: 50%;
    cursor: pointer;
    z-index: 3;
    transition: background-color 0.3s;
}

.arrow:hover {
    background-color: rgba(0, 0, 0, 0.8);
}

.right-arrow {
    right: 10px;
}

.left-arrow {
    left: 10px;
}

/* Arrows */
.arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    border: none;
    padding: 12px 18px;
    font-size: 24px;
    border-radius: 50%;
    cursor: pointer;
    z-index: 3;
    transition: background-color 0.3s;
}

.arrow:hover {
    background-color: rgba(0, 0, 0, 0.8);
}

.right-arrow {
    right: 10px;
}

.left-arrow {
    left: 10px;
}

/* ------------- HEADER ------------------ */
.service-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-top: 30px;
    flex-wrap: wrap;
}

.service-title {
    font-size: 26px;
    font-weight: 600;
    margin-bottom: 12px;
}

.location-date {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
    font-size: 14px;
    color: #3F71AC;
    font-weight: 500;
}

.loc-icon,
.time-icon {
    display: flex;
    align-items: center;
    gap: 6px;
}

.artisan-info {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-top: 0px;
    text-decoration:none;
    color:inherit;
}
.artisan-info:hover .artisan-name{text-decoration:underline;}
.artisan-photo {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    object-fit: cover;
}

.artisan-name {
    font-size: 14px;
    font-weight: 500;
}

.header-right {
    text-align: right;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
}
/* Like button on service_details */
.like-toggle{
  background: transparent; border: 0; padding: 0; line-height: 1;
  display: inline-flex; align-items: center; gap: 6px; cursor: pointer;
}
.like-toggle i{
  font-size: 20px;
  color: #9aa2af !important;        /* <-- force gray when NOT liked */
  transition: color .15s, transform .12s;
}
.like-toggle.liked i{
  color: #e53935 !important;         /* <-- force red when liked */
}
.like-toggle:active i{ transform: scale(.9); }
.likes-count{
  margin-left: 6px;
  font: 600 14px/1 Inter, sans-serif;
  color: #6b7280;
}
.like-button {
    align-self: flex-end;
    margin-bottom: -5px;
}

.heart-icon { display:none; }

.price {
    font-size: 22px;
    font-weight: bold;
    color: #1e1e1e;
}

.contact-buttons {
    display: flex;
    gap: 14px;
    align-items: center;
}
/* pill chips */
.chip{
  width:50px;
  height:45px;
  border-radius:9999px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  text-decoration:none;
  border:0;                 /* no border */
  box-shadow:none;          /* no ring */
  transition:filter .15s ease;
}
.chip i{ font-size:22px; line-height:1; }

/* WhatsApp = solid green */
.chip--wa{
  background:#25D366;      /* WA green */
}
.chip--wa i{
  color:#fff;               /* white glyph */
}

/* Message = translucent blue */
.chip--msg{
  background:rgba(63,113,172,.26); /* #3F71AC @ 26% */
}
.chip--msg i{
  color:#0F2A4A;
}

/* small hover nudge */
.chip:hover{ filter:brightness(.95); }

/* keep your call pill as-is */
.btn-call{
  padding:12px 22px;
  font:600 16px 'Inter',sans-serif;
  color:#0F2A4A;
  background:#fff;
  border:2px solid #0F2A4A;
  border-radius:45px;
  text-decoration:none;
  transition:background .2s,color .2s;
}
.btn-call:hover{ background:#0F2A4A; color:#fff; }
/* ---------------- MAIN BODY ------------------- */
.service-main {
    align-items: flex-start;
    display: flex;
    gap: 60px;
    overflow: visible;
    position: relative;
}
.main-left {
    width: 60%;
    min-height: 1500px;
}

.categorie,
.description,
.localisation {
    margin-bottom: 40px;
}

.description h3,
.localisation h3,
.leave-comment h3,
.avis-section h3,
.recommanded h3,
.contact-form h3 {
    font-size: 24px;
    margin-bottom: 10px;
}

/* --------- AVIS CLIENT AND LEAVE COMMENT--------- */
.section-title {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 30px;
    font-family: 'Inter', sans-serif;
    text-transform: uppercase;
}

/* ========== Reviews (Avis Client) ========== */
.avis-section { margin-top: 28px; }

.avis-client{
  display:flex;
  gap:14px;
  padding:18px 0;
  border-bottom:1px solid rgba(0,0,0,.06);
}
.avis-client:last-child{ border-bottom:0; }

.client-photo{
  width:48px; height:48px; border-radius:50%; object-fit:cover; flex-shrink:0;
}

.avis-content{ flex:1; min-width:0; }

.avis-header{
  display:flex; align-items:flex-start; justify-content:space-between; gap:12px;
}
.client-name{
  display:block; font:600 16px/1.25 Inter, sans-serif; color:#111;
}
.avis-date{
  display:block; margin-top:3px; font:500 13px/1 Inter, sans-serif; color:#808793;
}

.avis-stars{ white-space:nowrap; font-size:16px; letter-spacing:1px; }
.avis-stars span{ color:#E0E0E0; }
.avis-stars span:nth-child(-n+5){} /* (kept for structure; your server already colors) */

.avis-message{
  margin-top:10px; font:400 15px/1.6 Inter, sans-serif; color:#2b2b2b;
}

/* Actions (Like / Dislike) */
.avis-footer{
  margin-top:12px; display:flex; gap:14px; align-items:center;
}

/* Reset any global button styles */
.avis-footer .avis-thumb{
  appearance:none;
  border:0 !important;
  background:transparent !important;
  padding:6px 8px;
  border-radius:8px;
  display:inline-flex; align-items:center; gap:6px;
  cursor:pointer;
  line-height:1;
  box-shadow:none !important;
}

/* Icon + count */
.avis-footer .avis-thumb i{
  font-size:18px; color:#6b7280; transition:color .15s, transform .1s;
}
.avis-footer .avis-thumb .c{
  font:600 13px/1 Inter, sans-serif;
  color:#6b7280;
  padding:0; background:transparent; border:0;
}

/* Hover feedback */
.avis-footer .avis-thumb:hover{ background:rgba(15,42,74,.06); }
.avis-footer .avis-thumb:active i{ transform:scale(.92); }

/* Active states (tints) */
.avis-footer .avis-thumb.up.active   i{ color:#3F71AC; }  /* blue like */
.avis-footer .avis-thumb.down.active i{ color:#E53935; }  /* red dislike */

.voir-plus {
    display: inline-block;
    text-decoration: underline;
    color: #1976d2;
    font-size: 15px;
    margin-bottom: 40px;
}

/* LEAVE COMMENT */
.leave-comment {
    margin-top: 50px;
}

.comment-subtitle {
    font-size: 16px;
    font-weight: 200;
    font-family: 'Inter', sans-serif;
    margin-bottom: 25px;
}

.leave-comment form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.comment-row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
}

label {
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 5px;
    font-family: 'Inter', sans-serif;
}

input,
textarea,
select {
    padding: 12px 16px;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
    border: 1px solid #ccc;
    border-radius: 25px;
    background-color: #fafafa;
}

textarea {
    border-radius: 16px;
    min-height: 100px;
    resize: vertical;
}

button[type="submit"] {
    width: 100%;
    padding: 14px;
    background-color: #3F71AC;
    border-radius: 45px;
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 16px;
    color: white;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s;
}

button[type="submit"]:hover {
    background-color: #2f5d90;
}

/* ---------- CONTACT FORM ----------- */
.main-right {
    position: sticky;
     background: rgba(255, 0, 0, 0.05);
    top: 100px;
    align-self: flex-start;
    width: 40%;
    height: fit-content;
    z-index: 10;
    margin-top: 10px;
}

.contact-form {
    width: 100%;
    height: 515px;
    background-color: #fff;
    border: 1px solid rgba(96, 95, 95, 0.25); /* 605F5F 25% */
    border-radius: 0px;
    padding: 30px 25px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.03);
}

.contact-form h3 {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 30px;
    font-family: 'Inter', sans-serif;
}

.contact-form label {
    font-size: 14px;
    margin-bottom: 6px;
    color: #333;
    font-weight: 500;
    font-family: 'Inter', sans-serif;
}

.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 14px 16px;
    margin-bottom: 20px;
    font-size: 14px;
    border-radius: 12px;
    border: 1px solid rgba(96, 95, 95, 0.25); /* 605F5F 25% */
    background-color: #fafafa;
    font-family: 'Inter', sans-serif;
    box-sizing: border-box;
}

.contact-form textarea {
    min-height: 100px;
    resize: vertical;
}

.contact-form button {
    width: 100%;
    padding: 14px;
    background-color: #3F71AC;
    border-radius: 45px;
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 16px;
    color: white;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s;
}

.contact-form button:hover {
    background-color: #2f5d90;
}

.modal-overlay{
    position:fixed; inset:0; background:rgba(0,0,0,.45);
    display:flex; align-items:center; justify-content:center;
    z-index:9999;
  }
  .modal-card{
    width:min(92vw,480px); background:#fff; border-radius:12px;
    box-shadow:0 20px 50px rgba(0,0,0,.18);
    padding:20px 22px; position:relative;
  }
  .modal-title{ font:700 18px/1.2 Inter,system-ui,sans-serif; margin:0 0 8px; }
  .modal-title.success{ color:#166534; }   /* green */
  .modal-title.error{ color:#991b1b; }     /* red */
  .modal-close{
    position:absolute; right:10px; top:10px; width:34px; height:34px;
    border:1px solid #e5e7eb; border-radius:8px; background:#fff; cursor:pointer;
    font-size:20px; line-height:1;
  }
  .modal-card p, .modal-card ul{ margin:0; color:#374151; }
  .modal-card ul{ padding-left:1.1rem; margin-top:.25rem; }

/-------------------------------------------/
@media screen and (max-width: 768px) {
    .details-section {
        flex-direction: column;
    }

    .main-right {
        max-width: 100%;
    }

    .contact-form {
        padding: 20px;
    }
}

/* ------------ RECOMMANDÉ ----------- */
.recommanded-scroll {
    display: flex;
    overflow-x: auto;
    gap: 20px;
    padding-bottom: 10px;
}

.reco-card {
    flex: 0 0 calc(50% - 20px); /* 2 cards per row */
    background: #fff;
    padding: 12px;
    border-radius: 12px;
    box-shadow: 0 1px 5px rgba(0,0,0,0.1);
    min-width: 280px;
}
.reco-card a {
    text-decoration: none !important;
    color: black !important;
}

.reco-card h4,
.reco-card p,
.reco-card .location,
.reco-card .prix,
.reco-card .rating,
.reco-card .artisan span {
    color: black !important;
    text-decoration: none !important;
}

.reco-image-wrapper {
    position: relative;
    width: 100%;
    height: 160px;
}

.reco-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}
/* Heart bubble on recommended cards */
/* Heart bubble on recommended cards */
.reco-like{
  position:absolute; top:10px; right:10px;
  width:36px; height:36px;
  display:inline-flex; align-items:center; justify-content:center;
  background:#fff; border:1px solid rgba(0,0,0,.08);
  border-radius:50%; box-shadow:0 2px 6px rgba(0,0,0,.08);
  cursor:pointer; z-index:3;
}
.reco-like i{ font-size:18px; }
.reco-like.liked i{ color:#e53935 !important; }

.photo-count-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background-color: white;
    font-weight: bold;
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 12px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.2);
}
/* make all tiny avatars consistent */
.artisan-photo,
.artisan-avatar,
.client-photo,
.avis-photo {
  width: 45px;
  height: 45px;
  border-radius: 50%;
  object-fit: cover;
  flex-shrink: 0;
}

/* Pill button like the blue chips we used */
.btn-pill-blue{
  background: rgba(63,113,172,.26);      /* #3F71AC @ 26% */
  border: 1px solid #3F71AC;
  color: #111;
  border-radius: 24px;
  padding: 10px 18px;
  font: 600 14px Inter, sans-serif;
  cursor: pointer;
}
.btn-pill-blue:hover{ background:#3F71AC; color:#fff; }


/* ------------ RESPONSIVE ------------- */
@media (max-width: 992px) {
    .service-main {
        flex-direction: column;
    }

    .main-left,
    .main-right {
        width: 100%;
    }

    .service-details-container {
        padding: 30px 20px;
    }

    .service-header {
        flex-direction: column;
        gap: 20px;
    }

    .header-right {
        text-align: left;
    }
}

</style>
@include('partials.categories-row')

<div class="service-details-container">

    {{-- Top images --}}
    <div class="photo-gallery">
  @php
    $images = collect([$service->image])->merge($service->images->pluck('image_path'));
  @endphp

  <div class="gallery-wrapper">
    {{-- ✅ pinned badge for details page --}}
    @if(!empty($isRecommended) && $isRecommended)
      <span class="reco-badge tr">RECOMMANDÉ</span>
    @endif

    <button class="arrow left-arrow" onclick="scrollPrev()">‹</button>

    <div class="gallery-scroll" id="scrollContainer">
      @foreach($images as $index => $img)
        <div class="image-container" data-index="{{ $index }}" onclick="openModal({{ $index }})">
          <img src="{{ asset('storage/' . $img) }}" alt="Service Image">
          <div class="photo-count">
            <i class="fa fa-camera"></i> {{ $images->count() }} PHOTOS
          </div>
        </div>
      @endforeach
    </div>

    <button class="arrow right-arrow" onclick="scrollNext()">›</button>
  </div>
</div>


<!-- Modal HTML -->
<!-- Modal Overlay -->
<div id="imageModal" class="image-modal" style="display: none;">
  <span class="close-btn" onclick="closeModal()">&times;</span>

  <!-- NEW: share / save -->
  <div class="modal-actions">
    <button type="button" id="lbShare" class="lb-btn">PARTAGER</button>
    <button type="button" id="lbSave"  class="lb-btn">SAUVEGARDER</button>
  </div>

  <button class="arrow left"  onclick="prevImage()">‹</button>
  <div class="modal-content">
    <img id="modalImage" src="" alt="Full Image">
    <div id="photoIndex" class="photo-index"></div>
  </div>
  <button class="arrow right" onclick="nextImage()">›</button>
</div>



    {{-- Title + Info --}}
    <div class="service-header">
    <div class="header-left">
        <h1 class="service-title">{{ $service->titre }}</h1>

        <div class="location-date">
            <div class="loc-icon">
                <i class="fa fa-map-marker-alt"></i>
                <span>{{ $service->artisan->ville ?? 'Ville inconnue' }}</span>
            </div>
            <div class="time-icon">
                <i class="fa fa-clock"></i>
                <span>{{ $service->created_at->diffForHumans() }}</span>
            </div>
        </div>

        @php
  $u = $service->artisan?->user;
  $photo = $u?->photo;
@endphp

@php
  // figure out the artisan id for the link
  $artisanId    = $service->artisan?->id ?? ($artisan->id ?? null);
  $displayName  = trim(($u->prenom ?? '').' '.($u->nom ?? ''));
  $photoSrc     = $photo ? asset('storage/'.ltrim($photo,'/')) : asset('images/default-user.jpg');
@endphp

@if($artisanId)
  <a href="{{ route('artisans.show', $artisanId) }}"
     class="artisan-info"
     aria-label="Voir le profil de {{ $displayName }}">
    <img class="artisan-photo" src="{{ $photoSrc }}" alt="{{ $displayName }}">
    <span class="artisan-name">{{ $displayName }}</span>
  </a>
@else
  <div class="artisan-info">
    <img class="artisan-photo" src="{{ $photoSrc }}" alt="{{ $displayName }}">
    <span class="artisan-name">{{ $displayName }}</span>
  </div>
@endif


    </div>

    <div class="header-right">
    <div class="like-button">
  @auth
    <button
      type="button"
      id="likeBtn"
      class="like-toggle {{ $liked ? 'liked' : '' }}"
      data-id="{{ $service->id }}"
      aria-pressed="{{ $liked ? 'true' : 'false' }}"
      title="{{ $liked ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
    >
      <i class="{{ $liked ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
    </button>
  @else
    <a href="{{ route('login') }}" class="like-toggle" title="Connectez-vous pour aimer">
      <i class="fa-regular fa-heart"></i>
    </a>
  @endauth
</div>



    <div class="price">
        {{ number_format($service->prix, 0, ',', ' ') }} DH/m²
    </div>

<div class="contact-buttons">
  <a href="https://wa.me/{{ $service->artisan->telephone }}" class="chip chip--wa" aria-label="WhatsApp">
    <i class="fa-brands fa-whatsapp"></i>
  </a>

  <a href="#formulaire-contact" class="chip chip--msg" aria-label="Message">
    <i class="fa-regular fa-message"></i>
  </a>

  <a href="tel:{{ $service->artisan->telephone }}" class="btn-call">APPELER</a>
</div>

</div>  

</div>


    {{-- Main content --}}
    <div class="service-main">
        <div class="main-left">
            <div class="categorie">
                <h3>Catégorie</h3>
                <p class="categorie-text">{{ $service->category->nom ?? 'Non spécifiée' }}</p>
            </div>

            <div class="description">
                <h3>Description</h3>
                <p>{{ $service->description }}</p>
            </div>

            <div class="localisation">
                <h3>Localisation</h3>
                <iframe 
    src="https://maps.google.com/maps?q={{ urlencode($service->artisan->ville ?? '') }}&output=embed"
    width="691" height="441" frameborder="0">
</iframe>

            </div>

            <div class="avis-section">
    <h3 class="section-title">AVIS CLIENT</h3>

    <div id="avis-list">
        @foreach($avisFirst as $avis)
            @include('partials.avis-item', ['avis' => $avis])
        @endforeach
    </div>

    @if($service->avis->count() > 2)
  <div class="avis-controls" style="margin-top:14px">
    <button type="button"
            id="btnAvisMore"
            class="btn-pill-blue"
            data-service="{{ $service->id }}"
            data-total="{{ $service->avis->count() }}">
      VOIR TOUT
    </button>

    <button type="button"
            id="btnAvisLess"
            class="btn-pill-blue"
            style="display:none;margin-left:10px">
      VOIR MOINS
    </button>
  </div>
@endif

</div>

<!-- Formulaire -->
<div class="leave-comment">
    <h3 class="section-title">LAISSER UN COMMENTAIRE</h3>
    <p class="comment-subtitle">Partagez votre avis pour guider les autres utilisateurs.</p>
    <form method="POST" action="/services/{{ $service->id }}/avis">


        @csrf
        <!-- inside the leave-comment form -->
<div class="comment-row">
  <div class="form-group">
    <label for="nom">Nom et Prénom</label>
    <input type="text" name="nom" placeholder="Entrer votre nom complet"
           value="{{ old('nom', auth()->check() ? (auth()->user()->prenom.' '.auth()->user()->nom) : '') }}">
  </div>
  <div class="form-group">
    <label for="email">Email</label>
    <input type="email" name="email" placeholder="Entrer votre Email"
           value="{{ old('email', auth()->user()->email ?? '') }}">
  </div>
</div>

        <div class="form-group">
            <label for="review">Review</label>
            <textarea name="review" placeholder="Dites-nous ce que vous avez pensé de ce service..."></textarea>
        </div>
        <div class="form-group">
            <label for="note">Note</label>
            <select name="note">
                <option value="5">★★★★★ - Excellent</option>
                <option value="4">★★★★☆ - Très bon</option>
                <option value="3">★★★☆☆ - Moyen</option>
                <option value="2">★★☆☆☆ - Mauvais</option>
                <option value="1">★☆☆☆☆ - Très mauvais</option>
            </select>
        </div>
        <button type="submit">POSTEZ MON AVIS</button>
    </form>
</div>


            {{-- Recommandé --}}
<div class="recommanded">
  <h3>Recommandé pour vous</h3>

  <div class="recommanded-scroll">
    @foreach($recommandes as $reco)
      <div class="reco-card">
        <a class="reco-card-link" href="{{ route('services.show', $reco->id) }}">
          <div class="reco-image-wrapper">
            <img
              src="{{ asset('storage/' . ($reco->images->first()->image_path ?? $reco->image ?? 'default.jpg')) }}"
              alt="Service"
            >

            {{-- photo count badge --}}
            <div class="photo-count-badge">🖼 {{ $reco->image_count }} PHOTOS</div>

            {{-- heart bubble (like/unlike) --}}
            @auth
              <button
                type="button"
                class="reco-like like-toggle {{ !empty($reco->liked) ? 'liked' : '' }}"
                data-id="{{ $reco->id }}"
                aria-pressed="{{ !empty($reco->liked) ? 'true' : 'false' }}"
                title="{{ !empty($reco->liked) ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
              >
                <i class="{{ !empty($reco->liked) ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
              </button>
            @else
              <button type="button" class="reco-like like-login" title="Connectez-vous pour aimer">
                <i class="fa-regular fa-heart"></i>
              </button>
            @endauth
          </div>

          <h4>{{ Str::limit($reco->titre, 40) }}</h4>
          <p>{{ Str::limit($reco->description, 50) }}</p>
          <p>{{ $reco->artisan->ville ?? 'Ville inconnue' }}</p>
          <p><strong>{{ number_format($reco->prix, 0, ',', ' ') }} DH</strong></p>
          <p>⭐ {{ number_format(($reco->avis->avg('note') ?? 0), 1) }} ({{ $reco->avis->count() }} avis)</p>

          <div class="artisan-info">
            <img
              src="{{ asset('storage/' . ($reco->artisan->user->photo ?? 'default.jpg')) }}"
              class="artisan-avatar"
              alt="Artisan"
            >
            <span>{{ ucfirst($reco->artisan->user->prenom) }} {{ Str::substr($reco->artisan->user->nom, 0, 1) }}.</span>
          </div>
        </a>
      </div>
    @endforeach
  </div>
</div>

        </div>

        {{-- Contact (right) --}}
    <div class="main-right" id="formulaire-contact">
      <div class="contact-form">
        <h3>Formulaire de Contact</h3>

        <form method="POST" action="{{ route('services.contact', $service->id) }}">
          @csrf
          <label for="nom">Nom et Prénom</label>
          <input type="text" id="nom" name="nom" value="{{ old('nom', auth()->check() ? (auth()->user()->prenom.' '.auth()->user()->nom) : '') }}">

          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}">

          <label for="telephone">Téléphone</label>
          <input type="text" id="telephone" name="telephone" value="{{ old('telephone', auth()->user()->telephone ?? '') }}">

          <label for="message">Message</label>
          <textarea id="message" name="message">{{ old('message') }}</textarea>

          <button type="submit">CONTACTER</button>
        </form>
      </div>
    </div>
  </div>
</div>
@include('partials.footer')
@endsection
@push('scripts')
<script>
    const scrollContainer = document.getElementById('scrollContainer');
    const imageWidth = 586 + 12; // image + margin
    let scrollIndex = 0;

    const updatePhotoCount = () => {
        const containers = scrollContainer.querySelectorAll('.image-container');

        containers.forEach(c => {
            c.querySelector('.photo-count').style.display = 'none';
        });

        const targetIndex = scrollIndex + 1;
        if (containers[targetIndex]) {
            containers[targetIndex].querySelector('.photo-count').style.display = 'block';
        }
    };

    function scrollNext() {
        const totalImages = scrollContainer.children.length;
        if ((scrollIndex + 2) < totalImages) {
            scrollIndex++;
            scrollContainer.style.transform = `translateX(-${scrollIndex * imageWidth}px)`;
            updatePhotoCount();
        }
    }

    function scrollPrev() {
        if (scrollIndex > 0) {
            scrollIndex--;
            scrollContainer.style.transform = `translateX(-${scrollIndex * imageWidth}px)`;
            updatePhotoCount();
        }
    }

    // Show badge on load
    window.addEventListener('DOMContentLoaded', updatePhotoCount);

    // ✅ MODAL IMAGE SCRIPT CORRIGÉ
     const images = @json($images);
const BASE = "{{ asset('storage') }}/";          // <-- ADD
const currentImageUrl = () => BASE + images[currentIndex];  // <-- ADD
let currentIndex = 0;


    function openModal(index) {
        currentIndex = index;
        document.getElementById('imageModal').style.display = 'flex';
        updateModalImage();
    }

    function closeModal() {
        document.getElementById('imageModal').style.display = 'none';
    }

    function updateModalImage() {
  document.getElementById('modalImage').src = currentImageUrl();
  document.getElementById('photoIndex').textContent =
    (currentIndex + 1) + ' SUR ' + images.length;
}


    function prevImage() {
        if (currentIndex > 0) {
            currentIndex--;
            updateModalImage();
        }
    }

    function nextImage() {
        if (currentIndex < images.length - 1) {
            currentIndex++;
            updateModalImage();
        }
    }

    // Bind click on image preview
    document.querySelectorAll('.image-container img').forEach((img, idx) => {
        img.addEventListener('click', () => openModal(idx));
    });

    // Share
document.getElementById('lbShare')?.addEventListener('click', async () => {
  const url = currentImageUrl();
  const data = { title: @json($service->titre), url };
  if (navigator.share) {
    try { await navigator.share(data); } catch {}
  } else {
    try { await navigator.clipboard.writeText(url); alert('Lien copié ✅'); }
    catch { window.open(url, '_blank'); }
  }
});

// Save (download)
document.getElementById('lbSave')?.addEventListener('click', () => {
  const a = document.createElement('a');
  a.href = currentImageUrl();
  a.download = a.href.split('/').pop();
  document.body.appendChild(a);
  a.click();
  a.remove();
});

//////////////////////////////VoirPlus Avis/////////
    (() => {
  const list    = document.getElementById('avis-list');
  const moreBtn = document.getElementById('btnAvisMore');
  const lessBtn = document.getElementById('btnAvisLess');
  if (!list || !moreBtn) return;

  let loaded = list.children.length;                 // start with 2
  const total = parseInt(moreBtn.dataset.total, 10); // total avis
  const sid   = moreBtn.dataset.service;

  moreBtn.addEventListener('click', async () => {
    const take = Math.max(total - loaded, 0);        // load ALL remaining
    if (take <= 0) return;

    const res  = await fetch(`/avis/load-more/${sid}?offset=${loaded}&limit=${take}`);
    const data = await res.json();

    if (data.html) {
      list.insertAdjacentHTML('beforeend', data.html);
      loaded = list.children.length;

      // toggle buttons
      if (loaded >= total) {           // everything loaded
        moreBtn.style.display = 'none';
      }
      if (loaded > 2) {                // show collapse once we have >2
        lessBtn.style.display = '';
      }
    }
  });

  lessBtn.addEventListener('click', () => {
    // keep only first 2 reviews
    [...list.children].forEach((el, i) => { if (i >= 2) el.remove(); });
    loaded = 2;
    lessBtn.style.display = 'none';
    if (total > 2) moreBtn.style.display = '';
  });
})();
///////////////LIKE////////////
(() => {
  const CSRF = '{{ csrf_token() }}';

  // Attach behavior to every like button on the page
  const wireLike = (btn) => {
    const icon = btn.querySelector('i');

    const setLiked = (v) => {
      btn.classList.toggle('liked', v);
      btn.setAttribute('aria-pressed', v ? 'true' : 'false');
      if (icon) {
        icon.classList.toggle('fa-solid', v);
        icon.classList.toggle('fa-regular', !v);
      }
    };

    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      e.stopPropagation(); // don't trigger the parent <a> navigation

      // optimistic flip
      const next = !btn.classList.contains('liked');
      setLiked(next);

      try {
        const res = await fetch(`/services/${btn.dataset.id}/like`, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json'
          }
        });

        if (!res.ok) throw new Error('HTTP ' + res.status);

        const ct = (res.headers.get('content-type') || '').toLowerCase();
        const data = ct.includes('application/json') ? await res.json() : null;

        // sync UI with server truth
        if (data && typeof data.liked !== 'undefined') {
          setLiked(!!data.liked);
          const countEl = document.getElementById('likes-count');
          if (countEl && typeof data.count !== 'undefined') countEl.textContent = data.count;
        }
      } catch (err) {
        // keep optimistic state (or revert if you prefer)
        console.info('Like toggle error:', err);
      }
    });
  };

  // Wire ALL like buttons (main + recommended)
  document.querySelectorAll('.like-toggle[data-id]').forEach(wireLike);

  // Guests: clicking the heart should go to login, not open the card
  document.querySelectorAll('.like-login').forEach(el => {
    el.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      window.location.href = "{{ route('login') }}";
    });
  });
})();

////////////////AVIS LIKE////////////////
(() => {
  const CSRF = '{{ csrf_token() }}';

  // Bind vote buttons (works also after "VOIR TOUT" inserts more HTML)
  function bindVotes(scope = document) {
    scope.querySelectorAll('.avis-thumb').forEach(btn => {
      if (btn._wired) return;  // avoid double-binding
      btn._wired = true;

      btn.addEventListener('click', async () => {
        const card   = btn.closest('.avis-client');
        const avisId = btn.dataset.avis;
        const action = btn.dataset.action; // 'up' or 'down'

        // if clicking the active side -> clear, else -> that side
        const isUpActive   = card.querySelector('.avis-up')  .classList.contains('active');
        const isDownActive = card.querySelector('.avis-down').classList.contains('active');
        const current = isUpActive ? 'up' : (isDownActive ? 'down' : null);
        const vote = (current === action) ? 'clear' : action;

        try {
          const url = "{{ route('avis.vote', ':id') }}".replace(':id', avisId);
          const res = await fetch(url, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': CSRF,
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json'
            },
            body: new URLSearchParams({ vote }) // <-- controller expects 'vote'
          });

          if (res.status === 401) {
            window.location.href = "{{ route('login') }}";
            return;
          }
          if (!res.ok) return;

          const data = await res.json();

          // update counts
          card.querySelector('.avis-up .c').textContent   = data.up ?? 0;
          card.querySelector('.avis-down .c').textContent = data.down ?? 0;

          // update active state
          card.querySelector('.avis-up')  .classList.toggle('active', data.mine === 'up');
          card.querySelector('.avis-down').classList.toggle('active', data.mine === 'down');
          card.querySelector('.avis-up')  .setAttribute('aria-pressed', data.mine === 'up'   ? 'true' : 'false');
          card.querySelector('.avis-down').setAttribute('aria-pressed', data.mine === 'down' ? 'true' : 'false');
        } catch (e) {
          console.info('vote error', e);
        }
      });
    });
  }

  // initial bind
  bindVotes();

  // re-bind after "VOIR TOUT" injects more reviews
  const list = document.getElementById('avis-list');
  if (list) {
    const origInsert = list.insertAdjacentHTML.bind(list);
    list.insertAdjacentHTML = function (pos, html) {
      origInsert(pos, html);
      bindVotes(list);
    };
  }
})();

(() => {
  const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

  // ONE delegated listener for up/down (works for .avis-thumb or .avis-action)
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.avis-thumb, .avis-action');
    if (!btn) return;

    const wrap   = btn.closest('.avis-client');
    const id     = btn.dataset.avis;
    const action = btn.dataset.action;       // 'up' or 'down'
    if (!id || !action) return;

    const upBtn       = wrap.querySelector('.avis-up, .up');
    const downBtn     = wrap.querySelector('.avis-down, .down');
    const upCountEl   = upBtn?.querySelector('.c');
    const downCountEl = downBtn?.querySelector('.c');

    // current numbers (fallback 0)
    let up   = parseInt(upCountEl?.textContent || '0', 10);
    let down = parseInt(downCountEl?.textContent || '0', 10);

    // compute intended vote with toggle
    let vote = action;
    if (btn.classList.contains('active')) vote = 'clear';

    // optimistic UI: clear previous state
    if (upBtn?.classList.contains('active'))  { upBtn.classList.remove('active');   up   = Math.max(0, up-1); }
    if (downBtn?.classList.contains('active')){ downBtn.classList.remove('active'); down = Math.max(0, down-1); }

    // apply new state
    if      (vote === 'up')   { upBtn?.classList.add('active');   up++;   }
    else if (vote === 'down') { downBtn?.classList.add('active'); down++; }

    if (upCountEl)   upCountEl.textContent   = up;
    if (downCountEl) downCountEl.textContent = down;

    try {
      const res  = await fetch(`/avis/${id}/vote`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': CSRF,
          'Accept': 'application/json',
          'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
        },
        body: new URLSearchParams({ vote })
      });
      if (!res.ok) throw new Error('HTTP '+res.status);
      const data = await res.json();

      // sync with server truth
      if (upCountEl)   upCountEl.textContent   = data.up;
      if (downCountEl) downCountEl.textContent = data.down;
      upBtn?.classList.toggle('active',   data.mine === 'up');
      downBtn?.classList.toggle('active', data.mine === 'down');
      upBtn?.setAttribute('aria-pressed',   data.mine === 'up'   ? 'true' : 'false');
      downBtn?.setAttribute('aria-pressed', data.mine === 'down' ? 'true' : 'false');
    } catch (err) {
      console.warn('vote error', err);
      // optional: reload or retry; we already did an optimistic update
    }
  });
})();

(function () {
    const modal = document.getElementById('contactModal');
    if (!modal) return;

    const close = () => modal.remove();

    // Close on backdrop or the “×” button
    modal.addEventListener('click', (e) => {
      if (e.target === modal || e.target.classList.contains('modal-close')) close();
    });

    // ESC to close
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') close();
    });

    // Auto-close after 4s for success only
    @if(session('contact_success'))
      setTimeout(close, 4000);
    @endif
  })();
////////////////////////////////////////////////
(function () {
  const m = document.getElementById('avisModal');
  if (!m) return;
  const close = () => m.remove();

  m.addEventListener('click', e => {
    if (e.target === m || e.target.classList.contains('modal-close')) close();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
  setTimeout(close, 4000); // auto close after 4s
})();


</script>
@endpush


{{-- Modal shown only when there is a success flash or contact errors --}}
@if(session('contact_success') || ($errors->hasBag('contact') && $errors->contact->any()))
  <div class="modal-overlay" id="contactModal">
    <div class="modal-card">
      <button class="modal-close" aria-label="Fermer">×</button>

      @if(session('contact_success'))
        <div class="modal-title success">Message envoyé ✅</div>
        <p>{{ session('contact_success') }}</p>
      @else
        <div class="modal-title error">Un problème est survenu</div>
        <ul>
          @foreach($errors->contact->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
@endif
@if(session('avis_success'))
  <div class="modal-overlay" id="avisModal">
    <div class="modal-card">
      <button class="modal-close" aria-label="Fermer">×</button>
      <div class="modal-title success">Avis envoyé ✅</div>
      <p>{{ session('avis_success') }}</p>
    </div>
  </div>
@endif
