@php
    use Illuminate\Support\Str;
    $client = optional($avis->client);
    $name   = trim(($client->prenom ?? '').' '.($client->nom ?? ''));
    $photo  = $client->photo ?? 'default.jpg';
    $photoUrl = Str::startsWith($photo, ['http://','https://']) ? $photo : asset('storage/' . ltrim($photo, '/'));
    $note = (int) ($avis->note ?? 0);

    $upCount   = $avis->votes?->where('vote',1)->count() ?? 0;
    $downCount = $avis->votes?->where('vote',-1)->count() ?? 0;

    $mineVote = null;
    if(auth()->check()){
        $mine = $avis->votes?->firstWhere('user_id', auth()->id());
        $mineVote = $mine?->vote === 1 ? 'up' : ($mine?->vote === -1 ? 'down' : null);
    }
@endphp

<div class="avis-client" data-avis="{{ $avis->id }}">
  <img src="{{ $photoUrl }}" class="client-photo" alt="Client">
  <div class="avis-content">
    <div class="avis-header">
      <div>
        <span class="client-name">{{ $name !== '' ? $name : 'Client' }}</span>
        <span class="avis-date">{{ optional($avis->created_at)->format('d M, Y') }}</span>
      </div>
      <div class="avis-stars">
        @for ($i = 1; $i <= 5; $i++)
          <span style="color: {{ $i <= $note ? '#FFC107' : '#E0E0E0' }}">★</span>
        @endfor
      </div>
    </div>

    <p class="avis-message">{{ $avis->commentaire }}</p>

    <div class="avis-footer">
  <button type="button"
          class="avis-thumb avis-action up {{ $mineVote==='up'?'active':'' }}"
          aria-pressed="{{ $mineVote==='up'?'true':'false' }}"
          data-avis="{{ $avis->id }}" data-action="up">
    <i class="fa-regular fa-thumbs-up"></i>
    <span class="c">{{ $upCount }}</span>
  </button>

  <button type="button"
          class="avis-thumb avis-action down {{ $mineVote==='down'?'active':'' }}"
          aria-pressed="{{ $mineVote==='down'?'true':'false' }}"
          data-avis="{{ $avis->id }}" data-action="down">
    <i class="fa-regular fa-thumbs-down"></i>
    <span class="c">{{ $downCount }}</span>
  </button>
</div>
</div>
</div>