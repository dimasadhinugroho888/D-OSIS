<?php
/**
 * Model Anggota OSIS.
 */
class Anggota extends Model
{
    protected $table = 'anggota';
    protected $fillable = [
        'nis', 'nama', 'jenis_kelamin', 'kelas', 'jabatan', 'divisi',
        'nomor_hp', 'email', 'alamat', 'foto', 'periode_id', 'status',
    ];
    protected $searchable = ['nis', 'nama', 'kelas', 'jabatan', 'divisi', 'email'];

    public function anggotaAktif()
    {
        return $this->countWhere("status = 'Aktif'");
    }

    public function terstruktur()
    {
        return $this->query("SELECT * FROM anggota WHERE status = 'Aktif' AND jabatan IN ('Ketua','Wakil Ketua','Sekretaris','Bendahara','Koordinator Seksi') ORDER BY FIELD(jabatan, 'Ketua','Wakil Ketua','Sekretaris','Bendahara','Koordinator Seksi'), nama");
    }
}
