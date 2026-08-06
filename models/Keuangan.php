<?php
/**
 * Model Keuangan (Pemasukan & Pengeluaran).
 */
class Keuangan extends Model
{
    protected $table = 'keuangan';
    protected $fillable = ['jenis', 'tanggal', 'kategori', 'nominal', 'keterangan', 'bukti'];
    protected $searchable = ['kategori', 'keterangan'];

    public static function totalMasuk()
    {
        return (new static())->sum('nominal', "jenis = 'pemasukan'");
    }

    public static function totalKeluar()
    {
        return (new static())->sum('nominal', "jenis = 'pengeluaran'");
    }

    public static function saldo()
    {
        return self::totalMasuk() - self::totalKeluar();
    }

    public function kategoriList()
    {
        return $this->query("SELECT DISTINCT kategori FROM keuangan ORDER BY kategori");
    }

    public function rekapBulanan($tahun = null)
    {
        $tahun = $tahun ?: date('Y');
        return $this->query(
            "SELECT MONTH(tanggal) AS bulan,
                    COALESCE(SUM(CASE WHEN jenis = 'pemasukan' THEN nominal END), 0) AS masuk,
                    COALESCE(SUM(CASE WHEN jenis = 'pengeluaran' THEN nominal END), 0) AS keluar
             FROM keuangan
             WHERE YEAR(tanggal) = ?
             GROUP BY MONTH(tanggal)
             ORDER BY bulan",
            [$tahun]
        );
    }
}
