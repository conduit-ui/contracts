<?php

declare(strict_types=1);

namespace ConduitUI\Contracts;

use ConduitUI\ValueObjects\EmotionalState;
use ConduitUI\ValueObjects\OptionSet;
use ConduitUI\ValueObjects\Result;
use ConduitUI\ValueObjects\UserChoice;

/**
 * ConsentBasedControl - For tools that affect user environment.
 *
 * Tools that perform actions affecting the user (music playback, focus mode,
 * device control) must implement consent-based control.
 *
 * Flow:
 * 1. AI detects state from signals
 * 2. AI presents options to user
 * 3. User chooses action
 * 4. AI executes chosen action
 *
 * Pattern from: User's Spotify consent example, AI SDK 6 tool approval
 * Industry patterns: Interactive agents, user-in-the-loop ML
 *
 * Example:
 * ```php
 * class SpotifyTool implements ConsentBasedControl
 * {
 *     public function autoSuggest(array $signals): void
 *     {
 *         // 1. Detect state
 *         $state = $this->detectState($signals);
 *
 *         // 2. Present options
 *         $options = $this->presentOptions($state);
 *
 *         // 3. Get user choice (from UI layer)
 *         $choice = $this->getUserChoice($options);
 *
 *         // 4. Execute choice
 *         $result = $this->executeChoice($choice);
 *     }
 * }
 * ```
 */
interface ConsentBasedControl
{
    /**
     * Detect current state from input signals.
     *
     * Analyzes signals like:
     * - Error rates
     * - Time of day
     * - Commit frequency
     * - Test failures
     * - Recent activity patterns
     *
     * Returns state with confidence level.
     *
     * Example:
     * ```php
     * $state = $tool->detectState([
     *     'error_rate' => 0.25,
     *     'time' => '23:00',
     *     'commit_count' => 12,
     * ]);
     * // Returns: EmotionalState('frustrated', confidence: 0.85)
     * ```
     *
     * @param  array<string, mixed>  $signals  Input signals to analyze
     * @return EmotionalState Detected state with confidence
     */
    public function detectState(array $signals): EmotionalState;

    /**
     * Present options to user based on detected state.
     *
     * Returns a set of options appropriate for the current state.
     * User will choose one option or provide custom input.
     *
     * Example:
     * ```php
     * $options = $tool->presentOptions($state);
     * // Returns:
     * // "You seem frustrated. Want some music?"
     * // - Heavy Metal (channel that frustration)
     * // - Chill Vibes (calm down)
     * // - Silence (just focus)
     * ```
     *
     * @param  EmotionalState  $state  Current detected state
     * @return OptionSet Available options for user
     */
    public function presentOptions(EmotionalState $state): OptionSet;

    /**
     * Execute user's chosen option.
     *
     * Only called after user has made a choice.
     * Never execute without explicit consent.
     *
     * Example:
     * ```php
     * $result = $tool->executeChoice(new UserChoice(
     *     optionId: 'heavy-metal',
     *     customInput: null,
     * ));
     * // Returns: MusicResult::success('Playing heavy metal playlist')
     * ```
     *
     * @param  UserChoice  $choice  The choice user made
     * @return Result Execution result
     */
    public function executeChoice(UserChoice $choice): Result;
}
