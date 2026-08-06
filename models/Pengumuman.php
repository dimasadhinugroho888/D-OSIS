<?php
/**
 * Model Pengumuman.
 */
class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $fillable = ['judul', 'isi', 'lampiran', 'tanggal_publikasi'];
    protected $searchable = ['judul', 'isi'];

    public function terbaru($limit = 5)
    {
        return $this->query("SELECT * FROM pengumuman ORDER BY tanggal_publikasi DESC, id DESC LIMIT {$limit}");
    }
}
