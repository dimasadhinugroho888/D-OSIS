<?php
/**
 * Base Model - pola umum untuk seluruh model.
 */
class Model
{
    protected $db;
    protected $table = '';
    protected $primaryKey = 'id';
    protected $fillable = [];
    protected $searchable = [];
    protected $timestamps = true;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    public function getTable()
    {
        return $this->table;
    }

    public function getPrimaryKey()
    {
        return $this->primaryKey;
    }

    /**
     * Ambil semua data.
     */
    public function all($orderBy = null)
    {
        $orderBy = $orderBy ?: $this->primaryKey . ' DESC';
        $stmt = $this->db->query("SELECT * FROM `{$this->table}` ORDER BY {$orderBy}");
        return $stmt->fetchAll();
    }

    /**
     * Ambil data berdasarkan ID.
     */
    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Ambil satu data berdasarkan kondisi.
     */
    public function findWhere(array $conditions, $orderBy = null)
    {
        [$where, $params] = $this->buildWhere($conditions);
        $sql = "SELECT * FROM `{$this->table}` WHERE {$where}";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        $sql .= " LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /**
     * Ambil banyak data berdasarkan kondisi.
     */
    public function where(array $conditions, $orderBy = null)
    {
        [$where, $params] = $this->buildWhere($conditions);
        $sql = "SELECT * FROM `{$this->table}` WHERE {$where}";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Simpan data baru. Mengembalikan lastInsertId.
     */
    public function create(array $data)
    {
        $data = $this->filterFillable($data);

        if ($this->timestamps) {
            $now = date('Y-m-d H:i:s');
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
        }

        $columns = implode('`, `', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO `{$this->table}` (`{$columns}`) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($data));
        return (int)$this->db->lastInsertId();
    }

    /**
     * Perbarui data berdasarkan ID.
     */
    public function update($id, array $data)
    {
        $data = $this->filterFillable($data);

        if ($this->timestamps) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        if (empty($data)) return 0;

        $set = implode(', ', array_map(fn($k) => "`{$k}` = ?", array_keys($data)));
        $sql = "UPDATE `{$this->table}` SET {$set} WHERE `{$this->primaryKey}` = ?";
        $params = array_values($data);
        $params[] = $id;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Hapus data berdasarkan ID.
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }

    /**
     * Hapus data berdasarkan kondisi.
     */
    public function deleteWhere(array $conditions)
    {
        [$where, $params] = $this->buildWhere($conditions);
        $stmt = $this->db->prepare("DELETE FROM `{$this->table}` WHERE {$where}");
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Hitung jumlah data.
     */
    public function count()
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM `{$this->table}`");
        return (int)$stmt->fetchColumn();
    }

    /**
     * Hitung jumlah dengan kondisi mentah.
     */
    public function countWhere($where = '1=1', array $params = [])
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM `{$this->table}` WHERE {$where}");
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Sum kolom.
     */
    public function sum($column, $where = '1=1', array $params = [])
    {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(`{$column}`), 0) FROM `{$this->table}` WHERE {$where}");
        $stmt->execute($params);
        return (float)$stmt->fetchColumn();
    }

    /**
     * Pagination + search + sorting.
     */
    public function paginate($perPage, $currentPage = 1, $search = '', array $searchFields = null, $where = '1=1', array $params = [], $orderBy = null)
    {
        $orderBy = $orderBy ?: $this->primaryKey . ' DESC';
        $searchFields = $searchFields ?: $this->searchable;
        $whereClause = $where ?: '1=1';

        if ($search !== '' && $searchFields) {
            $likes = [];
            foreach ($searchFields as $field) {
                $likes[] = "`{$field}` LIKE ?";
                $params[] = "%{$search}%";
            }
            $whereClause .= ' AND (' . implode(' OR ', $likes) . ')';
        }

        $total = $this->countWhere($whereClause, $params);
        $totalPages = max(1, (int)ceil($total / $perPage));
        $currentPage = max(1, min((int)$currentPage, $totalPages));
        $offset = ($currentPage - 1) * $perPage;
        $perPage = (int)$perPage;

        $sql = "SELECT * FROM `{$this->table}` WHERE {$whereClause} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        return [
            'items'       => $items,
            'total'       => $total,
            'totalPages'  => $totalPages,
            'currentPage' => $currentPage,
            'perPage'     => $perPage,
            'offset'      => $offset,
        ];
    }

    /**
     * Eksekusi query mentah (hanya untuk kebutuhan kompleks).
     */
    public function raw($sql, array $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Query select mentah.
     */
    public function query($sql, array $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Ambil data dengan kondisi mentah.
     */
    public function whereRaw($where = '1=1', array $params = [], $orderBy = null)
    {
        $orderBy = $orderBy ?: $this->primaryKey . ' DESC';
        $stmt = $this->db->prepare("SELECT * FROM `{$this->table}` WHERE {$where} ORDER BY {$orderBy}");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function buildWhere(array $conditions)
    {
        $where = [];
        $params = [];
        foreach ($conditions as $col => $val) {
            $where[] = "`{$col}` = ?";
            $params[] = $val;
        }
        return [implode(' AND ', $where), $params];
    }

    protected function filterFillable(array $data)
    {
        if (empty($this->fillable)) return $data;
        return array_intersect_key($data, array_flip($this->fillable));
    }
}
