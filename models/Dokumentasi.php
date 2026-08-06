<?php
/**
 * Model Dokumentasi Kegiatan.
 */
class Dokumentasi extends Model
{
    protected $table = 'dokumentasi';
    protected $fillable = ['nama_kegiatan', 'deskripsi', 'tanggal'];
    protected $searchable = ['nama_kegiatan', 'deskripsi'];

    public function fotos($dokumentasiId)
    {
        return (new DokumentasiFoto())->where(['dokumentasi_id' => $dokumentasiId], 'id ASC');
    }

    public function videos($dokumentasiId)
    {
        return (new DokumentasiVideo())->where(['dokumentasi_id' => $dokumentasiId], 'id ASC');
    }
}
