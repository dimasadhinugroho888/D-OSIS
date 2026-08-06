<?php
/**
 * Helper Validasi Input
 */

/**
 * Validasi data berdasarkan aturan.
 *
 * @param array $data  Data yang divalidasi (biasanya $_POST)
 * @param array $rules Format: ['field' => 'required|numeric|min:3|email']
 *
 * @return array Daftar error ['field' => 'pesan'] atau kosong jika valid.
 */
function validate($data, $rules)
{
    $errors = [];

    foreach ($rules as $field => $ruleString) {
        $rulesList = explode('|', $ruleString);
        $value = isset($data[$field]) ? trim((string)$data[$field]) : '';
        $label = ucwords(str_replace('_', ' ', $field));

        foreach ($rulesList as $rule) {
            $parts = explode(':', $rule, 2);
            $r = $parts[0];
            $arg = $parts[1] ?? null;

            switch ($r) {
                case 'required':
                    if ($value === '') $errors[$field] = $label . ' wajib diisi.';
                    break;

                case 'numeric':
                    if ($value !== '' && !is_numeric($value)) $errors[$field] = $label . ' harus berupa angka.';
                    break;

                case 'integer':
                    if ($value !== '' && !filter_var($value, FILTER_VALIDATE_INT)) $errors[$field] = $label . ' harus berupa bilangan bulat.';
                    break;

                case 'email':
                    if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) $errors[$field] = $label . ' harus berupa email yang valid.';
                    break;

                case 'url':
                    if ($value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) $errors[$field] = $label . ' harus berupa URL yang valid.';
                    break;

                case 'min':
                    if ($value !== '' && strlen($value) < (int)$arg) $errors[$field] = $label . ' minimal ' . $arg . ' karakter.';
                    break;

                case 'max':
                    if ($value !== '' && strlen($value) > (int)$arg) $errors[$field] = $label . ' maksimal ' . $arg . ' karakter.';
                    break;

                case 'date':
                    if ($value !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) $errors[$field] = $label . ' harus berupa tanggal yang valid.';
                    break;

                case 'time':
                    if ($value !== '' && !preg_match('/^\d{2}:\d{2}$/', $value)) $errors[$field] = $label . ' harus berupa jam yang valid.';
                    break;

                case 'in':
                    if ($value !== '' && !in_array($value, explode(',', $arg))) $errors[$field] = $label . ' tidak valid.';
                    break;
            }

            if (isset($errors[$field])) break;
        }
    }

    return $errors;
}

/**
 * Simpan data form & error ke session (untuk ditampilkan kembali).
 */
function with_errors($errors, $data = [])
{
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_data'] = $data;
}

/**
 * Ambil nilai lama (old input) dari session.
 */
function old($key, $default = '')
{
    if (isset($_SESSION['form_data'][$key])) {
        return $_SESSION['form_data'][$key];
    }
    return $default;
}

/**
 * Ambil error form dari session (otomatis dihapus setelah dibaca).
 */
function form_errors()
{
    $errors = $_SESSION['form_errors'] ?? [];
    unset($_SESSION['form_errors'], $_SESSION['form_data']);
    return $errors;
}
