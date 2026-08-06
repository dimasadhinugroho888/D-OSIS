<?php
/**
 * Model Agenda.
 */
class Agenda extends Model
{
    protected $table = 'agenda';
    protected $fillable = ['nama_agenda', 'lokasi', 'deskripsi', 'tanggal', 'jam', 'penanggung_jawab'];
    protected $searchable = ['nama_agenda', 'lokasi', 'penanggung_jawab'];

    /**
     * Agenda terdekat (hari ini ke depan).
     */
    public function upcoming($limit = 5)
    {
        return $this->query(
            "SELECT * FROM agenda WHERE tanggal >= CURDATE() ORDER BY tanggal ASC, jam ASC LIMIT {$limit}"
        );
    }

    /**
     * Data agenda untuk kalender.
     */
    public function forCalendar($start, $end)
    {
        return $this->query(
            "SELECT * FROM agenda WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal ASC, jam ASC",
            [$start, $end]
        );
    }
}
