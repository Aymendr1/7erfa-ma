@extends('artisan.layouts.app')
@section('title','Notifications — Artisan')
@section('page_title','Notifications')

@section('content')
  <div class="bg-white p-6 rounded-2xl shadow-sm ring-1 ring-gray-100">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-lg font-semibold text-gray-800">Toutes les notifications</h3>

      <div class="flex items-center gap-3">
        <a href="{{ url()->current() }}"
           class="inline-flex items-center rounded-full border border-gray-200 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50">
          Rafraîchir
        </a>

        <form method="POST" action="{{ route('me.notifications.readAll') }}">
          @csrf
          <button type="submit"
                  class="inline-flex items-center rounded-full border border-blue-200 px-3 py-1.5 text-sm font-medium text-blue-700 hover:bg-blue-50">
            Tout marquer comme lu
          </button>
        </form>
      </div>
    </div>

    @if($items->isEmpty())
      <p class="text-sm text-gray-500">Aucune notification.</p>
    @else
      <ul class="divide-y divide-gray-100">
        @foreach($items as $n)
          @php
            $isRead = !is_null($n->read_at);
            $text   = data_get($n->data, 'text', 'Notification');
            $url    = data_get($n->data, 'url');
          @endphp

          <li class="py-3">
            @if($url)
              <a href="{{ $url }}" class="flex items-start gap-3 group">
                <span class="mt-2 inline-block h-2.5 w-2.5 rounded-full {{ $isRead ? 'bg-gray-300' : 'bg-blue-500' }}"></span>
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-gray-800 group-hover:underline">{{ $text }}</p>
                  <p class="text-xs text-gray-500 mt-0.5">{{ optional($n->created_at)->diffForHumans() }}</p>
                </div>
              </a>
            @else
              <div class="flex items-start gap-3">
                <span class="mt-2 inline-block h-2.5 w-2.5 rounded-full {{ $isRead ? 'bg-gray-300' : 'bg-blue-500' }}"></span>
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-gray-800">{{ $text }}</p>
                  <p class="text-xs text-gray-500 mt-0.5">{{ optional($n->created_at)->diffForHumans() }}</p>
                </div>
              </div>
            @endif
          </li>
        @endforeach
      </ul>

      <div class="mt-4">
        {{ $items->links() }}
      </div>
    @endif
  </div>
@endsection