<?php

declare(strict_types=1);

namespace App\Services;

class JobService
{
    private array $includes = [];
    private array $filters  = [];
    private ?int $page      = null;

    private CONST ALLOWED_FILTERS = [
        'category_id',
        'author_id',
        'search'
    ];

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

    public function filters(array $filters): self {
        foreach($filters as $key => $filter) {
            if(!in_array($key, self::ALLOWED_FILTERS, true)) {
                throw new \InvalidArgumentException('Invalid Filter: {$key}');
            }

            if($filter == null || $filter == '') {
                throw new \InvalidArgumentException('Empty Value for Filter: {$key}');
            }
        }

        $this->filters = $filters;

        return $this;
    }
}
