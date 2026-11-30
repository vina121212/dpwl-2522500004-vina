<?php
<<<<<<< HEAD
function base_url(string $uri = ''): string
{
    global $config;
    $base = rtrim($config['base_url'], '/') . '/';
    return $uri === '' ? $base : $base . ltrim($uri, '/');
}
// function site_url(string $uri = ''): string
// {
// global $config;
// $url = rtrim($config['base_url'], '/') . '/'
// . trim($config['index_page'], '/'); 
// return $uri === '' ? $url : $url . '/' . ltrim($uri, '/');
// } 
=======

function base_url(string $uri = ''): string
{
    global $config;

    $base = rtrim($config['base_url'], '/') . '/';

    return $uri === '' ? $base : $base . ltrim($uri, '/');
}

// sebelum P6, menggunakan index.php pada URL aplikasi
/* function site_url(string $uri = ''): string
{
    global $config;

    $url = rtrim($config['base_url'], '/') . '/'
        . trim($config['index_page'], '/');

    return $uri === '' ? $url : $url . '/' . ltrim($uri, '/');
} */
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207

// P6: menghilangkan penulisan index.php pada URL aplikasi, sehingga tidak membuat // pada URL aplikasi
function site_url(string $uri = ''): string
{
    global $config;
<<<<<<< HEAD
    $base = rtrim($config['base_url'], '/');
    $indexPage = trim($config['index_page'], '/');
    $path = $indexPage === '' ? '' : '/' . $indexPage;
    $url = $base . $path;
    return $uri === '' ? $url : $url . '/' . ltrim($uri, '/');
}
=======

    $base = rtrim($config['base_url'], '/');
    $indexPage = trim($config['index_page'], '/');

    $path = $indexPage === '' ? '' : '/' . $indexPage;

    $url = $base . $path;

    return $uri === '' ? $url : $url . '/' . ltrim($uri, '/');
}
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
