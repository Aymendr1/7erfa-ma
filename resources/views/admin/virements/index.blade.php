@extends('admin.layouts.app')

@section('content')
<style>
  .cm-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:9999}
  .cm-box{background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.18);width:min(92vw,420px);padding:18px}
  .cm-title{font:700 18px Inter, sans-serif;margin-bottom:8px}
  .cm-body{font:500 14px Inter, sans-serif;color:#374151;margin-bottom:14px}
  .cm-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 16px;border-radius:9999px;background:#3F71AC;color:#fff;border:0;font-weight:700;cursor:pointer}
</style>
<div class="container mx-auto px-4">
  <h1 class="text-2xl font-semibold mb-4">Virements en attente</h1>

  @if(session('success'))
    <div class="p-3 mb-4 rounded bg-green-50 text-green-700">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="p-3 mb-4 rounded bg-red-50 text-red-700">{{ session('error') }}</div>
  @endif

  <div class="bg-white shadow rounded overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50 text-gray-600">
        <tr>
          <th class="px-4 py-3 text-left">Date</th>
          <th class="px-4 py-3 text-left">Artisan</th>
          <th class="px-4 py-3 text-left">Plan</th>
          <th class="px-4 py-3 text-left">Période</th>
          <th class="px-4 py-3 text-right">Montant</th>
          <th class="px-4 py-3 text-left">Réf.</th>
          <th class="px-4 py-3 text-left">Statut</th>
          <th class="px-4 py-3 text-right">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        @forelse($items as $v)
          <tr>
            <td class="px-4 py-3">{{ $v->created_at->format('d/m/Y H:i') }}</td>
            <td class="px-4 py-3">
              {{ $v->user->name ?? ('User #'.$v->user_id) }}<br>
              <span class="text-gray-500">{{ $v->user->email ?? '' }}</span>
            </td>
            <td class="px-4 py-3">{{ ucfirst($v->plan) }}</td>
            <td class="px-4 py-3">
              {{ $v->period === 'yearly' ? 'Annuel' : 'Mensuel' }}
            </td>
            <td class="px-4 py-3 text-right">{{ number_format($v->amount,0,',',' ') }} MAD</td>
            <td class="px-4 py-3">{{ $v->reference }}</td>
            <td class="px-4 py-3">
              @php
                $badge = [
                  'pending'  => 'bg-yellow-100 text-yellow-800',
                  'approved' => 'bg-green-100 text-green-800',
                  'rejected' => 'bg-red-100 text-red-800',
                ][$v->status] ?? 'bg-gray-100 text-gray-700';
              @endphp
              <span class="px-2 py-1 rounded {{ $badge }}">{{ ucfirst($v->status) }}</span>
            </td>
            <td class="px-4 py-3 text-right">
  @if($v->status === 'pending')
    <div class="flex gap-2 justify-end">
      <form method="POST" action="{{ route('admin.virements.approve', $v) }}">
        @csrf
        <button class="px-3 py-1.5 rounded-md bg-green-600 text-white text-sm hover:bg-green-700">
          Valider
        </button>
      </form>

      <form method="POST" action="{{ route('admin.virements.reject', $v) }}">
        @csrf
        <button class="px-3 py-1.5 rounded-md bg-rose-600 text-white text-sm hover:bg-rose-700">
          Rejeter
        </button>
      </form>
    </div>
  @else
    <span class="text-gray-400 text-sm">Aucune action</span>
  @endif
</td>

          </tr>
        @empty
          <tr>
            <td colspan="8" class="px-4 py-6 text-center text-gray-500">
              Aucun virement pour le moment.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    {{ $items->links() }}
  </div>
</div>

{{-- Popup virements --}}
<div id="virementsModal" class="cm-backdrop" style="display:none">
  <div class="cm-box">
    <div class="cm-title">Succès</div>
    <div class="cm-body" id="virementsModalText">Action effectuée.</div>
    <button type="button" id="virementsModalClose" class="cm-btn">OK</button>
  </div>
</div>

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = document.getElementById('virementsModal');
  if (!modal) return;

  const title = modal.querySelector('.cm-title');
  const text  = document.getElementById('virementsModalText');
  const close = document.getElementById('virementsModalClose');

  function show(t, msg){
    title.textContent = t || 'Succès';
    text.textContent  = msg || 'Action effectuée.';
    modal.style.display = 'flex';
    const hide = () => modal.style.display = 'none';
    close.addEventListener('click', hide, { once:true });
    modal.addEventListener('click', e => { if (e.target === modal) hide(); }, { once:true });
  }

  const okMsg = @json(session('success') ?? session('ok'));
  const koMsg = @json(session('error')   ?? session('ko'));

  if (okMsg) {
    const m = String(okMsg).toLowerCase();
    if (m.includes('valid') || m.includes('approuv'))    show('Virement validé', okMsg);
    else if (m.includes('reject') || m.includes('refus')) show('Virement rejeté', okMsg);
    else                                                  show('Succès', okMsg);
    return;
  }
  if (koMsg) show('Erreur', koMsg);
});
</script>
@endpush
