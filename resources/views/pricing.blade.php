@extends('layouts.app')

@section('content')
@include('partials.categories-row')

@php
  // pull prices from config (robust to different shapes)
  $P = config('plans', []);
  $currency = $P['currency'] ?? 'MAD';

  $proMonth   = data_get($P, 'pro.prices.monthly')   ?? data_get($P, 'pro.monthly')   ?? 'XX';
  $proAnnual  = data_get($P, 'pro.prices.annual')    ?? data_get($P, 'pro.annual')    ?? 'XX';
  $preMonth   = data_get($P, 'premium.prices.monthly')?? data_get($P, 'premium.monthly')?? 'XX';
  $preAnnual  = data_get($P, 'premium.prices.annual') ?? data_get($P, 'premium.annual') ?? 'XX';

  $V = config('virement', []); // bank info
@endphp

<section class="pricing-section">
  <h3 class="section-subtitle">NOS FORMULES , SIMPLE ET FLEXIBLE</h3>
  <h2 class="section-title">La formule qui vous convient.</h2>

  <div class="formula-toggle" style="margin:14px 0 24px; display:flex; gap:10px;">
    <button class="formula-btn is-active" data-period="monthly">MENSUELLE</button>
    <button class="formula-btn" data-period="annual">ANNUELLE</button>
  </div>

  <div class="formula-cards">
    <!-- Card 1 -->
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

    <!-- Card 2 -->
    <div class="formula-card blue-bg">
      <h4>Pro Artisan / PME</h4>
      <p class="formula-desc">L’offre parfaite pour développer votre activité et gagner en visibilité.</p>
      <p class="formula-price">
        <span
          class="price-big js-price"
          data-plan="pro"
          data-month="{{ $proMonth }}"
          data-annual="{{ $proAnnual }}"
        >{{ is_numeric($proMonth) ? number_format($proMonth, 0, ',', ' ') : $proMonth }} {{ $currency }}</span>
        <span class="price-small">/ <span class="js-period-label">mois</span></span>
      </p>
      <ul class="formula-list white-text">
        <li>Créez votre profil et affichez vos services</li>
        <li>Recevez des demandes qualifiées de clients réels</li>
        <li>Gérez vos réservations et avis depuis votre tableau de bord pro</li>
        <li>Chattez directement avec vos clients pour booster vos ventes</li>
      </ul>
      <button class="formula-btn-bottom white js-start" data-plan="pro">COMMENCER</button>
    </div>

    <!-- Card 3 -->
    <div class="formula-card">
      <h4>Premium Recommandé</h4>
      <p class="formula-desc">Pour booster ta visibilité et attirer plus de clients.</p>
      <p class="formula-price">
        <span
          class="price-big js-price"
          data-plan="premium"
          data-month="{{ $preMonth }}"
          data-annual="{{ $preAnnual }}"
        >{{ is_numeric($preMonth) ? number_format($preMonth, 0, ',', ' ') : $preMonth }} {{ $currency }}</span>
        <span class="price-small">/ <span class="js-period-label">mois</span></span>
      </p>
      <ul class="formula-list">
        <li>Toutes les fonctionnalités Pro</li>
        <li>Badge recommandé affiché sur votre profil</li>
        <li>Mise en avant dans la section « Recommandés » en page d’accueil</li>
        <li>Support prioritaire & assistance dédiée via chat</li>
      </ul>
      <button class="formula-btn-bottom blue js-start" data-plan="premium">COMMENCER</button>
    </div>
  </div>
</section>

{{-- ############  VIREMENT MODAL (MARKUP) ############ --}}
<style>
  .pay-modal{position:fixed; inset:0; display:none; align-items:center; justify-content:center; background:rgba(0,0,0,.5); z-index:9998}
  .pay-modal.is-open{display:flex}
  .pay-card{background:#fff; width:min(720px,94vw); border-radius:14px; box-shadow:0 12px 30px rgba(0,0,0,.18); overflow:hidden}
  .pay-head{display:flex; justify-content:space-between; align-items:center; padding:16px 18px; border-bottom:1px solid #eee}
  .pay-title{font:600 18px/1.2 Inter, sans-serif}
  .pay-close{background:transparent; border:0; font-size:22px; line-height:1; cursor:pointer}
  .pay-body{padding:18px}
  .pay-row{display:grid; grid-template-columns:1fr 1fr; gap:14px}
  .pay-box{border:1px solid #e5e7eb; border-radius:10px; padding:12px 14px}
  .pay-k{font:600 12px/1 Inter, sans-serif; color:#6b7280; margin-bottom:4px}
  .pay-v{font:600 15px/1.2 Inter, sans-serif; color:#111; word-break:break-all}
  .copy{margin-left:8px; font:600 11px/1 Inter; color:#0F2A4A; border:1px solid #0F2A4A; background:#fff; border-radius:999px; padding:4px 8px; cursor:pointer}
  .pay-foot{display:flex; justify-content:flex-end; gap:10px; padding:14px 18px; border-top:1px solid #eee; background:#fafafa}
  .btn{border:none; border-radius:999px; padding:10px 16px; font:600 14px Inter, sans-serif; cursor:pointer}
  .btn-outline{background:#fff; color:#111; border:1px solid #e5e7eb}
  .btn-primary{background:#3F71AC; color:#fff}
  @media (max-width:680px){ .pay-row{grid-template-columns:1fr} }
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
        <div class="pay-box">
          <div class="pay-k">Titulaire</div>
          <div class="pay-v">{{ $V['account_name'] ?? '—' }}</div>
        </div>
        <div class="pay-box">
          <div class="pay-k">Banque</div>
          <div class="pay-v">{{ $V['bank_name'] ?? '—' }}</div>
        </div>
        <div class="pay-box">
          <div class="pay-k">RIB</div>
          <div class="pay-v">
            <span id="ribText">{{ $V['rib'] ?? '' }}</span>
            <button class="copy" data-copy-target="#ribText">Copier</button>
          </div>
        </div>
        <div class="pay-box">
          <div class="pay-k">IBAN</div>
          <div class="pay-v">
            <span id="ibanText">{{ $V['iban'] ?? '' }}</span>
            <button class="copy" data-copy-target="#ibanText">Copier</button>
          </div>
        </div>
        @if(!empty($V['swift']))
        <div class="pay-box">
          <div class="pay-k">SWIFT / BIC</div>
          <div class="pay-v">{{ $V['swift'] }}</div>
        </div>
        @endif
        @if(!empty($V['company']))
        <div class="pay-box">
          <div class="pay-k">Société</div>
          <div class="pay-v">{{ $V['company'] }}</div>
        </div>
        @endif
      </div>

      <ul style="margin:14px 0 0 18px; font:400 14px/1.6 Inter, sans-serif; color:#333;">
        <li>Une fois le virement effectué, cliquez sur <strong>Continuer</strong> pour déposer le reçu ou déclarer le paiement.</li>
        <li>Un admin validera votre paiement, votre abonnement sera activé automatiquement.</li>
      </ul>
    </div>

    <div class="pay-foot">
      <button class="btn btn-outline" id="payCancel">Annuler</button>
      <button class="btn btn-primary" id="payGo">Continuer</button>
    </div>
  </div>
</div>

@include('partials.footer')
@endsection

@push('scripts')
<script>
(() => {
  // ------------ state ------------
  const state = {
    period: 'monthly',        // 'monthly' | 'annual'
    plan: null,               // 'pro' | 'premium'
    prices: {},               // filled from DOM data attributes
    currency: @json($currency),
  };

  // collect prices on load
  document.querySelectorAll('.js-price').forEach(el => {
    const plan   = el.dataset.plan;
    const month  = el.dataset.month;
    const annual = el.dataset.annual;
    state.prices[plan] = { monthly: month, annual: annual, el };
  });

  // ------------ toggle monthly/annual ------------
  const setPeriod = (p) => {
    state.period = p;
    document.querySelectorAll('.formula-btn[data-period]').forEach(b => {
      b.classList.toggle('is-active', b.dataset.period === p);
    });
    document.querySelectorAll('.js-period-label').forEach(el => {
      el.textContent = (p === 'annual' ? 'an' : 'mois');
    });

    // update numbers
    Object.entries(state.prices).forEach(([plan, o]) => {
      const amt = o[p];
      const t = isFinite(amt) ? Number(amt).toLocaleString('fr-MA') : amt;
      o.el.textContent = (t + ' ' + state.currency);
    });
  };

  document.querySelectorAll('.formula-btn[data-period]').forEach(btn => {
    btn.addEventListener('click', () => setPeriod(btn.dataset.period));
  });
  setPeriod('monthly');

  // ------------ modal helpers ------------
  const $modal = document.getElementById('virementModal');
  const openModal  = () => { $modal.classList.add('is-open'); $modal.setAttribute('aria-hidden','false'); };
  const closeModal = () => { $modal.classList.remove('is-open'); $modal.setAttribute('aria-hidden','true'); };
  document.getElementById('payClose')?.addEventListener('click', closeModal);
  document.getElementById('payCancel')?.addEventListener('click', closeModal);
  $modal.addEventListener('click', (e) => { if (e.target === $modal) closeModal(); });

  // copy buttons
  document.querySelectorAll('.copy').forEach(btn => {
    btn.addEventListener('click', async () => {
      const sel = btn.dataset.copyTarget;
      const txt = document.querySelector(sel)?.textContent?.trim();
      if (!txt) return;
      try { await navigator.clipboard.writeText(txt); btn.textContent = 'Copié'; setTimeout(()=>btn.textContent='Copier', 1000); }
      catch { /* ignore */ }
    });
  });

  // Fill modal + open when clicking "Commencer"
  const refSpan   = document.getElementById('payRef');
  const planName  = document.getElementById('payPlanName');
  const planLabel = document.getElementById('payPlanLabel');
  const periodWord= document.getElementById('payPeriodWord');
  const amountEl  = document.getElementById('payAmount');

  function makeRef(plan, period){
    // Tiny human ref like: PRO-M-20250827-1234
    const p = plan === 'premium' ? 'PRE' : 'PRO';
    const per = period === 'annual' ? 'A' : 'M';
    const d = new Date();
    const stamp = `${d.getFullYear()}${String(d.getMonth()+1).padStart(2,'0')}${String(d.getDate()).padStart(2,'0')}-${Math.floor(1000+Math.random()*9000)}`;
    return `${p}-${per}-${stamp}`;
  }

  document.querySelectorAll('.js-start[data-plan]').forEach(btn => {
    btn.addEventListener('click', () => {
      state.plan = btn.dataset.plan;                   // 'pro' | 'premium'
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

  // Go to the dedicated virement page (step after modal)
  document.getElementById('payGo')?.addEventListener('click', () => {
    if (!state.plan) return;
    const base = @json(route('bank.start', ['plan' => '__PLAN__']));
    const url  = base.replace('__PLAN__', state.plan) + '?period=' + state.period + '&ref=' + encodeURIComponent(refSpan.textContent);
    window.location.href = url;
  });
})();
</script>
@endpush
