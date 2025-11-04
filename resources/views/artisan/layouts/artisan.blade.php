{{-- resources/views/layouts/artisan.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title','7erfa — Espace Artisan')</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  {{-- Charge Echo/Pusher si tu l’as dans resources/js/bootstrap.js --}}
  @vite(['resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="flex min-h-screen">

    {{-- Sidebar artisan --}}
    @include('artisan.partials.sidebar')

    {{-- Contenu --}}
    <main class="flex-1 p-6 overflow-y-auto">
      @php
        $me = Auth::user();
        $avatar = $me?->profile_photo_url
          ?: ($me?->email ? 'https://www.gravatar.com/avatar/'.md5(strtolower(trim($me->email))).'?s=96&d=identicon' : null)
          ?: 'https://i.pravatar.cc/96';
      @endphp

      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold">@yield('page_title','Tableau de bord')</h2>

        <div x-data="{open:false}" class="relative">
          <button @click="open=!open" class="flex items-center gap-2 rounded-full hover:bg-gray-100 px-2 py-1">
            <img src="{{ $avatar }}" class="w-9 h-9 rounded-full object-cover" alt="Avatar">
            <div class="hidden sm:flex flex-col items-start leading-4 mr-1">
              <span class="text-sm font-medium">{{ $me?->name ?? 'Artisan' }}</span>
              <span class="text-[11px] text-gray-500">Artisan</span>
            </div>
            <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>

          <div x-show="open" x-cloak class="fixed inset-0 z-10" @click="open=false"></div>
          <div x-show="open" x-cloak x-transition
               class="absolute right-0 mt-2 w-72 z-20 bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="px-4 py-3 border-b flex items-center gap-3">
              <img src="{{ $avatar }}" class="w-11 h-11 rounded-full object-cover" alt="Avatar">
              <div class="min-w-0">
                <p class="text-sm font-semibold truncate">{{ $me?->name ?? 'Artisan' }}</p>
                <p class="text-xs text-gray-500 truncate">{{ $me?->email ?? '' }}</p>
              </div>
            </div>
            <div class="border-t rounded-b-2xl">
              @if(Route::has('artisan.profile.edit'))
                <a href="{{ route('artisan.profile.edit') }}" class="block px-4 py-2.5 text-sm hover:bg-gray-50">Mon profil</a>
              @endif
              <form method="POST" action="{{ route('logout') }}" class="px-4 py-2">
                @csrf
                <button type="submit"
                        class="w-full text-left px-4 py-2.5 text-sm text-rose-700 hover:bg-rose-50 rounded-full border border-rose-200">
                  Se déconnecter
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>

      @yield('content')
    </main>
  </div>

  @stack('scripts')
</body>
</html>
