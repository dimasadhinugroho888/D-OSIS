<?php
/**
 * Model Program Kerja.
 */
class ProgramKerja extends Model
{
    protected $table = 'program_kerja';
    protected $fillable = [
        'nama_program', 'divisi', 'penanggung_jawab', 'deskripsi', 'target',
        'tanggal_mulai', 'tanggal_selesai', 'progress', 'status',
    ];
    protected $searchable = ['nama_program', 'divisi', 'penanggung_jawab', 'status'];

    public function progressRataRata()
    {
        $row = $this->raw("SELECT COALESCE(AVG(progress), 0) AS avg_progress FROM program_kerja")->fetch();
        return (int)round($row['avg_progress']);
    }
}
