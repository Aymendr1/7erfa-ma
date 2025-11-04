<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title','7erfa — Admin')</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  @stack('styles')
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="flex h-screen">
    {{-- Sidebar admin --}}
    @include('admin.partials.sidebar')

    {{-- Zone principale --}}
    <main class="flex-1 flex flex-col overflow-hidden">
      @php
        $me = Auth()->user();
        $avatar = $me?->profile_photo_url
          ?: ($me?->email ? 'https://www.gravatar.com/avatar/'.md5(strtolower(trim($me->email))).'?s=96&d=identicon' : null)
          ?: 'https://i.pravatar.cc/96';
      @endphp

      <header class="px-6 py-4 bg-white border-b border-gray-200 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800">@yield('page_title','Messagerie')</h2>

        <div class="flex items-center gap-4">
          <button class="relative p-2 rounded-full hover:bg-gray-100" title="Notifications">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
          </button>

          <div x-data="{open:false}" class="relative">
            <button @click="open=!open" @keydown.escape.window="open=false"
                    class="flex items-center gap-2 rounded-full hover:bg-gray-100 px-2 py-1">
              <img src="{{ $avatar }}" class="w-9 h-9 rounded-full object-cover" alt="Avatar">
              <div class="hidden sm:flex flex-col items-start leading-4 mr-1">
                <span class="text-sm font-medium text-gray-800">{{ $me?->name ?? 'Admin' }}</span>
                <span class="text-[11px] text-gray-500">Administrateur</span>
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
                  <p class="text-sm font-semibold text-gray-800 truncate">{{ $me?->name ?? 'Admin' }}</p>
                  <p class="text-xs text-gray-500 truncate">{{ $me?->email ?? '' }}</p>
                </div>
              </div>
              <div class="border-t rounded-b-2xl p-3">
                <button type="button" onclick="postLogout()"
                        class="w-full text-left px-4 py-2.5 text-sm text-rose-700 hover:text-rose-700 hover:bg-rose-50 rounded-full border border-rose-200">
                  Se déconnecter
                </button>
              </div>
            </div>
          </div>
        </div>
      </header>

      <section class="flex-1 overflow-y-auto p-6">
        @yield('content')
      </section>
    </main>
  </div>

  <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
  <script>function postLogout(){ document.getElementById('logout-form')?.submit(); }</script>

  @stack('scripts')
</body>
</html>
