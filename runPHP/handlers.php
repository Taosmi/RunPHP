<?php

namespace runPHP {

    /**
     * Function to be set as auto-load handler. Load the class from a file
     * that match the full class name (with namespace), adding the extension
     * '.php'.
     *
     * @param string  $class  A complete class name.
     */
    function loader($class) {
        // Replace the namespace separator (\) with the directory separator.
        $file = str_replace('\\', DIRECTORY_SEPARATOR, $class).'.php';
        if (file_exists($file)) {
            // Try to include the file from the root folder.
            include_once($file);
        } else if (file_exists(APP.DIRECTORY_SEPARATOR.$file)) {
            // Try to include the file from the web application folder.
            include_once(APP.DIRECTORY_SEPARATOR.$file);
        }
    }

    // Register the function as an auto-load handler.
    spl_autoload_register('\runPHP\loader');

    /**
     * Function to be set as error handler. Turn the PHP errors into exceptions
     * so the Front Controller can show the error page. The deprecation notices
     * are only logged: they must not stop a page that works.
     *
     * @param  integer  $code  A code error.
     * @param  string   $msg   A message error.
     * @param  string   $file  A file were an error happened.
     * @param  integer  $line  A line were an error happened.
     * @return boolean         True if the error needs no further attention.
     * @throws \ErrorException  If the error is not a deprecation notice.
     */
    function errorHandler ($code, $msg, $file = '', $line = 0) {
        // Respect the @ operator and the error_reporting level.
        if (!(error_reporting() & $code)) {
            return true;
        }
        if ($code === E_DEPRECATED || $code === E_USER_DEPRECATED) {
            Logger::warning('%s (%s:%d)', $msg, $file, $line);
            return true;
        }
        throw new \ErrorException($msg, 0, $code, $file, $line);
    }

    // Register an error handler. PHP messages never reach the visitor.
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
    set_error_handler('\runPHP\errorHandler');
}
