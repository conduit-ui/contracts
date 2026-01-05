<?php

declare(strict_types=1);

namespace ConduitUI\Contracts;

use ConduitUI\ValueObjects\Context;
use ConduitUI\ValueObjects\Result;
use ConduitUI\ValueObjects\ToolRole;

/**
 * Tool - Base interface for all Conduit tools.
 *
 * Every tool in the Conduit ecosystem implements this interface.
 * Tools that pass shipped contract tests are GUARANTEED to work in any app.
 *
 * Pattern from: Prefrontal Cortex TestGenerator, industry tool calling patterns
 * Industry patterns: OpenAI function calling, Anthropic tool use, LangChain tools
 *
 * Example:
 * ```php
 * class SpotifyTool implements Tool, Observable, KnowledgeAware
 * {
 *     public function execute(Context $context): Result { }
 *     public function isAvailable(): bool { }
 *     public function role(): ToolRole { }
 *     public function getProviderName(): string { }
 * }
 * ```
 *
 * Testing:
 * ```php
 * class SpotifyToolTest extends ToolContractTest
 * {
 *     protected function createTool(): Tool
 *     {
 *         return app(SpotifyTool::class);
 *     }
 *
 *     // All contract tests run automatically ✅
 * }
 * ```
 */
interface Tool
{
    /**
     * Execute the tool with given context.
     *
     * This is the main entry point for all tool operations.
     * Must validate context type and return appropriate Result.
     *
     * @param  Context  $context  Domain-specific input data
     * @return Result Typed result object (success/failure)
     *
     * @throws \InvalidArgumentException If context is wrong type
     */
    public function execute(Context $context): Result;

    /**
     * Check if this tool provider is available/configured.
     *
     * Enables graceful degradation when providers are offline or misconfigured.
     * Should check:
     * - API credentials present
     * - External service reachable
     * - Required dependencies available
     *
     * Pattern from: Prefrontal Cortex TestGeneratorManager
     *
     * Example:
     * ```php
     * public function isAvailable(): bool
     * {
     *     return $this->spotifyApi->isAuthenticated()
     *         && $this->spotifyApi->hasActiveDevice();
     * }
     * ```
     *
     * @return bool True if tool is ready to use, false otherwise
     */
    public function isAvailable(): bool;

    /**
     * Get the single role this tool performs.
     *
     * Each tool has exactly ONE role. This enforces single responsibility principle.
     *
     * Examples:
     * - ToolRole::MUSIC → SpotifyTool
     * - ToolRole::INTAKE → GitHubIssuesTool
     * - ToolRole::SUBMISSION → GitHubPRTool
     *
     * @return ToolRole The role this tool performs
     */
    public function role(): ToolRole;

    /**
     * Get provider identifier for logging/debugging.
     *
     * Used for:
     * - Observability (which provider handled request)
     * - Debugging (trace provider-specific issues)
     * - Metrics (track provider success rates)
     *
     * Pattern from: Prefrontal Cortex observability patterns
     *
     * Examples:
     * - "spotify"
     * - "github-issues"
     * - "claude-api"
     *
     * @return string Provider identifier (lowercase, hyphenated)
     */
    public function getProviderName(): string;
}
