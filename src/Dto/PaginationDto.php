<?php

namespace App\Dto;

/**
 * Search Data Transfer Object for Post Search
 * 
 * @template T
 * @property T[] $items - Records
 * @property int $page - Current page
 * @property int $perPage - Count of data on Page
 * @property int $total - Total of items
 * @property int $lastPage - Last page
 */
final class PaginationDto {
    public readonly int $total;
    public readonly int $lastPage;

    public function __construct(
        public readonly array $items,
        public readonly int $page,
        public readonly int $perPage,
        ?int $total = null
    ) {
        if (is_null($total))
            $total = count($items);

        $this->total = $total;
        $this->lastPage = $total > $perPage
            ? ceil($this->total / $this->perPage)
            : 1;
    }
}