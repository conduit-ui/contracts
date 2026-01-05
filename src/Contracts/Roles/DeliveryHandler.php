<?php

declare(strict_types=1);

namespace ConduitUI\Contracts\Roles;

use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\Result;

/**
 * Delivery Handler - Deploy and ship solutions.
 *
 * Role: ToolRole::DELIVERY
 * Purpose: Deploy validated solutions to production
 * Examples: CI/CD, deployment tools, release automation
 *
 * Pattern from: User's Delivery role definition
 */
interface DeliveryHandler extends Tool
{
    /**
     * Deploy a validated solution to target environment.
     *
     * Example:
     * ```php
     * $result = $deployer->deploy('pr-456', [
     *     'environment' => 'production',
     *     'strategy' => 'blue-green',
     *     'health_check_url' => 'https://api.example.com/health',
     * ]);
     * // Returns: Result::success([
     * //     'deployment_id' => 'deploy-789',
     * //     'status' => 'deployed',
     * //     'url' => 'https://example.com',
     * //     'duration' => 45,
     * //     'health' => 'healthy'
     * // ])
     * ```
     *
     * @param  string  $targetId  Target to deploy (PR, commit, tag)
     * @param  array<string, mixed>  $config  Deployment configuration
     * @return Result Deployment result with status and URLs
     */
    public function deploy(string $targetId, array $config): Result;

    /**
     * Rollback to previous version on failure.
     *
     * Reverts deployment to last known good state when:
     * - Health checks fail
     * - Critical errors detected
     * - Manual intervention required
     *
     * Example:
     * ```php
     * $result = $deployer->rollback('deploy-789', [
     *     'reason' => 'Health check failed',
     *     'target_version' => 'v1.2.3',
     * ]);
     * // Returns: Result::success([
     * //     'rollback_id' => 'rollback-012',
     * //     'status' => 'rolled_back',
     * //     'previous_version' => 'v1.2.4',
     * //     'current_version' => 'v1.2.3',
     * //     'duration' => 30
     * // ])
     * ```
     *
     * @param  string  $deploymentId  Failed deployment identifier
     * @param  array<string, mixed>  $rollbackConfig  Rollback configuration
     * @return Result Rollback result with version info
     */
    public function rollback(string $deploymentId, array $rollbackConfig): Result;

    /**
     * Run health checks on deployed environment.
     *
     * Validates deployment health:
     * - HTTP endpoint availability
     * - Database connectivity
     * - External service dependencies
     * - Performance metrics
     * - Error rates
     *
     * Example:
     * ```php
     * $result = $deployer->healthCheck('deploy-789');
     * // Returns: Result::success([
     * //     'status' => 'healthy',
     * //     'checks_passed' => 5,
     * //     'checks_failed' => 0,
     * //     'response_time' => 150,
     * //     'error_rate' => 0.001,
     * //     'details' => [
     * //         'http' => 'ok',
     * //         'database' => 'ok',
     * //         'cache' => 'ok',
     * //         'queue' => 'ok'
     * //     ]
     * // ])
     * ```
     *
     * @param  string  $deploymentId  Deployment to health check
     * @return Result Health check result with detailed status
     */
    public function healthCheck(string $deploymentId): Result;
}
