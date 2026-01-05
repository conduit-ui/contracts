<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Diagnosis - Result of orchestrator's diagnostic analysis.
 *
 * Used by Orchestrator to categorize problems and determine action plans.
 *
 * Pattern from: Prefrontal Cortex QADiagnostician
 */
readonly class Diagnosis
{
    /**
     * @param  string  $type  Problem type (test_failure, lint_error, etc.)
     * @param  string  $severity  Severity level (low, medium, high, critical)
     * @param  bool  $fixable  Whether automated fix is possible
     * @param  array<int, string>  $requiredTools  Tools needed to fix
     * @param  float  $complexity  Complexity score (0.0-1.0)
     * @param  array<string, mixed>  $metadata  Additional diagnostic data
     */
    public function __construct(
        public string $type,
        public string $severity,
        public bool $fixable,
        public array $requiredTools,
        public float $complexity,
        public array $metadata = [],
    ) {}

    /**
     * Check if this diagnosis requires immediate action.
     */
    public function isCritical(): bool
    {
        return $this->severity === 'critical';
    }

    /**
     * Check if automated fix should be attempted.
     */
    public function shouldAttemptFix(): bool
    {
        return $this->fixable && $this->complexity < 0.8;
    }

    /**
     * Get human-readable description.
     */
    public function describe(): string
    {
        $fixability = $this->fixable ? 'fixable' : 'requires manual intervention';

        return "{$this->severity} {$this->type} ({$fixability})";
    }
}
