<?php

/** @psalm-suppress MissingFile */
require __DIR__ . '/../vendor/autoload.php';

use App\EventSystem;
use App\Storage\RedisStorage;

// TODO следует найти другие библиотеки для работы с Redis
error_reporting(E_ALL ^ E_DEPRECATED);

try {
    /** @var string $host */
    $host = getenv('REDIS_HOST');
    /** @var string $indexName */
    $indexName = getenv('INDEX_NAME');

    $storage = new RedisStorage($host, $indexName);
    $eventSystem = new EventSystem($storage);

    // Добавляем в хранилище события
    $eventSystem->addEvent(2000, ['param1' => 2, 'param2' => 2], 'event2');
    $eventSystem->addEvent(4000, ['param1' => 1, 'param2' => 2], 'event3');
    $eventSystem->addEvent(3000, ['param1' => 1, 'param2' => 2], 'event4');

    // Извлекаем из хранилища событие по параметрам
    print_r($eventSystem->getEvent(['param1' => 1, 'param2' => 2]));

    // Удаляем события (индекс)
    $eventSystem->clearEvents();
} catch (Exception $e) {
    print_r($e->getMessage());
}
