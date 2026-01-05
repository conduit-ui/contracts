<?php

declare(strict_types=1);

namespace ConduitUI\Tests\Contracts\Roles;

use ConduitUI\Contracts\Roles\MusicProvider;
use ConduitUI\ValueObjects\EmotionalState;
use ConduitUI\Tests\Contracts\ToolContractTest;

/**
 * Abstract test case for MusicProvider implementations.
 *
 * Extend this class to automatically validate your MusicProvider implementation.
 */
abstract class MusicProviderContractTest extends ToolContractTest
{
    /**
     * Get valid playlist ID for testing.
     */
    abstract protected function getValidPlaylistId(): string;

    /**
     * Get valid song ID for testing.
     */
    abstract protected function getValidSongId(): string;

    /** @test */
    public function it_implements_music_provider_interface(): void
    {
        expect($this->tool)->toBeInstanceOf(MusicProvider::class);
    }

    /** @test */
    public function it_suggests_playlist_based_on_emotional_state(): void
    {
        $emotionalState = new EmotionalState(
            energy: 0.8,
            focus: 0.6,
            mood: 'productive'
        );

        $playlistId = $this->tool->suggestPlaylist($emotionalState);

        expect($playlistId)
            ->toBeString()
            ->not->toBeEmpty();
    }

    /** @test */
    public function it_plays_song(): void
    {
        $songId = $this->getValidSongId();

        $result = $this->tool->playSong($songId);

        expect($result)->toBeASuccessfulResult();
    }

    /** @test */
    public function it_detects_emotional_state(): void
    {
        $emotionalState = $this->tool->detectEmotionalState();

        expect($emotionalState)->toBeInstanceOf(EmotionalState::class);
    }

    /** @test */
    public function it_pauses_current_song(): void
    {
        $result = $this->tool->pause();

        expect($result)->toBeASuccessfulResult();
    }

    /** @test */
    public function it_resumes_playback(): void
    {
        $result = $this->tool->resume();

        expect($result)->toBeASuccessfulResult();
    }
}
