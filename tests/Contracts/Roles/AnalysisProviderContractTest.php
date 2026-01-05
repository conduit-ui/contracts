<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Contracts\Roles;

use ConduitUI\Contracts\Roles\AnalysisProvider;
use ConduitUI\Tests\Contracts\ToolContractTest;

/**
 * Abstract test case for AnalysisProvider implementations.
 *
 * Extend this class to automatically validate your AnalysisProvider implementation.
 */
abstract class AnalysisProviderContractTest extends ToolContractTest
{
    /**
     * Get valid input for analysis testing.
     */
    abstract protected function getValidAnalysisInput(): string;

    /**
     * Get valid reasoning problem for testing.
     */
    abstract protected function getValidReasoningProblem(): string;

    /** @test */
    public function it_implements_analysis_provider_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(AnalysisProvider::class);
    }

    /** @test */
    public function it_analyzes_input_and_returns_insights(): void
    {
        $input = $this->getValidAnalysisInput();

        $result = $this->tool->analyze($input);

        expect($result)->toBeASuccessfulResult()
            ->and($result->data)->toHaveKey('insights')
            ->and($result->data['insights'])->toBeArray()->not->toBeEmpty();
    }

    /** @test */
    public function it_performs_reasoning_on_complex_problems(): void
    {
        $problem = $this->getValidReasoningProblem();

        $result = $this->tool->reason($problem);

        expect($result)->toBeASuccessfulResult()
            ->and($result->data)->toHaveKey('reasoning_steps')
            ->and($result->data)->toHaveKey('conclusion');
    }

    /** @test */
    public function it_explains_reasoning_process(): void
    {
        $problem = $this->getValidReasoningProblem();

        $result = $this->tool->reason($problem);

        expect($result->data['reasoning_steps'])
            ->toBeArray()
            ->not->toBeEmpty()
            ->each->toBeString();
    }

    /** @test */
    public function it_provides_confidence_scores(): void
    {
        $input = $this->getValidAnalysisInput();

        $result = $this->tool->analyze($input);

        expect($result->metadata)->toHaveKey('confidence')
            ->and($result->metadata['confidence'])->toBeFloat()
            ->and($result->metadata['confidence'])->toBeGreaterThanOrEqual(0.0)
            ->and($result->metadata['confidence'])->toBeLessThanOrEqual(1.0);
    }

    /** @test */
    public function it_categorizes_analysis_results(): void
    {
        $input = $this->getValidAnalysisInput();

        $result = $this->tool->analyze($input);

        expect($result->data)->toHaveKey('category')
            ->and($result->data['category'])->toBeString()->not->toBeEmpty();
    }

    /** @test */
    public function it_handles_ambiguous_input_gracefully(): void
    {
        $ambiguousInput = '';

        $result = $this->tool->analyze($ambiguousInput);

        if (! $result->success) {
            expect($result->message)->not->toBeEmpty();
        } else {
            expect($result->metadata)->toHaveKey('confidence')
                ->and($result->metadata['confidence'])->toBeLessThan(0.5);
        }
    }

    /** @test */
    public function it_generates_recommendations_based_on_analysis(): void
    {
        $input = $this->getValidAnalysisInput();

        $result = $this->tool->analyze($input);

        expect($result->data)->toHaveKey('recommendations')
            ->and($result->data['recommendations'])->toBeArray();
    }

    /** @test */
    public function it_compares_multiple_options(): void
    {
        $options = [
            'option_a' => 'First approach',
            'option_b' => 'Second approach',
        ];

        $result = $this->tool->compare($options);

        expect($result)->toBeASuccessfulResult()
            ->and($result->data)->toHaveKey('comparison')
            ->and($result->data)->toHaveKey('recommendation');
    }
}
