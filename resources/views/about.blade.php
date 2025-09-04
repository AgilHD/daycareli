<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang Kami - {{ config('app.name', 'Daycare Liyana') }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
  <div class="max-w-4xl mx-auto px-4 py-10">
    <a href="{{ route('landing') }}" class="text-indigo-600">← Home</a>
    <h1 class="mt-4 text-3xl font-bold">Tentang Daycare Liyana</h1>
    <p class="mt-3 text-gray-700">Kami menyediakan lingkungan aman dan hangat untuk tumbuh kembang anak, dengan pengasuh tersertifikasi dan program bermain-belajar.</p>
  </div>
</body>
</html>


