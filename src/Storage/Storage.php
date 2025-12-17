<?php

declare(strict_types=1);

namespace App\Storage;

interface Storage
{
    public function add(int $priority, array $conditions, string $event): void;

    public function clear(): void;

    public function get(array $params): array;
}
