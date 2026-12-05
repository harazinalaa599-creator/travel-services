<?php
// Loads a class automatically: namespace Class_diagram_of_the_Data_package\User
// is found in the file Class_diagram_of_the_Data_package/User.php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});
