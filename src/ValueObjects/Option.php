<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Option - Single option in an OptionSet for user selection.
 *
 * Pattern from: User's consent-based control flow
 * Industry patterns: Menu items, interactive choices
 */
readonly class Option
{
    /**
     * @param  string  $id  Unique identifier for this option
     * @param  string  $label  Display text shown to user
     * @param  string  $description  Explanation of what this option does
     * @param  array<string, mixed>  $metadata  Additional option-specific data
     */
    public function __construct(
        public string $id,
        public string $label,
        public string $description,
        public array $metadata = [],
    ) {}
}
