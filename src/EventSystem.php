<?php

declare(strict_types=1);

namespace App;

use App\Storage\Storage;

final class EventSystem
{
    private Storage $storage;

    public function __construct(Storage $storage)
    {
        $this->storage = $storage;
    }

    public function addEvent(int $priority, array $conditions, string $event): void
    {
        $this->storage->add($priority, $conditions, $event);
    }

    public function clearEvents(): void
    {
        $this->storage->clear();
    }

    public function getEvent(array $params): array
    {
        return $this->storage->get($params);
    }
}
