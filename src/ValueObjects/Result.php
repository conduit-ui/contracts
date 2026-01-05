<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Result - Base class for all tool execution results.
 *
 * All tools return this or a subclass. Provides a consistent result structure
 * across the entire Conduit ecosystem.
 *
 * Pattern from: Prefrontal Cortex TestGenerationResult, Railway-oriented programming
 * Industry patterns: Result monad, typed errors over exceptions
 */
abstract readonly class Result
{
    /**
     * @param  bool  $success  Whether the operation succeeded
     * @param  string|null  $message  Human-readable result message
     * @param  array<string, mixed>|null  $data  Additional result data
     * @param  \Throwable|null  $error  Exception if operation failed
     * @param  array<string, mixed>  $metadata  Provider-specific metadata
     */
    public function __construct(
        public bool $success,
        public ?string $message = null,
        public ?array $data = null,
        public ?\Throwable $error = null,
        public array $metadata = [],
    ) {}

    /**
     * Convert result to array for serialization.
     *
     * @return array<string, mixed>
     */
    abstract public function toArray(): array;

    /**
     * Convert result to event for event sourcing.
     *
     * @return array<string, mixed>
     */
    abstract public function toEvent(): array;

    /**
     * Named constructor for successful results.
     */
    public static function success(
        string $message,
        ?array $data = null,
        array $metadata = []
    ): static {
        return new static(
            success: true,
            message: $message,
            data: $data,
            error: null,
            metadata: $metadata,
        );
    }

    /**
     * Named constructor for failed results.
     */
    public static function failure(
        string $message,
        ?\Throwable $error = null,
        array $metadata = []
    ): static {
        return new static(
            success: false,
            message: $message,
            data: null,
            error: $error,
            metadata: $metadata,
        );
    }

    /**
     * Check if result was successful.
     */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * Check if result was a failure.
     */
    public function isFailure(): bool
    {
        return ! $this->success;
    }
}
