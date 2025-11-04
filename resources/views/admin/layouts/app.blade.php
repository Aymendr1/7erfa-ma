<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title','7erfa Admin')</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  @stack('styles')
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="flex h-screen">
    {{-- Sidebar réutilisable --}}
    @include('admin.partials.sidebar')

    {{-- Zone de contenu des pages --}}
    <main class="flex-1 p-6 overflow-y-auto">
      @yield('content')
    </main>
  </div>

  {{-- Form logout globale (utilisée par le bouton de la sidebar) --}}
  <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
    @csrf
  </form>
  <script>
    function postLogout(){ document.getElementById('logout-form')?.submit(); }
  </script>

  @stack('scripts')
</body>
</html>
