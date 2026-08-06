<?php
/**
 * Model Foto Dokumentasi.
 */
class DokumentasiFoto extends Model
{
    protected $table = 'dokumentasi_foto';
    protected $fillable = ['dokumentasi_id', 'file'];
    protected $timestamps = false;
}
