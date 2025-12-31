<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;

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
        $query = [];

        if($this->page !== null) {
            $query['page'] = $this->page;
        }

        foreach($this->includes as $i => $include){
            $query['include'][] = $include;
        }

        foreach($this->filters as $k => $filter) {
            $query['filter'][$k] = $filter;
        }

        $response = Http::timeout(5)->get(
            'https://api.baseplate.appetiserdev.tech/api/v1/jobs',
            $query
        );

        if(!$response->successful()) {
            throw new \InvalidArgumentException('API Request Failed.');
        }

        // Reset States
        $this->includes = [];
        $this->filters = [];
        $this->page = null;

        return $response->json;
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

    public function page(int $page): self {
        if($page < 1) {
            throw new \InvalidArgumentException('Page must be greater that or equal to 1');
        }

        $this->page = $page;

        return $this;
    }



}
