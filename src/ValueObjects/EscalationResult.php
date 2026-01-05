<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Escalation Result - Result of escalating a failed operation to humans.
 *
 * Used by Orchestrator when automated fixes fail and human intervention is needed.
 */
readonly class EscalationResult
{
    /**
     * @param  bool  $success  Whether escalation succeeded
     * @param  string  $issueUrl  URL to created issue (if applicable)
     * @param  array<int, string>  $notified  People/teams notified
     * @param  array<string, mixed>  $context  Context provided for escalation
     * @param  string|null  $error  Error message if escalation failed
     */
    public function __construct(
        public bool $success,
        public ?string $issueUrl = null,
        public array $notified = [],
        public array $context = [],
        public ?string $error = null,
    ) {}

    /**
     * Named constructor for successful escalation.
     */
    public static function success(
        string $issueUrl,
        array $notified,
        array $context = []
    ): self {
        return new self(
            success: true,
            issueUrl: $issueUrl,
            notified: $notified,
            context: $context,
        );
    }

    /**
     * Named constructor for failed escalation.
     */
    public static function failure(string $error): self
    {
        return new self(
            success: false,
            error: $error,
        );
    }

    /**
     * Check if anyone was notified.
     */
    public function hasNotifications(): bool
    {
        return ! empty($this->notified);
    }
}
