<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * User Choice - User's selected option from an OptionSet.
 *
 * Pattern from: User's consent-based control flow
 * Industry patterns: User input validation, choice recording
 */
readonly class UserChoice
{
    /**
     * @param  string  $optionId  The ID of the selected option
     * @param  string|null  $customInput  Custom text input if allowCustomInput was true
     * @param  array<string, mixed>  $metadata  Additional choice context
     */
    public function __construct(
        public string $optionId,
        public ?string $customInput = null,
        public array $metadata = [],
    ) {}

    /**
     * Check if user provided custom input.
     */
    public function hasCustomInput(): bool
    {
        return $this->customInput !== null && $this->customInput !== '';
    }
}
