<?php

declare(strict_types=1);

namespace ConduitUI\Contracts\Roles;

use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\Result;

/**
 * Validation Runner - Validate quality and correctness.
 *
 * Role: ToolRole::VALIDATION
 * Purpose: Run automated quality checks and validate solutions
 * Examples: Tests, linters, security scans, CI/CD gates
 *
 * Pattern from: User's Validation role definition
 */
interface ValidationRunner extends Tool
{
    /**
     * Run validation checks on a solution.
     *
     * Executes all configured validation checks:
     * - Unit tests
     * - Integration tests
     * - Code quality (linting, formatting)
     * - Security scans
     * - Performance benchmarks
     * - Coverage requirements
     *
     * Example:
     * ```php
     * $result = $gate->runValidation('pr-456', [
     *     'checks' => ['tests', 'lint', 'security'],
     *     'coverage_min' => 100,
     *     'timeout' => 600,
     * ]);
     * // Returns: Result::success([
     * //     'status' => 'passed',
     * //     'checks_run' => 3,
     * //     'tests_passed' => 45,
     * //     'coverage' => 100,
     * //     'duration' => 120
     * // ])
     * ```
     *
     * @param  string  $targetId  Target to validate (PR, commit, branch)
     * @param  array<string, mixed>  $config  Validation configuration
     * @return Result Validation result with all check outcomes
     */
    public function runValidation(string $targetId, array $config): Result;

    /**
     * Get detailed violations from validation.
     *
     * Returns specific issues found:
     * - Failed tests with stack traces
     * - Linting errors with file/line
     * - Security vulnerabilities with severity
     * - Coverage gaps
     *
     * Example:
     * ```php
     * $result = $gate->getViolations('validation-run-789');
     * // Returns: Result::success([
     * //     'violations' => [
     * //         [
     * //             'type' => 'test_failure',
     * //             'test' => 'LoginTest::testInvalidCredentials',
     * //             'message' => 'Expected 401, got 200',
     * //             'file' => 'tests/Feature/LoginTest.php',
     * //             'line' => 42
     * //         ],
     * //         [
     * //             'type' => 'security',
     * //             'severity' => 'high',
     * //             'cwe' => 'CWE-89',
     * //             'message' => 'SQL injection risk',
     * //             'file' => 'src/Database/Query.php',
     * //             'line' => 156
     * //         ]
     * //     ],
     * //     'total_violations' => 2
     * // ])
     * ```
     *
     * @param  string  $validationId  Validation run identifier
     * @return Result Detailed violations with locations and fixes
     */
    public function getViolations(string $validationId): Result;
}
