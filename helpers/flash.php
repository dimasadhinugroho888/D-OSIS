<?php
/**
 * Helper Flash Message & Toast Notification
 */

/**
 * Set flash message.
 */
function set_flash($type, $message)
{
    $_SESSION['flash'][$type][] = $message;
}

/**
 * Get flash messages (dan hapus dari session).
 */
function flash($type = null)
{
    if ($type === null) {
        $all = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $all;
    }

    $messages = $_SESSION['flash'][$type] ?? [];
    unset($_SESSION['flash'][$type]);
    return $messages;
}

/**
 * Set flash success (untuk toast).
 */
function flash_success($message)
{
    set_flash('success', $message);
}

/**
 * Set flash error.
 */
function flash_error($message)
{
    set_flash('error', $message);
}
