<?php

declare(strict_types=1);

namespace ConduitUI\Contracts;

use ConduitUI\ValueObjects\Diagnosis;
use ConduitUI\ValueObjects\EscalationResult;
use ConduitUI\ValueObjects\Result;

/**
 * Orchestrator - Coordinates complex multi-step workflows.
 *
 * Used for tools that manage complex processes involving multiple steps,
 * decision trees, and potential escalation paths.
 *
 * Pattern from: Prefrontal Cortex QAFixerOrchestrator
 * Industry patterns: LangChain agents, CrewAI hierarchical process
 *
 * Flow:
 * 1. Diagnose → Understand the problem
 * 2. Process → Execute solution via appropriate tools
 * 3. Escalate → Hand off to human if needed
 *
 * Example:
 * ```php
 * class QAFixerOrchestrator implements Orchestrator
 * {
 *     public function handleFailure(CheckRun $checkRun): Result
 *     {
 *         // 1. Diagnose
 *         $diagnosis = $this->diagnose($checkRun);
 *
 *         // 2. Process based on diagnosis
 *         $result = $this->process($diagnosis);
 *
 *         // 3. Escalate if unfixable
 *         if ($result->isFailure()) {
 *             $this->escalate($result);
 *         }
 *
 *         return $result;
 *     }
 * }
 * ```
 */
interface Orchestrator
{
    /**
     * Diagnose the problem/request.
     *
     * Analyzes input to:
     * - Categorize the problem
     * - Determine severity
     * - Assess fixability
     * - Identify required tools
     * - Estimate complexity
     *
     * Example:
     * ```php
     * $diagnosis = $orchestrator->diagnose($checkRun);
     * // Returns: Diagnosis(
     * //   type: 'test_failure',
     * //   severity: 'medium',
     * //   fixable: true,
     * //   requiredTools: ['test-generator', 'code-fixer']
     * // )
     * ```
     *
     * @param  mixed  $input  Raw input data (CheckRun, Issue, etc.)
     * @return Diagnosis Structured diagnosis
     */
    public function diagnose(mixed $input): Diagnosis;

    /**
     * Process the diagnosis through appropriate tools.
     *
     * Routes to appropriate tool(s) based on diagnosis.
     * May involve multiple steps, retries, or fallbacks.
     *
     * Example:
     * ```php
     * $result = $orchestrator->process($diagnosis);
     * // Internally:
     * // - Tries test generator
     * // - Validates generated tests
     * // - Runs tests to verify
     * // - Returns success/failure
     * ```
     *
     * @param  Diagnosis  $diagnosis  The diagnosis to process
     * @return Result Processing result (success/failure with details)
     */
    public function process(Diagnosis $diagnosis): Result;

    /**
     * Escalate failed results for human review.
     *
     * Called when:
     * - Automated fix attempts failed
     * - Problem too complex for automation
     * - Manual intervention required
     * - Safety/security concerns
     *
     * Example:
     * ```php
     * $escalation = $orchestrator->escalate($failedResult);
     * // Creates issue, notifies team, provides context
     * ```
     *
     * @param  Result  $failedResult  The failed result to escalate
     * @return EscalationResult Escalation outcome (issue created, notification sent, etc.)
     */
    public function escalate(Result $failedResult): EscalationResult;
}
