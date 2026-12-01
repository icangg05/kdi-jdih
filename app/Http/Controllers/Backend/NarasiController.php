<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Narasi;
use App\Services\NarasiVideo;
use Illuminate\Http\Request;

class NarasiController extends Controller
{
	public function edit($id = 1)
	{
		$title = 'Edit Data Narasi';
		$data = Narasi::findOrFail($id);
		$video = NarasiVideo::pengaturan((string) $data->text);

		return view('backend.narasi-form', compact(
			'title',
			'data',
			'video',
		));
	}


	public function update(Request $request, $id)
	{
		$data = Narasi::findOrFail($id);

		// Pengaturan video bukan kolom: disimpan di iframe video itu sendiri
		$field = ['video_otomatis', 'video_lebar', 'video_posisi'];
		$input = $request->except('_token', '_method', 'auto_translate', ...$field);
		$input['text'] = NarasiVideo::normalize((string) $request->input('text'), [
			'otomatis' => $request->boolean('video_otomatis', true),
			'lebar'    => $request->input('video_lebar', 100),
			'posisi'   => $request->input('video_posisi', 'tengah'),
		]);

		$data->update($input);

		if ($request->boolean('auto_translate')) {
			app(\App\Services\AutoTranslateService::class)->apply($data, ['text']);
		}

		return redirect()->route('backend.narasi.edit')->with('success', 'Data narasi berhasil diupdate');
	}
}
