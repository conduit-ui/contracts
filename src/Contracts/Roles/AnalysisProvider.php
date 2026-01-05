<?php

declare(strict_types=1);

namespace ConduitUI\Contracts\Roles;

use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\Result;

/**
 * Analysis Provider - Analyze and reason about problems.
 *
 * Role: ToolRole::ANALYSIS
 * Purpose: Apply AI/LLM reasoning to understand and solve problems
 * Examples: LLMs (Claude, GPT), AI services, reasoning engines
 *
 * Pattern from: User's Analysis role definition
 */
interface AnalysisProvider extends Tool
{
    /**
     * Analyze problem or data with AI reasoning.
     *
     * Applies analysis to:
     * - Code quality and patterns
     * - Bug root causes
     * - Performance bottlenecks
     * - Security vulnerabilities
     * - Architecture decisions
     *
     * Example:
     * ```php
     * $result = $claude->analyze([
     *     'type' => 'bug_analysis',
     *     'context' => [
     *         'issue_title' => 'Login fails intermittently',
     *         'stack_trace' => '...',
     *         'related_code' => '...',
     *     ]
     * ]);
     * // Returns: Result::success([
     * //     'analysis' => 'Root cause: race condition in session handler',
     * //     'confidence' => 0.89,
     * //     'evidence' => ['concurrent requests', 'session lock timing'],
     * //     'suggested_fix' => 'Add database-backed session locking'
     * // ])
     * ```
     *
     * @param  array<string, mixed>  $problem  Problem specification with context
     * @return Result Analysis result with insights and confidence
     */
    public function analyze(array $problem): Result;

    /**
     * Apply reasoning to make decisions.
     *
     * Uses AI to reason about:
     * - Solution approaches
     * - Trade-offs
     * - Risk assessment
     * - Priority ranking
     * - Pattern recognition
     *
     * Example:
     * ```php
     * $result = $claude->reason([
     *     'question' => 'Should we merge this PR?',
     *     'context' => [
     *         'tests_passed' => true,
     *         'coverage' => 100,
     *         'security_scan' => 'passed',
     *         'review_status' => 'approved',
     *         'risk_factors' => ['touches auth code'],
     *     ]
     * ]);
     * // Returns: Result::success([
     * //     'decision' => 'approve_with_monitoring',
     * //     'reasoning' => 'All checks pass but auth code requires extra monitoring',
     * //     'confidence' => 0.85,
     * //     'recommendations' => [
     * //         'Enable detailed auth logging for 24h',
     * //         'Monitor error rates closely',
     * //         'Have rollback plan ready'
     * //     ]
     * // ])
     * ```
     *
     * @param  array<string, mixed>  $question  Question with context for reasoning
     * @return Result Decision with reasoning and confidence
     */
    public function reason(array $question): Result;
}
