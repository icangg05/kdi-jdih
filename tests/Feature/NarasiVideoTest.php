<?php

namespace Tests\Feature;

use App\Services\NarasiVideo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Auth\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

// Video YouTube dari editor Narasi & Quotes: disimpan di kolom `text`, tanpa kolom tambahan.
class NarasiVideoTest extends TestCase
{
  protected function setUp(): void
  {
    parent::setUp();

    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
    DB::purge('sqlite');

    // Skema persis tabel legacy: tidak ada kolom pengaturan video.
    Schema::create('narasi', function (Blueprint $t) {
      $t->id();
      $t->text('text');
      $t->text('translations')->nullable();
    });
    DB::table('narasi')->insert(['id' => 1, 'text' => '<p>lama</p>']);

    $this->actingAs(new User());
    $this->withoutMiddleware(ValidateCsrfToken::class); // APP_ENV Docker bukan 'testing'
  }

  private function iframe(string $src, string $attr = ''): string
  {
    return '<iframe class="ql-video" frameborder="0" allowfullscreen="true"' . $attr . ' src="' . $src . '"></iframe>';
  }

  public function test_youtube_id_dari_berbagai_bentuk_tautan(): void
  {
    $this->assertSame('dQw4w9WgXcQ', NarasiVideo::youtubeId('https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10'));
    $this->assertSame('dQw4w9WgXcQ', NarasiVideo::youtubeId('https://www.youtube.com/watch?v=dQw4w9WgXcQ&amp;t=10'));
    $this->assertSame('dQw4w9WgXcQ', NarasiVideo::youtubeId('https://youtu.be/dQw4w9WgXcQ'));
    $this->assertSame('dQw4w9WgXcQ', NarasiVideo::youtubeId('https://www.youtube.com/embed/dQw4w9WgXcQ?showinfo=0'));
    $this->assertSame('dQw4w9WgXcQ', NarasiVideo::youtubeId('https://www.youtube.com/shorts/dQw4w9WgXcQ'));
    $this->assertSame('dQw4w9WgXcQ', NarasiVideo::youtubeId('dQw4w9WgXcQ'));
    $this->assertNull(NarasiVideo::youtubeId('https://player.vimeo.com/video/12345678901/'));
    $this->assertNull(NarasiVideo::youtubeId('https://example.com/embed/dQw4w9WgXcQ'));
  }

  public function test_normalize_menyimpan_pengaturan_di_iframe(): void
  {
    $html = '<p>a</p>' . $this->iframe('https://www.youtube.com/embed/dQw4w9WgXcQ?showinfo=0', ' width="300" height="150"')
      . $this->iframe('https://www.youtube.com/shorts/abcdefghijk');

    $a = NarasiVideo::normalize($html, ['otomatis' => true, 'lebar' => 70, 'posisi' => 'kanan']);
    $this->assertStringContainsString('src="https://www.youtube.com/embed/dQw4w9WgXcQ"', $a);
    $this->assertStringContainsString('src="https://www.youtube.com/embed/abcdefghijk"', $a);
    $this->assertStringStartsWith('<p>a</p><iframe width="70%" data-posisi="kanan" class="ql-video"', $a);
    $this->assertStringNotContainsString('height=', $a);
    $this->assertSame(['otomatis' => true, 'lebar' => 70, 'posisi' => 'kanan'], NarasiVideo::pengaturan($a));

    // disimpan ulang dengan pengaturan lain: diganti, tidak menumpuk
    $b = NarasiVideo::normalize($a, ['otomatis' => false, 'lebar' => 100, 'posisi' => 'kiri']);
    $this->assertStringContainsString('src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=0"', $b);
    $this->assertSame(2, substr_count($b, 'width='));
    $this->assertSame(2, substr_count($b, 'data-posisi='));
    $this->assertSame(['otomatis' => false, 'lebar' => 100, 'posisi' => 'kiri'], NarasiVideo::pengaturan($b));

    // mute=1 dari versi sebelumnya (opsi suara sudah dihapus) ikut dibuang
    $lama = NarasiVideo::normalize($this->iframe('https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=0&amp;mute=1'), ['otomatis' => false]);
    $this->assertStringContainsString('src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=0"', $lama);
  }

  public function test_nilai_tidak_sah_dikembalikan_ke_batas(): void
  {
    $html = NarasiVideo::normalize($this->iframe('https://youtu.be/dQw4w9WgXcQ'), ['lebar' => '5', 'posisi' => '"><script>']);
    $this->assertSame(20, NarasiVideo::pengaturan($html)['lebar']);
    $this->assertSame('tengah', NarasiVideo::pengaturan($html)['posisi']);
    $this->assertStringNotContainsString('<script', $html);
    $this->assertSame(100, NarasiVideo::pengaturan(NarasiVideo::normalize($html, ['lebar' => 999]))['lebar']);
  }

  public function test_bawaan_tanpa_video_dan_iframe_bukan_youtube(): void
  {
    $this->assertSame(NarasiVideo::BAWAAN, NarasiVideo::pengaturan('<p>tanpa video</p>'));

    $vimeo = $this->iframe('https://player.vimeo.com/video/123456/');
    $this->assertSame($vimeo, NarasiVideo::normalize($vimeo, ['otomatis' => false]));
    $this->assertSame($vimeo, NarasiVideo::render($vimeo, NarasiVideo::BAWAAN));
    $this->assertSame(NarasiVideo::BAWAAN, NarasiVideo::pengaturan($vimeo));
  }

  public function test_render_mengganti_iframe_dan_hanya_video_pertama_autoplay(): void
  {
    $isi = '<p>teks</p>' . $this->iframe('https://www.youtube.com/embed/dQw4w9WgXcQ?mute=1')
      . $this->iframe('https://www.youtube.com/embed/abcdefghijk?mute=1');

    $html = NarasiVideo::render($isi, ['otomatis' => true, 'lebar' => 60, 'posisi' => 'kiri']);
    $this->assertStringNotContainsString('<iframe', $html);
    $this->assertStringContainsString('<p>teks</p>', $html);
    $this->assertMatchesRegularExpression('/data-narasi-video="dQw4w9WgXcQ"\s+data-autoplay="1"/', $html);
    $this->assertMatchesRegularExpression('/data-narasi-video="abcdefghijk"\s+data-autoplay="0"/', $html);
    $this->assertStringContainsString('style="--lebar-video: 60%"', $html);
    $this->assertStringContainsString(' mr-auto ', $html);
    $this->assertStringContainsString('img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $html);

    // tidak otomatis: tidak ada yang autoplay
    $this->assertStringNotContainsString('data-autoplay="1"', NarasiVideo::render($isi, ['otomatis' => false]));
  }

  public function test_simpan_dari_form_menyimpan_pengaturan(): void
  {
    $text = '<p>narasi</p>' . $this->iframe('https://www.youtube.com/embed/dQw4w9WgXcQ?showinfo=0');

    $this->patch(route('backend.narasi.update', 1), [
      'text' => $text, 'video_otomatis' => '1', 'video_lebar' => '75', 'video_posisi' => 'tengah',
    ])->assertRedirect(route('backend.narasi.edit'));
    $tersimpan = DB::table('narasi')->value('text');
    $this->assertStringContainsString('src="https://www.youtube.com/embed/dQw4w9WgXcQ"', $tersimpan);
    $this->assertSame(['otomatis' => true, 'lebar' => 75, 'posisi' => 'tengah'], NarasiVideo::pengaturan($tersimpan));

    $this->patch(route('backend.narasi.update', 1), [
      'text' => $tersimpan, 'video_otomatis' => '0', 'video_lebar' => '50', 'video_posisi' => 'kanan',
    ])->assertRedirect(route('backend.narasi.edit'));
    $this->assertSame(
      ['otomatis' => false, 'lebar' => 50, 'posisi' => 'kanan'],
      NarasiVideo::pengaturan(DB::table('narasi')->value('text')),
    );
  }

  public function test_form_edit_menampilkan_pengaturan_tersimpan(): void
  {
    DB::table('narasi')->update(['text' => $this->iframe('https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=0', ' width="60%" data-posisi="kanan"')]);

    // header layout admin menautkan ke profil user (butuh id)
    $this->actingAs((new User())->forceFill(['id' => 1, 'name' => 'Admin', 'email' => 'admin@example.test']));
    $this->get(route('backend.narasi.edit'))
      ->assertOk()
      ->assertSee('class="ql-video"', false)
      ->assertSee('name="video_otomatis" value="0" checked', false)
      ->assertDontSee('name="video_suara"', false)
      ->assertSee('name="video_posisi" value="kanan" checked', false)
      ->assertSee('<output for="video_lebar">60%</output>', false);
  }
}
