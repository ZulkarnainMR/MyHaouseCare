<?php
protected $routeMiddleware = [
    // ... middleware lain
    'App\Http\Middleware\AdminOnly' => \App\Http\Middleware\AdminOnly::class,
    'App\Http\Middleware\LoginOnly' => \App\Http\Middleware\LoginOnly::class,
];