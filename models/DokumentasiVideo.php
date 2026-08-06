<?php
/**
 * Model Video Dokumentasi (link eksternal).
 */
class DokumentasiVideo extends Model
{
    protected $table = 'dokumentasi_video';
    protected $fillable = ['dokumentasi_id', 'judul', 'link', 'tipe'];
    protected $timestamps = false;

    /**
     * Ubah link YouTube menjadi format embed.
     */
    public static function embedUrl($link)
    {
        $link = trim($link);

        $patterns = [
            '#(?:youtube\.com/watch\?v=|youtu\.be/)([a-zA-Z0-9_-]{11})#',
            '#(?:youtube\.com/embed/)([a-zA-Z0-9_-]{11})#',
            '#(?:youtube\.com/shorts/)([a-zA-Z0-9_-]{11})#',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $link, $m)) {
                return 'https://www.youtube.com/embed/' . $m[1];
            }
        }

        return null;
    }

    public static function detectType($link)
    {
        $link = strtolower(trim($link));
        if (str_contains($link, 'youtube.com') || str_contains($link, 'youtu.be')) return 'YouTube';
        if (str_contains($link, 'drive.google.com')) return 'Google Drive';
        if (str_contains($link, 'vimeo.com')) return 'Vimeo';
        return 'Lainnya';
    }
}
