<footer class="footer-section">
  <div class="footer-left">
    <a href="{{ route('home') }}">
      <img src="/images/logo1.png" alt="7erfa Logo" class="footer-logo">
    </a>
  </div>

  <div class="footer-center">
    <div class="footer-block">
      <h4>ENTREPRISE</h4>
      <p>Mentions légales</p>
      <p>Politique de confidentialité</p>
      <p>Conditions générales</p>
      <p>FAQ</p>
    </div>

    <div class="footer-block">
      <h4>À PROPOS</h4>
      <p><a href="{{ route('artisans') }}">Artisans</a></p>
      <p><a href="{{ route('blog') }}">Blog</a></p>
      <p><a href="{{ route('services') }}">Services</a></p>
      <p><a href="{{ route('pricing') }}">Devenir artisan</a></p>

    </div>
  </div>

  <div class="footer-right">
  <h4>CONTACTEZ-NOUS</h4>

  <form class="contact-box" method="POST" action="{{ route('contact.footer') }}">
    @csrf

    {{-- one-line message input (like your examples: "Merciiii", "Thank you!!!", …) --}}
    <input type="text"
           name="message"
           class="contact-input"
           placeholder="Écrivez-nous…"
           value="{{ old('message') }}"
           required>

    {{-- keep UI clean; use logged-in email automatically if any --}}
    @auth
      <input type="hidden" name="email" value="{{ auth()->user()->email }}">
      <input type="hidden" name="nom"
             value="{{ trim((auth()->user()->prenom ?? '').' '.(auth()->user()->nom ?? '')) }}">
    @endauth

    <button type="submit" class="send-btn">ENVOYER</button>
  </form>

  {{-- tiny feedback (optional) --}}
  @if(session('footer_success'))
    <p style="margin-top:8px;font:600 12px/1.4 Inter,sans-serif;color:#2e7d32;">
      {{ session('footer_success') }}
    </p>
  @endif
  @error('message','footer')
    <p style="margin-top:8px;font:600 12px/1.4 Inter,sans-serif;color:#b00020;">
      {{ $message }}
    </p>
  @enderror

  <p class="copyright">Copyright © 2025 7erfa.ma</p>
</div>
{{-- Toast (success + optional error) --}}
<div id="footerToast"
     class="footer-toast {{ session('footer_success') ? 'show' : '' }} {{ $errors->footer->any() ? 'error show' : '' }}"
     role="status" aria-live="polite" aria-atomic="true">
  <span class="toast-icon">✔</span>
  <span class="toast-text">
    @if(session('footer_success'))
      {{ session('footer_success') }}
    @elseif($errors->footer->any())
      {{ $errors->footer->first('message') }}
    @endif
  </span>
  <button type="button" class="toast-close" aria-label="Fermer">×</button>
</div>

<style>
  /* Tiny, self-contained styles for the toast */
  .footer-toast{
    position: fixed; right: 24px; bottom: 24px;
    display:flex; align-items:center; gap:10px;
    padding:12px 14px; border-radius:12px;
    background:#0F172A; color:#fff; box-shadow:0 10px 30px rgba(15,23,42,.35);
    font: 500 14px/1.2 Inter, system-ui, sans-serif;
    opacity:0; transform:translateY(8px); pointer-events:none; transition:.25s ease;
    z-index: 9999;
  }
  .footer-toast .toast-icon{font-weight:700}
  .footer-toast .toast-close{
    margin-left:8px; border:0; background:transparent; color:#fff;
    font-size:18px; line-height:1; cursor:pointer; opacity:.7;
  }
  .footer-toast .toast-close:hover{opacity:1}
  .footer-toast.show{opacity:1; transform:translateY(0); pointer-events:auto}
  .footer-toast.error{background:#991B1B}

  
</style>

</footer>
@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('footerToast');
    if (!toast) return;

    // Close button
    const close = () => toast.classList.remove('show');
    toast.querySelector('.toast-close')?.addEventListener('click', close);

    // Auto-hide after 3.5s if shown
    if (toast.classList.contains('show')) {
      setTimeout(close, 3500);
    }
  });
</script>
@endpush