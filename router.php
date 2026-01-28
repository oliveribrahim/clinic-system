<?php

//ob_start();
//$routes = require __DIR__ . '/routes.php';


function routerToController($uri, $routes)
{

    if (array_key_exists($uri, $routes)) {
        require base_path($routes[$uri] . '.php');
    } else {
        abort();
    }
}


function abort($code = 404)
{
    http_response_code($code);
    echo "<h1>$code Not Found</h1>"; // simpler
    die();
}

// Normalize URI
$routes = require base_path('routes.php');

$uri = parse_url($_SERVER['REQUEST_URI'])['path'];
//$uri = rtrim($uri, '/');  // ✅ Only removes trailing slash
//if ($uri === '') $uri = '/';

//require base_path('/includes/layout.php');

ob_start();
routerToController($uri, $routes);

// ✅ Check if headers were sent (redirect happened)
if (!headers_sent()) {
    $content = ob_get_clean();
    require base_path('includes/layout.php');
} else {
//     Redirect happened, just clean buffer and exit
    ob_end_flush();
}
