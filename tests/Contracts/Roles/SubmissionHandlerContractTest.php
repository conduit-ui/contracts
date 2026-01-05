<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Contracts\Roles;

use ConduitUI\Contracts\Roles\SubmissionHandler;
use ConduitUI\Tests\Contracts\ToolContractTest;

/**
 * Abstract test case for SubmissionHandler implementations.
 *
 * Extend this class to automatically validate your SubmissionHandler implementation.
 */
abstract class SubmissionHandlerContractTest extends ToolContractTest
{
    /**
     * Get valid solution data for testing.
     *
     * @return array<string, mixed>
     */
    abstract protected function getValidSolution(): array;

    /**
     * Get valid feedback data for testing.
     *
     * @return array<string, mixed>
     */
    abstract protected function getValidFeedback(): array;

    /** @test */
    public function it_implements_submission_handler_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(SubmissionHandler::class);
    }

    /** @test */
    public function it_proposes_solution(): void
    {
        $solution = $this->getValidSolution();

        $result = $this->tool->proposeSolution($solution);

        expect($result)->toBeASuccessfulResult()
            ->and($result->data)->toHaveKey('submission_id');
    }

    /** @test */
    public function it_requests_review(): void
    {
        $solution = $this->getValidSolution();
        $submissionResult = $this->tool->proposeSolution($solution);

        $reviewResult = $this->tool->requestReview($submissionResult->data['submission_id']);

        expect($reviewResult)->toBeASuccessfulResult();
    }

    /** @test */
    public function it_handles_feedback(): void
    {
        $feedback = $this->getValidFeedback();

        $result = $this->tool->handleFeedback($feedback);

        expect($result)->toBeASuccessfulResult();
    }

    /** @test */
    public function it_updates_submission_based_on_feedback(): void
    {
        $solution = $this->getValidSolution();
        $submissionResult = $this->tool->proposeSolution($solution);
        $feedback = $this->getValidFeedback();

        $updateResult = $this->tool->updateSubmission(
            $submissionResult->data['submission_id'],
            $feedback
        );

        expect($updateResult)->toBeASuccessfulResult();
    }

    /** @test */
    public function it_finalizes_approved_submission(): void
    {
        $solution = $this->getValidSolution();
        $submissionResult = $this->tool->proposeSolution($solution);

        $finalizeResult = $this->tool->finalizeSubmission($submissionResult->data['submission_id']);

        expect($finalizeResult)->toBeASuccessfulResult();
    }

    /** @test */
    public function it_rejects_invalid_solution_gracefully(): void
    {
        $invalidSolution = [];

        $result = $this->tool->proposeSolution($invalidSolution);

        expect($result)->toBeAFailedResult();
    }
}
