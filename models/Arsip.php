<?php
/**
 * Model Arsip.
 */
class Arsip extends Model
{
    protected $table = 'arsip';
    protected $fillable = ['judul', 'kategori', 'file', 'keterangan'];
    protected $searchable = ['judul', 'kategori', 'keterangan'];

    public function kategoriList()
    {
        return $this->query("SELECT DISTINCT kategori FROM arsip ORDER BY kategori");
    }
}
