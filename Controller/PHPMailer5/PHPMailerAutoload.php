

<?php
/**
 * PHPMailer SPL autoloader compatible con PHP 8+
 */

/**
 * PHPMailer SPL autoloader.
 * @param string $classname The name of the class to load
 */
function PHPMailerAutoload($classname)
{
    // Usamos dirname(__FILE__) para compatibilidad
    $filename = dirname(__FILE__).DIRECTORY_SEPARATOR.'class.'.strtolower($classname).'.php';
    if (is_readable($filename)) {
        require $filename;
    }
}

// En PHP 8 y versiones modernas, siempre usamos spl_autoload_register
if (version_compare(PHP_VERSION, '5.1.2', '>=')) {
    if (version_compare(PHP_VERSION, '5.3.0', '>=')) {
        spl_autoload_register('PHPMailerAutoload', true, true);
    } else {
        spl_autoload_register('PHPMailerAutoload');
    }
} else { 
    // pero como estamos en XAMPP nuevo, esto ya no hace falta.
    spl_autoload_register('PHPMailerAutoload');
}

