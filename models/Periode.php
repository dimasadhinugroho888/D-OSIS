<?php
/**
 * Model Periode Kepengurusan.
 */
class Periode extends Model
{
    protected $table = 'periode';
    protected $fillable = ['nama', 'tahun_awal', 'tahun_akhir', 'status'];
    protected $searchable = ['nama', 'tahun_awal', 'tahun_akhir'];

    public function aktif()
    {
        return $this->findWhere(['status' => 'Aktif']);
    }

    public function setAktif($id)
    {
        $this->raw("UPDATE periode SET status = 'Nonaktif'");
        $this->raw("UPDATE periode SET status = 'Aktif' WHERE id = ?", [$id]);
    }

    public static function periodeAktif()
    {
        $model = new static();
        return $model->aktif();
    }
}
