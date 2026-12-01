{{-- Pemutar video Narasi & Quotes (dari App\Services\NarasiVideo::render).
     Tampilan & kontrol buatan sendiri; iframe YouTube hanya mesinnya: tanpa kontrol
     bawaan, UI-nya terpotong, dan tidak menerima klik (skrip di pejabat-section).
     Thumbnail menutupi pemutar sampai video berjalan dan setelah video habis. Selama
     berputar hanya ikon jeda YouTube di tengah ±3 detik awal yang tampil (tidak bisa
     dimatikan); kontrol kita muncul saat kursor masuk atau layar diketuk.
     data-autoplay=1 langsung diputar saat halaman dibuka, selain itu menunggu
     thumbnail diklik. Lebar ($lebar %) & posisi berlaku mulai layar sm; di HP selalu
     selebar teks. Tanpa JS, thumbnail = tautan ke YouTube. Elemen teks memakai <div>,
     bukan <span>: pembungkus prose menimpa font-size & background setiap span. --}}
@php($margin = ['kiri' => 'mr-auto', 'tengah' => 'mx-auto', 'kanan' => 'ml-auto'][$posisi] ?? 'mx-auto')
@php($tombol = 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-white/90 transition hover:bg-white/15 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/70')
<div wire:ignore
	data-narasi-video="{{ $id }}"
	data-autoplay="{{ $autoplay ? 1 : 0 }}"
	data-label-putar="{{ __('Putar') }}"
	data-label-jeda="{{ __('Jeda') }}"
	data-label-bisukan="{{ __('Bisukan') }}"
	data-label-suara="{{ __('Nyalakan suara') }}"
	data-label-layar="{{ __('Layar penuh') }}"
	data-label-keluar="{{ __('Keluar layar penuh') }}"
	style="--lebar-video: {{ (int) $lebar }}%"
	class="@container not-prose relative my-6 {{ $margin }} aspect-video w-full sm:w-[var(--lebar-video)] select-none overflow-hidden rounded bg-black shadow-sm ring-1 ring-slate-200/70
		[&:fullscreen]:rounded-none [&:fullscreen]:ring-0
		[&_iframe]:absolute [&_iframe]:inset-0 [&_iframe]:h-full [&_iframe]:w-full">

	{{-- thumbnail: sebelum video berjalan & setelah habis --}}
	<a href="https://www.youtube.com/watch?v={{ $id }}" target="_blank" rel="noopener" data-sampul
		aria-label="{{ __('Putar video') }}"
		class="group absolute inset-0 flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary">
		{{-- maxresdefault (1280px) tidak selalu ada: jatuh ke hqdefault --}}
		<img src="https://img.youtube.com/vi/{{ $id }}/maxresdefault.jpg" alt="" loading="lazy"
			onerror="this.onerror=null;this.src='https://img.youtube.com/vi/{{ $id }}/hqdefault.jpg'"
			class="absolute inset-0 h-full w-full object-cover">
		{{-- putar otomatis: thumbnail bersih tanpa tombol play selama video disiapkan --}}
		<div data-ikon-play @if ($autoplay) hidden @endif
			class="relative flex h-16 w-16 items-center justify-center rounded-full bg-primary text-white shadow-lg transition duration-200 group-hover:scale-105 group-hover:bg-primary-hover">
			<i class="fas fa-play ml-1 text-2xl" aria-hidden="true"></i>
		</div>
	</a>

	{{-- (iframe YouTube disisipkan skrip di sini, di bawah semua lapisan berikut) --}}

	{{-- area video: klik = putar/jeda (ketukan pertama saat bisu = nyalakan suara) --}}
	<button type="button" data-lapisan hidden tabindex="-1" aria-hidden="true"
		class="absolute inset-0 z-[5] cursor-pointer bg-transparent"></button>

	{{-- tombol putar besar saat dijeda (klik tembus ke area video) --}}
	<div data-jeda-besar hidden class="pointer-events-none absolute inset-0 z-[6] flex items-center justify-center">
		<div class="flex h-[4.5rem] w-[4.5rem] items-center justify-center rounded-full bg-primary/90 text-white shadow-lg">
			<i class="fas fa-play ml-1 text-3xl" aria-hidden="true"></i>
		</div>
	</div>

	{{-- indikator memuat --}}
	<div data-memuat hidden class="pointer-events-none absolute inset-0 z-[6] flex items-center justify-center">
		<div class="h-12 w-12 animate-spin rounded-full border-4 border-white/25 border-t-white"></div>
	</div>

	{{-- bilah kontrol: muncul saat kursor bergerak/diketuk, hilang sendiri selama video berputar --}}
	<div data-kontrol
		class="pointer-events-none absolute inset-x-0 bottom-0 z-10 bg-gradient-to-t from-black/80 via-black/40 to-transparent px-2 pb-1.5 pt-12 text-white opacity-0 transition-opacity duration-300
			data-[tampil]:pointer-events-auto data-[tampil]:opacity-100 @sm:px-3">
		<input type="range" data-progres min="0" max="1000" step="1" value="0" aria-label="{{ __('Posisi video') }}"
			class="narasi-rentang block w-full">
		<div class="mt-0.5 flex items-center gap-0.5">
			<button type="button" data-putar aria-label="{{ __('Putar') }}" title="{{ __('Putar') }}" class="{{ $tombol }}">
				<i class="fas fa-play" aria-hidden="true"></i>
			</button>
			<div data-waktu class="ml-1 hidden whitespace-nowrap text-xs font-medium tabular-nums text-white/90 @2xs:block">0:00 / 0:00</div>
			<div class="flex-1"></div>
			<button type="button" data-bisu aria-label="{{ __('Nyalakan suara') }}" title="{{ __('Nyalakan suara') }}" class="{{ $tombol }}">
				<i class="fas fa-volume-xmark" aria-hidden="true"></i>
			</button>
			<input type="range" data-volume min="0" max="100" step="1" value="0" aria-label="{{ __('Volume') }}"
				class="narasi-rentang mr-1 hidden w-20 @sm:block">
			<button type="button" data-layar-penuh aria-label="{{ __('Layar penuh') }}" title="{{ __('Layar penuh') }}" class="{{ $tombol }}">
				<i class="fas fa-expand" aria-hidden="true"></i>
			</button>
		</div>
	</div>
</div>
