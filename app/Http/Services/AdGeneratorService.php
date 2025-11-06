<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\File;

class AdGeneratorService
{
    public static function generate(int $id,string $text)
    {
        // Dirs
        $dir = storage_path('app/public/ads/'.$id);
        File::ensureDirectoryExists($dir);

        $imagePath = asset('storage/ads/'.$id.'/image.jpg');

        $htmlFile = "{$dir}/index.html";
        $jsFile = "{$dir}/scripts.js";

        // HTML
        $htmlContent = <<<HTML
        <!DOCTYPE html>
        <html lang="pl">
        <head>
            <meta charset="UTF-8">
            <title>Ad</title>
            <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
            <script src="scripts.js" defer></script>
            <style>
                .adImage:hover {
                    cursor: pointer;
                }

                .box{
                    border: solid 1px black;
                }
            </style>
        </head>
        <body>
            <div id="box">
                <h1>{$text}</h1>
                <img style="cursor:pointer" id="adImage" src="{$imagePath}"/>
            </div>
        </body>
        </html>
        HTML;

        // JS
        $jsContent = <<<JS
        document.addEventListener('DOMContentLoaded', async function () {
            const adId = {$id};
            const trackEndpoint = `https://localhost/api/v1/ads/event`;

            axios.defaults.withCredentials = true;
            axios.defaults.headers.common['Accept'] = 'application/json';
            axios.defaults.headers.common['Content-Type'] = 'multipart/form-data';

            try {
                await axios.get('https://localhost/sanctum/csrf-cookie');

                axios.interceptors.request.use(config => {
                const token = decodeURIComponent(
                    document.cookie.split('; ')
                    .find(row => row.startsWith('XSRF-TOKEN='))
                    ?.split('=')[1]
                );
                if (token) {
                    config.headers['X-XSRF-TOKEN'] = token;
                }
                return config;
                });

                await axios.post(trackEndpoint, { ads_id: adId, event_type: 'impression'});

                const img = document.getElementById('adImage');
                if (img) {
                    img.addEventListener('click', async () => {
                        try {
                            await axios.post(trackEndpoint, { ads_id: adId, event_type: 'click' });
                        } catch (err) {
                            console.error('Error durning send event: ', err);
                        }
                    });
                }
            } catch (error) {
                console.error('Eroor in communcation with API:', error);
            }
        });
        JS;

        // Save Files
        File::put($htmlFile, $htmlContent);
        File::put($jsFile, $jsContent);

    }
}