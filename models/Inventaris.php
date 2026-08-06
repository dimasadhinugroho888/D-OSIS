<?php
/**
 * Model Inventaris.
 */
class Inventaris extends Model
{
    protected $table = 'inventaris';
    protected $fillable = [
        'nama_barang', 'kategori', 'jumlah', 'kondisi',
        'lokasi_penyimpanan', 'tanggal_pembelian', 'foto', 'keterangan',
    ];
    protected $searchable = ['nama_barang', 'kategori', 'kondisi', 'lokasi_penyimpanan'];

    public function totalBarang()
    {
        return $this->sum('jumlah');
    }
}
