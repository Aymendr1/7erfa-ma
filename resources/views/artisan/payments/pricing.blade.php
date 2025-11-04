@extends('artisan.layouts.app') {{-- or your artisan dashboard layout --}}

@section('content')
{{-- No sidebar/header duplication here; this sits inside the dashboard content --}}
<style>
/* period toggle — centered pill */
.formula-toggle{
  display:inline-flex !important;      /* inline so it centers with text-align */
  align-items:center;
  gap:0;
  margin:14px auto 24px;               /* centers within the section */
  padding:4px;
  border:1.5px solid #0F2A4A;
  border-radius:999px;
  background:#fff;
}
/* Toggle pills default state */
.formula-btn{
  background: transparent;
  color: #0F2A4A;            /* black-ish */
  padding: 10px 18px;
  border: none;
  border-radius: 999px;
  font: 700 14px/1 Inter, sans-serif;
  cursor: pointer;
  transition: background .18s ease, color .18s ease;
}

/* Hover/focus: turn the hovered one blue with white text */
.formula-btn:hover,
.formula-btn:focus-visible{
  background: #3F71AC;
  color: #fff;
}

/* Active (selected) looks the same as hover */
.formula-btn.is-active,
.formula-btn.is-active:hover{
  background: #3F71AC;
  color: #fff;
}

</style>  
@php
  $P = config('plans', []);
  $currency = $P['currency'] ?? 'MAD';

  // Read with your variable names
  $proMonth  = data_get($P, 'pro.prices.monthly')     ?? data_get($P, 'pro.monthly')     ?? 'XX';
  $proAnnual = data_get($P, 'pro.prices.annual')      ?? data_get($P, 'pro.annual')      ?? 'XX';
  $preMonth  = data_get($P, 'premium.prices.monthly') ?? data_get($P, 'premium.monthly') ?? 'XX';
  $preAnnual = data_get($P, 'premium.prices.annual')  ?? data_get($P, 'premium.annual')  ?? 'XX';

  // 🔧 Compute fallbacks if only one side is set
  if (!is_numeric($proMonth)  && is_numeric($proAnnual)) $proMonth  = (int) round($proAnnual / 12);
  if (!is_numeric($proAnnual) && is_numeric($proMonth))  $proAnnual = (int) ($proMonth * 12);

  if (!is_numeric($preMonth)  && is_numeric($preAnnual)) $preMonth  = (int) round($preAnnual / 12);
  if (!is_numeric($preAnnual) && is_numeric($preMonth))  $preAnnual = (int) ($preMonth * 12);

  $V = config('virement', []);
@endphp


@php
  $user = auth()->user();
  $activePaid = $user && $user->hasActivePaidPlan();
  $expiresAt  = $activePaid ? optional($user->plan_expires_at)->format('d/m/Y') : null;
  $plan       = $user->plan ?? null;   // ← add this line
@endphp



<section class="pricing-section">
  <h3 class="section-subtitle">NOS FORMULES , SIMPLE ET FLEXIBLE</h3>
  <h2 class="section-title">La formule qui vous convient.</h2>

  <div class="formula-toggle">
    <button class="formula-btn is-active" data-period="monthly">MENSUELLE</button>
    <button class="formula-btn" data-period="annual">ANNUELLE</button>
  </div>

  <div class="formula-cards">
    <!-- Particulier -->
    <div class="formula-card">
      <h4>Particulier</h4>
      <p class="formula-desc">Idéal pour simplifier votre quotidien, sans dépenser un centime.</p>
      <p class="formula-price">
        <span class="price-big">0 {{ $currency }}</span>
        <span class="price-small">/ mois</span>
      </p>
      <ul class="formula-list">
        <li>Réservez vos services en 3 clics</li>
        <li>Accédez à des artisans vérifiés près de chez vous</li>
        <li>Suivez vos demandes depuis votre espace perso</li>
        <li>Posez vos questions via notre chat, on est là pour vous</li>
      </ul>
      <button class="formula-btn-bottom blue" disabled>INCLUS</button>
    </div>

    <!-- Pro -->
    <div class="formula-card blue-bg">
      <h4>Pro Artisan / PME</h4>
      <p class="formula-desc">L’offre parfaite pour développer votre activité et gagner en visibilité.</p>
      <p class="formula-price">
        <span class="price-big js-price"
              data-plan="pro"
              data-month="{{ $proMonth }}"
              data-annual="{{ $proAnnual }}">
          {{ is_numeric($proMonth) ? number_format($proMonth, 0, ',', ' ') : $proMonth }} {{ $currency }}
        </span>
        <span class="price-small">/ <span class="js-period-label">mois</span></span>
      </p>
      <ul class="formula-list white-text">
        <li>Créez votre profil et affichez vos services</li>
        <li>Recevez des demandes qualifiées de clients réels</li>
        <li>Gérez vos réservations et avis depuis votre tableau de bord pro</li>
        <li>Chattez directement avec vos clients pour booster vos ventes</li>
      </ul>
      {{-- PRO button --}}
@if($activePaid && $plan === 'pro')
  <button class="formula-btn-bottom white" disabled>
    Déjà actif (jusqu’au {{ $expiresAt ?? '—' }})
  </button>
@elseif($activePaid)
  {{-- Another paid plan (e.g., Premium) is active: keep it disabled --}}
  <button class="formula-btn-bottom white" disabled title="Vous avez déjà un abonnement actif">
    COMMENCER
  </button>
@else
  <button class="formula-btn-bottom white js-start" data-plan="pro">
    COMMENCER
  </button>
@endif


    </div>

    <!-- Premium -->
    <div class="formula-card">
      <h4>Premium Recommandé</h4>
      <p class="formula-desc">Pour booster ta visibilité et attirer plus de clients.</p>
      <p class="formula-price">
        <span class="price-big js-price"
              data-plan="premium"
              data-month="{{ $preMonth }}"
              data-annual="{{ $preAnnual }}">
          {{ is_numeric($preMonth) ? number_format($preMonth, 0, ',', ' ') : $preMonth }} {{ $currency }}
        </span>
        <span class="price-small">/ <span class="js-period-label">mois</span></span>
      </p>
      <ul class="formula-list">
        <li>Toutes les fonctionnalités Pro</li>
        <li>Badge recommandé affiché sur votre profil</li>
        <li>Mise en avant dans la section « Recommandés » en page d’accueil</li>
        <li>Support prioritaire & assistance dédiée via chat</li>
      </ul>
      {{-- PREMIUM button --}}
@if($activePaid && $plan === 'premium')
  <button class="formula-btn-bottom blue" disabled>
    Déjà actif (jusqu’au {{ $expiresAt ?? '—' }})
  </button>
@elseif($activePaid)
  {{-- Another paid plan (e.g., Pro) is active: keep it disabled --}}
  <button class="formula-btn-bottom blue" disabled title="Vous avez déjà un abonnement actif">
    COMMENCER
  </button>
@else
  <button class="formula-btn-bottom blue js-start" data-plan="premium">
    COMMENCER
  </button>
@endif


    </div>
  </div>
</section>

{{-- ######## VIREMENT MODAL (same as public) ######## --}}
<style>
  /* ---------- PRICING (dashboard) ---------- */
.pricing-section{
  max-width: 1200px;          /* keep it tidy inside the dashboard content area */
  margin: 24px auto 80px;
  padding: 0 16px;
  text-align: center;
}

/* headings */
.section-subtitle{font:500 22px/1.2 Inter, sans-serif;color:#3F71AC;margin:0 0 6px}
.section-title{font:700 38px/1.15 Inter, sans-serif;color:#0F2A4A;margin:0 0 22px}

/* period toggle — no size change on hover */
.formula-toggle{
  display:inline-flex;align-items:center;gap:6px;
  padding:4px;border:1.5px solid #0F2A4A;border-radius:999px;background:#fff
}
.formula-btn{
  padding:10px 18px;border:none;border-radius:999px;cursor:pointer;
  font:700 14px/1 Inter, sans-serif;color:#0F2A4A;background:transparent;
  transition:background .2s ease,color .2s ease
}
.formula-btn.is-active{background:#3F71AC;color:#fff}
.formula-btn:hover{background:rgba(63,113,172,.12);color:#0F2A4A}

/* cards grid — auto-fit to available space */
.formula-cards{
  display:grid;gap:22px;margin-top:28px;
  grid-template-columns:repeat(auto-fit,minmax(320px,1fr))
}

/* card */
.formula-card{
  border:1px solid #E3E8F2;border-radius:16px;
  padding:22px 22px 20px;text-align:left;background:#fff;
  box-shadow:0 2px 10px rgba(15,42,74,.06);
  display:flex;flex-direction:column;min-height:0 /* allow auto height */
}
.formula-card h4{font:600 24px/1.2 Inter, sans-serif;margin:0 0 8px;color:#0F2A4A}
.formula-desc{font:300 16px/1.5 Inter, sans-serif;color:#384150;margin:0 0 10px}
.formula-price{font:700 18px/1 "Open Sans",sans-serif;color:#0F2A4A;margin:0 0 10px}
.price-big{font-weight:700;font-size:30px}
.price-small{font-weight:400;font-size:16px}

.formula-list{list-style:disc;margin:6px 0 16px 18px;padding:0}
.formula-list li{font:400 15px/1.6 Inter, sans-serif;color:#273142;margin:0 0 6px}

/* CTA button sits at the bottom nicely */
.formula-btn-bottom{
  align-self:flex-start;margin-top:auto;
  width:auto;min-width:180px;height:46px;border-radius:45px;
  font:700 15px/1 Inter, sans-serif;border:1px solid transparent;cursor:pointer
}
.formula-btn-bottom.blue{background:#3F71AC;color:#fff}
.formula-btn-bottom.white{background:#fff;color:#0F2A4A;border-color:#fff}
.formula-btn-bottom:hover{background:#fff;color:#0F2A4A;border-color:#0F2A4A}

/* featured (blue) card */
.blue-bg{
  background:linear-gradient(180deg,#3F71AC 0%,#2f5b8f 100%);
  color:#fff;border-color:transparent;box-shadow:0 4px 14px rgba(63,113,172,.25)
}
.blue-bg h4,.blue-bg .formula-price{color:#fff}
.white-text li{color:#fff}

/* responsive nits */
@media (max-width:1024px){
  .section-title{font-size:34px}
}
@media (max-width:640px){
  .pricing-section{margin:16px auto 56px;padding:0 12px}
  .section-title{font-size:28px}
}

/* ---------- MODAL (keep above sidebar) ---------- */
.pay-modal{position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,.5);z-index:11000}
.pay-modal.is-open{display:flex}
.pay-card{background:#fff;width:min(720px,94vw);border-radius:14px;box-shadow:0 12px 30px rgba(0,0,0,.18);overflow:hidden}
.pay-head{display:flex;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid #eee}
.pay-title{font:600 18px/1.2 Inter, sans-serif}
.pay-close{background:transparent;border:0;font-size:22px;line-height:1;cursor:pointer}
.pay-body{padding:18px}
.pay-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.pay-box{border:1px solid #e5e7eb;border-radius:10px;padding:12px 14px}
.pay-k{font:600 12px/1 Inter, sans-serif;color:#6b7280;margin-bottom:4px}
.pay-v{font:600 15px/1.2 Inter, sans-serif;color:#111;word-break:break-all}
.copy{margin-left:8px;font:600 11px/1 Inter;color:#0F2A4A;border:1px solid #0F2A4A;background:#fff;border-radius:999px;padding:4px 8px;cursor:pointer}
.pay-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 18px;border-top:1px solid #eee;background:#fafafa}
.btn{border:none;border-radius:999px;padding:10px 16px;font:600 14px Inter, sans-serif;cursor:pointer}
.btn-outline{background:#fff;color:#111;border:1px solid #e5e7eb}
.btn-primary{background:#3F71AC;color:#fff}
@media (max-width:680px){.pay-row{grid-template-columns:1fr}}

</style>

<div id="virementModal" class="pay-modal" aria-hidden="true">
  <div class="pay-card" role="dialog" aria-modal="true" aria-labelledby="payTitle">
    <div class="pay-head">
      <div class="pay-title" id="payTitle">Paiement par virement — <span id="payPlanName">Plan</span> (<span id="payPeriodWord">mensuel</span>)</div>
      <button class="pay-close" id="payClose" aria-label="Fermer">&times;</button>
    </div>

    <div class="pay-body">
      <p style="margin-bottom:12px">
        Merci&nbsp;! Pour activer votre abonnement <strong id="payPlanLabel">Pro</strong>,
        effectuez un virement du montant <strong id="payAmount">—</strong> vers le RIB ci-dessous.
        Ajoutez la référence <strong id="payRef"></strong> dans le libellé du virement.
      </p>

      <div class="pay-row">
        <div class="pay-box"><div class="pay-k">Titulaire</div><div class="pay-v">{{ $V['account_name'] ?? '—' }}</div></div>
        <div class="pay-box"><div class="pay-k">Banque</div><div class="pay-v">{{ $V['bank_name'] ?? '—' }}</div></div>
        <div class="pay-box">
          <div class="pay-k">RIB</div>
          <div class="pay-v"><span id="ribText">{{ $V['rib'] ?? '' }}</span><button class="copy" data-copy-target="#ribText">Copier</button></div>
        </div>
        <div class="pay-box">
          <div class="pay-k">IBAN</div>
          <div class="pay-v"><span id="ibanText">{{ $V['iban'] ?? '' }}</span><button class="copy" data-copy-target="#ibanText">Copier</button></div>
        </div>
        @if(!empty($V['swift']))
          <div class="pay-box"><div class="pay-k">SWIFT / BIC</div><div class="pay-v">{{ $V['swift'] }}</div></div>
        @endif
        @if(!empty($V['company']))
          <div class="pay-box"><div class="pay-k">Société</div><div class="pay-v">{{ $V['company'] }}</div></div>
        @endif
      </div>

      <ul style="margin:14px 0 0 18px; font:400 14px/1.6 Inter, sans-serif; color:#333;">
        <li>Après virement, cliquez sur <strong>Continuer</strong> pour déposer le reçu / déclarer le paiement.</li>
        <li>Un admin validera votre paiement et activera l’abonnement automatiquement.</li>
      </ul>
    </div>

    <div class="pay-foot">
      <button class="btn btn-outline" id="payCancel">Annuler</button>
      <button class="btn btn-primary" id="payGo">Continuer</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
  const state = { period: 'monthly', plan: null, prices: {}, currency: @json($currency) };

  document.querySelectorAll('.js-price').forEach(el => {
    state.prices[el.dataset.plan] = { monthly: el.dataset.month, annual: el.dataset.annual, el };
  });

  const setPeriod = (p) => {
    state.period = p;
    document.querySelectorAll('.formula-btn[data-period]').forEach(b => b.classList.toggle('is-active', b.dataset.period === p));
    document.querySelectorAll('.js-period-label').forEach(el => el.textContent = (p === 'annual' ? 'an' : 'mois'));
    Object.values(state.prices).forEach(o => {
      const amt = o[p];
      const t = isFinite(amt) ? Number(amt).toLocaleString('fr-MA') : amt;
      o.el.textContent = t + ' ' + state.currency;
    });
  };
  document.querySelectorAll('.formula-btn[data-period]').forEach(btn => btn.addEventListener('click', () => setPeriod(btn.dataset.period)));
  setPeriod('monthly');

  const $modal = document.getElementById('virementModal');
  const openModal = () => { $modal.classList.add('is-open'); $modal.setAttribute('aria-hidden','false'); };
  const closeModal = () => { $modal.classList.remove('is-open'); $modal.setAttribute('aria-hidden','true'); };
  document.getElementById('payClose')?.addEventListener('click', closeModal);
  document.getElementById('payCancel')?.addEventListener('click', closeModal);
  $modal.addEventListener('click', (e) => { if (e.target === $modal) closeModal(); });

  document.querySelectorAll('.copy').forEach(btn => {
    btn.addEventListener('click', async () => {
      const sel = btn.dataset.copyTarget;
      const txt = document.querySelector(sel)?.textContent?.trim();
      if (!txt) return;
      try { await navigator.clipboard.writeText(txt); btn.textContent = 'Copié'; setTimeout(()=>btn.textContent='Copier', 1000); } catch {}
    });
  });

  const refSpan   = document.getElementById('payRef');
  const planName  = document.getElementById('payPlanName');
  const planLabel = document.getElementById('payPlanLabel');
  const periodWord= document.getElementById('payPeriodWord');
  const amountEl  = document.getElementById('payAmount');

  function makeRef(plan, period){
    const p = plan === 'premium' ? 'PRE' : 'PRO';
    const per = period === 'annual' ? 'A' : 'M';
    const d = new Date();
    const stamp = `${d.getFullYear()}${String(d.getMonth()+1).padStart(2,'0')}${String(d.getDate()).padStart(2,'0')}-${Math.floor(1000+Math.random()*9000)}`;
    return `${p}-${per}-${stamp}`;
  }

  document.querySelectorAll('.js-start[data-plan]').forEach(btn => {
    btn.addEventListener('click', () => {
      state.plan = btn.dataset.plan;
      const price = state.prices[state.plan]?.[state.period] ?? '—';
      const priceTxt = isFinite(price) ? Number(price).toLocaleString('fr-MA') + ' ' + state.currency : (price + ' ' + state.currency);

      planName.textContent  = state.plan === 'premium' ? 'Premium' : 'Pro Artisan / PME';
      planLabel.textContent = planName.textContent;
      periodWord.textContent= (state.period === 'annual' ? 'annuel' : 'mensuel');
      amountEl.textContent  = priceTxt;
      refSpan.textContent   = makeRef(state.plan, state.period);

      openModal();
    });
  });

  document.getElementById('payGo')?.addEventListener('click', () => {
    if (!state.plan) return;
    const base = @json(route('artisan.bank.start', ['plan' => '__PLAN__']));
const url  = base.replace('__PLAN__', state.plan)
           + '?period=' + state.period
           + '&ref=' + encodeURIComponent(refSpan.textContent);
window.location.href = url;

  });
})();
</script>
@endpush
