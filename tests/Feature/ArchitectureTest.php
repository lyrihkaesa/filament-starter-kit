<?php

declare(strict_types=1);

use Illuminate\Support\Carbon;

arch()->preset()->php();
arch()->preset()->strict()->ignoring([
    'App\Filament',
    'App\Http\Requests',
    'App\Models',
    'App\Console\Commands',
    'App\Database\Seeders',
]);
arch()->preset()->laravel()->ignoring('App\Providers\Filament');
arch()->preset()->security()->ignoring([
    'assert',
]);

arch('controllers')
    ->expect('App\Http\Controllers')
    ->not->toBeUsed();

arch('immutable carbon')
    ->expect('App')
    ->not->toUse([
        Carbon::class,
        \Carbon\Carbon::class,
    ]);
