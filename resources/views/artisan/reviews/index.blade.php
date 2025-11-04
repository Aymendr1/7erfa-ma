@extends('artisan.layouts.app')
@section('title','Avis & Évaluations')
@section('page_title','Avis & Évaluations')

@section('content')
  @php
    $q          = $filters['q'] ?? '';
    $rating_min = $filters['rating_min'] ?? '';
    $sort       = $filters['sort'] ?? 'recent';

    $fmtDate = fn($d) => optional($d)->format('d/m/Y H:i');

    $star = function ($n, $filled) {
      return $filled
        ? '<svg class="h-4 w-4 text-amber-400" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>'
        : '<svg class="h-4 w-4 text-gray-300" viewBox="0 0 24 24" fill="currentColor"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.62L12 2 9.19 8.62 2 9.24l5.46 4.73L5.82 21z"/></svg>';
    };
  @endphp

  {{-- Bandeau filtres + recherche --}}
  <div class="mb-5 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
    <form method="GET" class="flex flex-wrap items-end gap-3 bg-white p-4 rounded-2xl shadow-sm ring-1 ring-gray-100">
      {{-- Recherche --}}
      <div>
        <label class="block text-xs text-gray-500 mb-1">Recherche</label>
        <div class="relative">
          <input type="text" name="q" value="{{ $q }}" autocomplete="off"
                 placeholder="Client, service, commentaire…"
                 class="w-80 rounded-full border-gray-300 pl-10 pr-4 py-2 text-sm focus:border-blue-400 focus:ring-blue-400">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="11" cy="11" r="7" stroke-width="2"></circle>
            <path d="M21 21l-4.3-4.3" stroke-width="2" stroke-linecap="round"></path>
          </svg>
        </div>
      </div>

      {{-- Note minimale --}}
      <div>
        <label class="block text-xs text-gray-500 mb-1">Note minimale</label>
        <select name="rating_min" class="rounded-full border-gray-300 px-3 py-2 text-sm focus:border-blue-400 focus:ring-blue-400">
          <option value="">Toutes</option>
          @for($i=5;$i>=1;$i--)
            <option value="{{ $i }}" @selected($rating_min==$i)>{{ $i }} ★ et +</option>
          @endfor
        </select>
      </div>

      {{-- Tri --}}
      <div>
        <label class="block text-xs text-gray-500 mb-1">Tri</label>
        <select name="sort" class="rounded-full border-gray-300 px-3 py-2 text-sm focus:border-blue-400 focus:ring-blue-400">
          <option value="recent"      @selected($sort==='recent')>Plus récents</option>
          <option value="rating_desc" @selected($sort==='rating_desc')>Meilleures notes</option>
          <option value="rating_asc"  @selected($sort==='rating_asc')>Moindres notes</option>
        </select>
      </div>

      <button class="h-9 rounded-full bg-blue-600 px-5 text-white text-sm font-medium hover:bg-blue-700 transition">
        Filtrer
      </button>
      <a href="{{ route('artisan.reviews.index') }}"
         class="h-9 inline-flex items-center rounded-full border px-3 text-sm hover:bg-gray-50 transition">
        Réinitialiser
      </a>
    </form>
  </div>

  {{-- Stats cartes --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-5">
    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-4">
      <div class="text-sm text-gray-500">Moyenne</div>
      <div class="mt-1 flex items-center gap-2">
        <div class="text-2xl font-semibold text-gray-900">{{ number_format($average,1) }}</div>
        <div class="flex">
          @for($i=1;$i<=5;$i++) {!! $star($i, $i <= round($average)) !!} @endfor
        </div>
      </div>
      <div class="text-xs text-gray-500 mt-1">{{ $total }} avis</div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-4 md:col-span-2">
      <div class="text-sm text-gray-500 mb-2">Répartition</div>
      <div class="space-y-1.5">
        @for($s=5;$s>=1;$s--)
          @php $c = (int) ($byStars[$s] ?? 0); $pct = $total>0 ? round($c*100/$total) : 0; @endphp
          <div class="flex items-center gap-3">
            <div class="w-14 text-xs text-gray-600">{{ $s }} ★</div>
            <div class="flex-1 h-2 rounded-full bg-gray-100 overflow-hidden">
              <div class="h-full bg-blue-400" style="width: {{ $pct }}%"></div>
            </div>
            <div class="w-10 text-xs text-gray-600 text-right">{{ $c }}</div>
          </div>
        @endfor
      </div>
    </div>
  </div>

  {{-- Table Desktop --}}
  <div class="hidden md:block bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50 text-xs uppercase text-gray-600">
        <tr>
          <th class="px-4 py-3 text-left">#</th>
          <th class="px-4 py-3 text-left">Client</th>
          <th class="px-4 py-3 text-left">Service</th>
          <th class="px-4 py-3 text-left">Note</th>
          <th class="px-4 py-3 text-left">Commentaire</th>
          <th class="px-4 py-3 text-left">Utile</th>
          <th class="px-4 py-3 text-left">Date</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        @forelse($avis as $a)
          @php
            $client = $a->client;
            $name = trim(($client->prenom ?? '').' '.($client->nom ?? ''));
            if ($name==='') $name = $client->email ?? '—';
          @endphp
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 text-gray-500">#{{ $a->id }}</td>
            <td class="px-4 py-3">{{ $name }}</td>
            <td class="px-4 py-3">{{ $a->service->titre ?? '—' }}</td>
            <td class="px-4 py-3">
              <div class="flex items-center gap-1">
                <span class="font-medium">{{ $a->note }}</span>
                <div class="flex">
                  @for($i=1;$i<=5;$i++) {!! $star($i, $i <= (int)$a->note) !!} @endfor
                </div>
              </div>
            </td>
            <td class="px-4 py-3 text-gray-800">{{ $a->commentaire ?: '—' }}</td>
            <td class="px-4 py-3 text-gray-700">
              +{{ $a->helpful_up }} / -{{ $a->helpful_down }}
            </td>
            <td class="px-4 py-3 text-gray-600">{{ $fmtDate($a->created_at) }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="px-4 py-12">
              <div class="flex flex-col items-center justify-center text-center">
                <div class="mb-3 h-10 w-10 rounded-full bg-blue-50 grid place-items-center">
                  <svg class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M12 20l-7-4 7-4 7 4-7 4z" stroke-width="2"/>
                    <path d="M5 12l7-4 7 4" stroke-width="2"/>
                  </svg>
                </div>
                <p class="text-sm text-gray-700 font-medium">Aucun avis pour le moment</p>
                <p class="text-xs text-gray-500">Les retours clients apparaîtront ici.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Cartes Mobile --}}
  <div class="md:hidden space-y-3">
    @forelse($avis as $a)
      @php
        $client = $a->client;
        $name = trim(($client->prenom ?? '').' '.($client->nom ?? ''));
        if ($name==='') $name = $client->email ?? '—';
      @endphp
      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-4">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <div class="text-sm font-semibold text-gray-900 truncate">{{ $name }}</div>
            <div class="text-xs text-gray-600 truncate">{{ $a->service->titre ?? '—' }}</div>
          </div>
          <div class="flex items-center gap-1">
            <span class="text-sm font-medium">{{ $a->note }}</span>
            <div class="flex">
              @for($i=1;$i<=5;$i++) {!! $star($i, $i <= (int)$a->note) !!} @endfor
            </div>
          </div>
        </div>
        <div class="mt-2 text-sm text-gray-800">{{ $a->commentaire ?: '—' }}</div>
        <div class="mt-2 flex items-center gap-3 text-xs text-gray-500">
          <span>Utile: +{{ $a->helpful_up }} / -{{ $a->helpful_down }}</span>
          <span>•</span>
          <span>{{ $fmtDate($a->created_at) }}</span>
        </div>
      </div>
    @empty
      <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6 text-center">
        <p class="text-sm text-gray-700 font-medium">Aucun avis.</p>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  <div class="mt-4">
    {{ $avis->links() }}
  </div>
@endsection
