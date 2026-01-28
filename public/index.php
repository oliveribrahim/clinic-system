<?php
session_start();

const BASE_PATH = __DIR__ . '/../';

require BASE_PATH . 'functions.php';

spl_autoload_register(function ($class) {
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    require base_path("Core/{$class}.php");
});

require base_path("router.php");


//require base_path("response.php");
//require base_path("config/database.php");

