<?php

declare(strict_types=1);

namespace App\Services;

class JobService
{
    private array $includes = [];
    private array $filters  = [];
    private ?int $page      = null;

    public function fetch(): array
    {
        return [];
    }
}
