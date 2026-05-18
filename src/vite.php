<?php
// A simple helper to inject Vite scripts during development or production
function vite_assets() {
    $devServer = 'http://localhost:5173';
    $manifestPath = __DIR__ . '/public/build/.vite/manifest.json';
    
    // Check if the Vite dev server is running (by attempting a quick socket connection)
    $isDev = false;
    $connection = @fsockopen('localhost', 5173, $errno, $errstr, 0.1);
    if (is_resource($connection)) {
        $isDev = true;
        fclose($connection);
    }

    if ($isDev) {
        // We are in development, point directly to the Vite dev server
        return <<<HTML
<script type="module" src="{$devServer}/@vite/client"></script>
<script type="module" src="{$devServer}/resources/js/app.js"></script>
HTML;
    }

    // Production mode - read manifest file
    if (file_exists($manifestPath)) {
        $manifest = json_decode(file_get_contents($manifestPath), true);
        if (isset($manifest['resources/js/app.js'])) {
            $jsFile = '/build/' . $manifest['resources/js/app.js']['file'];
            $cssFiles = '';
            if (isset($manifest['resources/js/app.js']['css'])) {
                foreach ($manifest['resources/js/app.js']['css'] as $css) {
                    $cssFiles .= '<link rel="stylesheet" href="/build/' . $css . '">';
                }
            }
            return <<<HTML
{$cssFiles}
<script type="module" src="{$jsFile}"></script>
HTML;
        }
    }
    
    return '<!-- Vite assets not found -->';
}
