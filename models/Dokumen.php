<?php
/**
 * Model Proposal & LPJ.
 */
class Dokumen extends Model
{
    protected $table = 'dokumen';
    protected $fillable = ['nama_kegiatan', 'jenis', 'file', 'status'];
    protected $searchable = ['nama_kegiatan', 'jenis', 'status'];

    public function countJenis($jenis)
    {
        return $this->countWhere("jenis = ?", [$jenis]);
    }
}
