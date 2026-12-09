<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site Key
    |--------------------------------------------------------------------------
    |
    | The key that identifies this site in Orbit. Read through config, not
    | getenv(), so it still works when the config is cached (for example
    | after `php artisan optimize` on Laravel Cloud).
    |
    */

    'key' => env('ORBIT_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Ray
    |--------------------------------------------------------------------------
    |
    | Reported to Orbit so it can flag sites with Ray debugging left on.
    |
    */

    'ray_enabled' => (bool) env('RAY_ENABLED', false),

];
