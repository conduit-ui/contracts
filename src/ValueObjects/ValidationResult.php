<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Validation Result - Output of validation processes.
 *
 * Used by validators to report validation outcomes with errors and warnings.
 *
 * Pattern from: Prefrontal Cortex TestGenerationValidator
 * Industry patterns: Pydantic validation, JSON Schema validation results
 */
readonly class ValidationResult
{
    /**
     * @param  bool  $valid  Whether validation passed
     * @param  array<int, string>  $errors  Validation errors (blocking)
     * @param  array<int, string>  $warnings  Validation warnings (non-blocking)
     * @param  array<string, mixed>  $metadata  Additional validation metadata
     */
    public function __construct(
        public bool $valid,
        public array $errors = [],
        public array $warnings = [],
        public array $metadata = [],
    ) {}

    /**
     * Check if there are any errors.
     */
    public function hasErrors(): bool
    {
        return ! empty($this->errors);
    }

    /**
     * Check if there are any warnings.
     */
    public function hasWarnings(): bool
    {
        return ! empty($this->warnings);
    }

    /**
     * Get total issue count (errors + warnings).
     */
    public function issueCount(): int
    {
        return count($this->errors) + count($this->warnings);
    }

    /**
     * Named constructor for successful validation.
     */
    public static function valid(array $warnings = [], array $metadata = []): self
    {
        return new self(
            valid: true,
            errors: [],
            warnings: $warnings,
            metadata: $metadata,
        );
    }

    /**
     * Named constructor for failed validation.
     */
    public static function invalid(array $errors, array $warnings = [], array $metadata = []): self
    {
        return new self(
            valid: false,
            errors: $errors,
            warnings: $warnings,
            metadata: $metadata,
        );
    }
}
