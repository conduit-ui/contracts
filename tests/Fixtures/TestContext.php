<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Fixtures;

use ConduitUI\ValueObjects\Context;
use ConduitUI\ValueObjects\ToolRole;

readonly class TestContext extends Context
{
    public function __construct(
        public string $taskDescription,
        public array $parameters = []
    ) {}

    public function role(): ToolRole
    {
        return ToolRole::ANALYSIS;
    }

    public function toArray(): array
    {
        return [
            'role' => $this->role()->value,
            'task_description' => $this->taskDescription,
            'parameters' => $this->parameters,
        ];
    }
}
