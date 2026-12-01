<?php
/**
 * Minimal PSR-4 autoloader for the bundled PHPWord 1.4.0 + PHPOffice Math 0.3.0.
 * No Composer / network access required.
 */
defined('BASEPATH') OR exit('No direct script access allowed');

spl_autoload_register(function ($class) {
    $prefixes = array(
        'PhpOffice\\PhpWord\\' => __DIR__ . '/PhpWord/',
        'PhpOffice\\Math\\'    => __DIR__ . '/Math/',
    );

    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }

        $relative = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

// PHPWord needs an explicit zip backend; ZipArchive is available in this environment.
if (class_exists('PhpOffice\\PhpWord\\Settings')) {
    \PhpOffice\PhpWord\Settings::setZipClass(\PhpOffice\PhpWord\Settings::ZIPARCHIVE);
}
