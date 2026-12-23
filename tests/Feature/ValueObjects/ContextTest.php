<?php

declare(strict_types=1);

use ConduitUI\Tests\Fixtures\TestContext;
use ConduitUI\ValueObjects\Context;
use ConduitUI\ValueObjects\ToolRole;

describe('Context', function (): void {
    it('can be instantiated as concrete implementation', function (): void {
        $context = new TestContext(
            taskDescription: 'Analyze user behavior',
            parameters: ['user_id' => 123, 'date_range' => '7d']
        );

        expect($context)->toBeInstanceOf(Context::class)
            ->and($context->taskDescription)->toBe('Analyze user behavior')
            ->and($context->parameters)->toBe(['user_id' => 123, 'date_range' => '7d']);
    });

    it('returns correct role', function (): void {
        $context = new TestContext(taskDescription: 'Test task');

        expect($context->role())->toBe(ToolRole::ANALYSIS);
    });

    it('converts to array', function (): void {
        $context = new TestContext(
            taskDescription: 'Process data',
            parameters: ['format' => 'json']
        );

        $array = $context->toArray();

        expect($array)->toBeArray()
            ->and($array)->toHaveKey('role')
            ->and($array)->toHaveKey('task_description')
            ->and($array)->toHaveKey('parameters')
            ->and($array['role'])->toBe('analysis')
            ->and($array['task_description'])->toBe('Process data')
            ->and($array['parameters'])->toBe(['format' => 'json']);
    });

    it('is readonly', function (): void {
        $context = new TestContext(taskDescription: 'Test');

        expect(fn () => $context->taskDescription = 'Different')
            ->toThrow(Error::class);
    });

    it('enforces role method implementation', function (): void {
        $context = new TestContext(taskDescription: 'Test');

        expect($context->role())->toBeInstanceOf(ToolRole::class);
    });

    it('enforces toArray method implementation', function (): void {
        $context = new TestContext(taskDescription: 'Test');

        expect($context->toArray())->toBeArray();
    });
});
