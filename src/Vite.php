<?php


if (! function_exists('vite')) {
    function vite($asset)
    {
        if (isHot()) {
            return getHot().'/'.$asset;
        }

        $manifestPath = __DIR__.'/assets/build/manifest.json';

        if (! file_exists($manifestPath)) {
            throw new Exception('The manifest.json file does not exist.');
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);

        if (! isset($manifest[$asset])) {
            throw new Exception("Asset '{$asset}' not found in the manifest.");
        }

        return get_stylesheet_directory_uri().'/assets/build/'.$manifest[$asset]['file'];
    }
}

function isHot()
{
    return file_exists(__DIR__.'/assets/hot');
}

function getHot()
{
    if (isHot()) {
        return file_get_contents(__DIR__.'/assets/hot');
    }

    return null;
}

if (! function_exists('reload')) {
    function reload()
    {
        if (! isHot()) {
            return;
        }

        return '<script type="module" src="'.getHot().'/@vite/client" data-navigate-track="reload"></script>';
    }
}
