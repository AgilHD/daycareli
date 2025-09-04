<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Layanan - {{ config('app.name', 'Daycare Liyana') }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
  <div class="max-w-5xl mx-auto px-4 py-10">
    <a href="{{ route('landing') }}" class="text-indigo-600">← Home</a>
    <h1 class="mt-4 text-3xl font-bold">Layanan Kami</h1>
    <div class="mt-6 grid md:grid-cols-3 gap-6">
      @foreach ([
        ['title'=>'Penitipan Harian','desc'=>'Durasi 8 jam dengan aktivitas terstruktur.'],
        ['title'=>'Program Mingguan','desc'=>'Senin–Jumat, fokus perkembangan sosial dan motorik.'],
        ['title'=>'Program Bulanan','desc'=>'Pendampingan berkelanjutan dan konsultasi orang tua.'],
      ] as $svc)
        <div class="bg-white rounded-xl shadow p-6">
          <h3 class="font-semibold text-lg">{{ $svc['title'] }}</h3>
          <p class="mt-2 text-gray-600">{{ $svc['desc'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</body>
</html>


