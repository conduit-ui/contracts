<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\Result;

// Concrete implementation for testing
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

describe('Result', function (): void {
    it('can be instantiated directly with all properties', function (): void {
        $data = ['count' => 5, 'items' => ['a', 'b']];
        $metadata = ['duration' => 1.5];
        $error = new Exception('Test error');

        $result = new TestResult(
            success: false,
            message: 'Operation failed',
            data: $data,
            error: $error,
            metadata: $metadata
        );

        expect($result)->toBeInstanceOf(Result::class)
            ->and($result->success)->toBeFalse()
            ->and($result->message)->toBe('Operation failed')
            ->and($result->data)->toBe($data)
            ->and($result->error)->toBe($error)
            ->and($result->metadata)->toBe($metadata);
    });

    it('can be created via success named constructor', function (): void {
        $data = ['created_id' => 123];
        $metadata = ['provider' => 'test-tool'];

        $result = TestResult::success(
            message: 'Operation completed successfully',
            data: $data,
            metadata: $metadata
        );

        expect($result->success)->toBeTrue()
            ->and($result->message)->toBe('Operation completed successfully')
            ->and($result->data)->toBe($data)
            ->and($result->error)->toBeNull()
            ->and($result->metadata)->toBe($metadata);
    });

    it('can be created via failure named constructor', function (): void {
        $error = new RuntimeException('Database connection failed');
        $metadata = ['retry_count' => 3];

        $result = TestResult::failure(
            message: 'Failed to connect to database',
            error: $error,
            metadata: $metadata
        );

        expect($result->success)->toBeFalse()
            ->and($result->message)->toBe('Failed to connect to database')
            ->and($result->data)->toBeNull()
            ->and($result->error)->toBe($error)
            ->and($result->metadata)->toBe($metadata);
    });

    it('checks if result is successful', function (): void {
        $successResult = TestResult::success('Success');
        $failureResult = TestResult::failure('Failure');

        expect($successResult->isSuccess())->toBeTrue()
            ->and($failureResult->isSuccess())->toBeFalse();
    });

    it('checks if result is failure', function (): void {
        $successResult = TestResult::success('Success');
        $failureResult = TestResult::failure('Failure');

        expect($successResult->isFailure())->toBeFalse()
            ->and($failureResult->isFailure())->toBeTrue();
    });

    it('converts result to array', function (): void {
        $result = TestResult::success(
            message: 'Test passed',
            data: ['assertions' => 10],
            metadata: ['suite' => 'Unit']
        );

        $array = $result->toArray();

        expect($array)->toBeArray()
            ->and($array)->toHaveKey('success')
            ->and($array)->toHaveKey('message')
            ->and($array)->toHaveKey('data')
            ->and($array['success'])->toBeTrue()
            ->and($array['message'])->toBe('Test passed')
            ->and($array['data'])->toBe(['assertions' => 10]);
    });

    it('converts result to event', function (): void {
        $result = TestResult::success(
            message: 'Test completed',
            metadata: ['duration' => 2.5]
        );

        $event = $result->toEvent();

        expect($event)->toBeArray()
            ->and($event)->toHaveKey('type')
            ->and($event)->toHaveKey('success')
            ->and($event['type'])->toBe('test.completed')
            ->and($event['success'])->toBeTrue();
    });

    it('is readonly', function (): void {
        $result = TestResult::success('Success');

        expect(fn () => $result->success = false)
            ->toThrow(Error::class);
    });

    it('allows null values for optional properties', function (): void {
        $result = new TestResult(success: true);

        expect($result->message)->toBeNull()
            ->and($result->data)->toBeNull()
            ->and($result->error)->toBeNull()
            ->and($result->metadata)->toBe([]);
    });
});
