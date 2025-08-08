<!DOCTYPE html>
<html class="h-full bg-gray-100">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full">
<div class="min-h-full">
  <nav class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">
        <div class="flex items-center">
          <div class="md:block">
            <div class="flex items-baseline space-x-4">
                <x-api::nav-link href="/api" :active="request()->is('api')">Dashboard</x-api::nav-link>
                <x-api::nav-link href="/contact" :active="request()->is('contact')">Contact</x-api::nav-link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <header class="relative bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <h1 class="text-3xl font-bold tracking-tight text-gray-900">{{ $heading }}</h1>
    </div>
  </header>
  <main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        {{ $slot }}
    </div>
  </main>
</div>

</body>
</html>
