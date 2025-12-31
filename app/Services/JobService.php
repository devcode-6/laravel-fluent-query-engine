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

    public function includes(array $includes): self {
        if(empty($includes)) {
            throw new \InvalidArgumentException('Includes cannot be empty');
        }

        foreach($includes as $key => $include) {
            if(!is_string($include)){
                throw new \InvalidArgumentException('Include Param value must be string');
            }
        }
        $this->includes = array_unique($includes);

        return $this;
    }
}
