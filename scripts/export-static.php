<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

foreach ([
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array',
    'STATIC_EXPORT' => 'true',
] as $name => $value) {
    if (getenv($name) === false) {
        putenv("{$name}={$value}");
    }
}

require dirname(__DIR__).'/vendor/autoload.php';

$baseUrl = rtrim((string) getenv('PAGES_BASE_URL'), '/');
if ($baseUrl === '') {
    throw new RuntimeException('PAGES_BASE_URL must be set to the GitHub Pages project URL.');
}

$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->instance('request', Request::create('http://localhost/'));
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
URL::forceRootUrl($baseUrl);
URL::forceScheme('https');

$output = dirname(__DIR__);
$pages = [
    '/' => 'index.html',
    '/about' => 'about/index.html',
    '/projects' => 'projects/index.html',
    '/skills' => 'skills/index.html',
    '/contact' => 'contact/index.html',
];

foreach ($pages as $uri => $file) {
    $request = Request::create('http://localhost'.$uri, 'GET');
    $response = $kernel->handle($request);

    if ($response->getStatusCode() >= 400) {
        throw new RuntimeException("Rendering {$uri} failed with HTTP {$response->getStatusCode()}.");
    }

    $destination = $output.'/'.$file;
    if (! is_dir(dirname($destination)) && ! mkdir(dirname($destination), 0755, true) && ! is_dir(dirname($destination))) {
        throw new RuntimeException('Unable to create output directory: '.dirname($destination));
    }

    if (file_put_contents($destination, $response->getContent()) === false) {
        throw new RuntimeException('Unable to write static page: '.$destination);
    }

    $kernel->terminate($request, $response);
}

$public = dirname(__DIR__).'/public';
$basePath = rtrim((string) parse_url($baseUrl, PHP_URL_PATH), '/');
foreach (['build', 'images', 'favicon.ico', 'robots.txt'] as $item) {
    $source = $public.'/'.$item;
    $destination = $output.'/'.$item;
    if (! file_exists($source)) {
        continue;
    }

    if (is_dir($source)) {
        if (! is_dir($destination) && ! mkdir($destination, 0755, true) && ! is_dir($destination)) {
            throw new RuntimeException('Unable to create asset directory: '.$destination);
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        foreach ($iterator as $entry) {
            $target = $destination.'/'.substr($entry->getPathname(), strlen($source) + 1);
            if ($entry->isDir()) {
                if (! is_dir($target) && ! mkdir($target, 0755, true) && ! is_dir($target)) {
                    throw new RuntimeException('Unable to create asset directory: '.$target);
                }
            } else {
                $contents = file_get_contents($entry->getPathname());
                if ($contents === false) {
                    throw new RuntimeException('Unable to read asset: '.$entry->getPathname());
                }

                if (str_ends_with($entry->getFilename(), '.css')) {
                    $contents = str_replace(
                        ["url('/images/", 'url(/images/', "url('/build/", 'url(/build/'],
                        ["url('{$basePath}/images/", 'url('.$basePath.'/images/', "url('{$basePath}/build/", 'url('.$basePath.'/build/'],
                        $contents
                    );
                }

                if (file_put_contents($target, $contents) === false) {
                    throw new RuntimeException('Unable to copy asset: '.$entry->getPathname());
                }
            }
        }
    } elseif (! copy($source, $destination)) {
        throw new RuntimeException('Unable to copy asset: '.$source);
    }
}

file_put_contents($output.'/.nojekyll', '');
