<?php

declare(strict_types=1);

namespace ConduitUI\ValueObjects;

/**
 * Emotional State - Detected emotional state for consent-based control.
 *
 * Used by tools like Spotify to detect user's emotional state from dev signals
 * and suggest appropriate actions.
 *
 * Pattern from: User's Spotify frustration detection example
 * Industry patterns: Sentiment analysis, contextual awareness
 */
readonly class EmotionalState
{
    /**
     * @param  string  $state  The detected state (frustrated, focused, relaxed, etc.)
     * @param  float  $confidence  Confidence level (0.0-1.0)
     * @param  array<string, mixed>  $signals  Input signals that led to detection
     * @param  array<int, string>  $suggestions  Suggested actions based on state
     */
    public function __construct(
        public string $state,
        public float $confidence,
        public array $signals,
        public array $suggestions,
    ) {}

    /**
     * Check if confidence is above threshold.
     */
    public function isConfident(float $threshold = 0.7): bool
    {
        return $this->confidence >= $threshold;
    }
}
