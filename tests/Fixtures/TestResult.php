<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Fixtures;

use ConduitUI\ValueObjects\Result;

readonly class TestResult extends Result
{
    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'data' => $this->data,
            'error' => $this->error?->getMessage(),
            'metadata' => $this->metadata,
        ];
    }

    public function toEvent(): array
    {
        return [
            'type' => 'test.completed',
            'success' => $this->success,
            'message' => $this->message,
            'metadata' => $this->metadata,
        ];
    }
}
