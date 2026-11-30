import { defineConfig, loadEnv } from 'vite';

import { viteStaticCopy } from 'vite-plugin-static-copy';
import liveReload from 'vite-plugin-live-reload';

import path from 'path';
import fs from 'fs';

// vite-plugin-static-copy fails the whole build when a source folder is missing (for example
// template folders that are not in the repository): copy only the targets that exist.
const funcExistingTargets = (aTargets, strRoot) => aTargets.filter((objTarget) => {
    const bExists = fs.existsSync(path.resolve(strRoot, objTarget.src));

    if (!bExists) console.warn(`[vite-plugin-static-copy] Skipped, source not found: ${objTarget.src}`);

    return bExists;
});

// COMMAND
//      BUILD 
//          DEV: npm run build -- --mode dev
//          PROD: npm run build -- --mode prod
//      SERVE:
//          npm run dev -- --host 0.0.0.0
//      NOTES (npm 12):
//          Run inside the Docker_NGiNX_PHP_V1 PHP container (Node 26).
//          The "--" is required: npm 12 stops with EUNKNOWNCONFIG on flags it does not know;
//          everything after "--" goes to Vite.
//          --mode picks the env file: dev -> .env.dev, prod -> .env.prod. There is no
//          .env.development / .env.production, so any other mode only loads .env.
//          "npm run build" is vite build --mode prod (a second --mode wins over it);
//          "npm run dev" is vite --mode dev.

export default defineConfig(({ command, mode }) => {

    // Load env file based on `mode` in the current working directory.
    // Set the third parameter to '' to load all env regardless of the `VITE_` prefix.

    const 
        objEnv = loadEnv(mode, process.cwd(), ''),
        objDefine = {
            __APP_NAME__: JSON.stringify(objEnv.APP_NAME),
            __APP_ENV__: JSON.stringify(objEnv.APP_ENV),
            __APP_DEBUG__: JSON.stringify(objEnv.APP_DEBUG),
            __APP_URL__: JSON.stringify(objEnv.APP_URL),

            __VITE_ENTRY__: JSON.stringify(objEnv.VITE_ENTRY),
            __VITE_OUTDIR__: JSON.stringify(objEnv.VITE_OUTDIR),
            __VITE_SERVER_HOST__: JSON.stringify(objEnv.VITE_SERVER_HOST),
            __VITE_SERVER_PORT__: JSON.stringify(objEnv.VITE_SERVER_PORT),
            __VITE_SERVER_ORIGIN_URL__: JSON.stringify(objEnv.VITE_SERVER_ORIGIN_URL),
            __VITE_SERVER_ORIGIN_PORT__: JSON.stringify(objEnv.VITE_SERVER_ORIGIN_PORT),
            __VITE_PREVIEW_HOST__: JSON.stringify(objEnv.VITE_PREVIEW_HOST),
            __VITE_PREVIEW_PORT__: JSON.stringify(objEnv.VITE_PREVIEW_PORT),
            __VITE_SERVER_HMR_HOST__: JSON.stringify(objEnv.VITE_SERVER_HMR_HOST),
            __VITE_SERVER_HMR_PORT__: JSON.stringify(objEnv.VITE_SERVER_HMR_PORT),
            __VITE_SERVER_HMR_CLIENT_PORT__: JSON.stringify(objEnv.VITE_SERVER_HMR_CLIENT_PORT),

            __DB_CONNECTION__: JSON.stringify(objEnv.DB_CONNECTION),
            __DB_HOST__: JSON.stringify(objEnv.DB_HOST),
            __DB_PORT__: JSON.stringify(objEnv.DB_PORT),
            __DB_DATABASE__: JSON.stringify(objEnv.DB_DATABASE),
            __DB_USERNAME__: JSON.stringify(objEnv.DB_USERNAME),
            __DB_PASSWORD__: JSON.stringify(objEnv.DB_PASSWORD),
            __DB_CHARSET__: JSON.stringify(objEnv.DB_CHARSET),
            __DB_COLLATION__: JSON.stringify(objEnv.DB_COLLATION),
            __DB_PREFIX__: JSON.stringify(objEnv.DB_PREFIX),

            __DB_FILENAME_JSON__: JSON.stringify(objEnv.DB_FILENAME_JSON),
            __DB_FILENAME_TXT__: JSON.stringify(objEnv.DB_FILENAME_TXT)
        };

    const 
        objConfig = {

            // Vite config.

            server: {
                host: objEnv.VITE_SERVER_HOST,
                port: objEnv.VITE_SERVER_PORT, 
                // origin: objEnv.VITE_SERVER_ORIGIN_URL + ':' + objEnv.VITE_SERVER_ORIGIN_PORT,
                hmr: {
                    host: objEnv.VITE_SERVER_HMR_HOST,
                    port: objEnv.VITE_SERVER_HMR_PORT,
                    clientPort: objEnv.VITE_SERVER_HMR_CLIENT_PORT
                }
            },
            preview: {
                host: objEnv.VITE_SERVER_HOST,
                port: objEnv.VITE_SERVER_PORT
            },
            define: {
                global: 'window',
                ...objDefine
            },
            root: path.resolve(import.meta.dirname, 'src'),
            base: objEnv.APP_ENV === 'devel' ? '/' : '/' + objEnv.VITE_OUTDIR,
            plugins: [
                liveReload([

                    // Edit live reload paths according to your source code.

                    import.meta.dirname + '/public/**/*.php',

                ]),
                viteStaticCopy({
                    targets: funcExistingTargets([
                        {
                            src: 'template/libs',
                            dest: 'assets',
                            rename: { stripBase: 1 }
                        },
                        {
                            src: 'template/js',
                            dest: 'assets',
                            rename: { stripBase: 1 }
                        },
                        {
                            src: 'template/css',
                            dest: 'assets',
                            rename: { stripBase: 1 }
                        },
                        {
                            src: 'template/fonts',
                            dest: 'assets',
                            rename: { stripBase: 1 }
                        },
                        {
                            src: 'template/images',
                            dest: 'assets',
                            rename: { stripBase: 1 }
                        },
                        {
                            src: 'template/data',
                            dest: 'assets',
                            rename: { stripBase: 1 }
                        }
                    ], path.resolve(import.meta.dirname, 'src'))
                }),
            ],
            build: {
                manifest: true,
                assetsInlineLimit: 0,
                outDir: path.resolve(import.meta.dirname, 'public/' + objEnv.VITE_OUTDIR),
                emptyOutDir: true,
                rolldownOptions: {
                    input: path.resolve(import.meta.dirname, 'src/' + objEnv.VITE_ENTRY),
                    output: {
                        assetFileNames: (mixAssetInfo) => {

                            // To configure the asset filenames (For media files and stylesheets).
        
                            // console.log('assetFileNames', mixAssetInfo);
        
        
                            if (/\.(css|scss)$/.test(mixAssetInfo.name))
                                return 'assets/css/asset-[name]-[hash][extname]';
                            return 'assets/img/asset-[name]-[hash][extname]';
                        },
                        chunkFileNames: (mixFileInfo) => {

                            // To configure the vendor chunk filenames.
        
                            // console.log('chunkFileNames', mixFileInfo);
        
        
                            return 'assets/js/chunk-[name]-[hash].js';
                        },
                        entryFileNames: (mixFileInfo) => {

                            // to configure the index.js filename (For project files).
        
                            // console.log('entryFileNames', mixFileInfo);
        
        
                            return 'assets/js/entry-[name]-[hash].js';
                        }
                    },
                }
            },
            resolve: {
                alias: {
                    '@': path.resolve(import.meta.dirname, 'src'),
                }
            }
        };

    if (command === 'serve') {

        // command === 'serve'
        // dev specific config.

        return objConfig;
    }

    // command === 'build'
    // build specific config

    return objConfig;
});
