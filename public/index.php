<?php

// NGiNX sends every URL that is not a real file of public/ to this script. The project has a
// single page, so any other path is a real 404 (broken links and missing build files no longer
// get this page with a 200).

$strPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (!in_array($strPath, [ '/', '/index.php' ], true)) {

    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');

    echo '404 Not Found: ' . $strPath;

    exit;

}

require __DIR__ . '/../bootstrap/app.php';

$strTitle = 'HELLO WORLD';

$strH1 = 'H1 HEADER';
$strH2 = 'H2 HEADER';
$strH3 = 'H3 HEADER';

// "npm run dev" runs inside this same container, so PHP checks the internal Vite port
// (VITE_SERVER_PORT, 3000), not the published one. When Vite is not running, the page falls
// back to the compiled files of public/build (manifest), instead of loading nothing.

$bViteIsRunning = $_ENV['APP_ENV'] == 'devel' &&
    Tool_ViteJS::mtdPortIsOpen('127.0.0.1', $_ENV['VITE_SERVER_PORT']);

$cViteJS = new Tool_ViteJS(
    $_ENV['VITE_SERVER_ORIGIN_URL'],
    $_ENV['VITE_SERVER_ORIGIN_PORT'],
    $_ENV['VITE_ENTRY'],
    $_ENV['VITE_OUTDIR'],
    null,
    null,
    $_ENV['APP_ENV'],
    $bViteIsRunning
);

$strDomain = $cViteJS -> mtdGetHost() . ':' . $cViteJS -> mtdGetPort();

$strImageViteJS = $cViteJS -> mtdAssetSource('image/dynamic/vite.svg');
$strImagePHP = $cViteJS -> mtdAssetSource('image/static/php.svg');

// Never dump $_ENV: it holds the database credentials and would print them in the page.
// d($_ENV, $cViteJS -> mtdGetProperties(), $cViteJS -> mtdManifest());

d($cViteJS -> mtdGetProperties(), $cViteJS -> mtdManifest());

?>

<!doctype html>
<html lang="en">
    <head>

        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />

        <link rel="icon" type="image/svg+xml" href="<?= $strImageViteJS ?>" />

        <title><?= $strTitle ?></title>

    </head>
    <body style="display: block;">

        <h1 style="text-align: center;"><?= $strH1 ?></h1>
        <h2 style="text-align: center;"><?= $strH2 ?></h2>
        <h3 style="text-align: center;"><?= $strH3 ?></h3>

        <h4 style="text-align: center;"><?= $strTitle ?></h4>

        <div style="padding: 32px 32px 0 32px; text-align: center;">
            <a href="https://www.php.net" target="_blank">
                <img src="<?= $strImagePHP ?>" class="logo php" alt="PHP logo" />
            </a>
        </div>

        <div id="app"></div>

        <?= $cViteJS -> mtdInit(); ?>

    </body>
</html>
