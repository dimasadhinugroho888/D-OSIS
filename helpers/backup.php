<?php
/**
 * Helper Backup Database
 */

/**
 * Membuat backup database ke file .sql.
 *
 * @return array ['file' => path_file, 'name' => nama_download]
 * @throws Exception Jika gagal.
 */
function backup_database()
{
    $pdo = Database::pdo();

    // Coba gunakan mysqldump terlebih dahulu
    $mysqldump = null;
    foreach (['mysqldump', '"C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump"'] as $bin) {
        if (function_exists('shell_exec')) {
            $test = @shell_exec($bin . ' --version 2>&1');
            if ($test) {
                $mysqldump = $bin;
                break;
            }
        }
    }

    $timestamp = date('Ymd_His');
    $filename = 'backup_dosis_' . $timestamp . '.sql';
    $filePath = UPLOAD_PATH . '/backup/' . $filename;

    if (!is_dir(UPLOAD_PATH . '/backup')) {
        mkdir(UPLOAD_PATH . '/backup', 0755, true);
    }

    if ($mysqldump) {
        $cmd = sprintf(
            '%s --host=%s --port=%s --user=%s --password=%s --routines --single-transaction --skip-comments %s > "%s" 2>&1',
            $mysqldump,
            escapeshellarg(DB_HOST),
            escapeshellarg(DB_PORT),
            escapeshellarg(DB_USER),
            escapeshellarg(DB_PASS),
            escapeshellarg(DB_NAME),
            $filePath
        );
        @shell_exec($cmd);
    }

    // Fallback: dump manual menggunakan PDO
    if (!file_exists($filePath) || filesize($filePath) < 100) {
        $dump = "-- D-OSIS Database Backup\n-- Tanggal: " . date('Y-m-d H:i:s') . "\n-- Database: " . DB_NAME . "\n\n";
        $dump .= "CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n";
        $dump .= "USE `" . DB_NAME . "`;\n\n";

        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $table) {
            $create = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_NUM);
            $dump .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $dump .= $create[1] . ";\n\n";

            $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
            if (count($rows) > 0) {
                $columns = array_keys($rows[0]);
                $colList = '`' . implode('`,`', $columns) . '`';
                foreach ($rows as $row) {
                    $values = [];
                    foreach ($row as $value) {
                        if ($value === null) {
                            $values[] = 'NULL';
                        } else {
                            $values[] = $pdo->quote((string)$value);
                        }
                    }
                    $dump .= "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(', ', $values) . ");\n";
                }
                $dump .= "\n";
            }
        }

        file_put_contents($filePath, $dump);
    }

    if (!file_exists($filePath)) {
        throw new Exception('Gagal membuat backup database.');
    }

    return ['file' => $filePath, 'name' => $filename];
}

/**
 * Unduh file backup dan hapus dari server setelahnya.
 */
function download_backup($filename)
{
    $path = UPLOAD_PATH . '/backup/' . basename($filename);

    if (!file_exists($path)) {
        set_flash('error', 'File backup tidak ditemukan.');
        redirect('pengaturan/backup');
    }

    header('Content-Type: application/sql');
    header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
    header('Cache-Control: max-age=0');
    readfile($path);
    @unlink($path);
    exit;
}
