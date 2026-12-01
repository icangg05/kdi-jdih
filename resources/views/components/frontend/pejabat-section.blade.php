<section class="relative py-16 lg:py-24 bg-linear-to-b from-white via-slate-50 to-slate-100 overflow-hidden">

	<!-- ORNAMEN LATAR: glow brand + tekstur titik + watermark + garis atas -->
	<div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
		<div class="absolute -top-24 left-0 h-80 w-80 rounded bg-accent/5 blur-3xl"></div>
		<div class="absolute bottom-0 right-0 h-80 w-80 rounded bg-primary/5 blur-3xl"></div>
		<div class="absolute inset-0 opacity-70" style="background-image: radial-gradient(rgba(15,23,42,0.05) 1px, transparent 1px); background-size: 24px 24px; -webkit-mask-image: radial-gradient(ellipse 80% 55% at 50% 42%, black, transparent 78%); mask-image: radial-gradient(ellipse 80% 55% at 50% 42%, black, transparent 78%);"></div>
		<div class="absolute inset-x-0 top-0 h-px bg-linear-to-r from-transparent via-slate-300 to-transparent"></div>
		<i class="fas fa-landmark-dome absolute -bottom-8 -right-4 text-[11rem] text-slate-900/3"></i>
	</div>

	<div class="relative max-w-7xl mx-auto px-4">

		<!-- HEADER SECTION -->
		<div class="animate-rise mx-auto mb-12 max-w-2xl text-center">
			<span class="inline-flex items-center gap-2 rounded border border-slate-200 bg-white px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-500">
				<span class="h-1.5 w-1.5 rounded bg-primary"></span>
				{{ __('Pemerintah Kota Kendari') }}
			</span>
			<h2 class="mt-4 text-2xl md:text-3xl font-bold tracking-tight text-slate-800">
				{{ __('Pimpinan Daerah') }}
			</h2>
			<div class="mx-auto mt-4 flex items-center justify-center gap-1">
				<span class="h-1 w-8 rounded bg-primary"></span>
				<span class="h-1 w-1 rounded bg-accent"></span>
			</div>
		</div>

		<!-- GRID PIMPINAN -->
		<div class="grid grid-cols-1 md:grid-cols-3 max-w-5xl mx-auto gap-6 lg:gap-8">

			@foreach ($pejabat as $i => $v)
				<article
					class="animate-rise group relative overflow-hidden rounded bg-white ring-1 ring-slate-200/70 shadow-sm transition-all duration-500 hover:-translate-y-1 hover:shadow-xl hover:ring-primary/30"
					style="animation-delay: {{ $i * 0.1 }}s">

					<!-- garis aksen atas saat hover -->
					<span aria-hidden="true" class="absolute inset-x-0 top-0 z-10 h-1 origin-left scale-x-0 bg-primary transition-transform duration-500 group-hover:scale-x-100"></span>

					<!-- FOTO -->
					<div class="relative h-80 overflow-hidden bg-linear-to-b from-slate-50 to-slate-100">
						<img
							src="{{ asset($v['gambar']) }}"
							alt="{{ $v['nama'] }}"
							class="absolute inset-0 h-full w-full scale-95 object-contain object-bottom transition-transform duration-700 ease-out group-hover:scale-100" />
						<!-- scrim bawah agar foto menyatu ke info -->
						<div aria-hidden="true" class="absolute inset-x-0 bottom-0 h-20 bg-linear-to-t from-white via-white/70 to-transparent"></div>
					</div>

					<!-- INFO -->
					<div class="relative px-6 pb-6 pt-9 text-center">
						<!-- badge mengambang -->
						<span aria-hidden="true" class="absolute -top-6 left-1/2 flex h-12 w-12 -translate-x-1/2 items-center justify-center rounded bg-primary text-white shadow-lg ring-4 ring-white transition-transform duration-500 group-hover:-translate-y-1 group-hover:scale-105">
							<i class="fas fa-user-tie"></i>
						</span>
						<h3 class="text-base font-bold leading-snug text-slate-800">
							{{ $v['nama'] }}
						</h3>
						<p class="mt-1 text-sm text-slate-500">
							{{ __($v['jabatan']) }}
						</p>
						<div class="mx-auto mt-4 h-1 w-10 rounded bg-primary transition-all duration-500 group-hover:w-16"></div>
					</div>
				</article>
			@endforeach

		</div>

		<!-- NARASI & QUOTES -->
		<div class="mt-20">
			<div class="mx-auto max-w-4xl">

				<!-- Title -->
				<div class="animate-rise mb-8 text-center">
					<h3 class="text-2xl md:text-3xl font-bold tracking-tight text-slate-800">
						{{ __('Narasi & Quotes') }}
					</h3>
					<div class="mx-auto mt-4 flex items-center justify-center gap-1">
						<span class="h-1 w-8 rounded bg-primary"></span>
						<span class="h-1 w-1 rounded bg-accent"></span>
					</div>
				</div>

				<!-- Wrapper -->
				<div class="animate-rise relative overflow-hidden rounded bg-white ring-1 ring-slate-200/70 shadow-sm p-8 md:p-12">

					<!-- aksen atas -->
					<span aria-hidden="true" class="absolute inset-x-0 top-0 h-1 bg-linear-to-r from-primary via-primary to-accent"></span>

					<!-- ornamen tanda kutip -->
					<i class="fas fa-quote-left absolute left-5 top-6 text-5xl text-primary/10" aria-hidden="true"></i>
					<i class="fas fa-quote-right absolute bottom-5 right-5 text-5xl text-accent/10" aria-hidden="true"></i>

					<!-- CONTENT -->
					{{-- Narasi disimpan sebagai paste-an Word: tiap <span> membawa inline
					     font-family (Tahoma/Verdana/Helvetica/Arial) & font-size pt yang
					     menimpa Source Sans 3 — dinetralkan agar ikut tipografi situs.
					     Perataan tidak dipaksa di sini: ikut kelas ql-align-* dari editor.
					     Ikon Font Awesome (class fa-*) dikecualikan: font ikonnya tidak boleh ditimpa. --}}
					<div class="relative prose prose-slate max-w-none
						[&_*:not([class*=fa-])]:[font-family:inherit]!
						[&_span]:[font-size:inherit]!
						[&_span]:[background-color:transparent]!">
						{{-- Iframe YouTube dari editor diganti pemutar narasi-video. Pengaturannya
						     dibaca dari teks asli (ID) agar sama di semua bahasa. --}}
						{!! \App\Services\NarasiVideo::render(
							tt($narasi, 'text'),
							\App\Services\NarasiVideo::pengaturan((string) ($narasi->text ?? '')),
						) !!}
					</div>
				</div>

			</div>
		</div>

	</div>
</section>

@push('styles')
{{-- pemutar video Narasi: siapkan koneksi ke YouTube sejak awal agar video cepat berjalan --}}
<link rel="preconnect" href="https://www.youtube.com">
<link rel="preconnect" href="https://i.ytimg.com">
<link rel="preconnect" href="https://img.youtube.com">
<style>
	/* Slider pemutar video Narasi (progres & volume). Isi/buffer digambar skrip lewat --trek. */
	.narasi-rentang { -webkit-appearance: none; appearance: none; height: 16px; background: transparent; cursor: pointer; margin: 0; }
	.narasi-rentang::-webkit-slider-runnable-track { height: 4px; border-radius: 9999px; background: var(--trek, rgba(255,255,255,.3)); transition: height .15s; }
	.narasi-rentang::-moz-range-track { height: 4px; border-radius: 9999px; background: var(--trek, rgba(255,255,255,.3)); }
	.narasi-rentang::-webkit-slider-thumb { -webkit-appearance: none; width: 13px; height: 13px; margin-top: -4.5px; border: 0; border-radius: 9999px; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.4); transition: transform .15s; }
	.narasi-rentang::-moz-range-thumb { width: 13px; height: 13px; border: 0; border-radius: 9999px; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.4); }
	.narasi-rentang:hover::-webkit-slider-thumb, .narasi-rentang:active::-webkit-slider-thumb { transform: scale(1.25); }
	.narasi-rentang:focus-visible { outline: 2px solid rgba(255,255,255,.75); outline-offset: 3px; border-radius: 4px; }
</style>
@endpush

@push('scripts')
<script>
	// Pemutar video Narasi & Quotes (lihat narasi-video.blade.php). Tanpa Alpine
	// supaya tidak bergantung urutan init saat pindah halaman lewat wire:navigate.
	(function () {
		if (window.__narasiVideo) { window.__narasiVideo.pasang(); return; } // skrip dijalankan ulang oleh wire:navigate

		var YT = null;
		var api = null;
		function muatApi() {
			if (api) return api;
			api = new Promise(function (resolve) {
				if (window.YT && window.YT.Player) return resolve(window.YT);
				var lama = window.onYouTubeIframeAPIReady;
				window.onYouTubeIframeAPIReady = function () { if (lama) lama(); resolve(window.YT); };
				var s = document.createElement('script');
				s.src = 'https://www.youtube.com/iframe_api';
				document.head.appendChild(s);
			}).then(function (y) { YT = y; return y; });
			return api;
		}

		// Kebijakan autoplay browser: suara hanya boleh setelah pengunjung berinteraksi
		// (klik/ketuk/tombol keyboard) dengan halaman ini, atau situs ini. Diuji dengan
		// audio senyap 10 md di halaman induk; iframe YouTube (allow="autoplay") ikut izinnya.
		var SENYAP = 'data:audio/wav;base64,UklGRnQAAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YVAAAACAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgA==';
		function bolehBersuara() {
			if (navigator.userActivation && navigator.userActivation.hasBeenActive) return Promise.resolve(true);
			try {
				var a = new Audio(SENYAP);
				var p = a.play();
				if (!p) return Promise.resolve(false);
				return p.then(function () { a.pause(); return true; }, function () { return false; });
			} catch (e) {
				return Promise.resolve(false);
			}
		}

		// Suara yang ditahan browser dinyalakan pada interaksi pertama di mana saja.
		// isActive: pointerdown sentuh / geser layar belum dihitung interaksi oleh browser.
		var menunggu = [];
		var INTERAKSI = ['pointerdown', 'pointerup', 'touchend', 'keydown', 'click'];
		function saatInteraksi() {
			if (navigator.userActivation && !navigator.userActivation.isActive) return;
			INTERAKSI.forEach(function (n) { document.removeEventListener(n, saatInteraksi, true); });
			var daftar = menunggu;
			menunggu = [];
			daftar.forEach(function (f) { f(); });
		}
		function tungguInteraksi(f) {
			if (!menunggu.length) {
				INTERAKSI.forEach(function (n) { document.addEventListener(n, saatInteraksi, true); });
			}
			menunggu.push(f);
		}

		var sudah = new WeakSet(); // elemen (bukan atribut): HTML pulihan tombol back = elemen baru
		var aktif = [];

		function siapkan(el) {
			if (sudah.has(el)) return;
			sudah.add(el);
			// sisa pemutar dari HTML yang dipulihkan Livewire saat tombol back
			el.querySelectorAll('iframe, [data-target]').forEach(function (n) { n.remove(); });

			function cari(s) { return el.querySelector(s); }
			var id = el.dataset.narasiVideo;
			var label = el.dataset;
			var sampul = cari('[data-sampul]'), ikonPlay = cari('[data-ikon-play]');
			var lapisan = cari('[data-lapisan]'), jedaBesar = cari('[data-jeda-besar]'), ikonMemuat = cari('[data-memuat]');
			var kontrol = cari('[data-kontrol]'), progres = cari('[data-progres]'), waktu = cari('[data-waktu]');
			var tPutar = cari('[data-putar]'), tBisu = cari('[data-bisu]'), volume = cari('[data-volume]'), tLayar = cari('[data-layar-penuh]');

			var item = { player: null, hentikan: null };
			var wadah = null;
			var dibuat = false, memuat = false, tampil = false, bersuara = false, rusak = false;
			// Status suara dicatat sendiri: hanya kontrol kita yang mengubahnya (iframe tidak
			// menerima klik), dan isMuted() YouTube baru berubah sesaat setelah perintah.
			var senyap = true, vol = 100, bisuOtomatis = false, waktuSuara = 0;
			var menggeser = false, jamDetak = null, jamKontrol = null, jenisPointer = 'mouse';
			aktif.push(item);

			function pemutar() { return item.player && item.player.getPlayerState ? item.player : null; }
			function berputar() { var q = pemutar(); return !!q && q.getPlayerState() === YT.PlayerState.PLAYING; }
			function format(d) {
				d = Math.max(0, Math.floor(d || 0));
				var j = Math.floor(d / 3600), m = Math.floor(d % 3600 / 60), s = d % 60;
				return (j ? j + ':' + String(m).padStart(2, '0') : m) + ':' + String(s).padStart(2, '0');
			}
			function ikon(tombol, kelas, teks) {
				tombol.querySelector('i').className = 'fas ' + kelas;
				tombol.setAttribute('aria-label', teks);
				tombol.title = teks;
			}

			/* ---------- tampilan ---------- */

			function segarkanWaktu() {
				var q = pemutar();
				if (!q) return;
				var dur = q.getDuration() || 0;
				var kini = menggeser ? progres.value / 1000 * dur : (q.getCurrentTime() || 0);
				var isi = dur ? Math.min(100, kini / dur * 100) : 0;
				var muat = Math.max(isi, (q.getVideoLoadedFraction() || 0) * 100);
				if (!menggeser) progres.value = Math.round(isi * 10);
				progres.style.setProperty('--trek', 'linear-gradient(to right, var(--color-primary) 0 ' + isi + '%, rgba(255,255,255,.55) ' + isi + '% ' + muat + '%, rgba(255,255,255,.25) ' + muat + '% 100%)');
				progres.setAttribute('aria-valuetext', format(kini) + ' / ' + format(dur));
				waktu.textContent = format(kini) + ' / ' + format(dur);
			}

			function segarkanSuara() {
				ikon(tBisu, senyap ? 'fa-volume-xmark' : vol < 50 ? 'fa-volume-low' : 'fa-volume-high', senyap ? label.labelSuara : label.labelBisukan);
				var v = senyap ? 0 : vol;
				volume.value = v;
				volume.style.setProperty('--trek', 'linear-gradient(to right, #fff 0 ' + v + '%, rgba(255,255,255,.3) ' + v + '% 100%)');
			}

			function tunjukkanKontrol() {
				if (!tampil) return;
				kontrol.setAttribute('data-tampil', '');
				segarkanSuara();
				clearTimeout(jamKontrol);
				jamKontrol = setTimeout(sembunyikanKontrol, 2500);
			}

			// hanya selama berputar; tetap tampil saat kursor di atas bilah, sedang menggeser,
			// atau fokus keyboard ada di dalamnya
			function sembunyikanKontrol() {
				if (!berputar()) return;
				var fokus = kontrol.contains(document.activeElement) && document.activeElement.matches(':focus-visible');
				if (menggeser || fokus || kontrol.matches(':hover')) { jamKontrol = setTimeout(sembunyikanKontrol, 1500); return; }
				kontrol.removeAttribute('data-tampil');
				segarkanSuara();
			}

			function mulaiDetak() { if (!jamDetak) jamDetak = setInterval(segarkanWaktu, 250); segarkanWaktu(); }
			function hentikanDetak() { clearInterval(jamDetak); jamDetak = null; }
			item.hentikan = function () { hentikanDetak(); clearTimeout(jamKontrol); };

			function tampilkan() {
				tampil = true;
				memuat = false;
				ikonPlay.hidden = true;
				wadah.style.opacity = '1';
				lapisan.hidden = false;
				segarkanSuara();
			}

			// Video habis: tutup lagi dengan thumbnail, bukan layar "More videos" YouTube
			function selesai() {
				tampil = false;
				hentikanDetak();
				wadah.style.opacity = '0';
				[lapisan, jedaBesar, ikonMemuat].forEach(function (n) { n.hidden = true; });
				kontrol.removeAttribute('data-tampil');
				ikonPlay.hidden = false;
			}

			// Video tak bisa diputar di sini (mis. pemilik melarang embed): thumbnail
			// kembali jadi tautan ke YouTube
			function gagal() {
				selesai();
				rusak = true;
				memuat = false;
				if (wadah) wadah.remove();
			}

			/* ---------- suara ---------- */

			// YouTube menyalakan teks otomatis untuk video yang diputar bisu. Dipanggil
			// dari onApiChange: modul teks baru ada setelah video mulai dimuat.
			function matikanTeks(q) {
				try { q.setOption('captions', 'track', {}); } catch (e) {}
				try { q.unloadModule('captions'); q.unloadModule('cc'); } catch (e) {}
			}

			function aturSuara(nyala) {
				var q = pemutar();
				if (!q) return;
				if (nyala) {
					if (vol === 0) vol = 60;
					q.unMute();
					q.setVolume(vol);
					bisuOtomatis = false;
				} else {
					q.mute();
				}
				senyap = !nyala;
				segarkanSuara();
			}

			function nyalakanSuara() {
				waktuSuara = Date.now();
				aturSuara(true);
			}

			// suara ditahan browser: tetap bisu, suara menyusul saat ada interaksi
			function tungguSuara() {
				senyap = true;
				bisuOtomatis = true;
				segarkanSuara();
				tungguInteraksi(function () { if (bisuOtomatis) nyalakanSuara(); });
			}

			// Ketukan yang baru saja menyalakan suara (lewat tungguInteraksi, yang jalan
			// lebih dulu) jangan sampai ikut memutar/menjeda atau membisukan lagi.
			function baruDinyalakan() { return Date.now() - waktuSuara < 700; }

			/* ---------- kendali ---------- */

			function putarJeda() {
				var q = pemutar();
				if (!q) return;
				if (berputar()) q.pauseVideo(); else q.playVideo();
			}

			var bisaLayarPenuh = !!(el.requestFullscreen || el.webkitRequestFullscreen);
			tLayar.hidden = !bisaLayarPenuh; // mis. iPhone: tidak ada layar penuh untuk elemen
			function layarPenuh() {
				if (!bisaLayarPenuh) return;
				if (document.fullscreenElement || document.webkitFullscreenElement) {
					(document.exitFullscreen || document.webkitExitFullscreen).call(document);
				} else {
					(el.requestFullscreen || el.webkitRequestFullscreen).call(el);
				}
			}
			function saatLayarPenuh() {
				var aktifLayar = (document.fullscreenElement || document.webkitFullscreenElement) === el;
				ikon(tLayar, aktifLayar ? 'fa-compress' : 'fa-expand', aktifLayar ? label.labelKeluar : label.labelLayar);
			}
			document.addEventListener('fullscreenchange', saatLayarPenuh);
			document.addEventListener('webkitfullscreenchange', saatLayarPenuh);
			var hentikanLama = item.hentikan;
			item.hentikan = function () {
				hentikanLama();
				document.removeEventListener('fullscreenchange', saatLayarPenuh);
				document.removeEventListener('webkitfullscreenchange', saatLayarPenuh);
			};

			/* ---------- YouTube ---------- */

			function saatStatus(e) {
				var s = e.data, S = YT.PlayerState;
				ikonMemuat.hidden = !(s === S.BUFFERING && (tampil || memuat));
				if (s === S.PLAYING) {
					// Tampil begitu berjalan (thumbnail hanya menutupi layar hitam selama memuat).
					// Ikon jeda YouTube di tengah ±3 detik awal sengaja dibiarkan: ikon itu tidak
					// bisa dipotong/dimatikan, dan menyembunyikannya berarti menunggu ±4 detik.
					if (memuat) mulaiTampil(e.target);
					ikon(tPutar, 'fa-pause', label.labelJeda);
					jedaBesar.hidden = true;
					mulaiDetak();
					if (kontrol.hasAttribute('data-tampil')) tunjukkanKontrol(); // jadwalkan hilang lagi
				} else if (s === S.PAUSED) {
					ikon(tPutar, 'fa-play', label.labelPutar);
					hentikanDetak();
					segarkanWaktu();
					if (tampil) { jedaBesar.hidden = false; tunjukkanKontrol(); }
				} else if (s === S.ENDED) {
					ikon(tPutar, 'fa-play', label.labelPutar);
					selesai();
				}
			}

			// Video mulai berjalan: tampilkan (thumbnail menutupi layar hitam selama
			// memuat), lalu nyalakan suara bila browser mengizinkan.
			function mulaiTampil(q) {
				tampilkan();
				if (!bersuara) return tungguSuara();
				aturSuara(true);
				// jaga-jaga: browser (mis. Safari) tetap menolak suara di iframe
				setTimeout(function () {
					var s = q.getPlayerState();
					if (s !== YT.PlayerState.PLAYING && s !== YT.PlayerState.BUFFERING) { q.mute(); q.playVideo(); tungguSuara(); }
					else if (q.isMuted()) tungguSuara();
				}, 1500);
			}

			// dariKlik: pengunjung mengetuk thumbnail, jadi langsung bersuara
			function buat(dariKlik) {
				if (dibuat) return;
				dibuat = true;
				memuat = true;
				ikonPlay.hidden = true;
				if (dariKlik) ikonMemuat.hidden = false;
				// UI YouTube (judul, "More videos", logo) tidak bisa dimatikan lewat
				// parameter: iframe dibuat 3x tinggi kotak dan digeser ke atas. YouTube
				// menaruh video 16:9 di tengah iframe, tepat mengisi kotak, sedangkan UI-nya
				// di tepi atas/bawah iframe sehingga terpotong (trik yang sama dipakai Plyr).
				wadah = document.createElement('div');
				wadah.dataset.target = '';
				wadah.className = 'pointer-events-none absolute inset-x-0 transition-opacity duration-500';
				wadah.style.top = '-100%';
				wadah.style.height = '300%';
				wadah.style.opacity = '0';
				var target = document.createElement('div');
				wadah.appendChild(target);
				el.insertBefore(wadah, lapisan);
				// lama tak kunjung jalan (jaringan lambat/terblokir): tampilkan tombol play
				setTimeout(function () { if (memuat && !rusak) { ikonMemuat.hidden = true; ikonPlay.hidden = false; } }, 15000);

				var izin = dariKlik ? Promise.resolve(true) : bolehBersuara();
				Promise.all([muatApi(), izin]).then(function (hasil) {
					if (!el.isConnected || rusak) return;
					bersuara = hasil[1];
					senyap = !dariKlik;
					item.player = new YT.Player(target, {
						videoId: id,
						width: '100%',
						height: '100%',
						// tanpa kontrol & keyboard YouTube: semua lewat kontrol sendiri.
						// Mulai bisu kecuali diklik: hanya autoplay bisu yang pasti diizinkan.
						playerVars: { autoplay: 1, mute: dariKlik ? 0 : 1, controls: 0, disablekb: 1, fs: 0, rel: 0, iv_load_policy: 3, playsinline: 1 },
						events: {
							onReady: function (e) {
								var q = e.target;
								if (dariKlik) q.unMute(); else q.mute();
								q.setVolume(vol);
								q.playVideo();
								segarkanWaktu();
							},
							onStateChange: saatStatus,
							onApiChange: function (e) { if (!dariKlik) matikanTeks(e.target); },
							onError: gagal,
						},
					});
				});
			}

			/* ---------- interaksi ---------- */

			sampul.addEventListener('click', function (ev) {
				if (rusak) return; // biarkan tautan membuka YouTube
				ev.preventDefault();
				if (!dibuat) return buat(true);
				var q = pemutar();
				if (!q) return; // masih memuat
				// thumbnail diketuk (saat memuat atau setelah video habis): putar
				// dari awal dengan suara, karena ketukan ini sudah interaksi pengunjung
				q.seekTo(0, true);
				q.playVideo();
				tampilkan();
				nyalakanSuara();
			});

			lapisan.addEventListener('pointerdown', function (e) { jenisPointer = e.pointerType; });
			lapisan.addEventListener('click', function () {
				// layar sentuh: ketukan pertama memunculkan kontrol, berikutnya putar/jeda
				var cukupTunjukkan = baruDinyalakan() || (jenisPointer !== 'mouse' && !kontrol.hasAttribute('data-tampil'));
				if (!cukupTunjukkan) putarJeda();
				tunjukkanKontrol();
			});
			lapisan.addEventListener('dblclick', function () { if (jenisPointer === 'mouse') layarPenuh(); });

			el.addEventListener('pointermove', function (e) { if (e.pointerType === 'mouse') tunjukkanKontrol(); });
			el.addEventListener('mouseleave', function () {
				if (!berputar()) return;
				clearTimeout(jamKontrol);
				jamKontrol = setTimeout(sembunyikanKontrol, 600);
			});
			kontrol.addEventListener('focusin', tunjukkanKontrol);

			tPutar.addEventListener('click', putarJeda);
			tBisu.addEventListener('click', function () { if (!baruDinyalakan()) aturSuara(senyap); });
			tLayar.addEventListener('click', layarPenuh);

			progres.addEventListener('input', function () { menggeser = true; segarkanWaktu(); tunjukkanKontrol(); });
			progres.addEventListener('change', function () {
				var q = pemutar();
				if (q) q.seekTo(progres.value / 1000 * (q.getDuration() || 0), true);
				menggeser = false;
				segarkanWaktu();
			});

			volume.addEventListener('input', function () {
				var q = pemutar();
				if (!q) return;
				vol = +volume.value;
				if (vol === 0) {
					q.mute();
					senyap = true;
				} else {
					q.setVolume(vol);
					if (senyap) { q.unMute(); senyap = false; bisuOtomatis = false; }
				}
				segarkanSuara();
				tunjukkanKontrol();
			});

			// pintasan keyboard selama fokus di dalam pemutar (gaya YouTube)
			el.addEventListener('keydown', function (e) {
				if (!tampil || e.target === progres || e.target === volume || e.ctrlKey || e.metaKey || e.altKey) return;
				var k = e.key.toLowerCase();
				var q = pemutar();
				if (k === 'k') putarJeda();
				else if (k === 'm') aturSuara(senyap);
				else if (k === 'f') layarPenuh();
				else if ((k === 'arrowleft' || k === 'arrowright') && q) {
					q.seekTo(Math.max(0, q.getCurrentTime() + (k === 'arrowright' ? 5 : -5)), true);
					segarkanWaktu();
				} else return;
				e.preventDefault();
				tunjukkanKontrol();
			});

			// putar otomatis: langsung saat halaman dibuka, tanpa menunggu bagian ini terlihat
			if (el.dataset.autoplay === '1') buat(false);
		}

		function pasang() {
			document.querySelectorAll('[data-narasi-video]').forEach(siapkan);
		}

		function bersihkan() {
			menunggu = [];
			INTERAKSI.forEach(function (n) { document.removeEventListener(n, saatInteraksi, true); });
			aktif.forEach(function (i) {
				if (i.hentikan) i.hentikan();
				try { if (i.player && i.player.destroy) i.player.destroy(); } catch (e) {}
			});
			aktif = [];
		}

		window.__narasiVideo = { pasang: pasang };
		document.addEventListener('livewire:navigating', bersihkan);
		document.addEventListener('livewire:navigated', pasang);
		pasang();
	})();
</script>
@endpush
