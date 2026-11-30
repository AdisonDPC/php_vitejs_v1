<?php

/**
 * Usage:
 *
 * With defaults:
 * 
 * $cViteJS = new ToolViteJS();
 *
 * echo $cVite -> mtdInit();
 *
 * Change settings as needed:

 * $cViteJS = new ToolViteJS();
 * 
 * $cViteJS -> mtdSetEntry('admin.js') 
 *  -> mtdSetPort(3001)
 *  -> mtdSetOutDir('dist-wp-admin');
 *
 * echo $cViteJS -> mtdInit();
 * 
 */

class Tool_ViteJS {

    // Helpers here serve as example. Change to suit your needs.

    private const 
        VITE_HOST = 'localhost', 
        VITE_PROTOCOL='http',
        VITE_PORT = 5173,
        VITE_ENTRY = 'main.js',
        VITE_OUT_DIR = 'dist',
        VITE_BASE_URL = '',
        VITE_BASE_PATH = '.',
        VITE_ENVIRONMENT = 'devel',
        VITE_SERVER_IS_RUNNING = true;

    protected 
        $strHost, 
        $iPort,
        $aEntries,
        $strOutDir,
        $strBaseURL,
        $strBasePATH,
        $strEnvironment,
        $bServerIsRunning;

    public function __construct ($strHost = null, $iPort = null, $mixEntries = null, $strOutDir = null, $strBaseURL = null, $strBasePATH = null, $strEnvironment = null, $bServerIsRunning = null) {

        $this -> strHost = $strHost ?? self::VITE_HOST;
        $this -> iPort = $iPort ?? self::VITE_PORT;
        $this -> strOutDir = $strOutDir ?? self::VITE_OUT_DIR;
        $this -> strBaseURL = $strBaseURL ?? self::VITE_BASE_URL;
        $this -> strBasePATH = $strBasePATH ?? self::VITE_BASE_PATH;
        $this -> strEnvironment = $strEnvironment ?? self::VITE_ENVIRONMENT;
        $this -> bServerIsRunning = $bServerIsRunning ?? self::VITE_SERVER_IS_RUNNING;

        if (is_string($mixEntries)) $mixEntries = [ $mixEntries ];

        $this -> aEntries = $mixEntries ?: [ self::VITE_ENTRY ];

    }

    public function mtdGetHost () { return $this -> strHost; }
    public function mtdGetPort () { return $this -> iPort; }
    public function mtdGetEntry () { return $this -> aEntries; }
    public function mtdGetOutDir () { return $this -> strOutDir; }
    public function mtdGetBaseURL () { return $this -> strBaseURL; }
    public function mtdGetBasePATH () { return $this -> strBasePATH; }
    public function mtdGetEnvironment () { return $this -> strEnvironment; }
    public function mtdGetServerIsRunning () { return $this -> bServerIsRunning; }

    public function mtdGetProperties () {

        return [
            'HOST' => $this -> strHost,
            'PORT' => $this -> iPort,
            'ENTRIES' => $this -> aEntries,
            'OUT_DIR' => $this -> strOutDir,
            'BASE_URL' => $this -> strBaseURL,
            'BASE_PATH' => $this -> strBasePATH,
            'ENVIRONMENT' => $this -> strEnvironment,
            'SERVER_IS_RUNNING' => $this -> bServerIsRunning
        ];

    }

    public function mtdSetHost ($strHost = null) { $this -> strHost = $strHost ?? self::VITE_HOST; }
    public function mtdSetPort ($iPort = null) { $this -> iPort = $iPort ?? self::VITE_PORT; }

    public function mtdSetEntry ($mixEntries = []) { 

        if (is_string($mixEntries)) $mixEntries = [ $mixEntries ];

        if (empty($mixEntries)) return;

        $this -> aEntries = $mixEntries;

    }

    public function mtdSetOutDir ($strOutDir = null) { $this -> strOutDir = $strOutDir ?? self::VITE_OUT_DIR; }
    public function mtdSetBaseURL ($strBaseURL = null) { $this -> strBaseURL = $strBaseURL ?? self::VITE_BASE_URL; }
    public function mtdSetBasePATH ($strBasePATH = null) { $this -> strBasePATH = $strBasePATH ?? self::VITE_BASE_PATH; }
    public function mtdSetEnvironment ($strEnvironment = null) { $this -> strEnvironment = $strEnvironment ?? self::VITE_ENVIRONMENT; }
    public function mtdSetServerIsRunning ($bServerIsRunning = null) { $this -> bServerIsRunning = $bServerIsRunning ?? self::VITE_SERVER_IS_RUNNING; }

    // Same parameter order as the constructor ($strEnvironment was used but never received).

    public function mtdSetProperties ($strHost = null, $iPort = null, $mixEntries = null, $strOutDir = null, $strBaseURL = null, $strBasePATH = null, $strEnvironment = null, $bServerIsRunning = null) {

        $this -> strHost = $strHost ?? self::VITE_HOST;
        $this -> iPort = $iPort ?? self::VITE_PORT;
        $this -> strOutDir =  $strOutDir ?? self::VITE_OUT_DIR;
        $this -> strBaseURL = $strBaseURL ?? self::VITE_BASE_URL;
        $this -> strBasePATH = $strBasePATH ?? self::VITE_BASE_PATH;
        $this -> strEnvironment = $strEnvironment ?? self::VITE_ENVIRONMENT;
        $this -> bServerIsRunning = $bServerIsRunning ?? self::VITE_SERVER_IS_RUNNING;

        if (!is_null($mixEntries)) {

            if (is_string($mixEntries)) $mixEntries = [ $mixEntries ];

            $this -> aEntries = $mixEntries;

        }

    }

    public function mtdAddEntry ($mixEntries = []) { 

        if (is_string($mixEntries)) $mixEntries = [ $mixEntries ];

        if (empty($mixEntries)) return;

        $this -> aEntries = array_unique(array_merge($this -> aEntries, $mixEntries));

    }

    public function mtdIsDevelopment () { return $this -> strEnvironment === self::VITE_ENVIRONMENT; }

    public function mtdHost () {

        return $this -> strHost . ($this -> iPort ? ':' . $this -> iPort : '');

    }

    // This method is very useful for the local server.
    // If we try to access it, and by any means, didn't started Vite yet
    // it will fallback to load the production files from manifest
    // so you still navigate your site as you intended.

    protected function mtdEntryExists ($strEntry) {

        if (isset($this -> bServerIsRunning))
            return $this -> bServerIsRunning;

        $hHandle = curl_init($this -> mtdHost() . '/' . $strEntry);
        
        curl_setopt($hHandle, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($hHandle, CURLOPT_NOBODY, true);

        curl_exec($hHandle);

        $eError = curl_errno($hHandle);
        
        // dd(curl_getinfo($hHandle), $eError, $this -> mtdHost());
        
        curl_close($hHandle);

        return $this -> bServerIsRunning = !$eError || $eError === 60;

    }

    // Checks wheter Vite server is running. 
    // Important, only checks on dev environment.

    public function mtdIsRunning() {

        foreach ($this -> aEntries as $strEntry)
            if ($this->mtdIsDevelopment() && $this->mtdEntryExists($strEntry)) return true;

        return false;

    }

    // Checks whether a TCP port accepts connections (for example the Vite dev server inside the
    // same container), without waiting more than the given timeout.

    public static function mtdPortIsOpen ($strHost, $iPort, $fTimeout = 0.2) {

        $hSocket = @fsockopen($strHost, (int) $iPort, $iErrorCode, $strErrorMessage, $fTimeout);

        if (!$hSocket) return false;

        fclose($hSocket);

        return true;

    }

    // Vite >= 5 writes the manifest in <outDir>/.vite/manifest.json. Without a build there is no
    // manifest: return an empty one instead of a PHP warning.

    public function mtdManifest () {

        $strPATH = $this -> strBasePATH . '/' . $this -> strOutDir  . '/.vite/manifest.json';

        $mixContent = is_file($strPATH) ? file_get_contents($strPATH) : false;

        return $mixContent ? json_decode($mixContent, true) : [];

    }

    public function mtdAsset ($strEntry) {

        $aManifest = $this -> mtdManifest();

        return $aManifest[ $strEntry ]['file'] ?? '';

    }

    public function mtdAssetURL ($strEntry) {

        $strPATH = $this -> mtdAsset($strEntry);

        return $strPATH ? $this -> strBaseURL . '/' . $this -> strOutDir . '/' . $strPATH : '';

    }

    // URL of a source file (relative to src/): served by Vite while it is running, otherwise
    // the compiled file of the manifest.

    public function mtdAssetSource ($strEntry) {

        return $this -> mtdIsRunning() ? $this -> mtdHost() . '/' . $strEntry : $this -> mtdAssetURL($strEntry);

    }

    public function mtdAssetPATH ($strEntry) {

        $strPATH = $this -> mtdAsset($strEntry);

        return $strPATH ? $this -> strBasePATH . '/' . $this -> strOutDir . '/' . $strPATH : '';

    }

    public function mtdAssets ($strEntry, $strPATH = 'assets') {

        $aPATHs = [];

        $aManifest = $this -> mtdManifest();

        if (!empty($aManifest[ $strEntry ][ $strPATH ]))
            foreach ($aManifest[ $strEntry ][ $strPATH ] as $strFile)
                $aPATHs[] = $strFile;

        return $aPATHs;

    }

    public function mtdAssetsURLs ($strEntry, $strPATH = 'assets') {

        $aPATHs = $this -> mtdAssets($strEntry, $strPATH);
        
        foreach ($aPATHs as &$strPATH)
            $strPATH = $this -> strBaseURL . '/' . $this -> strOutDir . '/' . $strPATH;

        return $aPATHs;

    }

    public function mtdAssetsPATHs ($strEntry, $strPATH = 'assets') {

        $aPATHs = $this -> mtdAssets($strEntry, $strPATH);

        foreach ($aPATHs as &$strPATH)
            $strPATH = $this -> strBasePATH . '/' . $this -> strOutDir . '/' . $strPATH;

        return $aPATHs;

    }

    public function mtdCSSURLs () {

        $aURLs = [];

        foreach ($this -> aEntries as $strEntry)
            $aURLs = array_merge($aURLs, $this -> mtdAssetsURLs($strEntry, 'css'));

        return $aURLs;

    }

    public function mtdCSSPATHs () {

        $aPATHs = [];

        foreach ($this -> aEntries as $strEntry)
            $aPATHs = array_merge($aPATHs, $this -> mtdAssetsPATHs($strEntry, 'css'));

        return $aPATHs;

    }

    public function mtdInlineCSS () {

        $strOut = '';

        foreach ($this -> mtdCSSPATHs() as $strPATH)
            if (file_exists($strPATH)) {
                $mixContent = file_get_contents($strPATH);

                if ($mixContent)
                    $strOut .= '<style>' . $mixContent . '</style>';
            }

        return $strOut;

    }

    public function mtdJSURL () {

        $aURLs = [];

        foreach ($this -> aEntries as $strEntry)
            $aURLs[] = $this -> mtdAssetURL($strEntry);

        return $aURLs;

    }

    public function mtdJSPATH () {

        $aPATHs = [];

        foreach ($this -> aEntries as $strEntry)
            $aPATHs[] = $this -> mtdAssetPATH($strEntry);

        return $aPATHs;

    }

    public function mtdInlineJS () {

        $strOut = '';

        // mtdJSPATH() returns one path per entry.

        foreach ($this -> mtdJSPATH() as $strPATH)
            if ($strPATH && file_exists($strPATH)) {
                $mixContent = file_get_contents($strPATH);

                // Don't output if empty.
                // Empty scripts may have a line break.

                if ($mixContent && $mixContent !== "\n")
                    $strOut .= '<script>' . $mixContent . '</script>';
            }

        return $strOut;

    }

    public function mtdInline () {

        return $this -> mtdInlineCSS() . $this -> mtdInlineJS();

    }

    public function mtdImportsURLs ($strEntry) {

        $aURLs = [];

        $aManifest = $this -> mtdManifest();

        if (!empty($aManifest[ $strEntry ]['imports'])) 
            foreach ($aManifest[ $strEntry ]['imports'] as $strImports)
                $aURLs[] = $this -> strBaseURL . '/' . $this -> strOutDir . '/' . $aManifest[ $strImports ]['file'];

        return $aURLs;

    }

    // Helper to output the script tag.

    public function mtdJSTag () {

        $strHTML = '';

        foreach ($this -> aEntries as $strEntry) {

            $strURL = $this -> mtdIsRunning() ? $this -> mtdHost() . '/' . $strEntry : $this -> mtdAssetURL($strEntry);

            if (!$strURL) continue;

            if ($this -> mtdIsRunning()) $strHTML .= '<script type="module" crossorigin src="' . $this -> mtdHost() . '/@vite/client"></script>';

            $strHTML .= '<script type="module" crossorigin src="' . $strURL . '"></script>';

        }

        return $strHTML;

    }

    public function mtdJSPreloadImports () {

        if ($this -> mtdIsRunning()) return '';

        $strRes = '';

        foreach ($this -> aEntries as $strEntry)
            foreach ($this -> mtdImportsURLs($strEntry) as $strURL)
                $strRes .= '<link rel="modulepreload" href="' . $strURL . '">';

        return $strRes;

    }

    // Helper to output style tag.

    public function mtdCSSTag () {

        // Todo pass this decision up.
        // Not needed on dev, it's inject by Vite.

        if ($this -> mtdIsRunning()) return '';

        $strTags = '';

        foreach ($this -> mtdCSSURLs() as $strURL)
            $strTags .= '<link rel="stylesheet" href="' . $strURL . '">';

        return $strTags;

    }

    public function mtdPreloadAssets ($strType) {

        if ($this -> mtdIsRunning()) return '';

        $strRes = '';

        foreach ($this -> aEntries as $strEntry)
            foreach ($this -> mtdAssetsURLs($strEntry) as $strURL) {

                if (!str_ends_with($strURL, '.' . $strType)) continue;

                if ($strType === 'woff2') $strRes .= '<link rel="preload" href="' . $strURL . '" as="font" type="font/woff2" crossorigin="anonymous">';

            }

        return $strRes;

    }

    public function mtdInit () {

        return $this -> mtdPreloadAssets('woff2') . $this -> mtdJSTag() . $this -> mtdJSPreloadImports() . $this -> mtdCSSTag();

    }

    public function mtdLegacy () {

        if ($this -> mtdIsRunning()) return '';

        $strScript = '';

        foreach ($this -> aEntries as $strEntry) {

            $strURL = $this -> mtdAssetURL(str_replace('.js', '-legacy.js', $strEntry));
            $strPolyfillURL = $this -> mtdAssetURL('vite/legacy-polyfills');

            if (!$strPolyfillURL) $strPolyfillURL = $this -> mtdAssetURL('../vite/legacy-polyfills');

            if (!$strURL || !$strPolyfillURL) continue;

            $strScript .= '<script nomodule>!function(){var e=document,t=e.createElement("script");if(!("noModule"in t)&&"onbeforeload"in t){var n=!1;e.addEventListener("beforeload",(function(e){if(e.target===t)n=!0;else if(!e.target.hasAttribute("nomodule")||!n)return;e.preventDefault()}),!0),t.type="module",t.src=".",e.head.appendChild(t),t.remove()}}();</script>';
            $strScript .= '<script nomodule src="' . $strPolyfillURL . '"></script>';
            $strScript .= '<script nomodule id="vite-legacy-entry" data-src="' . $strURL . '">System.import(document.getElementById(\'vite-legacy-entry\').getAttribute(\'data-src\'))</script>';

        }

        return $strScript;

    }

}
