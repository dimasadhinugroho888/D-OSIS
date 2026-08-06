<?php
/**
 * Base Controller.
 */
class Controller
{
    /**
     * Load model.
     */
    protected function model($name)
    {
        $file = BASE_PATH . '/models/' . $name . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
        $class = basename($name);
        return new $class();
    }
}
