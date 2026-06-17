<?php

namespace App\Base\Interfaces;

interface ModelInterface
{
    public function get(int|string $pkValue): array;

    public function list(array $filters): array;

    public function save(array $data): bool;

    public function delete(int|string $pkValue): bool;
}