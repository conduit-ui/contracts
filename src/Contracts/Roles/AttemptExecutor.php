<?php

declare(strict_types=1);

namespace ConduitUI\Contracts\Roles;

use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\Result;

/**
 * Attempt Executor - Try solution implementations.
 *
 * Role: ToolRole::ATTEMPT
 * Purpose: Execute solution attempts and validate results
 * Examples: Git commits, code fixes, test generation, refactoring tools
 *
 * Pattern from: User's Attempt role definition
 */
interface AttemptExecutor extends Tool
{
    /**
     * Attempt a solution implementation.
     *
     * Example:
     * ```php
     * $result = $git->attemptSolution('issue-123', [
     *     'type' => 'fix',
     *     'files' => ['src/Auth/Login.php'],
     *     'changes' => '...',
     * ]);
     * // Returns: Result::success([
     * //     'attempt_id' => 'attempt-456',
     * //     'commit_sha' => 'abc123',
     * //     'files_changed' => 1
     * // ])
     * ```
     *
     * @param  string  $requestId  Original request/issue ID
     * @param  array<string, mixed>  $solution  Solution specification
     * @return Result Attempt result with commit details
     */
    public function attemptSolution(string $requestId, array $solution): Result;

    /**
     * Validate an attempt against requirements.
     *
     * Checks:
     * - Tests pass
     * - Code quality meets standards
     * - No regressions introduced
     * - Requirements satisfied
     *
     * Example:
     * ```php
     * $result = $git->validateAttempt('attempt-456');
     * // Returns: Result::success([
     * //     'valid' => true,
     * //     'tests_passed' => 45,
     * //     'coverage' => 100,
     * //     'quality_score' => 95
     * // ])
     * ```
     *
     * @param  string  $attemptId  Attempt identifier to validate
     * @return Result Validation result with metrics
     */
    public function validateAttempt(string $attemptId): Result;

    /**
     * Retry failed attempt with adjustments.
     *
     * On failure, analyzes what went wrong and retries with:
     * - Different approach
     * - More context
     * - Incremental changes
     * - Fallback strategy
     *
     * Example:
     * ```php
     * $result = $git->retryOnFailure('attempt-456', [
     *     'failure_reason' => 'Tests failed',
     *     'failed_tests' => ['LoginTest::testInvalidCredentials'],
     *     'max_retries' => 3,
     * ]);
     * // Returns: Result::success([
     * //     'retry_attempt_id' => 'attempt-457',
     * //     'retry_count' => 1,
     * //     'strategy' => 'incremental'
     * // ])
     * ```
     *
     * @param  string  $attemptId  Failed attempt identifier
     * @param  array<string, mixed>  $failureContext  Failure details and retry config
     * @return Result Retry result with new attempt ID
     */
    public function retryOnFailure(string $attemptId, array $failureContext): Result;
}
