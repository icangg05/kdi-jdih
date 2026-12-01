<?php

namespace App\Services;

/**
 * Video YouTube yang disisipkan lewat editor Quill di Narasi & Quotes.
 *
 * Video tersimpan sebagai <iframe class="ql-video" ...> di kolom `text` (tanpa
 * kolom tambahan). Pengaturannya ikut di iframe itu sendiri:
 *   - src `autoplay=0`  = tidak diputar otomatis (tanpa param = diputar otomatis)
 *   - `width="70%"`     = lebar video relatif terhadap lebar teks narasi
 *   - `data-posisi`     = kiri | tengah | kanan
 * Suara tidak diatur: video selalu mencoba bersuara; bila browser menahannya,
 * video jalan tanpa suara sampai pengunjung berinteraksi (lihat pejabat-section).
 * Param src juga dimengerti YouTube, jadi pratinjau di editor ikut patuh. Quill
 * membuang data-posisi saat isi disunting, tetapi normalize() memasangnya lagi
 * dari form di setiap simpan.
 */
class NarasiVideo
{
    public const POSISI = ['kiri', 'tengah', 'kanan'];

    /** Pengaturan bawaan (juga dipakai form selama belum ada video). */
    public const BAWAAN = ['otomatis' => true, 'lebar' => 100, 'posisi' => 'tengah'];

    /** Iframe utuh; grup 1 = tanda kutip, grup 2 = isi src. */
    private const IFRAME = '/<iframe\b[^>]*?\bsrc\s*=\s*(["\'])(.*?)\1[^>]*>\s*<\/iframe>/is';

    /**
     * ID video (11 karakter) dari ID polos atau tautan YouTube
     * (watch?v=, youtu.be/, embed/, shorts/). Sama dengan youtubeId() di app Flutter.
     */
    public static function youtubeId(string $url): ?string
    {
        $url = trim(html_entity_decode($url));
        if (! preg_match('~^[A-Za-z0-9_-]{11}$~', $url) && ! preg_match('~(youtube(-nocookie)?\.com|youtu\.be)/~i', $url)) {
            return null; // bukan YouTube (mis. Vimeo)
        }

        return preg_match('~(?:^|v=|youtu\.be/|embed/|shorts/)([A-Za-z0-9_-]{11})(?=$|[?&#/])~', $url, $m) ? $m[1] : null;
    }

    /**
     * Tulis ulang setiap iframe YouTube: src jadi embed/ID beserta param pemutaran,
     * lalu lebar & posisi. Iframe non-YouTube tidak disentuh.
     *
     * @param  array{otomatis?: bool, lebar?: int|string, posisi?: string}  $atur
     */
    public static function normalize(string $html, array $atur): string
    {
        $atur = self::bersihkan($atur);
        // param lama lain (mis. mute=1 dari versi sebelumnya) ikut dibuang
        $query = $atur['otomatis'] ? '' : '?autoplay=0';

        return preg_replace_callback(self::IFRAME, function ($m) use ($query, $atur) {
            $id = self::youtubeId($m[2]);
            if (! $id) {
                return $m[0];
            }
            $tag = str_replace($m[1] . $m[2] . $m[1], $m[1] . "https://www.youtube.com/embed/{$id}{$query}" . $m[1], $m[0]);
            // atribut lama diganti, bukan ditumpuk
            $tag = preg_replace('/\s(?:width|height|data-posisi)\s*=\s*(["\']).*?\1/i', '', $tag);

            return preg_replace('/^<iframe\b/i', "<iframe width=\"{$atur['lebar']}%\" data-posisi=\"{$atur['posisi']}\"", $tag, 1);
        }, $html) ?? $html;
    }

    /**
     * Pengaturan dari iframe YouTube pertama; bawaan bila belum ada video.
     *
     * @return array{otomatis: bool, lebar: int, posisi: string}
     */
    public static function pengaturan(string $html): array
    {
        preg_match_all(self::IFRAME, $html, $semua, PREG_SET_ORDER);
        foreach ($semua as $m) {
            if (! self::youtubeId($m[2])) {
                continue;
            }
            $src = html_entity_decode($m[2]);
            preg_match('/\swidth\s*=\s*["\']?(\d+)/i', $m[0], $lebar);
            preg_match('/\sdata-posisi\s*=\s*["\']?([a-z]+)/i', $m[0], $posisi);

            return self::bersihkan([
                'otomatis' => ! preg_match('~[?&]autoplay=0(?!\d)~', $src),
                'lebar'    => $lebar[1] ?? 100,
                'posisi'   => $posisi[1] ?? 'tengah',
            ]);
        }

        return self::BAWAAN;
    }

    /**
     * Ganti iframe YouTube dengan pemutar halaman depan (thumbnail sampai YouTube
     * siap). Hanya video pertama yang boleh diputar otomatis.
     *
     * @param  array{otomatis?: bool, lebar?: int|string, posisi?: string}  $atur
     */
    public static function render(string $html, array $atur): string
    {
        $atur = self::bersihkan($atur);
        $pertama = true;

        return preg_replace_callback(self::IFRAME, function ($m) use ($atur, &$pertama) {
            $id = self::youtubeId($m[2]);
            if (! $id) {
                return $m[0];
            }
            $out = view('components.frontend.narasi-video', [
                'id'       => $id,
                'autoplay' => $atur['otomatis'] && $pertama,
                'lebar'    => $atur['lebar'],
                'posisi'   => $atur['posisi'],
            ])->render();
            $pertama = false;

            return $out;
        }, $html) ?? $html;
    }

    /** Lengkapi dengan bawaan dan jaga nilainya tetap sah (lebar 20–100, posisi dikenal). */
    private static function bersihkan(array $atur): array
    {
        $atur += self::BAWAAN;

        return [
            'otomatis' => (bool) $atur['otomatis'],
            'lebar'    => max(20, min(100, (int) $atur['lebar'] ?: 100)),
            'posisi'   => in_array($atur['posisi'], self::POSISI, true) ? $atur['posisi'] : 'tengah',
        ];
    }
}
