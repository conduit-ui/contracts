<?php

declare(strict_types=1);

namespace ConduitUI\Contracts\Roles;

use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\Result;

/**
 * Intake Manager - Receive and classify work requests.
 *
 * Role: ToolRole::INTAKE
 * Purpose: Receive incoming work requests and route them appropriately
 * Examples: GitHub Issues, Linear, Email inbox, Slack
 *
 * Pattern from: User's Intake role definition
 */
interface IntakeManager extends Tool
{
    /**
     * Receive a work request from external source.
     *
     * Example:
     * ```php
     * $result = $github->receiveWorkRequest([
     *     'type' => 'issue',
     *     'title' => 'Bug: Login fails',
     *     'body' => 'Steps to reproduce...',
     * ]);
     * // Returns: Result::success(['request_id' => '123', 'status' => 'received'])
     * ```
     *
     * @param  array<string, mixed>  $request  Raw request data
     * @return Result Reception result with request ID
     */
    public function receiveWorkRequest(array $request): Result;

    /**
     * Classify request by type and priority.
     *
     * Analyzes request to determine:
     * - Type (bug, feature, question, security)
     * - Priority (critical, high, medium, low)
     * - Complexity estimate
     * - Required expertise
     *
     * Example:
     * ```php
     * $result = $github->classifyRequest('issue-123');
     * // Returns: Result::success([
     * //     'type' => 'bug',
     * //     'priority' => 'high',
     * //     'complexity' => 'medium',
     * //     'tags' => ['authentication', 'security']
     * // ])
     * ```
     *
     * @param  string  $requestId  Request identifier to classify
     * @return Result Classification with type, priority, complexity
     */
    public function classifyRequest(string $requestId): Result;

    /**
     * Route request to appropriate agent or team.
     *
     * Based on classification, routes to:
     * - Specific agent (e.g., security team for vulnerabilities)
     * - Queue (e.g., backlog for low priority)
     * - Auto-handler (e.g., automated fix for known patterns)
     *
     * Example:
     * ```php
     * $result = $github->routeToAgent('issue-123', [
     *     'type' => 'bug',
     *     'priority' => 'critical',
     * ]);
     * // Returns: Result::success([
     * //     'routed_to' => 'security-team',
     * //     'agent_id' => 'agent-456',
     * //     'eta' => '2h'
     * // ])
     * ```
     *
     * @param  string  $requestId  Request identifier to route
     * @param  array<string, mixed>  $classification  Classification metadata
     * @return Result Routing result with agent assignment
     */
    public function routeToAgent(string $requestId, array $classification): Result;
}
