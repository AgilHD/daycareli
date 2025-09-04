<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'Daycare Liyana') }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <!-- Icons for navbar (Font Awesome) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2Pkf6dRBVNUCM0U5f9xZCqS1mX5aQ+6N9+8C4YVZ4ZC2YxZr5f0Z8r9Q0A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-gray-50 text-gray-800 pt-16 overflow-x-hidden">
  <x-navbar />

  <main>
    <section id="home" class="bg-gradient-to-br from-indigo-500 to-purple-500 text-white">
      <div class="max-w-6xl mx-auto px-4 py-20 grid md:grid-cols-2 gap-10 items-center">
        <div>
          <h1 class="text-4xl md:text-5xl font-bold leading-tight">Tempat Terbaik Tumbuh Kembang Si Kecil</h1>
          <p class="mt-4 text-white/90">Program harian dengan pengasuh profesional, kurikulum bermain-belajar, dan update rutin untuk orang tua.</p>
          <a href="#contact" class="mt-6 inline-block bg-white text-indigo-700 px-6 py-3 rounded-xl font-semibold shadow hover:shadow-lg">Konsultasi Gratis</a>
        </div>
        <div class="bg-white/10 backdrop-blur rounded-2xl p-6">
          <ul class="space-y-3">
            <li class="flex items-start gap-3"><span class="mt-1">✅</span> Pengasuh tersertifikasi & rasio aman</li>
            <li class="flex items-start gap-3"><span class="mt-1">✅</span> Menu gizi seimbang & ruang bermain bersih</li>
            <li class="flex items-start gap-3"><span class="mt-1">✅</span> Laporan harian & foto kegiatan</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- Health checks -->
    <section class="max-w-6xl mx-auto px-4 pt-10">
      <div class="grid md:grid-cols-3 gap-4">
        <div class="rounded-xl border bg-white p-4">
          <div class="text-sm text-gray-500">CSS</div>
          <div class="mt-1 font-semibold" id="css-check">Tailwind loaded</div>
        </div>
        <div class="rounded-xl border bg-white p-4">
          <div class="text-sm text-gray-500">JavaScript</div>
          <div class="mt-1 font-semibold" id="js-check">Loading...</div>
        </div>
        <div class="rounded-xl border bg-white p-4">
          <div class="text-sm text-gray-500">Database (leads)</div>
          <div class="mt-1 font-semibold">Total: <span>{{ number_format($leadCount ?? 0) }}</span></div>
        </div>
      </div>
    </section>

    <!-- About -->
    <section id="about" class="max-w-6xl mx-auto px-4 py-16">
      <h2 class="text-2xl font-bold mb-4">About</h2>
      <p class="text-gray-700 max-w-3xl">Daycare Liyana menyediakan lingkungan aman, hangat, dan edukatif untuk anak usia dini. Dengan pengasuh tersertifikasi, rasio pendamping aman, serta kurikulum bermain-belajar yang menstimulasi perkembangan anak.</p>
    </section>

    <!-- Services/Pricing ringkas -->
    <section id="services" class="max-w-6xl mx-auto px-4 py-16">
      <h2 class="text-2xl font-bold mb-6">Layanan</h2>
      <div class="grid md:grid-cols-3 gap-6">
        @foreach ([
          ['title'=>'Harian','price'=>'Rp120.000/hari','features'=>['Durasi 8 jam','Snack & makan siang','Aktivitas terstruktur']],
          ['title'=>'Mingguan','price'=>'Rp650.000/minggu','features'=>['Senin–Jumat','Laporan perkembangan','Prioritas slot']],
          ['title'=>'Bulanan','price'=>'Rp2.200.000/bulan','features'=>['Senin–Jumat','Konsultasi orang tua','Dokumentasi lengkap']],
        ] as $p)
          <div class="bg-white rounded-2xl shadow p-6">
            <h3 class="font-semibold text-lg">{{ $p['title'] }}</h3>
            <p class="text-2xl font-bold mt-2">{{ $p['price'] }}</p>
            <ul class="mt-4 space-y-2 text-sm text-gray-600">
              @foreach ($p['features'] as $f)
                <li>• {{ $f }}</li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="bg-white border-t">
      <div class="max-w-3xl mx-auto px-4 py-16">
        @if (session('success'))
          <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif

        <h2 class="text-2xl font-bold mb-4">Tertarik? Hubungi Kami</h2>
        <form action="{{ route('contact.store') }}" method="POST" class="grid gap-4">
          @csrf
          <div>
            <label class="block text-sm mb-1">Nama</label>
            <input name="name" class="w-full rounded-xl border px-3 py-2" required />
            @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
          </div>
          <div class="grid md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm mb-1">Email</label>
              <input type="email" name="email" class="w-full rounded-xl border px-3 py-2" required />
              @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
              <label class="block text-sm mb-1">No. HP (opsional)</label>
              <input name="phone" class="w-full rounded-xl border px-3 py-2" />
            </div>
          </div>
          <div>
            <label class="block text-sm mb-1">Pesan (opsional)</label>
            <textarea name="message" rows="4" class="w-full rounded-xl border px-3 py-2"></textarea>
          </div>
          <button class="bg-indigo-600 text-white rounded-xl px-5 py-3 font-semibold hover:bg-indigo-700">Kirim</button>
        </form>
      </div>
    </section>
  </main>

  <footer class="border-t bg-gray-100">
    <div class="max-w-6xl mx-auto px-4 py-8 text-sm text-gray-600">© {{ now()->year }} Daycare Liyana. All rights reserved.</div>
  </footer>

  <script>
    // Mark JS as working
    document.addEventListener('DOMContentLoaded', function () {
      var el = document.getElementById('js-check');
      if (el) {
        el.textContent = 'JS loaded';
        el.classList.add('text-green-600');
      }

      // Navbar scroll transition: make background more solid and add shadow when scrolled
      var header = document.getElementById('site-header');
      var onScroll = function () {
        if (!header) return;
        if (window.scrollY > 10) {
          header.classList.add('bg-white/95', 'shadow-lg');
          header.classList.remove('bg-white/70');
        } else {
          header.classList.remove('bg-white/95', 'shadow-lg');
          header.classList.add('bg-white/70');
        }
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });
    });
  </script>

  <!-- Safelist classes for Tailwind purge -->
  <span class="hidden bg-white/95 shadow-lg"></span>
</body>
</html>


