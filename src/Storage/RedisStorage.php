<?php

declare(strict_types=1);

namespace App\Storage;

use Ehann\RediSearch\Exceptions\FieldNotInSchemaException;
use Ehann\RediSearch\Index;
use Ehann\RedisRaw\{RedisClientAdapter, RedisRawClientInterface};

final class RedisStorage implements Storage
{
    private Index $index;

    public function __construct(string $host, string $indexName)
    {
        $this->index = $this->createIndex((new RedisClientAdapter())->connect($host), $indexName);
    }

    private function createIndex(RedisRawClientInterface $client, string $indexName): Index
    {
        $index = new Index($client, $indexName);
        $index->addNumericField('priority')
            ->addTextField('event')
            ->addNumericField('param1')
            ->addNumericField('param2')
            ->create();

        return $index;
    }

    /**
     * @throws FieldNotInSchemaException
     */
    public function add(int $priority, array $conditions, string $event): void
    {
        $this->index->add(array_merge(['priority' => $priority, 'event' => $event], $conditions));
    }

    public function clear(): void
    {
        $this->index->drop();
    }

    public function get(array $params): array
    {
        $builder = $this->index->sortBy('priority', 'DESC');

        /** @psalm-suppress MixedAssignment */
        foreach ($params as $k => $v) {
            /** @psalm-suppress MixedArgumentTypeCoercion */
            $builder = $builder->numericFilter($k, $v, $v);
        }

        $result = $builder->search('', true);

        /** @psalm-suppress MixedReturnStatement */
        return $result->getDocuments()[0] ?? [];
    }
}
