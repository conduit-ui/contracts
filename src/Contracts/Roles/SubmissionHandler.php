<?php

declare(strict_types=1);

namespace ConduitUI\Contracts\Roles;

use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\Result;

/**
 * Submission Handler - Propose solutions for review.
 *
 * Role: ToolRole::SUBMISSION
 * Purpose: Submit solutions for human or automated review
 * Examples: Pull requests, code reviews, change proposals
 *
 * Pattern from: User's Submission role definition
 */
interface SubmissionHandler extends Tool
{
    /**
     * Propose a solution for review.
     *
     * Example:
     * ```php
     * $result = $github->proposeSolution('issue-123', [
     *     'branch' => 'fix/login-bug',
     *     'title' => 'Fix: Login validation',
     *     'description' => 'Fixes #123 by...',
     *     'reviewers' => ['@security-team'],
     * ]);
     * // Returns: Result::success([
     * //     'pr_number' => 456,
     * //     'url' => 'https://github.com/...',
     * //     'status' => 'pending_review'
     * // ])
     * ```
     *
     * @param  string  $requestId  Original request/issue ID
     * @param  array<string, mixed>  $proposal  Solution proposal details
     * @return Result Submission result with PR details
     */
    public function proposeSolution(string $requestId, array $proposal): Result;

    /**
     * Request review from specific reviewers.
     *
     * Routes to appropriate reviewers based on:
     * - Code ownership (CODEOWNERS)
     * - Expertise area
     * - Availability
     * - Review load
     *
     * Example:
     * ```php
     * $result = $github->requestReview('pr-456', [
     *     'reviewers' => ['@senior-dev', '@security'],
     *     'priority' => 'high',
     *     'sla' => '4h',
     * ]);
     * // Returns: Result::success([
     * //     'reviewers_assigned' => ['@senior-dev'],
     * //     'estimated_time' => '2h',
     * //     'queue_position' => 3
     * // ])
     * ```
     *
     * @param  string  $submissionId  Submission/PR identifier
     * @param  array<string, mixed>  $reviewConfig  Review request configuration
     * @return Result Review request result with assignments
     */
    public function requestReview(string $submissionId, array $reviewConfig): Result;

    /**
     * Handle feedback from reviewers.
     *
     * Processes review feedback and determines:
     * - Changes required
     * - Approval status
     * - Next actions (merge, revise, close)
     *
     * Example:
     * ```php
     * $result = $github->handleFeedback('pr-456', [
     *     'reviewer' => '@senior-dev',
     *     'status' => 'changes_requested',
     *     'comments' => [
     *         ['file' => 'Login.php', 'line' => 42, 'text' => 'Add null check']
     *     ],
     * ]);
     * // Returns: Result::success([
     * //     'action_required' => 'revise',
     * //     'changes_needed' => 1,
     * //     'can_merge' => false
     * // ])
     * ```
     *
     * @param  string  $submissionId  Submission/PR identifier
     * @param  array<string, mixed>  $feedback  Review feedback data
     * @return Result Feedback processing result with next actions
     */
    public function handleFeedback(string $submissionId, array $feedback): Result;
}
