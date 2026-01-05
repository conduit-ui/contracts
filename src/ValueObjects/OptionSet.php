<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Option Set - Collection of options presented to user for consent-based control.
 *
 * Pattern from: User's consent-based control flow
 * Industry patterns: AI SDK 6 tool approval, interactive prompts
 */
readonly class OptionSet
{
    /**
     * @param  string  $prompt  The question/prompt to show user
     * @param  array<int, Option>  $options  Available options
     * @param  bool  $allowCustomInput  Whether to allow custom text input
     */
    public function __construct(
        public string $prompt,
        public array $options,
        public bool $allowCustomInput = true,
    ) {}

    /**
     * Get option by ID.
     */
    public function getOption(string $id): ?Option
    {
        foreach ($this->options as $option) {
            if ($option->id === $id) {
                return $option;
            }
        }

        return null;
    }

    /**
     * Get option count.
     */
    public function count(): int
    {
        return count($this->options);
    }
}
