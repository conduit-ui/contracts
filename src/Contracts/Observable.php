<?php

declare(strict_types=1);

namespace ConduitUI\Contracts;

use ConduitUI\ValueObjects\Context;
use ConduitUI\ValueObjects\Result;

/**
 * Observable - Required for ALL tools to enable observability.
 *
 * Every tool must emit events for started, completed, and failed operations.
 * This provides complete telemetry across the entire Conduit ecosystem.
 *
 * Pattern from: Domain-Oriented Observability (Martin Fowler)
 * Industry patterns: OpenTelemetry, structured logging
 *
 * Example:
 * ```php
 * class SpotifyTool implements Tool, Observable
 * {
 *     use EmitsEvents;  // Default implementation
 *
 *     public function execute(Context $context): Result
 *     {
 *         $this->emitStarted($context);
 *
 *         try {
 *             $result = $this->doWork($context);
 *             $this->emitCompleted($result);
 *             return $result;
 *         } catch (\Throwable $e) {
 *             $this->emitFailed($e);
 *             throw $e;
 *         }
 *     }
 * }
 * ```
 */
interface Observable
{
    /**
     * Emit event when tool execution starts.
     *
     * Should include:
     * - Provider name
     * - Context data (sanitized)
     * - Timestamp
     * - Trace ID (if available)
     *
     * @param  Context  $context  Input context being processed
     */
    public function emitStarted(Context $context): void;

    /**
     * Emit event when tool execution completes successfully.
     *
     * Should include:
     * - Provider name
     * - Result data (sanitized)
     * - Duration
     * - Success metrics
     *
     * @param  Result  $result  Execution result
     */
    public function emitCompleted(Result $result): void;

    /**
     * Emit event when tool execution fails.
     *
     * Should include:
     * - Provider name
     * - Exception details
     * - Context (for debugging)
     * - Error categorization
     *
     * @param  \Throwable  $exception  The exception that occurred
     */
    public function emitFailed(\Throwable $exception): void;
}
