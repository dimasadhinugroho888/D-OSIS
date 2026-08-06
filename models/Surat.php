<?php
/**
 * Model Surat (Masuk & Keluar).
 */
class Surat extends Model
{
    protected $table = 'surat';
    protected $fillable = ['jenis', 'nomor_surat', 'asal_tujuan', 'perihal', 'tanggal', 'file'];
    protected $searchable = ['nomor_surat', 'asal_tujuan', 'perihal'];

    public function countJenis($jenis)
    {
        return $this->countWhere("jenis = ?", [$jenis]);
    }

    public function lastNomor($tahun, $jenis)
    {
        $row = $this->raw(
            "SELECT nomor_surat FROM surat WHERE jenis = ? AND YEAR(tanggal) = ? ORDER BY id DESC LIMIT 1",
            [$jenis, $tahun]
        )->fetch();
        return $row ? $row['nomor_surat'] : null;
    }
}
