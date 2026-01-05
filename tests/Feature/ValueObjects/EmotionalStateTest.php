<?php

declare(strict_types=1);

use ConduitUI\ValueObjects\EmotionalState;

describe('EmotionalState', function (): void {
    it('can be instantiated with all properties', function (): void {
        $signals = ['error_rate' => 0.8, 'failed_tests' => 5];
        $suggestions = ['Take a break', 'Listen to calming music'];

        $state = new EmotionalState(
            state: 'frustrated',
            confidence: 0.85,
            signals: $signals,
            suggestions: $suggestions
        );

        expect($state)->toBeInstanceOf(EmotionalState::class)
            ->and($state->state)->toBe('frustrated')
            ->and($state->confidence)->toBe(0.85)
            ->and($state->signals)->toBe($signals)
            ->and($state->suggestions)->toBe($suggestions);
    });

    it('checks confidence above default threshold', function (): void {
        $highConfidence = new EmotionalState(
            state: 'focused',
            confidence: 0.9,
            signals: [],
            suggestions: []
        );

        $lowConfidence = new EmotionalState(
            state: 'uncertain',
            confidence: 0.5,
            signals: [],
            suggestions: []
        );

        expect($highConfidence->isConfident())->toBeTrue()
            ->and($lowConfidence->isConfident())->toBeFalse();
    });

    it('checks confidence above custom threshold', function (): void {
        $state = new EmotionalState(
            state: 'relaxed',
            confidence: 0.6,
            signals: [],
            suggestions: []
        );

        expect($state->isConfident(threshold: 0.5))->toBeTrue()
            ->and($state->isConfident(threshold: 0.7))->toBeFalse();
    });

    it('is readonly', function (): void {
        $state = new EmotionalState(
            state: 'focused',
            confidence: 0.8,
            signals: [],
            suggestions: []
        );

        expect(fn () => $state->state = 'different')
            ->toThrow(Error::class);
    });
});
