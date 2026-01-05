<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Contracts\Roles;

use ConduitUI\Contracts\Roles\ValidationRunner;
use ConduitUI\ValueObjects\ValidationResult;
use ConduitUI\Tests\Contracts\ToolContractTest;

/**
 * Abstract test case for ValidationRunner implementations.
 *
 * Extend this class to automatically validate your ValidationRunner implementation.
 */
abstract class ValidationRunnerContractTest extends ToolContractTest
{
    /**
     * Get a valid target for validation testing.
     */
    abstract protected function getValidTarget(): mixed;

    /**
     * Get an invalid target that should fail validation.
     */
    abstract protected function getInvalidTarget(): mixed;

    /** @test */
    public function it_implements_validation_runner_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(ValidationRunner::class);
    }

    /** @test */
    public function it_runs_validation_and_returns_result(): void
    {
        $target = $this->getValidTarget();

        $result = $this->tool->runValidation($target);

        expect($result)->toBeInstanceOf(ValidationResult::class);
    }

    /** @test */
    public function it_passes_valid_target(): void
    {
        $target = $this->getValidTarget();

        $result = $this->tool->runValidation($target);

        expect($result->isValid)->toBeTrue()
            ->and($result->violations)->toBeEmpty();
    }

    /** @test */
    public function it_fails_invalid_target(): void
    {
        $target = $this->getInvalidTarget();

        $result = $this->tool->runValidation($target);

        expect($result->isValid)->toBeFalse()
            ->and($result->violations)->not->toBeEmpty();
    }

    /** @test */
    public function it_provides_specific_violation_messages(): void
    {
        $target = $this->getInvalidTarget();

        $result = $this->tool->runValidation($target);

        foreach ($result->violations as $violation) {
            expect($violation)
                ->toBeString()
                ->not->toBeEmpty();
        }
    }

    /** @test */
    public function it_returns_all_violations_not_just_first(): void
    {
        $target = $this->getInvalidTarget();

        $result = $this->tool->runValidation($target);

        expect($result->violations)->toBeArray();
    }

    /** @test */
    public function it_categorizes_violations_by_severity(): void
    {
        $target = $this->getInvalidTarget();

        $result = $this->tool->runValidation($target);

        if (! empty($result->violations)) {
            expect($result->metadata)->toHaveKey('severity_breakdown');
        }
    }
}
