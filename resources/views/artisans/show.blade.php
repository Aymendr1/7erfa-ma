@extends('layouts.app')
@php use Illuminate\Support\Str; @endphp

@section('content')
<style>

    html, body {
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 0;
    color: #222;
    height: 100%;
}
a, a:visited { color:#222; text-decoration:none; } /* your “all black, no underline” */

.artisan-page{max-width:1200px;margin:0 auto;padding:32px 24px;display:grid;grid-template-columns:1fr 360px;gap:32px}
.right-col{position:sticky;top:100px;align-self:start}

.gallery{width:752px;max-width:100%;height:339px;overflow:hidden;position:relative;border-radius:8px}
.gallery-track{display:flex;height:100%;transition:transform .35s ease}
.gallery-item{min-width:752px;max-width:752px;height:339px}
.gallery-item img{width:100%;height:100%;object-fit:cover;border-radius:8px}
.garrow{position:absolute;top:50%;transform:translateY(-50%);border:none;border-radius:50%;width:38px;height:38px;cursor:pointer;background:rgba(0,0,0,.45);color:#fff;font-size:18px}
.garrow.left{left:8px}.garrow.right{right:8px}

.profile-head{display:flex;gap:16px;margin-top:18px}
.pp{width:149px;height:138px;border-radius:8px;object-fit:cover;background:#f2f2f2}
.head-right{flex:1}
.head-name{font-size:22px;font-weight:700;margin:0 0 6px}
.head-meta{display:flex;gap:16px;align-items:center;color:#333}
.star{color:#FFC107}
.small-muted{font-size:14px;color:#666}

/* --- Figma-like pills --- */
.actions{ display:flex; gap:12px; margin:14px 0 22px; align-items:center; flex-wrap:wrap; }


.btn-pill{ border:none; border-radius:999px; font-weight:700; cursor:pointer;
           display:inline-flex; align-items:center; gap:10px; }
.btn-lg{ padding:12px 20px; font-size:15px; }

.icon-left i{ font-size:16px; }

.btn-primary{ background:#3F71AC; color:#fff; }
.btn-primary:hover{ filter:brightness(.96); }

.btn-outline{ background:#fff; color:#0F2A4A; border:1.5px solid #0F2A4A; }
.btn-outline:hover{ background:#0F2A4A; color:#fff; }

.btn-soft{ background:#E7EEF7; color:#0F2A4A; border:1px solid transparent; }
.btn-soft:hover{ background:#dbe7f5; }

/* saved state */
.btn-soft.saved i{ color:#DC3545; }
.btn-soft.saved i.fa-regular{ display:none; }
.btn-soft.saved::before{ content:''; }

.section-title{font-size:20px;font-weight:700;margin:24px 0 12px}
.projects-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}

.pimg{width:100%;height:160px;border-radius:8px;object-fit:cover}
.card-title{font-weight:700;margin:8px 0 6px}
.card-loc,.card-desc{font-size:14px;color:#555;margin:0 0 6px}

.contact-card{background:#fff;border:1px solid rgba(96,95,95,.25);padding:20px;border-radius:8px}
.contact-card h3{font-weight:700;margin:0 0 16px}
.contact-card label{font-size:14px;font-weight:600;margin-top:10px;display:block}
.contact-card input,.contact-card textarea{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:12px;background:#fafafa}
.contact-card button{width:100%;margin-top:14px;padding:14px;border-radius:45px;background:#3F71AC;color:#fff;font-weight:700;border:none;cursor:pointer}

/* Rating stars (simple + hover preview) */
.rating{
  display:inline-flex;
  flex-direction:row-reverse;        /* makes sibling selector easy */
  gap:6px;
  align-items:center;
  margin-bottom:10px;
}
.rating input{ display:none; }
.rating label{
  font-size:22px;
  color:#E0E0E0;
  cursor:pointer;
  user-select:none;
  transition:color .15s;
}
.rating label:hover,
.rating label:hover ~ label{ color:#FFC107; }   /* hover preview */
.rating input:checked ~ label{ color:#FFC107; } /* keep selected */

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

.avis-message{
  margin-top:10px; font:400 15px/1.6 Inter, sans-serif; color:#2b2b2b;
}

/* Actions (Like / Dislike) */
.avis-footer{
  margin-top:12px; display:flex; gap:14px; align-items:center;
}

/* kill any global button look */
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

.avis-footer .avis-thumb i{
  font-size:18px; color:#6b7280; transition:color .15s, transform .1s;
}
.avis-footer .avis-thumb .c{
  font:600 13px/1 Inter, sans-serif; color:#6b7280;
}

.avis-footer .avis-thumb:hover{ background:rgba(15,42,74,.06); }
.avis-footer .avis-thumb:active i{ transform:scale(.92); }

/* Active tint like Figma */
.avis-footer .avis-thumb.up.active   i{ color:#3F71AC; }
.avis-footer .avis-thumb.down.active i{ color:#E53935; }

.voir-plus{display:inline-block;margin-top:6px;text-decoration:underline;color:#1976d2}
/* Reviews – Figma layout */
.avis-item{display:flex;gap:12px;margin:18px 0 24px}
.avis-photo{width:48px;height:48px;border-radius:50%;object-fit:cover;background:#eee}
.avis-main{flex:1}
.avis-top{display:flex;justify-content:space-between;align-items:flex-start}
.avis-name{font-weight:700;color:#111}
.avis-date{font-size:12px;color:#777;margin-top:2px}
.avis-stars{white-space:nowrap}
.avis-stars .rstar{color:#FFC107;font-size:14px;margin-left:2px}
.avis-stars .rstar.off{color:#e3e3e3}
.avis-text{margin:8px 0 0;color:#333}

.hero-gallery{
  position:relative;
  width:752px;     /* figma */
  height:450px;    /* figma */
}
.hg-viewport{
  width:100%;
  height:100%;
  overflow:hidden;
  border-radius:6px;
}

.hg-track{
  height:100%;
  display:flex;
  transition:transform .35s ease;
}

.hg-slide{
  min-width:100%;        /* each slide = full banner width */
  height:100%;
}

.hg-slide img{
  width:100%;
  height:100%;
  object-fit:cover;       /* fills the banner (crops if needed) */
  object-position:center; /* keep centered */
  display:block;
}

.hg-arrow{
  position:absolute;
  top:50%;
  transform:translateY(-50%);
  width:36px;height:36px;
  border:none;border-radius:50%;
  background:rgba(255,255,255,.9);
  color:#333; font-size:20px; line-height:36px;
  box-shadow:0 2px 6px rgba(0,0,0,.15);
  cursor:pointer; z-index:2;
}
.hg-arrow.left{  left:10px;  }
.hg-arrow.right{ right:10px; }

.hg-count{
  position:absolute; bottom:10px; left:10px;
  background:#fff; font-weight:700; font-size:12px;
  padding:4px 10px; border-radius:20px;
  box-shadow:0 1px 4px rgba(0,0,0,.15);
}
/* Lightbox */
.lb{
  position:fixed; inset:0; background:rgba(0,0,0,.92);
  display:flex; align-items:center; justify-content:center;
  z-index:9999;
}
.lb-stage{ position:relative; max-width:86vw; max-height:86vh; }
#lbImg{ max-width:86vw; max-height:86vh; object-fit:contain; border-radius:6px; }

/* counter back on the photo */
.lb-counter{
  position:absolute;
  bottom:10px; left:10px;
  background:#111; color:#fff; font-weight:700; font-size:12px;
  padding:4px 10px; border-radius:20px;
  box-shadow:0 1px 4px rgba(0,0,0,.15);
  opacity:.95;
}

.lb-close{
  position:absolute; top:18px; right:22px; z-index:2;
  background:transparent; color:#fff; border:none; font-size:26px;
  cursor:pointer; opacity:.85;
}
.lb-close:hover{ opacity:1; }
.lb-arrow{
  position:absolute; top:50%; transform:translateY(-50%);
  width:44px; height:44px; border:none; border-radius:50%;
  background:#fff; color:#222; font-size:26px; cursor:pointer;
  box-shadow:0 2px 8px rgba(0,0,0,.35);
}
.lb-left{ left:24px; }
.lb-right{ right:24px; }
/* —— Lightbox actions (share/save) —— */
.lb-actions{
  position:absolute; top:-38px; right:0;             /* above the image, right side */
  display:flex; gap:8px; z-index:3;
}
.lb-chip{
  display:inline-flex; align-items:center; gap:8px;
  background:#111; color:#fff; border:1px solid rgba(255,255,255,.08);
  padding:6px 10px; border-radius:16px; font:700 12px/1 Inter, sans-serif;
  opacity:.95; cursor:pointer;
}
.lb-chip svg{ width:16px; height:16px; fill:none; stroke:#fff; stroke-width:2; }
#lbSave.saved svg{ fill:#E11D48; stroke:#E11D48; }  /* red when saved */

@media (max-width:640px){
  .lb-actions{ top:-32px; }
  .lb-chip{ padding:6px 8px; gap:6px; font-weight:700; }
}

@media (max-width:640px){
  .lb-arrow{ width:38px; height:38px; font-size:22px; }
  .lb-counter{ top:-32px; }
}
/* layout: 60 / 40 like service_details */
.artisan-layout{
  max-width: 1200px;
  margin: 0 auto;
  padding: 32px 24px;
  display: flex;
  gap: 48px;                /* space between profile and formulaire */
  align-items: flex-start;
}
.artisan-layout .main-left{
  flex: 0 1 70%;
  min-width: 0;            /* prevent overflow */
}

.artisan-layout .main-right{
  flex: 0 0 30%;
  max-width: 30%;
  position: sticky;
  top: 100px;
  align-self: flex-start;
}

/* exact same contact form look */
.artisan-layout .contact-form{
  background: #fff;
  border: 1px solid #0F2A4A;     /* requested color */
  border-radius: 0;
  padding: 30px 25px;
  box-shadow: 0 0 15px rgba(0,0,0,0.03);
}
.contact-form{
  width: 100%;
  height: 520px;
  background-color: #fff;
  border: 1px solid rgba(96,95,95,.25);
  border-radius: 0;
  padding: 30px 25px;
  box-shadow: 0 0 15px rgba(0,0,0,.03);
}
.contact-form h3{
  font-size: 20px;
  font-weight: bold;
  margin-bottom: 30px;
  font-family: 'Inter', sans-serif;
}
.contact-form label{
  display: block;            /* forces label on its own line */
  font-size: 14px;
  margin-bottom: 6px;
  color: #333;
  font-weight: 500;
  font-family: 'Inter', sans-serif;
}
.contact-form input,
.contact-form textarea{
  width: 100%;
  padding: 14px 16px;
  margin-bottom: 20px;
  font-size: 14px;
  border-radius: 12px;
  border: 1px solid rgba(96,95,95,.25);
  background-color: #fafafa;
  font-family: 'Inter', sans-serif;
  box-sizing: border-box;
}
.contact-form textarea{
  min-height: 100px;
  resize: vertical;
}
.contact-form button{
  width: 100%;
  padding: 14px;
  background-color: #3F71AC;
  border-radius: 45px;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 16px;
  color: #fff;
  border: none;
  cursor: pointer;
  transition: background-color .3s;
}
.contact-form button:hover{ background-color: #2f5d90; }

/* mobile: stack */
@media (max-width: 992px){
  .artisan-layout{ flex-direction: column; gap: 24px; }
  .artisan-layout .main-right{
    position: static;
    flex: 0 0 auto;
    max-width: 100%;
  }
}

/* Your existing contact-form rules can stay exactly as you posted */
.main-right{
  position: sticky;
  background: rgba(255, 0, 0, 0.05);
  top: 100px;
  align-self: flex-start;
  height: fit-content;
  z-index: 10;
}

.cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
.cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
.cm-title{font:700 18px Inter,sans-serif;margin-bottom:8px}
.cm-body{font:500 14px Inter,sans-serif;color:#374151;margin-bottom:14px}
.cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}

/* Stack on mobile */
@media (max-width: 992px){
  .artisan-layout{ flex-direction: column; }
  .artisan-layout .main-left,
  .artisan-layout .main-right{ flex: 0 0 auto; width: 100%; }
  .main-right{ position: static; } /* disable sticky on small screens */
}

/* stack on mobile */
@media (max-width: 992px){
  .artisan-page{ grid-template-columns:1fr; }
  .artisan-page .main-right{ position: static; width: 100%; }
}

/* 2 per row already set via your .projects-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } */

.project-image-wrapper{
  position: relative;
  width: 100%;
  height: 160px;
  border-radius: 8px;
  overflow: hidden;
}
.project-image-wrapper .pimg{ width:100%; height:100%; object-fit:cover; }

.photo-badge{
  position:absolute; left:10px; bottom:10px;
  background:#fff; font-weight:700; font-size:12px;
  padding:6px 10px; border-radius:22px;
  box-shadow:0 1px 6px rgba(0,0,0,.2);
  display:flex; align-items:center; gap:6px;
}

.like-btn{
  position:absolute; right:10px; top:10px;
  width:34px; height:34px; border-radius:50%;
  border:none; background:#fff; cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  box-shadow:0 1px 6px rgba(0,0,0,.2);
}
.like-btn i{ font-size:16px; }

.is-hidden{ display:none; }

.see-all-wrap #btnVoirTout.tab-utility{
  background: rgba(63,113,172,.26);
  color:#222;
  border:1px solid #3F71AC;
  padding:8px 14px;
  border-radius:20px;
  font:600 13px Inter,sans-serif;
  cursor:pointer;
  transition: background-color .2s, color .2s, border-color .2s, box-shadow .2s;
}
.see-all-wrap #btnVoirTout.tab-utility:hover{
  background:#3F71AC; color:#fff; border-color:#3F71AC;
}
.see-all-wrap #btnVoirTout.tab-utility:focus{
  outline:none; box-shadow:0 0 0 3px rgba(63,113,172,.25);
}
.see-all-wrap #btnVoirTout.tab-utility:active{
  transform: translateY(1px);
}


#hero{ cursor:grab; }
#hero.dragging{ cursor:grabbing; }

/* —— PROJETS (Figma) —— */
.projects-grid{
  display:grid;
  grid-template-columns:repeat(2, 369px); /* exact width */
  gap:24px 24px;
  justify-content:flex-start;            /* keep left aligned */
}

.project-card{
  display:block;
  background:transparent;                 /* no card bg */
  box-shadow:none;
  border-radius:0;
  padding:0;                              /* no inner padding */
  text-decoration:none;
  color:#222;
}
.project-card.is-hidden { display: none !important; }


.project-image-wrapper{
  position:relative;
  width:369px;                            /* exact */
  height:247px;                           /* exact */
  border-radius:0;
  overflow:hidden;
}
.project-image-wrapper .pimg{
  width:100%; height:100%;
  object-fit:cover; border-radius:0;
}

/* camera pill */
.photo-badge{
  position:absolute; left:10px; bottom:10px;
  background:#fff; color:#222;
  font-weight:700; font-size:12px;
  padding:6px 10px; border-radius:22px;
  box-shadow:0 1px 6px rgba(0,0,0,.2);
  display:flex; align-items:center; gap:8px;
}

/* heart button */
.like-btn{
  position:absolute; right:10px; top:10px;
  width:34px; height:34px;
  border:none; border-radius:50%;
  background:#fff; cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  box-shadow:0 1px 6px rgba(0,0,0,.2);
  z-index:2;
}
.like-btn svg{ width:18px; height:18px; fill:none; stroke:#333; stroke-width:2; }
.like-btn.liked svg{ fill:#ff5577; stroke:#ff5577; }

/* text below image */
.card-title{ font-weight:700; margin:10px 0 6px; }
.card-desc, .card-loc{ font-size:14px; color:#555; margin:0 0 6px; }

/* “Voir tout” */
.see-all-wrap{ text-align:center; margin-top:16px; }
#btnVoirTout{ padding:10px 18px; border-radius:22px; border:1px solid #0F2A4A; background:#fff; color:#0F2A4A; font-weight:700; }

/* responsive: stack to 1 column */
@media (max-width: 820px){
  .projects-grid{ grid-template-columns:1fr; }
  .project-image-wrapper{ width:100%; height:247px; }
}
/* --- Tabs --- */
.tabbar{display:flex;gap:26px;border-bottom:1px solid #e6e6e6;margin:18px 0 22px}
.tablink{background:none;border:none;padding:12px 0;font:600 14px/1 Inter,sans-serif;color:#333;cursor:pointer;position:relative}
.tablink.active{color:#000}
.tablink.active::after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:3px;background:#111;border-radius:2px}

/* Panels */
.tabpane{display:none}
.tabpane.active{display:block}

/* small visual hints (optional) */
.tablink-all{color:#0F2A4A;font-weight:700}
.tablink-back{opacity:.7}
.tablink-back:hover{opacity:1}


/* About typography */
.h25{font:600 20px/1.35 Inter,sans-serif;color:#111;margin:26px 0 12px}
.about-text{font:400 14px/1.6 Inter,sans-serif;color:#222;margin:0 0 14px}

/* bullets for both sections */
.bullets{
  list-style: disc;
  margin: 0 0 14px 20px;
  padding-left: 0;
}
.bullets li{
  display: list-item;
  margin: 0 0 6px;
}
/* inline bullets (for PÉRIMÈTRE) */
.bullets-inline{
  list-style: none;           /* hide native bullets */
  padding-left: 0;
  margin: 0 0 14px 0;
}
.bullets-inline li{
  display: inline;            /* stay on one line, wrap as needed */
  margin: 0 14px 6px 0;
}
.bullets-inline li::before{
  content: "•";
  margin-right: 8px;
  color: #555;
}

/* details grid */
.detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px 48px;margin-top:8px}
.detail-item .k{font:600 14px Inter,sans-serif;color:#111;margin:0 0 6px}
.detail-item .v{font:400 14px/1.6 Inter,sans-serif;color:#222}
@media (max-width:900px){.detail-grid{grid-template-columns:1fr}}

/* About collapse */
.about-box{max-height:none;overflow:hidden;transition:max-height .25s ease}
.about-box.collapsed{max-height:260px}
.see-toggle{display:inline-flex;align-items:center;gap:6px;margin-top:8px;font:600 13px Inter,sans-serif;color:#111;cursor:pointer}
.see-toggle i{transform:rotate(180deg);transition:transform .2s}
.see-toggle.collapsed i{transform:none}

/* Show ALL panes when wrapper has .show-all */
.pane-wrap.show-all .tabpane { display:block; }

.tab-actions{ display:flex; gap:10px; margin:10px 0 0; }
.tab-utility{
  appearance:none; -webkit-appearance:none;
  background: rgba(63,113,172,.26);   /* #3F71AC @ 26% */
  color:#000;                         /* black text */
  border:1px solid #3F71AC;
  padding:8px 14px;
  border-radius:20px;
  font:600 13px Inter,sans-serif;
  cursor:pointer;
  transition: background-color .2s, color .2s, border-color .2s;
}
.tab-utility:hover,
.tab-utility:focus{
  background:#3F71AC;                 /* solid on hover */
  color:#fff;                         /* white text */
  border-color:#3F71AC;
}

/* already present: show all panes when .show-all is on the wrapper */
.pane-wrap.show-all .tabpane{ display:block; }


</style>

@php
    // Collect ALL photos (cover + extra images) for this service page
    // If you're on the artisan profile, keep the same idea but from $services
    $galleryImages = collect();

    // If this is service show page:
    if (isset($service)) {
        if ($service->image) $galleryImages->push($service->image);
        $galleryImages = $galleryImages->merge($service->images->pluck('image_path'));
    }

    // If this is artisan page (optional – keep if you reuse this file there):
    if (isset($services)) {
        foreach ($services as $s) {
            if ($s->image) $galleryImages->push($s->image);
            $galleryImages = $galleryImages->merge($s->images->pluck('image_path'));
        }
    }

    $galleryImages = $galleryImages->unique()->values();   // de-dupe & reset keys
    $photosCount   = $galleryImages->count();

    $pp = asset('storage/'.($artisan->user->photo ?? $artisan->image ?? 'default.jpg'));
@endphp

@include('partials.categories-row')
<div class="artisan-layout">
  <div class="main-left">
    <div>
        {{-- GALLERY --}}
        <div class="hero-gallery" id="hero-gallery">
  <button type="button" class="hg-arrow left" id="hgPrevBtn">‹</button>

  <div class="hg-viewport">
    <div class="hg-track" id="hgTrack">
      @foreach($galleryImages as $i => $img)
        <div class="hg-slide" data-lg="{{ $i }}">
          <img src="{{ asset('storage/'.$img) }}" alt="Projet de l'artisan">
        </div>
      @endforeach
    </div>
  </div>

  <button type="button" class="hg-arrow right" id="hgNextBtn">›</button>
  <div class="hg-count">{{ $galleryImages->count() }} PHOTOS</div>
</div>


        {{-- HEADER --}}
        <div class="profile-head">
            <img class="pp" src="{{ $pp }}" alt="Profil">
            <div class="head-right">
                <h2 class="head-name">{{ $artisan->user->prenom ?? '' }} {{ $artisan->user->nom ?? '' }}</h2>
                <div class="head-meta">
                    <span class="small-muted"><i class="fa fa-map-marker-alt"></i> {{ $artisan->ville }}</span>
                    <span class="small-muted"><span class="star">★</span> {{ $ratingAvg }} ({{ $ratingCount }} avis)</span>
                </div>
                <div class="small-muted" style="margin-top:6px;">{{ $artisan->category }}</div>

                <div class="actions">
  <a href="#avisForm" id="btnWriteReview" class="btn-pill btn-primary btn-lg icon-left">
  <i class="fa-regular fa-star"></i><span>RÉDIGER UN AVIS</span>
</a>


  <button type="button" id="shareBtn" class="btn-pill btn-outline btn-lg icon-left">
    <i class="fa-solid fa-share-nodes"></i><span>PARTAGER</span>
  </button>

  <button type="button" id="saveBtn" data-id="{{ $artisan->id }}"
          class="btn-pill btn-soft btn-lg icon-left">
    <i class="fa-regular fa-heart"></i><span>SAUVEGARDER</span>
  </button>
</div>


            </div>
        </div>

        {{-- TAB BAR --}}
<div id="paneWrap" class="pane-wrap">
  <div class="tabbar" id="tabs">
  <!-- NEW: first tab behaves like “show all” -->
  <button class="tablink tablink-all" data-tab="__all">Voir Tout</button>

  <button class="tablink active" data-tab="pane-about">À propos de nous</button>
  <button class="tablink" data-tab="pane-details">Détails Professionnels</button>
  <button class="tablink" data-tab="pane-projects">Projets</button>
  <button class="tablink" data-tab="pane-avis">Avis</button>

  <!-- Optional: appears only in show-all mode -->
  <button class="tablink tablink-back" data-tab="__back" style="margin-left:auto;display:none">
    Retour
  </button>
</div>

  {{-- ABOUT --}}
  <section id="pane-about" class="tabpane active">
    <div class="h25">Spécialiste de {{ $artisan->category }}</div>

    <div id="aboutBox" class="about-box">
      @if(!empty($artisan->description))
        @foreach(preg_split('/\n\s*\n/', trim($artisan->description)) as $para)
          <p class="about-text">{{ trim($para) }}</p>
        @endforeach
      @endif

      {{-- SERVICES PROPOSÉS --}}
@php
  $servicesList = collect((array)($artisan->services_proposes ?? []))
    ->flatMap(fn($v) => preg_split('/\s*(?:\.\s*|;|\r?\n|•)\s*/u', (string)$v))
    ->map(fn($v) => trim($v))
    ->filter();
@endphp

@if($servicesList->isNotEmpty())
  <div class="h25" style="margin-top:24px">SERVICES PROPOSÉS</div>
  <ul class="bullets">
    @foreach($servicesList as $s)
      <li>{{ $s }}</li>
    @endforeach
  </ul>
@endif

{{-- PÉRIMÈTRE --}}
@php
  $periList = collect((array)($artisan->perimetre ?? []))
    ->flatMap(fn($v) => preg_split('/\s*(?:,|;|\r?\n|•)\s*/u', (string)$v))
    ->map(fn($v) => trim($v))
    ->filter();
@endphp

@if($periList->isNotEmpty())
  <div class="h25" style="margin-top:18px">PÉRIMÈTRE</div>
  <ul class="bullets bullets-inline">
    @foreach($periList as $p)
      <li>{{ $p }}</li>
    @endforeach
  </ul>
@endif


      <div class="h25" style="margin-top:18px">CATÉGORIE</div>
      <p class="about-text" style="margin:0 0 6px">{{ $artisan->category }}</p>
    </div>

  </section>

  {{-- DÉTAILS --}}
  <section id="pane-details" class="tabpane">
    <div class="h25">DÉTAILS PROFESSIONNELS</div>
    <div class="detail-grid">
      <div class="detail-item">
        <div class="k">Nom de votre entreprise / artisan</div>
        <div class="v">{{ $artisan->company_name ?: '—' }}</div>
      </div>
      <div class="detail-item">
        <div class="k">Devis moyen d'une prestation</div>
        <div class="v">
          @php $min=$artisan->price_min; $max=$artisan->price_max; @endphp
          @if($min||$max)
            {{ $min?number_format($min,0,' ',' '):'—' }} – {{ $max?number_format($max,0,' ',' '):'—' }} MAD
          @else — @endif
        </div>
      </div>
      <div class="detail-item">
        <div class="k">Numéro de téléphone</div>
        <div class="v">{{ $artisan->user->telephone ?? '—' }}</div>
      </div>
      <div class="detail-item">
        <div class="k">Adresse</div>
        <div class="v">{{ $artisan->address ?: '—' }}</div>
      </div>
    </div>
  </section>

  {{-- PROJETS --}}
  <section id="pane-projects" class="tabpane">
    <h3 class="section-title">Projets</h3>
    <div class="projects-grid" id="projectsGrid">
      @foreach($services as $s)
        @php
          $cover = $s->image
            ? asset('storage/'.$s->image)
            : ($s->images->first() ? asset('storage/'.$s->images->first()->image_path) : asset('images/placeholder.jpg'));
          $photosCount = ($s->image ? 1 : 0) + $s->images->count();
        @endphp
        <a href="{{ route('services.show', $s->id) }}" class="project-card {{ $loop->iteration > 4 ? 'is-hidden' : '' }}">
  <div class="project-image-wrapper">
    <img class="pimg" src="{{ $cover }}" alt="Projet">

    <div class="photo-badge">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h3l2-3h8l2 3h3a2 2 0 0 1 2 2z"/>
        <circle cx="12" cy="14" r="4"/>
      </svg>
      {{ $photosCount }} PHOTOS
    </div>

    {{-- ❤ like --}}
    <button
      type="button"
      class="like-btn {{ $s->liked ? 'liked' : '' }}"
      data-id="{{ $s->id }}"
      aria-pressed="{{ $s->liked ? 'true' : 'false' }}"
      title="{{ $s->liked ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
    >
      <svg viewBox="0 0 24 24">
        <path d="M12 21s-6.7-4.46-9.33-7.09A5.5 5.5 0 1 1 11.9 6.1L12 6.2l.1-.1a5.5 5.5 0 1 1 9.23 7.81C18.7 16.54 12 21 12 21z"/>
      </svg>
    </button>
  </div>

  <div class="card-title">{{ Str::limit($s->titre, 38) }}</div>
  <p class="card-desc">{{ Str::limit($s->description, 70) }}</p>
  <p class="card-loc"><i class="fa fa-map-marker-alt"></i> {{ $artisan->ville }}</p>
</a>

      @endforeach
    </div>
    @if($services->count() > 4)
      <div class="see-all-wrap">
  <button id="btnVoirTout" type="button" class="tab-utility">VOIR TOUT</button>
  <button id="btnVoirMoins" type="button" class="tab-utility" style="display:none">VOIR MOINS</button>
</div>

    @endif
  </section>

  {{-- AVIS --}}
  {{-- AVIS --}}
<section id="pane-avis" class="tabpane">
  <h3 class="section-title" style="margin-bottom:10px">Laisser un avis</h3>

  @auth
  <form id="avisForm" action="{{ route('artisans.avis.store', $artisan) }}" method="POST" class="avis-form">
    @csrf

    {{-- Stars --}}
    <div class="rating">
      @for($i = 5; $i >= 1; $i--)
        <input id="note{{$i}}" type="radio" name="note" value="{{$i}}" required>
        <label for="note{{$i}}" title="{{$i}}/5">★</label>
      @endfor
    </div>

    <textarea name="commentaire" rows="4" class="input"
      placeholder="Partagez votre expérience…" maxlength="1000" required
      style="width:100%;max-width:720px;border:1px solid #e5e7eb;border-radius:10px;padding:12px"></textarea>

    <div style="margin-top:10px">
      <button type="submit" class="btn-pill btn-primary btn-lg">Envoyer</button>
    </div>
  </form>
  @else
    <p style="margin:8px 0 16px">
      <a href="{{ route('login') }}" class="link">Connectez-vous</a> pour laisser un avis.
    </p>
  @endauth

  <h3 class="section-title" style="margin-top:18px">Avis Client</h3>
  <div id="avis-list">
    @foreach($avis as $a)
      @include('partials.avis-item', ['avis' => $a])
    @endforeach
  </div>

  @if($ratingCount > count($avis ?? []))
  <div class="see-all-wrap" style="margin-top:10px">
    <button id="voir-plus"  type="button" class="tab-utility" data-artisan="{{ $artisan->id }}">VOIR PLUS</button>
    <button id="voir-moins" type="button" class="tab-utility" style="display:none">VOIR MOINS</button>
  </div>
@endif
</section>

</div>
</div>
</div>

    {{-- CONTACT FORM (right) --}}
<aside class="main-right" id="formulaire-contact">
  <div class="contact-form">
    <h3>Formulaire de Contact</h3>

    {{-- remove the in-form alerts; we'll use a popup --}}
    <form method="POST" action="{{ route('artisans.contact', $artisan->id) }}">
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
</aside>

{{-- simple popup modal (same behaviour as on services) --}}
<div id="contactModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Message envoyé</div>
    <div class="cm-body" id="cmText">Votre message a bien été envoyé.</div>
    <button type="button" id="cmClose" class="cm-btn">OK</button>
  </div>
</div>
</div>
<!-- LIGHTBOX -->
<!-- LIGHTBOX -->
<div id="lb" class="lb" aria-hidden="true" style="display:none">
  <button class="lb-close" id="lbClose" aria-label="Fermer">✕</button>
  <button class="lb-arrow lb-left" id="lbPrev" aria-label="Précédent">‹</button>

  <div class="lb-stage">
    <img id="lbImg" src="" alt="image">

    <!-- existing counter -->
    <div class="lb-counter" id="lbCount">1 SUR {{ $photosCount }}</div>

    <!-- NEW: actions -->
    <div class="lb-actions">
      <button type="button" class="lb-chip" id="lbShare" aria-label="Partager">
        <!-- share icon -->
        <svg viewBox="0 0 24 24"><path d="M4 12v7a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-7"/>
        <path d="M16 6l-4-4-4 4"/><path d="M12 2v14"/></svg>
        <span>PARTAGER</span>
      </button>
      <button type="button" class="lb-chip" id="lbSave" aria-pressed="false" aria-label="Sauvegarder">
        <!-- heart icon -->
        <svg viewBox="0 0 24 24">
          <path d="M12 21s-6.7-4.46-9.33-7.09A5.5 5.5 0 1 1 11.9 6.1L12 6.2l.1-.1a5.5 5.5 0 1 1 9.23 7.81C18.7 16.54 12 21 12 21z"/>
        </svg>
        <span>SAUVEGARDER</span>
      </button>
    </div>
  </div>

  <button class="lb-arrow lb-right" id="lbNext" aria-label="Suivant">›</button>
</div>


@include('partials.footer')
@endsection

@push('scripts')
<script>
(function(){
  // Build absolute URLs for the images
  const IMAGES = @json($galleryImages->map(fn($p)=>asset('storage/'.$p)));
  if (!IMAGES.length) return;

  // Elements
  const $lb    = document.getElementById('lb');
  const $img   = document.getElementById('lbImg');
  const $count = document.getElementById('lbCount');
  const $prev  = document.getElementById('lbPrev');
  const $next  = document.getElementById('lbNext');
  const $close = document.getElementById('lbClose');
  let idx = 0;

  function render(){
  $img.src = IMAGES[idx];
  $count.textContent = (idx + 1) + ' SUR ' + IMAGES.length; // <-- counter back
  syncSaveState();                                          // keep heart state in sync
}

function syncSaveState(){
  // if you kept the localStorage bit earlier, this preserves the red heart when applicable
  const set = new Set(JSON.parse(localStorage.getItem('savedImages') || '[]'));
  if (set.has(IMAGES[idx])) { lbSave?.classList.add('saved'); lbSave?.setAttribute('aria-pressed','true'); }
  else { lbSave?.classList.remove('saved'); lbSave?.setAttribute('aria-pressed','false'); }
}

  function openAt(i){
    idx = Math.max(0, Math.min(IMAGES.length-1, i|0));
    render();
    $lb.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    $lb.setAttribute('aria-hidden','false');
  }
  function close(){
    $lb.style.display = 'none';
    document.body.style.overflow = '';
    $lb.setAttribute('aria-hidden','true');
  }
  function next(){ idx = (idx+1) % IMAGES.length; render(); }
  function prev(){ idx = (idx-1+IMAGES.length) % IMAGES.length; render(); }

    // Share current image
  document.getElementById('lbShare')?.addEventListener('click', async (e) => {
    e.stopPropagation();
    const url = IMAGES[idx];
    const data = { title: document.title, url };
    try {
      if (navigator.share) { await navigator.share(data); }
      else { await navigator.clipboard.writeText(url); alert('Lien de l’image copié ✅'); }
    } catch(_) {}
  });

  // Save (UI toggle; wire to backend later if you want)
  // Save (download current image)
const lbSave = document.getElementById('lbSave');
lbSave?.addEventListener('click', async (e) => {
  e.stopPropagation();

  const url = IMAGES[idx];
  const fileName = (url.split('/').pop() || 'photo.jpg').split('?')[0];

  // robust download (works even if the download attribute is ignored)
  try {
    const resp = await fetch(url, { credentials: 'same-origin' });
    const blob = await resp.blob();
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = fileName;
    document.body.appendChild(a);
    a.click();
    URL.revokeObjectURL(a.href);
    a.remove();

    // tiny visual feedback
    lbSave.classList.add('saved');
    lbSave.setAttribute('aria-pressed','true');
    setTimeout(()=>{ lbSave.classList.remove('saved'); lbSave.setAttribute('aria-pressed','false'); }, 1200);
  } catch (_) {
    // graceful fallback: open in new tab
    window.open(url, '_blank');
  }
});

  // Keep the save icon state in sync when user navigates images in the lightbox
  function syncSaveState(){
    const set = new Set(JSON.parse(localStorage.getItem('savedImages') || '[]'));
    if (set.has(IMAGES[idx])) { lbSave?.classList.add('saved'); lbSave?.setAttribute('aria-pressed','true'); }
    else { lbSave?.classList.remove('saved'); lbSave?.setAttribute('aria-pressed','false'); }
  }
  const _render = render;                   // keep your original render
  render = function(){ _render(); syncSaveState(); }; // extend it so the chip updates
  syncSaveState();


  // Open from any element with data-lg
  document.querySelectorAll('[data-lg]').forEach(el=>{
    el.addEventListener('click', e=>{
      e.preventDefault();
      const i = parseInt(el.getAttribute('data-lg'), 10) || 0;
      openAt(i);
    });
  });

  // Controls
  $next.addEventListener('click', next);
  $prev.addEventListener('click', prev);
  $close.addEventListener('click', close);
  $lb.addEventListener('click', (e)=>{ if(e.target===$lb) close(); });

  // Keyboard when open
  document.addEventListener('keydown', (e)=>{
    if ($lb.getAttribute('aria-hidden') === 'true') return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowRight') next();
    if (e.key === 'ArrowLeft')  prev();
  });
})();


(() => {
  const gallery = document.getElementById('hero-gallery');
  const track   = document.getElementById('hgTrack');
  const prevBtn = document.getElementById('hgPrevBtn');
  const nextBtn = document.getElementById('hgNextBtn');
  if (!gallery || !track) return;

  const slides = Array.from(track.children);
  let idx = 0;

  const viewport = () => gallery.querySelector('.hg-viewport').clientWidth;
  const go = (to) => {
    idx = (to + slides.length) % slides.length;
    track.style.transform = `translateX(-${idx * viewport()}px)`;
  };

  prevBtn.addEventListener('click', (e) => { e.stopPropagation(); go(idx - 1); });
  nextBtn.addEventListener('click', (e) => { e.stopPropagation(); go(idx + 1); });
  window.addEventListener('resize', () => go(idx));

  // optional: click anywhere on the banner opens the lightbox at current slide
  gallery.addEventListener('click', (e) => {
    const slide = e.target.closest('.hg-slide');
    if (!slide) return;
    // your lightbox script already binds [data-lg], so this click is enough
  });

  go(0);
})();

document.querySelectorAll('.like-btn').forEach(btn=>{
    btn.addEventListener('click', e=>{
      e.preventDefault();
      e.stopPropagation();
      btn.classList.toggle('liked');
    });
  });

  // Voir tout
  // Voir tout / Voir moins (replace the old block with this)
(() => {
  const grid    = document.getElementById('projectsGrid');
  if (!grid) return;

  const btnMore = document.getElementById('btnVoirTout');
  const btnLess = document.getElementById('btnVoirMoins');
  const wrap    = document.querySelector('.see-all-wrap');
  const PAGE = 4;

  const cards = () => Array.from(grid.querySelectorAll('.project-card'));

  const collapse = () => {
    cards().forEach((c, i) => c.classList.toggle('is-hidden', i >= PAGE));
  };

  const showAll = () => {
    cards().forEach(c => c.classList.remove('is-hidden'));
    if (btnMore) btnMore.style.display = 'none';
    if (btnLess) btnLess.style.display = '';
  };

  const showLess = () => {
    collapse();
    if (btnLess) btnLess.style.display = 'none';
    if (btnMore && cards().length > PAGE) btnMore.style.display = '';
    grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  // init
  if (cards().length > PAGE) {
    collapse(); // ensure only 4 visible on load
    btnMore && btnMore.addEventListener('click', showAll);
    btnLess && btnLess.addEventListener('click', showLess);
  } else if (wrap) {
    wrap.style.display = 'none';
  }
})();


  /////////////////////////////
  (() => {
  const wrap   = document.getElementById('paneWrap');
  const panes  = Array.from(document.querySelectorAll('.tabpane'));
  const links  = Array.from(document.querySelectorAll('.tabbar .tablink'))
                      .filter(b => !b.classList.contains('tablink-back') && !b.classList.contains('tablink-all'));
  const linkAll  = document.querySelector('.tablink-all');
  const linkBack = document.querySelector('.tablink-back');

  let lastTab = 'pane-about'; // where to return after "VOIR TOUT"

  const setActive = (btn) => {
    document.querySelectorAll('.tabbar .tablink').forEach(b => b.classList.remove('active'));
    btn && btn.classList.add('active');
  };

  const showTab = (id) => {
    wrap.classList.remove('show-all');
    panes.forEach(p => p.classList.toggle('active', p.id === id));
    setActive(document.querySelector(`.tabbar .tablink[data-tab="${id}"]`));
    linkBack.style.display = 'none';
    lastTab = id;
  };

  const showAll = () => {
    wrap.classList.add('show-all');
    panes.forEach(p => p.classList.add('active'));
    setActive(linkAll);
    linkBack.style.display = '';
  };

  // click handling
  document.getElementById('tabs').addEventListener('click', (e) => {
    const btn = e.target.closest('.tablink');
    if (!btn) return;
    const t = btn.dataset.tab;

    if (t === '__all') { showAll(); return; }
    if (t === '__back') { showTab(lastTab || 'pane-about'); return; }
    if (t) { showTab(t); }
  });

  // default: About
  showTab('pane-about');
})();
/////////////LIKEEEE//////////////

document.addEventListener('click', async (e) => {
  const btn = e.target.closest('.like-btn[data-id]');
  if (!btn) return;

  // Prevent navigating the <a> card
  e.preventDefault();
  e.stopPropagation();

  const id  = btn.dataset.id;
  const was = btn.classList.contains('liked');

  // Optimistic flip
  btn.classList.toggle('liked', !was);
  btn.setAttribute('aria-pressed', !was ? 'true' : 'false');

  try {
    const res = await fetch(`/services/${id}/like`, {

      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
      }
    });

    if (!res.ok) throw new Error('HTTP ' + res.status);

    const ct   = (res.headers.get('content-type') || '').toLowerCase();
    const data = ct.includes('application/json') ? await res.json() : null;

    // Lock to server truth if it disagrees
    if (data && typeof data.liked !== 'undefined') {
      btn.classList.toggle('liked', !!data.liked);
      btn.setAttribute('aria-pressed', data.liked ? 'true' : 'false');
    }
  } catch (err) {
    // Revert on failure
    btn.classList.toggle('liked', was);
    btn.setAttribute('aria-pressed', was ? 'true' : 'false');
    console.info('like toggle failed:', err);
  }
});

/////////////////////////////////////////////////Regiger Avis part//////////
// Share
  document.getElementById('shareBtn')?.addEventListener('click', async () => {
    const data = { title: document.title, url: window.location.href };
    if (navigator.share) { try { await navigator.share(data); } catch(_){} }
    else {
      try { await navigator.clipboard.writeText(data.url); alert('Lien copié ✅'); }
      catch(_) { prompt('Copiez ce lien :', data.url); }
    }
  });

  // (Optional) Save – just a UI toggle for now. Hook to your route later.
  const saveBtn = document.getElementById('saveBtn');
  if (saveBtn) {
    saveBtn.addEventListener('click', async () => {
      saveBtn.classList.toggle('saved');
      const icon = saveBtn.querySelector('i');
      icon.classList.toggle('fa-regular');
      icon.classList.toggle('fa-solid');
      // TODO: POST to /artisans/{id}/save if/when you add server-side logic
    });
  }

  // Smooth scroll when clicking “RÉDIGER UN AVIS”

(() => {
  const btn = document.getElementById('btnWriteReview');
  if (!btn) return;

  btn.addEventListener('click', (e) => {
    e.preventDefault();

    // turn OFF "show all" if it was on
    document.getElementById('paneWrap')?.classList.remove('show-all');

    // activate the Avis tab
    document.querySelectorAll('.tabpane').forEach(p =>
      p.classList.toggle('active', p.id === 'pane-avis')
    );
    document.querySelectorAll('.tablink').forEach(b =>
      b.classList.toggle('active', b.dataset.tab === 'pane-avis')
    );

    // then scroll to the form
    setTimeout(() => {
      document.getElementById('avisForm')?.scrollIntoView({behavior:'smooth', block:'start'});
    }, 20);
  });
})();
// === Artisan reviews: like/dislike ===
document.getElementById('avis-list')?.addEventListener('click', async (e) => {
  const btn = e.target.closest('.avis-action');               // buttons have .avis-action
  if (!btn) return;

  const row   = btn.closest('.avis-client');                  // one review row
  const id    = btn.dataset.avis;                             // review id
  const type  = btn.dataset.action;                           // "up" or "down"
  const isOn  = btn.classList.contains('active');             // already selected?

  // What to send: up | down | clear
  const payload = { vote: isOn ? 'clear' : type };

  row.classList.add('pending');                                // optional visual lock

  try {
    const res = await fetch("{{ route('avis.vote', ':id') }}".replace(':id', id), {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify(payload)
    });

    if (res.status === 401 || res.status === 403) {
      window.location.href = '{{ route('login') }}?redirect=' + encodeURIComponent(location.href);
      return;
    }

    const data = await res.json(); // {up, down, mine: 'up'|'down'|null}

    const upBtn   = row.querySelector('.avis-action.up');
    const downBtn = row.querySelector('.avis-action.down');

    // counts
    upBtn.querySelector('.c').textContent   = data.up;
    downBtn.querySelector('.c').textContent = data.down;

    // toggle states
    ['up','down'].forEach(k => {
     const b = row.querySelector(`.avis-action.${k}`);
      const active = data.mine === k;
      b.classList.toggle('active', active);
      b.setAttribute('aria-pressed', active ? 'true' : 'false');

      // optional: switch icon weight
      const i = b.querySelector('i');
      if (i) {
        i.classList.toggle('fa-solid', active);
        i.classList.toggle('fa-regular', !active);
      }
    });
  } catch (err) {
    console.info('vote error', err);
  } finally {
    row.classList.remove('pending');
  }
});

// === "VOIR PLUS / VOIR MOINS" for reviews ===
(() => {
  const list   = document.getElementById('avis-list');
  const btnMore = document.getElementById('voir-plus');
  const btnLess = document.getElementById('voir-moins');
  if (!list || !btnMore) return;

  const artisanId = btnMore.dataset.artisan;
  const INITIAL = list.querySelectorAll('.avis-client').length; // how many were rendered initially
  let offset = INITIAL;

  btnMore.addEventListener('click', async () => {
    btnMore.disabled = true;
    try {
      const url = "{{ route('artisans.avis.more', ':id') }}".replace(':id', artisanId) + `?offset=${offset}`;

      const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json(); // {html, added, hasMore}

      if (data.html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = data.html;
        [...tmp.children].forEach(n => list.appendChild(n));
        offset += data.added || 0;

        // show "VOIR MOINS" when we have more than initial
        if (btnLess && offset > INITIAL) btnLess.style.display = '';

        // hide "VOIR PLUS" if no more
        if (!data.hasMore) btnMore.style.display = 'none';
      } else {
        btnMore.style.display = 'none';
      }
    } catch (e) {
      console.info('voir plus error', e);
    } finally {
      btnMore.disabled = false;
    }
  });

  btnLess?.addEventListener('click', () => {
    const rows = list.querySelectorAll('.avis-client');
    rows.forEach((el, i) => { if (i >= INITIAL) el.remove(); });
    offset = INITIAL;
    if (btnMore) btnMore.style.display = '';  // allow loading again
    btnLess.style.display = 'none';
    list.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
})();

(function(){
  // Show popup on success
  const success = @json(session('contact_success'));
  if (success) {
    const modal = document.getElementById('contactModal');
    const text  = document.getElementById('cmText');
    const close = document.getElementById('cmClose');
    if (modal) {
      text.textContent = success;
      modal.style.display = 'flex';
      const hide = () => modal.style.display = 'none';
      close.addEventListener('click', hide);
      modal.addEventListener('click', e => { if (e.target === modal) hide(); });
    }
  }

  // If you want errors to pop too (using the "contact" error bag)
  const errors = @json($errors->hasBag('contact') ? $errors->contact->all() : []);
  if (errors.length) {
    const modal = document.getElementById('contactModal');
    const text  = document.getElementById('cmText');
    const close = document.getElementById('cmClose');
    if (modal) {
      text.innerHTML = '<ul style="margin:0 0 0 18px;padding:0">' +
      errors.map(e => `<li>${e}</li>`).join('') + '</ul>';

      modal.style.display = 'flex';
      const hide = () => modal.style.display = 'none';
      close.addEventListener('click', hide);
      modal.addEventListener('click', e => { if (e.target === modal) hide(); });
    }
  }
})();

// Popup après envoi d'un AVIS (succès + erreurs)
(function () {
  const modal = document.getElementById('contactModal');
  const title = modal?.querySelector('.cm-title');
  const text  = document.getElementById('cmText');
  const close = document.getElementById('cmClose');
  if (!modal || !title || !text || !close) return;

  function show() {
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  // ✅ Succès avis (vient de ArtisanController@storeAvis)
  const avisSuccess = @json(session('avis_success'));
  if (avisSuccess) {
    title.textContent = 'Avis envoyé';
    text.textContent  = avisSuccess;          // ex: "Merci pour votre avis !"
    show();
    return;                                   // priorité au succès si présent
  }

  // ⚠️ Erreurs de validation de l'avis
  // - Le formulaire "contact" utilise le bag 'contact'
  // - Le formulaire "avis" utilise le bag par défaut (via ->validate())
  //   Du coup on évite de mélanger en ignorant le bag 'contact'
  const avisErrors = @json($errors->hasBag('contact') ? [] : $errors->all());
  if (avisErrors.length) {
    title.textContent = 'Erreur lors de l’envoi de l’avis';
    text.innerHTML = '<ul style="margin:0 0 0 18px;padding:0">'
      + avisErrors.map(e => `<li>${e}</li>`).join('')
      + '</ul>';
    show();
  }
})();
</script>
@endpush