<?php

class Kernel {
    protected $middlewareGroups = [
        'api' => [
            \App\Http\Middleware\ApiTimingLogger::class,
        ],
    ];
}
