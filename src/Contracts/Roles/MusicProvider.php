<?php

declare(strict_types=1);

namespace ConduitUI\Contracts\Roles;

use ConduitUI\Contracts\Tool;
use ConduitUI\ValueObjects\EmotionalState;
use ConduitUI\ValueObjects\Result;

/**
 * Music Provider - Provide context and ambiance through music/audio.
 *
 * Role: ToolRole::MUSIC
 * Purpose: Detect emotional state and provide appropriate musical ambiance
 * Examples: Spotify, Apple Music, YouTube Music
 *
 * Pattern from: User's Spotify role definition
 */
interface MusicProvider extends Tool
{
    /**
     * Suggest playlist based on context.
     *
     * Example:
     * ```php
     * $result = $spotify->suggestPlaylist(new MusicContext(
     *     signals: ['error_rate' => 0.25, 'time' => '23:00'],
     * ));
     * // Returns: "Based on high errors late at night, try heavy metal or chill vibes"
     * ```
     *
     * @param  mixed  $context  Context containing signals for analysis
     * @return Result Suggested playlists with reasoning
     */
    public function suggestPlaylist(mixed $context): Result;

    /**
     * Play song/playlist with user consent.
     *
     * MUST check consent before playback. Never play without permission.
     *
     * Example:
     * ```php
     * $result = $spotify->playSong('track-123', userConsented: true);
     * // Returns: MusicResult::success('Now playing: Track Name')
     *
     * $result = $spotify->playSong('track-123', userConsented: false);
     * // Returns: MusicResult::failure('User did not consent to playback')
     * ```
     *
     * @param  string  $trackId  Track or playlist ID
     * @param  bool  $userConsented  Whether user gave explicit consent
     * @return Result Playback result
     */
    public function playSong(string $trackId, bool $userConsented): Result;

    /**
     * Detect emotional state from development signals.
     *
     * Analyzes signals like:
     * - Error rates
     * - Time of day
     * - Commit frequency
     * - Test failures
     *
     * Example:
     * ```php
     * $state = $spotify->detectEmotionalState([
     *     'error_rate' => 0.3,
     *     'time' => '02:00',
     *     'test_failures' => 15,
     * ]);
     * // Returns: EmotionalState('frustrated', confidence: 0.9)
     * ```
     *
     * @param  array<string, mixed>  $signals  Development signals to analyze
     * @return EmotionalState Detected state with confidence level
     */
    public function detectEmotionalState(array $signals): EmotionalState;
}
