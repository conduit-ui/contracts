<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Contracts;

use ConduitUI\Contracts\KnowledgeAware;
use ConduitUI\Contracts\Observable;
use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\Context;
use ConduitUI\ValueObjects\Result;
use ConduitUI\ValueObjects\ToolRole;
use ConduitUI\Tests\TestCase;

/**
 * Abstract test case for Tool contract implementations.
 *
 * Extend this class and implement createTool() to automatically validate
 * your Tool implementation against the Conduit specification.
 */
abstract class ToolContractTest extends TestCase
{
    /**
     * Create the tool instance to test.
     *
     * This method must return a fully configured tool ready for testing.
     */
    abstract protected function createTool(): Tool;

    /**
     * Create a valid context for the tool.
     *
     * This method must return a context appropriate for the tool's role.
     */
    abstract protected function createValidContext(): Context;

    /**
     * Get the expected role for this tool.
     */
    abstract protected function expectedRole(): ToolRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tool = $this->createTool();
    }

    /** @test */
    public function it_implements_tool_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(Tool::class);
    }

    /** @test */
    public function it_implements_observable_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(Observable::class);
    }

    /** @test */
    public function it_implements_knowledge_aware_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(KnowledgeAware::class);
    }

    /** @test */
    public function it_has_correct_role(): void
    {
        expect($this->tool->role())->toBe($this->expectedRole());
    }

    /** @test */
    public function it_returns_non_empty_provider_name(): void
    {
        expect($this->tool->getProviderName())
            ->toBeString()
            ->not->toBeEmpty();
    }

    /** @test */
    public function it_can_check_availability(): void
    {
        expect($this->tool->isAvailable())->toBeBool();
    }

    /** @test */
    public function it_executes_and_returns_result(): void
    {
        $context = $this->createValidContext();

        $result = $this->tool->execute($context);

        expect($result)->toBeInstanceOf(Result::class);
    }

    /** @test */
    public function it_emits_started_event(): void
    {
        $context = $this->createValidContext();

        expect(fn () => $this->tool->emitStarted($context))->not->toThrow(\Throwable::class);
    }

    /** @test */
    public function it_emits_completed_event(): void
    {
        $context = $this->createValidContext();
        $result = $this->tool->execute($context);

        expect(fn () => $this->tool->emitCompleted($result))->not->toThrow(\Throwable::class);
    }

    /** @test */
    public function it_emits_failed_event(): void
    {
        $exception = new \Exception('Test failure');

        expect(fn () => $this->tool->emitFailed($exception))->not->toThrow(\Throwable::class);
    }

    /** @test */
    public function it_records_to_knowledge(): void
    {
        $context = $this->createValidContext();
        $result = $this->tool->execute($context);

        expect(fn () => $this->tool->recordToKnowledge($result))->not->toThrow(\Throwable::class);
    }

    /** @test */
    public function it_loads_context_from_knowledge(): void
    {
        $context = $this->tool->loadContext('test-collection');

        expect($context)->toBeInstanceOf(Context::class);
    }

    /** @test */
    public function it_queries_knowledge(): void
    {
        $result = $this->tool->queryKnowledge(['criteria' => 'test']);

        expect($result)
            ->toHaveKey('results')
            ->toHaveKey('metadata');
    }
}
