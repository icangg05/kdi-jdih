<x-layouts.backend :title="$title" :listNav="[['label' => $title]]">

@push('link')
<style>
    /* ── Scoped ke halaman form ini (selaras .peng-form / .ber-form) ── */
    .nar-form { --ink:#1f2328; --muted:#6b7075; --soft:#8b9096; --accent:#c0392b; --line:#e7e4df; max-width:960px; }

    .nar-form .box.box-solid { border:1px solid var(--line); border-top:3px solid var(--accent); border-radius:9px; box-shadow:0 1px 2px rgba(31,35,40,.05); background:#fff; margin-bottom:18px; }
    .nar-form .box.box-solid > .box-header { background:#fff; color:var(--ink); border-bottom:1px solid var(--line); padding:15px 20px; display:flex; align-items:center; gap:11px; border-radius:9px 9px 0 0; }
    .nar-form .box.box-solid > .box-header::before { content:''; width:4px; height:16px; background:var(--accent); border-radius:2px; flex:none; }
    .nar-form .box.box-solid > .box-header b { font-size:14.5px; font-weight:600; letter-spacing:-.01em; color:var(--ink); }
    .nar-form .box.box-solid > .box-body { padding:20px 22px 6px; }

    /* Catatan */
    .nar-form .note { background:#faf9f7; border:1px solid var(--line); border-radius:7px; padding:11px 14px; font-size:12.5px; color:var(--muted); line-height:1.6; margin-bottom:18px; display:flex; gap:9px; }
    .nar-form .note i { color:var(--accent); margin-top:2px; }

    .nar-form .control-label { color:var(--muted); font-weight:600; font-size:13px; }
    .nar-form .form-control { border-color:#dcd9d3; box-shadow:none; border-radius:6px; transition:border-color .14s ease, box-shadow .14s ease; }
    .nar-form .form-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(192,57,43,.10); }
    .nar-form .form-group { margin-bottom:16px; }
    .nar-form input[type="checkbox"] { margin-right:5px; }
    .nar-form .help-block { font-size:12px; color:var(--soft); }
    .nar-form .nar-radio { display:flex; flex-wrap:wrap; gap:8px 22px; padding-top:7px; }
    .nar-form .nar-radio label { font-weight:normal; cursor:pointer; margin:0; color:var(--ink); }
    .nar-form .nar-radio input { margin-right:5px; accent-color:var(--accent); }
    .nar-form .nar-hint { color:var(--soft); }
    .nar-form .nar-lebar { display:flex; align-items:center; gap:12px; padding-top:7px; }
    .nar-form .nar-lebar input { flex:1; max-width:280px; accent-color:var(--accent); }
    .nar-form .nar-lebar output { min-width:3.2em; font-variant-numeric:tabular-nums; font-weight:600; color:var(--ink); }

    .nar-form .box-footer { background:transparent; border-top:1px solid var(--line); padding:15px 22px; }
    .nar-form .btn-flat { border-radius:6px; padding:9px 20px; font-weight:600; }
    .nar-form .btn-success.btn-flat { background:var(--accent); border-color:var(--accent); }
    .nar-form .btn-success.btn-flat:hover, .nar-form .btn-success.btn-flat:focus { background:#a5271b; border-color:#a5271b; }
</style>
@endpush

	<div class="box-body no-padding">
		<div class="section nar-form">
			<form class="form-horizontal"
				action="{{ route('backend.narasi.update', $data->id) }}"
				method="POST" enctype="multipart/form-data">
				@csrf
				@method('PATCH')

				<div class="box box-primary box-solid">
					<div class="box-header with-border">
						<b>{{ $title }}</b>
					</div>
					<div class="box-body">

						<div class="note">
							<i class="fa fa-info-circle"></i>
							<span>Narasi &amp; kutipan ini tampil di halaman depan situs. Perubahan langsung berlaku setelah disimpan.<br>
								Untuk menambah video, klik tombol <i class="fa fa-film"></i> di editor lalu tempel link YouTube.
								Lebar, posisi &amp; putar otomatis diatur di bawah editor (putar otomatis hanya untuk video pertama).
								Centang <b>Terjemahkan otomatis</b> agar video juga tampil di versi Inggris, Mandarin &amp; Korea.</span>
						</div>

						<x-backend.input.editor-quill
							label="Narasi & Qoute"
							key="text"
							:value="$data->text ?? ''"
							:video="true"
							required
							placeholder="Tulis isi narasi..." />

						<div class="form-group">
							<label class="control-label col-sm-2" for="video_lebar">Lebar video</label>
							<div class="col-sm-8">
								<div class="nar-lebar">
									<input type="range" id="video_lebar" name="video_lebar" min="20" max="100" step="5"
										value="{{ old('video_lebar', $video['lebar']) }}">
									<output for="video_lebar">{{ old('video_lebar', $video['lebar']) }}%</output>
								</div>
								<p class="help-block">Relatif terhadap lebar teks narasi. Di layar HP video selalu selebar layar.</p>
							</div>
						</div>

						<div class="form-group">
							<label class="control-label col-sm-2">Posisi video</label>
							<div class="col-sm-8">
								<div class="nar-radio">
									@foreach (['kiri' => 'Rata kiri', 'tengah' => 'Tengah', 'kanan' => 'Rata kanan'] as $nilai => $teks)
										<label>
											<input type="radio" name="video_posisi" value="{{ $nilai }}" @checked(old('video_posisi', $video['posisi']) === $nilai)>
											{{ $teks }}
										</label>
									@endforeach
								</div>
								<p class="help-block">Perataan teks paragraf (termasuk rata kiri-kanan) diatur lewat tombol perataan di toolbar editor.</p>
							</div>
						</div>

						<div class="form-group">
							<label class="control-label col-sm-2">Putar otomatis</label>
							<div class="col-sm-8">
								<div class="nar-radio">
									<label>
										<input type="radio" name="video_otomatis" value="1" @checked(old('video_otomatis', $video['otomatis']))>
										Ya, langsung diputar saat halaman dibuka
									</label>
									<label>
										<input type="radio" name="video_otomatis" value="0" @checked(! old('video_otomatis', $video['otomatis']))>
										Tidak, pengunjung menekan tombol putar
									</label>
								</div>
								<p class="help-block">
									Browser tidak mengizinkan video langsung bersuara sebelum pengunjung berinteraksi dengan halaman.
									Jika ditahan, video mulai tanpa suara, lalu suaranya menyala saat pengunjung mengetuk video
									atau di mana saja pada halaman.
								</p>
							</div>
						</div>

						@include('backend.partials.auto-translate-checkbox')
					</div>
					<div class="box-footer">
						<button type="submit" class="btn btn-success btn-flat">
							<i class="fa fa-save"></i> Simpan
						</button>
					</div>
				</div>
			</form>
		</div>
	</div>

@push('script')
<script>
	(function () {
		// Pratinjau lebar & posisi video di editor lewat variabel CSS pada wadah editor
		// (bukan atribut iframe: iframe ikut tersimpan apa adanya ke isi narasi).
		var editor = document.getElementById('text-editor');
		var lebar = document.getElementById('video_lebar');
		var keluaran = document.querySelector('output[for="video_lebar"]');
		var margin = { kiri: ['0', 'auto'], tengah: ['auto', 'auto'], kanan: ['auto', '0'] };
		function segarkanVideo() {
			var posisi = document.querySelector('input[name="video_posisi"]:checked');
			var m = margin[posisi ? posisi.value : 'tengah'];
			keluaran.textContent = lebar.value + '%';
			editor.style.setProperty('--lebar-video', lebar.value + '%');
			editor.style.setProperty('--video-ml', m[0]);
			editor.style.setProperty('--video-mr', m[1]);
		}
		lebar.addEventListener('input', segarkanVideo);
		document.querySelectorAll('input[name="video_posisi"]').forEach(function (r) { r.addEventListener('change', segarkanVideo); });
		segarkanVideo();
	})();
</script>
@endpush
</x-layouts.backend>
