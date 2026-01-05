<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Contracts\Roles;

use ConduitUI\Contracts\Roles\AttemptExecutor;
use ConduitUI\ValueObjects\Result;
use ConduitUI\Tests\Contracts\ToolContractTest;

/**
 * Abstract test case for AttemptExecutor implementations.
 *
 * Extend this class to automatically validate your AttemptExecutor implementation.
 */
abstract class AttemptExecutorContractTest extends ToolContractTest
{
    /**
     * Get a valid problem description for testing.
     */
    abstract protected function getValidProblemDescription(): string;

    /** @test */
    public function it_implements_attempt_executor_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(AttemptExecutor::class);
    }

    /** @test */
    public function it_attempts_solution(): void
    {
        $problem = $this->getValidProblemDescription();

        $result = $this->tool->attemptSolution($problem);

        expect($result)->toBeInstanceOf(Result::class);
    }

    /** @test */
    public function it_validates_attempt_before_submission(): void
    {
        $problem = $this->getValidProblemDescription();
        $attemptResult = $this->tool->attemptSolution($problem);

        $validationResult = $this->tool->validateAttempt($attemptResult);

        expect($validationResult)
            ->toHaveKey('isValid')
            ->toHaveKey('issues');
    }

    /** @test */
    public function it_retries_on_failure_with_max_attempts(): void
    {
        $problem = 'intentionally_failing_problem';

        $result = $this->tool->retryOnFailure(
            fn () => Result::failure('Simulated failure'),
            maxAttempts: 3
        );

        expect($result)->toBeInstanceOf(Result::class);
    }

    /** @test */
    public function it_stops_retrying_after_max_attempts(): void
    {
        $attemptCount = 0;

        $result = $this->tool->retryOnFailure(
            function () use (&$attemptCount) {
                $attemptCount++;

                return Result::failure('Always fails');
            },
            maxAttempts: 3
        );

        expect($attemptCount)->toBe(3)
            ->and($result)->toBeAFailedResult();
    }

    /** @test */
    public function it_succeeds_on_first_successful_retry(): void
    {
        $attemptCount = 0;

        $result = $this->tool->retryOnFailure(
            function () use (&$attemptCount) {
                $attemptCount++;

                return $attemptCount === 2
                    ? Result::success('Success on second try')
                    : Result::failure('Failed');
            },
            maxAttempts: 5
        );

        expect($attemptCount)->toBe(2)
            ->and($result)->toBeASuccessfulResult();
    }

    /** @test */
    public function it_rolls_back_failed_attempt(): void
    {
        $problem = $this->getValidProblemDescription();
        $attemptResult = Result::failure('Failed attempt');

        $result = $this->tool->rollback($attemptResult);

        expect($result)->toBeASuccessfulResult();
    }
}
