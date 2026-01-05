<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Context - Base class for all tool execution inputs.
 *
 * All tools receive this or a subclass as input. Provides consistent context
 * structure across the entire Conduit ecosystem.
 *
 * Pattern from: Prefrontal Cortex TestGenerationRequest, Request DTOs
 * Industry patterns: Pydantic models, typed input validation
 */
abstract readonly class Context
{
    /**
     * Get the role this context is for.
     */
    abstract public function role(): ToolRole;

    /**
     * Convert context to array for serialization.
     *
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;
}
