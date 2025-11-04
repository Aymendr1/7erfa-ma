@extends('artisan.layouts.app')
@section('title','Coordonnées bancaires')

@section('content')
  <h2 class="text-2xl font-semibold mb-4">Coordonnées bancaires (RIB)</h2>

  <ul class="mb-6">
    <li><strong>Banque :</strong> {{ $bank['bank_name'] ?? '—' }}</li>
    <li><strong>Titulaire :</strong> {{ $bank['account_name'] ?? '—' }}</li>
    <li><strong>RIB / IBAN :</strong> {{ $bank['rib'] ?? ($bank['iban'] ?? '—') }}</li>
    @if(!empty($bank['swift'])) <li><strong>SWIFT / BIC :</strong> {{ $bank['swift'] }}</li> @endif
  </ul>

  <p class="mb-4">
    Référence à indiquer : <strong>{{ $ref }}</strong><br>
    Plan : <strong>{{ ucfirst($plan) }}</strong> — Période : <strong>{{ $period }}</strong><br>
    Montant : <strong>{{ number_format((float)$amount, 0, ',', ' ') }} {{ $currency }}</strong>
  </p>

  <form action="{{ route('artisan.plan.virement.store') }}" method="POST" class="mt-6 space-x-2">
    @csrf
    <input type="hidden" name="plan" value="{{ $plan }}">
    <input type="hidden" name="period" value="{{ $period === 'annual' ? 'yearly' : 'monthly' }}">
    <button class="px-4 py-2 rounded bg-blue-600 text-white">J’ai payé</button>
    <a href="{{ route('artisan.plan.index') }}" class="px-4 py-2 rounded border">Retour</a>
  </form>
@endsection
