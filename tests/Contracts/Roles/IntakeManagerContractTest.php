<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Contracts\Roles;

use ConduitUI\Contracts\Roles\IntakeManager;
use ConduitUI\ValueObjects\Result;
use ConduitUI\Tests\Contracts\ToolContractTest;

/**
 * Abstract test case for IntakeManager implementations.
 *
 * Extend this class to automatically validate your IntakeManager implementation.
 */
abstract class IntakeManagerContractTest extends ToolContractTest
{
    /**
     * Get a valid work request for testing.
     *
     * @return array<string, mixed>
     */
    abstract protected function getValidWorkRequest(): array;

    /** @test */
    public function it_implements_intake_manager_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(IntakeManager::class);
    }

    /** @test */
    public function it_receives_work_request(): void
    {
        $workRequest = $this->getValidWorkRequest();

        $result = $this->tool->receiveWorkRequest($workRequest);

        expect($result)->toBeInstanceOf(Result::class);
    }

    /** @test */
    public function it_classifies_request(): void
    {
        $workRequest = $this->getValidWorkRequest();

        $classification = $this->tool->classifyRequest($workRequest);

        expect($classification)
            ->toBeArray()
            ->toHaveKey('type')
            ->toHaveKey('priority')
            ->toHaveKey('confidence');
    }

    /** @test */
    public function it_routes_to_appropriate_agent(): void
    {
        $workRequest = $this->getValidWorkRequest();
        $classification = $this->tool->classifyRequest($workRequest);

        $result = $this->tool->routeToAgent($classification);

        expect($result)->toBeASuccessfulResult();
    }

    /** @test */
    public function it_handles_invalid_request_gracefully(): void
    {
        $invalidRequest = [];

        $result = $this->tool->receiveWorkRequest($invalidRequest);

        expect($result)->toBeAFailedResult();
    }

    /** @test */
    public function it_assigns_priority_based_on_urgency(): void
    {
        $urgentRequest = array_merge(
            $this->getValidWorkRequest(),
            ['urgency' => 'critical']
        );

        $classification = $this->tool->classifyRequest($urgentRequest);

        expect($classification['priority'])->toBeGreaterThanOrEqual(7);
    }
}
