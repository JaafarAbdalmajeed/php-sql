<?php
class Paginator {
    private $total;
    private $perPage;
    private $currentPage;

    public function __construct(int $total, int $perPage = 10, int $currentPage = 1) {
        $this->total       = $total;
        $this->perPage     = $perPage;
        $this->currentPage = max(1, $currentPage);
    }

    public function getOffset(): int {
        return ($this->currentPage - 1) * $this->perPage;
    }

    public function getLimit(): int {
        return $this->perPage;
    }

    public function getTotalPages(): int {
        return (int) ceil($this->total / $this->perPage);
    }

    public function getCurrentPage(): int {
        return $this->currentPage;
    }

    public function hasPrev(): bool {
        return $this->currentPage > 1;
    }

    public function hasNext(): bool {
        return $this->currentPage < $this->getTotalPages();
    }

    public function getPrevPage(): int {
        return max(1, $this->currentPage - 1);
    }

    public function getNextPage(): int {
        return min($this->getTotalPages(), $this->currentPage + 1);
    }
}
