<?php
/**
 * Model Pengaturan (key-value).
 */
class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'pengaturan_key';
    protected $timestamps = false;

    /**
     * Ambil nilai pengaturan.
     */
    public static function get($key, $default = null)
    {
        $model = new static();
        $row = $model->findWhere(['pengaturan_key' => $key]);
        return $row ? $row['pengaturan_value'] : $default;
    }

    /**
     * Simpan / perbarui pengaturan.
     */
    public static function set($key, $value)
    {
        $model = new static();
        $exists = $model->findWhere(['pengaturan_key' => $key]);

        if ($exists) {
            $model->raw("UPDATE pengaturan SET pengaturan_value = ? WHERE pengaturan_key = ?", [$value, $key]);
        } else {
            $model->raw("INSERT INTO pengaturan (pengaturan_key, pengaturan_value) VALUES (?, ?)", [$key, $value]);
        }
    }

    /**
     * Ambil semua pengaturan sebagai array.
     */
    public static function getAll()
    {
        $model = new static();
        $rows = $model->all();
        $result = [];
        foreach ($rows as $row) {
            $result[$row['pengaturan_key']] = $row['pengaturan_value'];
        }
        return $result;
    }
}
